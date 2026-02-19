<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="{{ asset('adminlte3/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">E-Gudang</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a wire:navigate href="#"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Super Admin -->
                <li class="nav-header">Super Admin</li>

                <li class="nav-item">
                    <a wire:navigate href="{{ route('superadmin.user.index') }}"
                        class="nav-link {{ request()->routeIs('superadmin.user.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i>
                        <p>User</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a wire:navigate href="{{ route('superadmin.kategori.index') }}"
                        class="nav-link {{ request()->routeIs('superadmin.kategori.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-list"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a wire:navigate href="{{ route('superadmin.barang.index') }}"
                        class="nav-link {{ request()->routeIs('superadmin.barang.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-warehouse"></i>
                        <p>Barang</p>
                    </a>
                </li>

                <!-- Admin -->
                <li class="nav-header">Admin</li>

                <li class="nav-item">
                    <a wire:navigate href="#" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Barang</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
    <!-- /.sidebar -->
</aside>
