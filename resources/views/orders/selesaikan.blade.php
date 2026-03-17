@extends('layouts.app')
@section('content')
        <div class="container-fluid">
            <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                <h3 class="fw-bold">Selesaikan Pesanan</h3>
                <div class="text-muted">
                    No Pesanan :
                    <strong>{{ $order->no_pesanan }}</strong>
                </div>
            </div>
            
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        Upload Foto Penerimaan
                    </h5>
                    
                    <form method="POST"
                    action="{{ url('/orders/'.$order->id.'/selesaikan') }}"
                    enctype="multipart/form-data">
                    
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Foto Penerimaan
                        </label>
                        
                        <input 
                            type="file"
                            name="foto_penerimaan"
                            accept="image/*"
                            capture="environment"
                            id="foto_penerimaan"
                            class="d-none"
                            required>
                            
                        <button 
                            type="button"
                            class="btn btn-primary"
                            onclick="document.getElementById('foto_penerimaan').click()">
                            📷 Ambil Foto Penerimaan
                        </button>
                        
                        <div class="mt-3">
                            <img id="previewFoto" 
                            class="img-fluid rounded shadow-sm"
                            style="display:none; max-height:300px;">
                        </div>
                    </div>
                    
                    <button class="btn btn-success">
                        <i class="bi bi-check-circle"></i>
                        Selesaikan Pesanan
                    </button>
                    
                    <a href="{{ route('orders.index') }}"    
                        class="btn btn-secondary">
                        ← Kembali
                    </a>
                </form>
            </div>
        </div>
</div>

@endsection


<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto_penerimaan');
    const preview = document.getElementById('previewFoto');

    inputFoto.addEventListener('change', function(event){

        const file = event.target.files[0];

        if(file){

            const reader = new FileReader();

            reader.onload = function(e){
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);

        }

    });

});
</script>