@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-6">
                <h2 class="fw-bold mb-0">Pegawai</h2>
            </div>

            <div class="col-12 col-md-6 text-md-end">
                <div class="d-grid d-md-inline-flex gap-2">
                    <a href="{{ route('pegawai.create') }}" 
                       class="btn btn-primary px-3 py-2">+ Tambah Pegawai</a>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <h6 class="fw-semibold mb-3">Daftar Pegawai</h6>

            {{-- FILTER & SEARCH --}}
            <form method="GET" class="row mb-4">
                <div class="col-md-4 mb-2 mb-md-0">
                    <input type="text" name="search" id="searchInput" 
                        value="{{ request('search') }}" 
                        class="form-control live-search" data-url="{{ route('pegawai.index') }}"
                        placeholder="Cari pegawai...">
                </div>

                @auth
                    @if(auth()->user()->dashboard_type === 'superadmin')
                        <div class="col-md-4">
                            <select name="company_id" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                @endauth
            </form>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Perusahaan</th>
                            <th>Divisi</th>
                            <th>Dashboard</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="table-data">
                        @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->company->nama ?? '-' }}</td>
                            <td>{{ $user->divisi->nama ?? '-' }}</td>
                            <td>{{ ucfirst($user->dashboard_type) }}</td>
                            <td>
                                <a href="{{ route('pegawai.edit', $user->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('pegawai.destroy', $user->id) }}" 
                                    method="POST" 
                                    class="d-inline-block delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data pegawai</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="col-12 col-md-6 text-md-end">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('delete-form')) {
            e.preventDefault();

            let form = e.target;

            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    });

});
</script>
@endsection