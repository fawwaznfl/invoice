@extends('layouts.app')

@section('content')

<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <h2 class="fw-bold mb-0">Edit Divisi</h2>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <form action="{{ route('divisi.update', $divisi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Divisi</label>
                    <input type="text"
                           name="nama"
                           value="{{ old('nama', $divisi->nama) }}"
                           class="form-control @error('nama') is-invalid @enderror">

                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Perusahaan</label>
                    <select name="company_id"
                            class="form-select @error('company_id') is-invalid @enderror">
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ old('company_id', $divisi->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('company_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('divisi.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection