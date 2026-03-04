<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Website</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($companies as $index => $company)
            <tr>
                <td>{{ $companies->firstItem() + $index }}</td>
                <td>{{ $company->nama }}</td>
                <td style="max-width:200px;">
                    <span class="text-truncate d-inline-block w-100"
                          title="{{ $company->alamat }}">
                        {{ $company->alamat }}
                    </span>
                </td>
                <td>{{ $company->telepon ?? '-' }}</td>
                <td>{{ $company->email }}</td>
                <td>{{ $company->website ?? '-' }}</td>
                <td class="text-nowrap">
                    <div class="d-flex gap-2">

                        {{-- EDIT --}}
                        <a href="{{ route('companies.edit', $company->id) }}"
                        class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('companies.destroy', $company->id) }}"
                            method="POST"
                            class="form-delete">
                            @csrf
                            @method('DELETE')

                            <button type="button"
                                    class="btn btn-sm btn-danger btn-delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">
                    Tidak ada data ditemukan
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>