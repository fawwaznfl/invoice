<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Company;
use App\Models\Divisi;
use App\Models\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        /* PEGAWAI */

        if ($user->dashboard_type === 'pegawai') {

            $statusConfig = OrderStatus::with('steps')
                        ->where('company_id', $user->company_id)
                        ->first();

            $statuses = $statusConfig
                        ? $statusConfig->steps->pluck('nama_progres')
                        : collect();

            $orders = Order::with('company')
                ->where('company_id', $user->company_id)
                ->where('divisi_id', $user->divisi_id)
                ->where('nama_status','!=','Selesai')
                ->latest()
                ->get();

            return view('orders.index-task-pegawai', compact('orders','statuses'));
        }

        /* SUPERADMIN */

        if ($user->dashboard_type === 'superadmin') {

            $query = Order::with('company');

            if ($request->search) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('no_pesanan','like',"%$search%")
                    ->orWhere('nama_pembeli','like',"%$search%")
                    ->orWhereHas('company', function($c) use ($search){
                        $c->where('nama','like',"%$search%");
                    });
                });
            }

            $orders = $query->latest()->paginate(10);

            if ($request->ajax()) {
                return view('orders.partials.table', compact('orders'))->render();
            }

            $divisis = Divisi::all();

            return view('orders.index-superadmin', compact('orders','divisis'));
        }

        /* ADMIN */
        $statusConfig = OrderStatus::with('steps')
                    ->where('company_id', $user->company_id)
                    ->first();

        $statuses = $statusConfig
                    ? $statusConfig->steps->pluck('nama_progres')
                    : collect();

        $orders = Order::where('company_id', $user->company_id)
                ->latest()
                ->get();

        $divisis = Divisi::where('company_id', $user->company_id)->get();

        $groupedOrders = [];

        foreach ($statuses as $status) {
            $groupedOrders[$status] = $orders
                ->where('nama_status', $status)
                ->values();
        }

        return view('orders.index-admin', [
            'orders' => $groupedOrders,
            'statuses' => $statuses,
            'divisis' => $divisis
        ]);
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->dashboard_type === 'superadmin') {
            $companies = Company::all();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }

        return view('orders.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->dashboard_type !== 'superadmin') {
            $request->merge([
                'company_id' => $user->company_id
            ]);
        }

        foreach ($request->products as $key => $product) {
            $request->merge([
                "products.$key.harga" => preg_replace('/\D/', '', $product['harga'])
            ]);
        }

        $bukti = null;

        if ($request->hasFile('bukti_transfer')) {
            $bukti = $request->file('bukti_transfer')->store('bukti_transfer','public');
        }

        $request->validate([
            'company_id' => 'required',
            'nama_pembeli' => 'required',
            'alamat' => 'required',
            'nama_penjual' => 'required',
            'no_pesanan' => 'required|unique:orders',
            'divisi_id' => 'required|exists:divisis,id',
            'nama_status' => 'required',
            'products' => 'required|array|min:1',
            'products.*.nama_produk' => 'required',
            'products.*.harga' => 'required|numeric',
            'products.*.qty' => 'required|numeric'
        ]);

        DB::transaction(function () use ($request, $bukti) {

            $order = Order::create([
                'company_id' => $request->company_id,
                'nama_pembeli' => $request->nama_pembeli,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
                'nama_penjual' => $request->nama_penjual,
                'divisi_id' => $request->divisi_id,
                'no_pesanan' => $request->no_pesanan,
                'metode_pembayaran' => $request->metode_pembayaran,
                'jasa_kirim' => $request->jasa_kirim,
                'sub_total' => $request->sub_total,
                'nama_status' => $request->nama_status,
                'note_id' => $request->note_id,
                'bukti_transfer' => $bukti,
            ]);

            foreach ($request->products as $product) {

                $subtotal = $product['harga'] * $product['qty'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'nama_produk' => $product['nama_produk'],
                    'ukuran' => $product['ukuran'] ?? null,
                    'harga' => $product['harga'],
                    'qty' => $product['qty'],
                    'subtotal' => $subtotal,
                    'catatan_produk' => $product['catatan_produk'] ?? null,
                ]);
            }
        });

        return redirect()->route('orders.index')
                         ->with('success', 'Order berhasil dibuat!');
    }

    public function getStatus($companyId)
    {
        $status = OrderStatus::with('steps')
                    ->where('company_id', $companyId)
                    ->first();

        if (!$status) {
            return response()->json([]);
        }

        $data = $status->steps->pluck('nama_progres');

        return response()->json($data);
    }

    public function getDivisi($companyId)
    {
        $divisis = Divisi::where('company_id', $companyId)->get();

        return response()->json($divisis);
    }

    public function show($id)
    {
        $user = Auth::user();

        $query = Order::with(['company', 'orderItems', 'divisi']);

        // Kalau admin → batasi hanya company dia
        if ($user->dashboard_type !== 'superadmin') {
            $query->where('company_id', $user->company_id);
        }

        $order = $query->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    public function nextStatus(Request $request, Order $order)
    {
        $statusConfig = \App\Models\OrderStatus::where('company_id', $order->company_id)->first();

        if (!$statusConfig) {
            return back()->with('error', 'Status belum dikonfigurasi.');
        }

        $statusConfig = OrderStatus::with('steps')
                        ->where('company_id', $order->company_id)
                        ->first();

        $statuses = $statusConfig
                    ? $statusConfig->steps->pluck('nama_progres')
                    : collect();

        $currentIndex = $statuses->search($order->nama_status);

        if ($currentIndex === false) {
            return back()->with('error', 'Status tidak ditemukan.');
        }

        if ($currentIndex + 1 < $statuses->count()) {

            $data = [
                'nama_status' => $statuses[$currentIndex + 1],
            ];

            if ($request->filled('divisi_id')) {
                $data['divisi_id'] = $request->divisi_id;
            }

            $order->update($data);
        }

        return back()->with('success', 'Status berhasil dilanjutkan.');
    }

    public function publicDetail($no_pesanan)
    {
        $order = \App\Models\Order::with([
            'company',
            'divisi',
            'orderItems'
        ])->where('no_pesanan', $no_pesanan)
        ->firstOrFail();

        return view('orders.public-detail', compact('order'));
    }

    public function invoice($id)
    {
        $order = Order::with('items')->findOrFail($id);

        $company = Company::first(); 

        return view('orders.invoice', compact('order','company'));
    }

    public function invoiceIndex()
    {
        $user = Auth::user();

        if ($user->dashboard_type === 'superadmin') {

            $orders = Order::with('company')
                        ->latest()
                        ->get();

        } else {

            $orders = Order::with('company')
                        ->where('company_id', $user->company_id)
                        ->latest()
                        ->get();
        }

        return view('orders.invoice-index', compact('orders'));
    }

    public function getJasaKirim($companyId)
    {
        $jasa = \App\Models\JasaKirim::where('company_id', $companyId)->get();

        return response()->json($jasa);
    }

    public function destroy(Order $order)
    {
        $user = Auth::user();

        // Security: admin hanya bisa hapus order company dia
        if ($user->dashboard_type !== 'superadmin' && $order->company_id !== $user->company_id) {
            abort(403);
        }

        DB::transaction(function () use ($order) {

            // hapus item produk
            $order->orderItems()->delete();

            // hapus order
            $order->delete();

        });

        return redirect()->back()
            ->with('success','Order berhasil dihapus');
    }

    public function kirim(Order $order)
    {
        return view('orders.kirim', compact('order'));
    }

    public function storeKirim(Request $request, Order $order)
    {
        $request->validate([
            'foto_pengiriman' => 'required|image|max:10240'
        ]);

        $path = $request->file('foto_pengiriman')
                ->store('pengiriman','public');

        $order->update([
            'foto_pengiriman' => $path
        ]);

        return redirect()->route('orders.index')
            ->with('success','Foto pengiriman berhasil diupload');
    }

    public function selesaikan(Order $order)
    {
        return view('orders.selesaikan', compact('order'));
    }

    public function storeSelesaikan(Request $request, Order $order)
    {
        $request->validate([
            'foto_penerimaan' => 'required|image|max:10240'
        ]);

        $path = $request->file('foto_penerimaan')
                ->store('penerimaan','public');

        $order->update([
            'foto_penerimaan' => $path
        ]);

        $this->nextStatus($request, $order);

        return redirect()->route('orders.index')
            ->with('success','Pesanan berhasil diselesaikan');

    }

}