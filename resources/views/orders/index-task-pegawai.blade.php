@extends('layouts.app')
@section('content')
    <div class="container-fluid p-0">
        <div class="bg-white rounded-4 shadow-sm p-3 p-md-4 mb-4">
            <h4 class="fw-bold mb-1">Task Order Saya</h4>
            <p class="text-muted mb-0">
                Order yang harus diproses oleh divisi Anda
            </p>
        </div>
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Pesanan</th>
                                <th>Pembeli</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th width="12%">Action</th>
                            </tr>
                        </thead>
                        
                        @php
                            $lastIndex = count($statuses) - 1;
                            $beforeLastStatus = $statuses[$lastIndex - 1] ?? null;
                        @endphp
                        
                        <tbody>
                            @forelse($orders as $order)
                            
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">
                                    {{ $order->no_pesanan }}
                                </td>
                                <td>{{ $order->nama_pembeli }}</td>
                                <td class="text-success fw-semibold">
                                    Rp {{ number_format($order->sub_total) }}
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $order->nama_status }}
                                    </span>
                                </td>
                                <td>
                                    {{ $order->created_at->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="d-flex flex-column flex-md-row gap-2">
                                        <a href="{{ route('orders.show',$order->id) }}"
                                            class="btn btn-sm btn-outline-dark">
                                            Detail
                                        </a>
                                        
                                        @if(!$order->foto_pengiriman)
                                            <a href="{{ route('orders.kirim',$order->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-truck"></i>
                                                Kirim Pesanan
                                            </a>
                                            
                                            @elseif(!$order->foto_penerimaan)
                                            <a href="{{ route('orders.selesaikan',$order->id) }}"
                                                class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle"></i>
                                                Selesaikan Pemesanan
                                            </a>
                                            
                                            @else
                                            
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i>
                                                Selesai
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                <!-- MODAL -->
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
                                    <p>Apakah ingin melanjutkan ke divisi berikutnya?</p>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Pilih Divisi Tujuan
                                        </label>
                                        
                                        <select name="divisi_id" class="form-select" required>
                                            <option value="">-- Pilih Divisi --</option>
                                            
                                            @php
                                            $divisis = \App\Models\Divisi::where('company_id',$order->company_id)->get();
                                            @endphp
                                            @foreach($divisis as $divisi)
                                            <option value="{{ $divisi->id }}">
                                                {{ $divisi->nama }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="modal-footer">
                                    <button 
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Batal 
                                    </button>
                                    
                                    <button 
                                        type="submit"
                                        class="btn btn-success">
                                        Konfirmasi → 
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada task untuk divisi Anda
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>

</div>

@endsection
