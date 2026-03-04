@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Page Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Tambah Divisi</h4>

            <a href="{{ route('divisi.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h6 class="fw-semibold mb-4">Form Tambah Divisi</h6>

            <form method="POST" action="{{ route('divisi.store') }}">
              @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Perusahaan</label>
                    <select name="company_id" class="form-select">
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}">
                                {{ $company->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Divisi</label>
                    <input type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama divisi">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi"
                            class="form-control"
                            rows="3"></textarea>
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