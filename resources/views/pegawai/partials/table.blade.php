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
        <tbody>
            @forelse($users as $index => $user)
            <tr>
                <td>{{ $users->firstItem() + $index }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->company->nama ?? '-' }}</td>
                <td>{{ $user->divisi->nama ?? '-' }}</td>
                <td>
                    <span class="badge {{ $user->dashboard_type == 'pegawai' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($user->dashboard_type) }}
                    </span>
                </td>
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

<div class="mt-3 text-center">
    {{ $users->withQueryString()->links() }}
</div>