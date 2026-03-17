@if($orders->count() == 0)
    <div class="text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted"></i>
        <p class="mt-3 text-muted">Tidak ada hasil</p>
    </div>
    
    @else
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>No Pesanan</th>
                    <th>Perusahaan</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th width="8%">Action</th>
                </tr>
            </thead>
            
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">
                            {{ $order->no_pesanan }}
                        </td>
                        <td>{{ $order->company->nama ?? '-' }}</td>
                        <td>{{ $order->nama_pembeli }}</td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($order->sub_total,0,',','.') }}
                        </td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $order->nama_status }}
                            </span>
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('d M Y') }}
                        </td>
                        <td>
                            <div class="d-flex flex-column flex-md-row gap-2">
                                <a href="{{ route('orders.show',$order->id) }}"
                                    class="btn btn-sm btn-outline-dark">
                                    Detail
                                </a>
                                
                                <a href="{{ route('orders.invoice',$order->id) }}"
                                    class="btn btn-sm btn-success">
                                    Invoice
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{ $orders->links() }}
@endif