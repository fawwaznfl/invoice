<?php

namespace App\Http\Controllers;

use App\Models\OrderStatus;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderStatusController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->dashboard_type === 'superadmin') {
            $statuses = OrderStatus::with('company')->latest()->get();
            $canCreate = true; // superadmin selalu boleh
        } else {
            $statuses = OrderStatus::where('company_id', $user->company_id)
                        ->latest()
                        ->get();

            // admin hanya boleh create jika belum ada status
            $canCreate = $statuses->count() == 0;
        }

        return view('order_status.index', compact('statuses', 'canCreate'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->dashboard_type === 'superadmin') {
            $companies = Company::latest()->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }

        return view('order_status.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'progres_pertama' => 'required|string|max:255',
            'progres_kedua' => 'nullable|string|max:255',
            'progres_ketiga' => 'nullable|string|max:255',
            'progres_keempat' => 'nullable|string|max:255',
            'progres_kelima' => 'nullable|string|max:255',
            'progres_keenam' => 'nullable|string|max:255',
            'progres_ketujuh' => 'nullable|string|max:255',
            'progres_kedelapan' => 'nullable|string|max:255',
            'progres_kesembilan' => 'nullable|string|max:255',
            'progres_kesepuluh' => 'nullable|string|max:255',
        ]);

        // 🔒 Proteksi: Admin tidak boleh isi company lain
        if ($user->dashboard_type !== 'superadmin') {
            $request->merge([
                'company_id' => $user->company_id
            ]);
        }

        OrderStatus::create($request->only([
            'company_id',
            'progres_pertama',
            'progres_kedua',
            'progres_ketiga',
            'progres_keempat',
            'progres_kelima',
            'progres_keenam',
            'progres_ketujuh',
            'progres_kedelapan',
            'progres_kesembilan',
            'progres_kesepuluh',
        ]));

        return redirect()->route('order-status.index')
            ->with('success', 'Order Status berhasil ditambahkan');
    }

    public function edit(OrderStatus $order_status)
    {
        $user = Auth::user();

        if ($user->dashboard_type !== 'superadmin' &&
            $order_status->company_id != $user->company_id) {
            abort(403);
        }

        if ($user->dashboard_type === 'superadmin') {
            $companies = Company::latest()->get();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }

        return view('order_status.edit', compact('order_status', 'companies'));
    }

    public function update(Request $request, OrderStatus $order_status)
    {
        $user = Auth::user();

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'progres_pertama' => 'required|string|max:255',
            'progres_kedua' => 'nullable|string|max:255',
            'progres_ketiga' => 'nullable|string|max:255',
            'progres_keempat' => 'nullable|string|max:255',
            'progres_kelima' => 'nullable|string|max:255',
            'progres_keenam' => 'nullable|string|max:255',
            'progres_ketujuh' => 'nullable|string|max:255',
            'progres_kedelapan' => 'nullable|string|max:255',
            'progres_kesembilan' => 'nullable|string|max:255',
            'progres_kesepuluh' => 'nullable|string|max:255',
        ]);

        if ($user->dashboard_type !== 'superadmin') {
            $request->merge([
                'company_id' => $user->company_id
            ]);
        }

        $order_status->update($request->only([
            'company_id',
            'progres_pertama',
            'progres_kedua',
            'progres_ketiga',
            'progres_keempat',
            'progres_kelima',
            'progres_keenam',
            'progres_ketujuh',
            'progres_kedelapan',
            'progres_kesembilan',
            'progres_kesepuluh',
        ]));

        return redirect()->route('order-status.index')
            ->with('success', 'Order Status berhasil diperbarui');
    }
}