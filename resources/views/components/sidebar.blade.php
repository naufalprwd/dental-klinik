<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <img src="{{ asset('img/logo-dental2.jpeg') }}" alt="Dental Clinic Logo" style="height: 100px; margin-right: 10px;">
        </div>
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}">Dental Clinic Cynthia</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <img src="{{ asset('img/logo-dental2.jpeg') }}" alt="DCC" style="height: 60px;">
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="fas fa-fire"></i><span>Dashboard</span>
                </a>
            </li>

            {{-- Menu Data Pasien - All Roles --}}
            @if(in_array(auth()->user()->role, ['admin', 'doctor', 'resepsionis']))
            <li class="menu-header">Data Pasien</li>
            <li class="nav-item {{ Request::is('patients*') ? 'active' : '' }}">
                <a href="{{ route('patients.index') }}" class="nav-link">
                    <i class="fas fa-user-injured"></i><span>Data Pasien</span>
                </a>
            </li>
            @endif

            {{-- Menu Klinik --}}
            @if(in_array(auth()->user()->role, ['admin', 'doctor', 'resepsionis']))
            <li class="menu-header">Klinik</li>
            <li class="dropdown {{ Request::is('clinic/*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-tooth"></i> <span>Manajemen Klinik</span></a>
                <ul class="dropdown-menu">
                    {{-- Odontogram - Admin & Doctor --}}
                    @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                    <li class="{{ Request::is('clinic/odontograms*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('odontograms.index') }}">Odontogram</a>
                    </li>
                    @endif

                    {{-- Data Tindakan - Admin & Doctor --}}
                    @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                    <li class="{{ Request::is('clinic/treatments*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('treatments.index') }}">Data Tindakan</a>
                    </li>
                    @endif

                    {{-- Biaya Pengeluaran - Admin Only --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="{{ Request::is('clinic/expenses*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('expenses.index') }}">Biaya Pengeluaran</a>
                    </li>
                    @endif

                    {{-- Data Piutang - Admin & Resepsionis --}}
                    @if(in_array(auth()->user()->role, ['admin', 'resepsionis']))
                    <li class="{{ Request::is('clinic/receivables*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('receivables.index') }}">Data Piutang</a>
                    </li>
                    @endif

                    {{-- Informed Consent - Admin, Doctor, Resepsionis --}}
                    <li class="{{ Request::is('clinic/consents*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('consents.index') }}">Informed Consent</a>
                    </li>

                    {{-- Financial Consent - Admin, Doctor, Resepsionis --}}
                    <li class="{{ Request::is('clinic/financial-consents*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('financial-consents.index') }}">Financial Consent</a>
                    </li>

                    {{-- Combined Consent - Admin Only --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="{{ Request::is('clinic/combined-consents*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('combined-consents.index') }}">Combined Consent</a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            {{-- Menu Layanan --}}
            @if(in_array(auth()->user()->role, ['admin', 'doctor', 'resepsionis']))
            <li class="menu-header">Layanan</li>
            
            {{-- Antrian & Janji Temu --}}
            <li class="nav-item {{ Request::is('appointments*') ? 'active' : '' }}">
                <a href="{{ route('appointments.index') }}" class="nav-link">
                    <i class="fas fa-calendar-check"></i><span>Antrian & Janji Temu</span>
                </a>
            </li>

            {{-- Rekam Medis --}}
            <li class="nav-item {{ Request::is('medical-records*') ? 'active' : '' }}">
                <a href="{{ route('medical-records.index') }}" class="nav-link">
                    <i class="fas fa-notes-medical"></i><span>Rekam Medis</span>
                </a>
            </li>
            @endif

            {{-- Menu Inventaris - Admin Only --}}
            @if(in_array(auth()->user()->role, ['admin','doctor']))
            <li class="menu-header">Inventaris</li>
            <li class="nav-item {{ Request::is('inventory*') ? 'active' : '' }}">
                <a href="{{ route('inventory.index') }}" class="nav-link">
                    <i class="fas fa-boxes"></i><span>Manajemen Inventaris</span>
                </a>
            </li>
            @endif

            {{-- Menu Laporan --}}
            @if(in_array(auth()->user()->role, ['admin', 'doctor', 'resepsionis']))
            <li class="menu-header">Laporan</li>
            <li class="dropdown {{ Request::is('reports/*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-file-alt"></i> <span>Laporan</span></a>
                <ul class="dropdown-menu">
                    {{-- Laporan Kunjungan - All Roles --}}
                    <li class="{{ Request::is('reports/appointments*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('reports.appointments') }}"> Laporan Kunjungan </a>
                    </li>

                    {{-- Laporan Tindakan - Admin & Doctor --}}
                    @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                    <li class="{{ Request::is('reports/treatments*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('reports.treatments') }}"> Laporan Tindakan </a>
                    </li>
                    @endif

                    {{-- Laporan Pengeluaran - Admin Only --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="{{ Request::is('reports/expenses*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('reports.expenses') }}"> Laporan Pengeluaran </a>
                    </li>
                    @endif

                    {{-- Laporan Piutang - Admin & Resepsionis --}}
                    @if(in_array(auth()->user()->role, ['admin', 'resepsionis']))
                    <li class="{{ Request::is('reports/receivables*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('reports.receivables') }}"> Laporan Piutang </a>
                    </li>
                    @endif

                    {{-- Laporan Inventaris - Admin Only --}}
                    @if(auth()->user()->role === 'admin')
                    <li class="{{ Request::is('reports/inventory*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('reports.inventory') }}"> Laporan Inventaris </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif

            {{-- Menu Admin - Admin Only --}}
            @if(auth()->user()->role === 'admin')
            <li class="menu-header">Admin</li>
            <li class="nav-item {{ Request::is('users*') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}" class="nav-link">
                    <i class="fas fa-users-cog"></i><span>Manajemen Pengguna</span>
                </a>
            </li>
            @endif
        </ul>
    </aside>
</div>
