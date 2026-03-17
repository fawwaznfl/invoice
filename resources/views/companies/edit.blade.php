@extends('layouts.app') 

@section('content')
<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Edit Company</h4>

            <a href="{{ route('companies.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    {{-- CARD --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h6 class="fw-semibold mb-4">Form Edit Company</h6>

            <form method="POST" 
                action="{{ route('companies.update', $company->id) }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text"
                           name="nama"
                           value="{{ old('nama', $company->nama) }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text"
                           name="alamat"
                           value="{{ old('alamat', $company->alamat) }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Telepon</label>
                    <input type="text"
                           name="telepon"
                           value="{{ old('telepon', $company->telepon) }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $company->email) }}"
                           class="form-control">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Website</label>
                    <input type="text"
                           name="website"
                           value="{{ old('website', $company->website) }}"
                           class="form-control">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Logo Perusahaan</label>

                    {{-- LOGO LAMA --}}
                    @if($company->logo)
                        <div class="mb-3">
                            <img src="{{ asset('storage/'.$company->logo) }}"
                                width="80"
                                class="rounded shadow-sm"
                                style="object-fit:cover;">
                        </div>
                    @endif

                    {{-- INPUT LOGO BARU --}}
                    <input type="file"
                        name="logo"
                        class="form-control">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti logo
                    </small>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection