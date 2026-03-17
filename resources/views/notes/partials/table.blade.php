<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th width="80">No</th>
                <th>Category</th>
                <th>Catatan</th>
                <th>Perusahaan</th>
                <th width="120">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($notes as $index => $note)
                <tr>

                    {{-- NOMOR --}}
                    <td>{{ $notes->firstItem() + $index }}</td>

                    {{-- CATEGORY --}}
                    <td>
                        <span class="badge bg-primary">
                            {{ $note->category_note }}
                        </span>
                    </td>

                    {{-- CATATAN --}}
                    <td>
                        {{ \Illuminate\Support\Str::limit($note->catatan, 80) }}
                    </td>

                    {{-- COMPANY --}}
                    <td>
                        {{ $note->company->nama ?? '-' }}
                    </td>

                    {{-- ACTION --}}
                    <td>
                        <div class="d-flex gap-2">

                            <a href="{{ route('notes.edit', $note->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('notes.destroy', $note->id) }}"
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
                    <td colspan="5" class="text-center text-muted">
                        Tidak ada data notes
                    </td>
                </tr>

            @endforelse
        </tbody>

    </table>
</div>