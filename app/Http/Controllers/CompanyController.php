<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Support\Facades\Storage;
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
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $logo = null;

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->store('company_logo', 'public');
        }

        $company = Company::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'website' => $request->website,
            'logo' => $logo
        ]);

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
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'nama',
            'alamat',
            'telepon',
            'email',
            'website'
        ]);

        // cek jika upload logo baru
        if ($request->hasFile('logo')) {

            // hapus logo lama
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            // simpan logo baru
            $data['logo'] = $request->file('logo')->store('company_logo', 'public');
        }

        $company->update($data);

        return redirect()->route('companies.index')
            ->with('success', 'Company berhasil diupdate');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company berhasil dihapus');
    }

    public function profile()
    {
        $user = auth()->user();

        $company = Company::where('id', $user->company_id)->firstOrFail();

        return view('companies.profile', compact('company'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $company = Company::findOrFail($user->company_id);

        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:companies,email,' . $company->id,
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'nama',
            'alamat',
            'telepon',
            'email',
            'website'
        ]);

        if ($request->hasFile('logo')) {

            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $data['logo'] = $request->file('logo')->store('company_logo','public');
        }

        $company->update($data);

        return redirect()->route('company.profile')
            ->with('success','Company profile berhasil diupdate');
    }
}