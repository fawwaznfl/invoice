<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Company;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function index(Request $request)
    {
        $authUser = auth()->user();
        $search = $request->search;
        $company = $request->company;

        $divisis = Divisi::with('company')

            ->when($authUser->dashboard_type !== 'superadmin', function ($query) use ($authUser) {
                $query->where('company_id', $authUser->company_id);
            })

            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });
            })

            ->when($company && $authUser->dashboard_type === 'superadmin', function ($query) use ($company) {
                $query->where('company_id', $company);
            })

            ->latest()
            ->paginate(10);

        if ($request->ajax()) {
            return view('divisi.partials.table', compact('divisis'))->render();
        }

        $companies = $authUser->dashboard_type === 'superadmin'
            ? Company::orderBy('nama')->get()
            : collect();

        return view('divisi.index', compact('divisis', 'companies'));
    }

    public function create()
    {
        $authUser = auth()->user();

        if ($authUser->dashboard_type === 'superadmin') {
            $companies = Company::orderBy('nama')->get();
        } else {
            $companies = Company::where('id', $authUser->company_id)->get();
        }

        return view('divisi.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $authUser = auth()->user();

        $request->validate([
            'nama' => 'required'
        ]);

        $companyId = $authUser->dashboard_type === 'superadmin'
            ? $request->company_id
            : $authUser->company_id;

        Divisi::create([
            'company_id' => $companyId,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'create_by' => $authUser->id,
        ]);

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $divisi = \App\Models\Divisi::findOrFail($id);
        $companies = \App\Models\Company::orderBy('nama')->get();

        return view('divisi.edit', compact('divisi', 'companies'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id'
        ]);

        $divisi = \App\Models\Divisi::findOrFail($id);

        $divisi->update([
            'nama' => $request->nama,
            'company_id' => $request->company_id
        ]);

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil diperbarui');
    }

    public function destroy(Divisi $divisi)
    {
        $divisi->delete();

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil dihapus');
    }
}