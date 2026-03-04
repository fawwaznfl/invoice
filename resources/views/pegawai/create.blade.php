@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    <!-- Page Header -->
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Tambah Pegawai</h4>
            <a href="{{ route('pegawai.index') }}" 
               class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h6 class="fw-semibold mb-4">Form Tambah Pegawai</h6>

            <form method="POST" action="{{ route('pegawai.store') }}" id="pegawaiForm">
                @csrf

                <div class="row">
                    <!-- Nama -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Pegawai</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama pegawai">
                    </div>

                    <!-- Username -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email">
                    </div>

                    <!-- Telepon -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="telepon" class="form-control" placeholder="Masukkan nomor telepon">
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Pilih Gender</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <!-- Dashboard Type -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Dashboard Type</label>
                        <select name="dashboard_type" class="form-select">
                            <option value="">Pilih Dashboard</option>
                            <option value="superadmin">Superadmin</option>
                            <option value="admin">Admin</option>
                            <option value="pegawai">Pegawai</option>
                        </select>
                    </div>

                    <!-- Company -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Perusahaan</label>
                        <select name="company_id" id="companySelect" class="form-select">
                            <option value="">Pilih Perusahaan</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}">
                                    {{ $company->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Divisi -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Divisi</label>
                        <select name="divisi_id" id="divisiSelect" class="form-select">
                            <option value="">Pilih Divisi</option>
                        </select>
                    </div>

                    <!-- Alamat -->
                    <div class="col-12 mb-4">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap"></textarea>
                    </div>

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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById("pegawaiForm").addEventListener("submit", function(e){
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    fetch(form.action, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
            "Accept": "application/json"
        },
        body: formData
    })
    .then(async response => {
        if (!response.ok) {
            let data = await response.json();
            let errors = Object.values(data.errors).flat().join("<br>");
            throw errors;
        }
        return response.json();
    })
    .then(data => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Pegawai berhasil ditambahkan',
            confirmButtonColor: '#696cff'
        }).then(() => {
            window.location.href = "{{ route('pegawai.index') }}";
        });
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: error,
            confirmButtonColor: '#696cff'
        });
    });
});
</script>

@endsection