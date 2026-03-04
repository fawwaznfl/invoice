<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th width="80">No</th>
                <th>Nama Divisi</th>
                <th>Perusahaan</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($divisis as $index => $divisi)
                <tr>
                    <td>{{ $divisis->firstItem() + $index }}</td>
                    <td>{{ $divisi->nama }}</td>
                    <td>{{ $divisi->company->nama ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-2">

                            <a href="{{ route('divisi.edit', $divisi->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('divisi.destroy', $divisi->id) }}"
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
                    <td colspan="4" class="text-center text-muted">
                        Tidak ada data divisi
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>