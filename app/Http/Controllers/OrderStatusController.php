<?php

namespace App\Http\Controllers;

use App\Models\OrderStatus;
use App\Models\Company;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderStatusStep;

class OrderStatusController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = OrderStatus::with('company');

        if ($user->dashboard_type !== 'superadmin') {
            $query->where('company_id', $user->company_id);
        }

        if ($request->search) {
            $query->whereHas('company', function($q) use ($request){
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        $statuses = $query->latest()->paginate(10);

        if ($user->dashboard_type === 'superadmin') {
            $canCreate = true;
        } else {
            $canCreate = OrderStatus::where('company_id',$user->company_id)->count() == 0;
        }

        $companies = Company::latest()->get();

        if ($request->ajax()) {
            return view('order_status.partials.table', compact('statuses'))->render();
        }

        return view('order_status.index', compact(
            'statuses',
            'companies',
            'canCreate'
        ));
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
        $request->validate([
            'company_id' => 'required',
            'progress' => 'required|array',
            'progress.*' => 'required|string'
        ]);

        $status = OrderStatus::create([
            'company_id' => $request->company_id
        ]);

        foreach ($request->progress as $index => $progress) {

            OrderStatusStep::create([
                'order_status_id' => $status->id,
                'nama_progres' => $progress,
                'urutan' => $index + 1
            ]);

        }

        return redirect()->route('order-status.index')
            ->with('success','Order status berhasil ditambahkan');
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

        $steps = $order_status->steps()->orderBy('urutan')->get();

        return view('order_status.edit', compact(
            'order_status',
            'companies',
            'steps'
        ));
    }

    public function update(Request $request, OrderStatus $order_status)
    {
        $user = Auth::user();

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'progress' => 'required|array|min:1',
            'progress.*' => 'required|string|max:255',
        ]);

        if ($user->dashboard_type !== 'superadmin') {
            $request->merge([
                'company_id' => $user->company_id
            ]);
        }

        $order_status->update([
            'company_id' => $request->company_id
        ]);

        // hapus progress lama
        $order_status->steps()->delete();

        // insert ulang
        foreach ($request->progress as $index => $progress) {

            OrderStatusStep::create([
                'order_status_id' => $order_status->id,
                'nama_progres' => $progress,
                'urutan' => $index + 1
            ]);

        }

        return redirect()->route('order-status.index')
            ->with('success','Status berhasil diupdate');
    }
}