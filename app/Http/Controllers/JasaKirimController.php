<?php

namespace App\Http\Controllers;

use App\Models\JasaKirim;
use App\Models\Company;
use Illuminate\Http\Request;

class JasaKirimController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $search = $request->search;
        $company = $request->company;

        $query = JasaKirim::with('company');

        // Jika bukan superadmin → batasi hanya company dia
        if ($user->dashboard_type !== 'superadmin') {
            $query->where('company_id', $user->company_id);
        }

        // search
        if ($search) {
            $query->where('nama_jasa_kirim', 'like', "%{$search}%");
        }

        // filter company (hanya untuk superadmin)
        if ($company && $user->dashboard_type === 'superadmin') {
            $query->where('company_id', $company);
        }

        $jasaKirims = $query->latest()->paginate(10);

        $companies = Company::all();

        if ($request->ajax()) {
            return view('jasa_kirim.partials.table', compact('jasaKirims'))->render();
        }

        return view('jasa_kirim.index', compact('jasaKirims','companies'));
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->dashboard_type === 'superadmin') {
            $companies = Company::all();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }

        return view('jasa_kirim.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'nama_jasa_kirim' => 'required'
        ]);

        JasaKirim::create($request->all());

        return redirect()->route('jasa-kirim.index')
            ->with('success', 'Jasa kirim berhasil ditambahkan');
    }

    public function edit(JasaKirim $jasaKirim)
    {
        $user = auth()->user();

        if ($user->dashboard_type === 'superadmin') {
            $companies = Company::all();
        } else {
            $companies = Company::where('id', $user->company_id)->get();
        }

        return view('jasa_kirim.edit', compact('jasaKirim','companies'));
    }

    public function update(Request $request, JasaKirim $jasaKirim)
    {
        $request->validate([
            'company_id' => 'required',
            'nama_jasa_kirim' => 'required'
        ]);

        $jasaKirim->update($request->all());

        return redirect()->route('jasa-kirim.index')
            ->with('success', 'Jasa kirim berhasil diupdate');
    }

    public function destroy(JasaKirim $jasaKirim)
    {
        $jasaKirim->delete();

        return redirect()->route('jasa-kirim.index')
            ->with('success', 'Jasa kirim berhasil dihapus');
    }
}