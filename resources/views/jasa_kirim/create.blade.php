@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Page Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Tambah Jasa Kirim</h4>

            <a href="{{ route('jasa-kirim.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h6 class="fw-semibold mb-4">Form Tambah Jasa Kirim</h6>

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('jasa-kirim.store') }}">
                @csrf

                {{-- COMPANY --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Perusahaan</label>
                    <select name="company_id" class="form-select" required>
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}">
                                {{ $company->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- NAMA JASA KIRIM --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Nama Jasa Kirim</label>
                    <input type="text"
                        name="nama_jasa_kirim"
                        class="form-control"
                        placeholder="Contoh: JNE / SiCepat / J&T"
                        required>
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