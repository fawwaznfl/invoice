<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th width="80">No</th>
                <th>Company</th>
                <th>Nama Jasa Kirim</th>
                <th width="120">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($jasaKirims as $index => $jasa)

                <tr>

                    <td>
                        {{ $jasaKirims->firstItem() + $index }}
                    </td>

                    <td>
                        {{ $jasa->company->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $jasa->nama_jasa_kirim }}
                    </td>

                    <td>
                        <div class="d-flex gap-2">

                            <a href="{{ route('jasa-kirim.edit', $jasa->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('jasa-kirim.destroy', $jasa->id) }}"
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
                        Tidak ada data jasa kirim
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>
</div>