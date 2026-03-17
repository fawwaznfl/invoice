@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-6">
                <h2 class="fw-bold mb-0">Track Record Order</h2>
            </div>
        </div>
    </div>

    <div class="row flex-nowrap overflow-auto">

        @foreach($statuses as $status)
        @php
            $items = $orders[$status] ?? collect();
        @endphp

        <div class="col-md-3">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-dark text-white fw-bold">
                    {{ $status }} ({{ $items->count() }})
                </div>

                <div class="card-body" style="min-height:400px">

                    @foreach($items as $order)
                    <div class="card mb-3 shadow-sm border-0">
                        <div class="card-body">

                            <div class="fw-bold">
                                {{ $order->no_pesanan }}
                            </div>

                            <small class="text-muted">
                                {{ $order->nama_pembeli }}
                            </small>

                            <div class="mt-2 text-success fw-semibold">
                                Rp {{ number_format($order->sub_total,0,',','.') }}
                            </div>

                            {{-- LINK TRACKING --}}
                            <div class="mt-3">
                                <div class="input-group">

                                    <div class="form-control bg-light cursor-pointer"
                                        style="cursor:pointer;"
                                        onclick="copyTracking('{{ route('orders.public', $order->no_pesanan) }}')">
                                        Link Tracking
                                    </div>

                                    <button class="btn btn-outline-primary"
                                            type="button"
                                            onclick="copyTracking('{{ route('orders.public', $order->no_pesanan) }}')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>

                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-2">
                                <a href="{{ route('orders.show', $order->id) }}"
                                class="btn btn-sm btn-outline-primary w-100">
                                    Detail
                                </a>

                                <form action="{{ route('orders.destroy', $order->id) }}"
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

                            @php
                                $isLastColumn = $loop->parent->last;
                            @endphp

                            @if(!$isLastColumn)
                                <button 
                                    class="btn btn-sm btn-success w-100 mt-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmModal{{ $order->id }}">
                                    Konfirmasi →
                                </button>
                            @else
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-primary w-100" disabled>
                                        ✓ Selesai
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="confirmModal{{ $order->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content rounded-4">
                                <form action="{{ route('orders.nextStatus', $order->id) }}" method="POST">
                                    @csrf

                                    <div class="modal-header">
                                        <h5 class="modal-title">Lanjutkan Progres?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <p>Apakah ingin melanjutkan ke progres berikutnya?</p>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Pilih Divisi Tujuan</label>
                                            {{ $order->company_id }}
                                            <select name="divisi_id" class="form-select" required>
                                                <option value="">-- Pilih Divisi --</option>
                                                @php
                                                    $divisis = \App\Models\Divisi::where('company_id', $order->company_id)->get();
                                                @endphp
                                                {{ $divisis->count() }}
                                                @foreach($divisis as $divisi)
                                                    <option value="{{ $divisi->id }}">
                                                        {{ $divisi->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" 
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <button type="submit" 
                                            class="btn btn-success">
                                            Lanjut →
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
        @endforeach

    </div>

</div>
@endsection