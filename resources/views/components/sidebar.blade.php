<div class="sidebar d-flex flex-column p-3">
    <h4 class="sidebar-brand px-3 mb-4 fw-bold d-flex align-items-center">
        <i class="bi bi-clipboard-data-fill text-primary fs-4"></i>
        <span class="text-primary ms-2 mt-1">TrackOrder</span>
    </h4>
    
    @php
        $user = auth()->user();
    @endphp
    
    <ul class="nav nav-pills flex-column mb-auto">
        
        {{-- DASHBOARD --}}
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        {{-- PEGAWAI MENU --}}
        @if($user->dashboard_type === 'pegawai')
            <li>
                <a href="{{ route('orders.index') }}"
                    class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                    <i class="bi bi-list-check me-2"></i>
                    Task Saya
                </a>
            </li>
        @endif
        
        {{-- ADMIN & SUPERADMIN MENU --}}
        @if($user->dashboard_type !== 'pegawai')
            
            {{-- COMPANY --}}
            @if($user->dashboard_type === 'superadmin')
                <li>
                    <a href="{{ route('companies.index') }}"
                        class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                        <i class="bi bi-building me-2"></i>
                        Companies
                    </a>
                </li>
            @endif

            {{-- COMPANY PROFILE (ADMIN) --}}
            @if($user->dashboard_type === 'admin')
                <li>
                    <a href="{{ route('company.profile') }}"
                        class="nav-link {{ request()->routeIs('company.profile') ? 'active' : '' }}">
                        <i class="bi bi-building-check me-2"></i>
                        Company Profile
                    </a>
                </li>
            @endif

            {{-- PEGAWAI --}}
            <li>
                <a href="{{ route('pegawai.index') }}"
                    class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i>
                    Pegawai
                </a>
            </li>

            {{-- DIVISI --}}
            <li>
                <a href="{{ route('divisi.index') }}"
                    class="nav-link {{ request()->routeIs('divisi.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3 me-2"></i>
                    Divisi
                </a>
            </li>

            {{-- STATUS --}}
            <li>
                <a href="{{ route('order-status.index') }}"
                    class="nav-link {{ request()->routeIs('order-status.*') ? 'active' : '' }}">
                    <i class="bi bi-list-check me-2"></i>
                    Status Record
                </a>
            </li>

            {{-- JASA KIRIM --}}
            @if($user->dashboard_type === 'admin' || $user->dashboard_type === 'superadmin')
                <li>
                    <a href="{{ route('jasa-kirim.index') }}"
                        class="nav-link {{ request()->routeIs('jasa-kirim.*') ? 'active' : '' }}">
                        <i class="bi bi-truck me-2"></i>
                        Jasa Kirim
                    </a>
                </li>
            @endif

            {{-- ORDER --}}
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center
                    {{ request()->routeIs('orders.*') ? 'active' : '' }}"
                    data-bs-toggle="collapse"
                    href="#orderMenu">
                    
                    <span>
                        <i class="bi bi-box-seam me-2"></i>
                        Order
                    </span>
                    
                    <i class="bi bi-chevron-down small"></i>
                </a>
                
                {{-- TAMBAH ORDER --}}
                <div class="collapse {{ request()->routeIs('orders.*') ? 'show' : '' }}" id="orderMenu">
                    <ul class="nav flex-column ms-3 mt-2">
                        <li class="nav-item">
                            <a href="{{ route('orders.create') }}"
                                class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}">
                                <i class="bi bi-cart-plus me-2"></i>
                                Tambah Order
                            </a>
                        </li>
                        
                        {{-- TRACK RECORD --}}
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}"
                                class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                                <i class="bi bi-clock-history me-2"></i>
                                Track Record
                            </a>
                        </li>
                        

                        {{-- INVOICE --}}
                        @if($user->dashboard_type === 'admin')
                        <li class="nav-item">

                            <a class="nav-link d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse"
                            href="#invoiceMenu"
                            role="button"
                            aria-expanded="false">

                                <span>
                                    <i class="bi bi-receipt me-2"></i>
                                    Invoice
                                </span>

                                <i class="bi bi-chevron-down"></i>

                            </a>

                            <div class="collapse {{ request()->routeIs('orders.invoice.*') || request()->routeIs('notes.*') ? 'show' : '' }}" id="invoiceMenu">

                                <ul class="nav flex-column ms-4 mt-2">

                                    {{-- MENU INVOICE --}}
                                    <li class="nav-item">
                                        <a href="{{ route('orders.invoice.index') }}"
                                        class="nav-link {{ request()->routeIs('orders.invoice.*') ? 'active' : '' }}">
                                        Invoice
                                        </a>
                                    </li>

                                    {{-- MENU NOTES --}}
                                    <li class="nav-item">
                                        <a href="{{ route('notes.index') }}"
                                        class="nav-link {{ request()->routeIs('notes.*') ? 'active' : '' }}">
                                        Notes
                                        </a>
                                    </li>

                                </ul>

                            </div>

                        </li>
                        @endif
                    </ul>
                </div>
            </li>
        @endif
        
        {{-- PROFILE --}}
        <li class="mt-2">
            <a href="{{ route('profile.index') }}"
                class="nav-link d-flex align-items-center {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle me-2"></i>
                    <div>
                        <div>Profile</div>
                        <small class="text-muted">{{ $user->name }}</small>
                    </div>
            </a>
        </li>

    </ul>

        <div class="mt-auto px-3">
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <button type="button"
                    onclick="confirmLogout()"
                    class="btn btn-danger w-100 rounded-3 mb-3">
                    Logout
                </button>
            </form>
        </div>
</div>

<script>
function confirmLogout(){
    Swal.fire({
        title: 'Yakin ingin logout?',
        text: "Anda akan keluar dari sistem",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if(result.isConfirmed){
            document.getElementById('logoutForm').submit();
        }
    });
}
</script>