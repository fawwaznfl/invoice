@extends('layouts.app') 

@section('content')
<div class="container-fluid p-0">

    <!-- Page Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Tambah Company</h4>

            <a href="{{ route('companies.index') }}" 
            class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h6 class="fw-semibold mb-4">Form Tambah Company</h6>
            <form method="POST" action="{{ route('companies.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Nama perusahaan">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text"
                        name="alamat"
                        class="form-control"
                        placeholder="Alamat perusahaan">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Telepon</label>
                    <input type="text"
                        name="telepon"
                        class="form-control"
                        placeholder="Nomor telepon">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Email perusahaan">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Website</label>
                    <input type="text"
                        name="website"
                        class="form-control"
                        placeholder="Website perusahaan">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Logo Perusahaan</label>

                    <input type="file"
                        name="logo"
                        class="form-control">

                    <small class="text-muted">
                        Format: jpg, png, jpeg
                    </small>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection