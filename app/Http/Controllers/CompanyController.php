<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $companies = Company::when($search, function ($query) use ($search) {
            $query->where('nama', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('telepon', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10);

        if ($request->ajax()) {
            return view('companies.partials.table', compact('companies'))->render();
        }

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:companies,email',
        ]);

        Company::create($request->all());

        return redirect()->route('companies.index')
            ->with('success', 'Company berhasil ditambahkan');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:companies,email,' . $company->id,
        ]);

        $company->update($request->all());

        return redirect()->route('companies.index')
            ->with('success', 'Company berhasil diupdate');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company berhasil dihapus');
    }
}