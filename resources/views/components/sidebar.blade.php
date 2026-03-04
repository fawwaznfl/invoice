<div class="sidebar d-flex flex-column p-3">

    <h4 class="sidebar-brand px-3 mb-4 fw-bold d-flex align-items-center">
        <i class="bi bi-clipboard-data-fill text-primary fs-4"></i>
        
        <span class="text-primary ms-2 mt-1">
            TrackOrder
        </span>
    </h4>

    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        @auth
            @if(auth()->user()->isSuperAdmin())
                <li>
                    <a href="{{ route('companies.index') }}"
                    class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                        <i class="bi bi-building me-2"></i>
                        Companies
                    </a>
                </li>
            @endif
        @endauth

        <li>
            <a href="{{ route('pegawai.index') }}"
            class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i>
                Pegawai
            </a>
        </li>

        <li>
            <a href="{{ route('divisi.index') }}"
            class="nav-link {{ request()->routeIs('divisi.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3 me-2"></i>
                Divisi
            </a>
        </li>

        <li>
            <a href="{{ route('order-status.index') }}"
            class="nav-link {{ request()->routeIs('order-status.*') ? 'active' : '' }}">
                <i class="bi bi-list-check me-2"></i>
                Status Record
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center 
                {{ request()->routeIs('orders.*') ? 'active' : '' }}" 
                data-bs-toggle="collapse" 
                href="#orderMenu" 
                role="button" 
                aria-expanded="{{ request()->routeIs('orders.*') ? 'true' : 'false' }}"
            >
                <span>
                    <i class="bi bi-box-seam me-2"></i>
                    Order
                </span>
                <i class="bi bi-chevron-down small"></i>
            </a>

            <div class="collapse {{ request()->routeIs('orders.*') ? 'show' : '' }}" id="orderMenu">
                <ul class="nav flex-column ms-3 mt-2">

                    {{-- Tambah Order --}}
                    <li class="nav-item">
                        <a href="{{ route('orders.create') }}"
                        class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}">
                            <i class="bi bi-cart-plus me-2"></i>
                            Tambah Order
                        </a>
                    </li>

                    {{-- Track Record --}}
                    <li class="nav-item">
                        <a href="{{ route('orders.index') }}"
                        class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                            <i class="bi bi-clock-history me-2"></i>
                            Track Record
                        </a>
                    </li>

                    {{-- Invoice --}}
                    <li class="nav-item">
                        <a href="{{ route('orders.index') }}"
                        class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                            <i class="bi bi-credit-card me-2"></i>
                            Invoice
                        </a>
                    </li>

                    

                </ul>
            </div>
        </li>

        <li class="mt-2">
            <a href="{{ route('profile.index') }}"
            class="nav-link d-flex align-items-center {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle me-2"></i>
                <div>
                    <div>My Profile</div>
                    <small class="text-muted">{{ auth()->user()->name }}</small>
                </div>
            </a>
        </li>

    </ul>

    <div class="mt-auto px-3">
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
            @csrf
            <button type="button" onclick="confirmLogout()" 
                    class="btn btn-danger w-100 rounded-3 mb-3">
                Logout
            </button>
        </form>
    </div>

    <script>
    function confirmLogout(){
        Swal.fire({
            title: 'Yakin ingin logout?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout'
        }).then((result) => {
            if(result.isConfirmed){
                document.getElementById('logoutForm').submit();
            }
        });
    }
    </script>

</div>