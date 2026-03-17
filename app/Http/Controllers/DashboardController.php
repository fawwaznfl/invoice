<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Company;
use App\Models\Divisi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // SUPERADMIN
        if ($user->dashboard_type === 'superadmin') {

            $totalOrders = Order::count();
            $totalCompanies = Company::count();
            $totalDivisi = Divisi::count();
            $totalPegawai = User::count();

            return view('dashboard', compact(
                'totalOrders',
                'totalCompanies',
                'totalDivisi',
                'totalPegawai'
            ));
        }

        // ADMIN
        if ($user->dashboard_type === 'admin') {

            $totalOrders = Order::where('company_id', $user->company_id)->count();
            $totalCompanies = Company::where('id', $user->company_id)->count();
            $totalDivisi = Divisi::where('company_id', $user->company_id)->count();
            $totalPegawai = User::where('company_id', $user->company_id)->count();

            return view('dashboard', compact(
                'totalOrders',
                'totalCompanies',
                'totalDivisi',
                'totalPegawai'
            ));
        }

        // PEGAWAI
        if ($user->dashboard_type === 'pegawai') {

            $totalTask = Order::where('divisi_id', $user->divisi_id)->count();

            $taskSelesai = Order::where('divisi_id', $user->divisi_id)
                ->where('nama_status','Selesai')
                ->count();

            $taskProses = Order::where('divisi_id', $user->divisi_id)
                ->where('nama_status','Proses')
                ->count();

            $taskPending = Order::where('divisi_id', $user->divisi_id)
                ->where('nama_status','Pending')
                ->count();

            return view('dashboard-pegawai', compact(
                'totalTask',
                'taskSelesai',
                'taskProses',
                'taskPending'
            ));
        }
    }
}