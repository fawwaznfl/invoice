<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Perusahaan</th>
                <th>Daftar Progres</th>
                <th width="10%">Action</th>
            </tr>
        </thead>
        
        <tbody>
            @forelse($statuses as $status)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $status->company->nama ?? '-' }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($status->steps as $step)
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        {{ $step->urutan }}. {{ $step->nama_progres }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                    <td>
                        <a href="{{ route('order-status.edit',$status->id) }}"
                            class="btn btn-sm btn-warning rounded-pill px-2">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    </td>
                </tr>
                @empty
            
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Tidak ada data
                    </td>
                </tr>
            
            @endforelse
        </tbody>
    </table>
</div>

{{ $statuses->links() }}