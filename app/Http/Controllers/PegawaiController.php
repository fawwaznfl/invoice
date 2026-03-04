<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Divisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $authUser = auth()->user();

        $query = User::with(['company', 'divisi']);

        // 🔒 Jika admin, batasi hanya company miliknya
        if ($authUser->dashboard_type === 'admin') {
            $query->where('company_id', $authUser->company_id);
        }

        // Filter company (hanya berlaku untuk superadmin)
        if ($request->company_id && $authUser->dashboard_type === 'superadmin') {
            $query->where('company_id', $request->company_id);
        }

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                ->orWhere('username', 'like', "%$search%");
            });
        }

        $users = $query->paginate(10);

        // 🔒 Company dropdown hanya untuk superadmin
        $companies = $authUser->dashboard_type === 'superadmin'
            ? Company::all()
            : collect(); 

        if ($request->ajax()) {
            return view('pegawai.partials.table', compact('users'))->render();
        }

        return view('pegawai.index', compact('users', 'companies'));
    }

    public function create()
    {
        $authUser = auth()->user();

        if ($authUser->dashboard_type === 'superadmin') {
            $companies = Company::orderBy('nama')->get();
        } else {
            $companies = Company::where('id', $authUser->company_id)->get();
        }

        return view('pegawai.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $authUser = auth()->user();

        $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'telepon' => 'nullable|max:20',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'dashboard_type' => 'required|in:superadmin,admin,pegawai',
            'divisi_id' => 'required|exists:divisis,id',
            'alamat' => 'nullable'
        ]);

        $companyId = $authUser->dashboard_type === 'superadmin'
            ? $request->company_id
            : $authUser->company_id;

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'gender' => $request->gender,
            'dashboard_type' => $request->dashboard_type,
            'company_id' => $companyId,
            'divisi_id' => $request->divisi_id,
            'alamat' => $request->alamat,
            'password' => Hash::make('123456')
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Pegawai berhasil dihapus');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $companies = Company::orderBy('nama')->get();
        $divisis = Divisi::where('company_id', $user->company_id)->get(); // ambil divisi sesuai company

        return view('pegawai.edit', compact('user', 'companies', 'divisis'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|unique:users,username,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'telepon' => 'nullable|max:20',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'dashboard_type' => 'required|in:superadmin,admin,pegawai',
            'company_id' => 'required|exists:companies,id',
            'divisi_id' => 'required|exists:divisis,id',
            'alamat' => 'nullable'
        ]);

        $user->update($request->all());

        return response()->json([
            'success' => true
        ]);
    }
}