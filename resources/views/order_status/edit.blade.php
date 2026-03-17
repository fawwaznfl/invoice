@extends('layouts.app')

@section('content')

    <div class="container-fluid p-0">
            <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="fw-bold mb-0">Edit Order Status</h4>
                    <a href="{{ route('order-status.index') }}"
                        class="btn btn-secondary btn-sm px-3 py-2 rounded-pill">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form method="POST"
                    action="{{ route('order-status.update',$order_status->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Perusahaan</label>
                        <select name="company_id" class="form-select" required>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ $company->id == $order_status->company_id ? 'selected':'' }}>
                                    {{ $company->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div id="progress-container">
                        @foreach($steps as $step)
                            <div class="mb-3 d-flex gap-2">
                                <input type="text"
                                name="progress[]"
                                value="{{ $step->nama_progres }}"
                                class="form-control"
                                required>
                                
                                <button type="button"
                                    class="btn btn-danger removeProgress">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mb-4">
                        <button type="button"
                            id="addProgress"
                            class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Progres
                        </button>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit"
                            class="btn btn-primary px-4">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>

        document.getElementById('addProgress').addEventListener('click', function(){
            const container = document.getElementById('progress-container');
            const div = document.createElement('div');
            div.classList.add('mb-3','d-flex','gap-2');
            div.innerHTML = `
            <input type="text" name="progress[]" class="form-control" required>
            <button type="button" class="btn btn-danger removeProgress">
                <i class="bi bi-x"></i>
            </button>`;
            
            container.appendChild(div);

        });


        document.addEventListener('click', function(e){
            if(e.target.closest('.removeProgress')){
                e.target.closest('.mb-3').remove();
            }
        });

    </script>
@endsection