<?php 

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        $companies = Company::orderBy('nama')->get();

        return view('auth.register', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'telepon' => 'required|string|max:20',
            'company_id' => 'required|exists:companies,id',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'company_id' => $request->company_id,
            'password' => Hash::make($request->password),
            'dashboard_type' => 'pegawai'
        ]);

        // HAPUS Auth::login($user);

        return redirect()->route('login')
            ->with('success', 'Register berhasil! Silakan login.');
    }
}