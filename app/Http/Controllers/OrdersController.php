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
    public function index()
    {
        $user = Auth::user();

        if ($user->dashboard_type === 'superadmin') {
            $orders = Order::with('company')
                        ->latest()
                        ->get();

            $divisis = Divisi::all(); // <-- TAMBAHKAN INI

            return view('orders.index-superadmin', compact('orders', 'divisis'));
        } else {

            // Ambil config status berdasarkan company
            $statusConfig = OrderStatus::where('company_id', $user->company_id)->first();

            if (!$statusConfig) {
                return view('orders.index-admin', [
                    'orders' => collect(),
                    'statuses' => []
                ]);
            }

            // Buat urutan status sesuai kolom progres
            $statuses = collect([
                $statusConfig->progres_pertama,
                $statusConfig->progres_kedua,
                $statusConfig->progres_ketiga,
                $statusConfig->progres_keempat,
                $statusConfig->progres_kelima,
                $statusConfig->progres_keenam,
                $statusConfig->progres_ketujuh,
                $statusConfig->progres_kedelapan,
                $statusConfig->progres_kesembilan,
                $statusConfig->progres_kesepuluh,
            ])->filter()->values();

            // Ambil order company
            $orders = Order::where('company_id', $user->company_id)
                        ->latest()
                        ->get();

            // Ambil semua divisi berdasarkan company user
            $divisis = Divisi::where('company_id', $user->company_id)->get();

            // Group berdasarkan urutan status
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

        DB::transaction(function () use ($request) {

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
                ]);
            }
        });

        return redirect()->route('orders.index')
                         ->with('success', 'Order berhasil dibuat!');
    }

    // API ambil status sesuai company
    public function getStatus($companyId)
    {
        $status = OrderStatus::where('company_id', $companyId)->first();

        if (!$status) return response()->json([]);

        $data = collect([
            $status->progres_pertama,
            $status->progres_kedua,
            $status->progres_ketiga,
            $status->progres_keempat,
            $status->progres_kelima,
            $status->progres_keenam,
            $status->progres_ketujuh,
            $status->progres_kedelapan,
            $status->progres_kesembilan,
            $status->progres_kesepuluh,
        ])->filter()->values();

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

        $statuses = collect([
            $statusConfig->progres_pertama,
            $statusConfig->progres_kedua,
            $statusConfig->progres_ketiga,
            $statusConfig->progres_keempat,
            $statusConfig->progres_kelima,
            $statusConfig->progres_keenam,
            $statusConfig->progres_ketujuh,
            $statusConfig->progres_kedelapan,
            $statusConfig->progres_kesembilan,
            $statusConfig->progres_kesepuluh,
        ])->filter()->values();

        $currentIndex = $statuses->search($order->nama_status);

        if ($currentIndex === false) {
            return back()->with('error', 'Status tidak ditemukan.');
        }

        if ($currentIndex + 1 < $statuses->count()) {

            $order->update([
                'nama_status' => $statuses[$currentIndex + 1],
                'divisi_id' => $request->divisi_id 
            ]);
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
        $order = Order::with(['items','company'])->findOrFail($id);

        return view('orders.invoice', compact('order'));
    }
}