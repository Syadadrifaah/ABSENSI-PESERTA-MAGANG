<div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="#" class="logo">
              <img
                src="{{ asset('assets/img/kaiadmin/logo-bpom.png') }}"
                alt="navbar brand"
                class="navbar-brand"
                height="50"
                
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              @if (auth()->user()->hasRole('Admin'))
                        
              <li class="nav-item {{Request::is('dashboard') ? 'active' : ''}}">
                <a href="{{route('dashboard')}}">
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                  {{-- <span class="badge badge-secondary">1</span> --}}
                </a>
              </li>
              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Master Data</h4>
              </li>
              <li class="nav-item {{Request::is('employees') ? 'active' : ''}}">
                <a href="{{route('employees.index')}}">
                  <i class="fas fa-users"></i>
                  <p>Data Pegawai</p>
                  {{-- <span class="badge badge-secondary">1</span> --}}
                </a>
              </li>
              <li class="nav-item {{Request::is('positions') ? 'active' : ''}}">
                <a href="{{ route('positions.index') }}">
                  <i class="fas fa-briefcase"></i>
                  <p>Jabatan</p>
                </a>
              </li>
              @endif

              @if(auth()->user()->hasRole(['Kepala Balai','Admin']))
                @if (auth()->user()->hasRole('Kepala Balai'))
                  <li class="nav-section">
                    <span class="sidebar-mini-icon">
                      <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Data Absensi</h4>
                  </li>
                @endif
                <li class="nav-item {{ request()->routeIs('absensi.dataabsensi') ? 'active' : '' }}">
                  <a href="{{ route('absensi.dataabsensi') }}">
                    <i class="fas fa-calendar-check"></i>
                    <p>Data Absensi</p>
                    {{-- <span class="badge badge-secondary">1</span> --}}
                  </a>
                </li>
                <li class="nav-item {{ request()->routeIs('data-logbook.index') ? 'active' : '' }}">
                  <a href="{{ route('data-logbook.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    <p>Data Loogbok</p>
                    {{-- <span class="badge badge-secondary">1</span> --}}
                  </a>
                </li>
              @endif

              @if(auth()->user()->hasRole('Admin'))
                <li class="nav-item {{ request()->routeIs('izin.index') ? 'active' : '' }}">
                  <a href="{{ route('izin.index') }}">
                    <i class="fas fa-envelope"></i>
                    <p>Data Izin</p>
                    {{-- <span class="badge badge-secondary">1</span> --}}
                  </a>
                </li>
                <li class="nav-item {{Request::is('datalokasi') ? 'active' : ''}}">
                  <a href="{{route('datalokasi')}}">
                    <i class="fas fa-map"></i>
                    <p>Data Lokasi</p>
                    {{-- <span class="badge badge-secondary">1</span> --}}
                  </a>
                </li>
                <li class="nav-item {{Request::is('pengaturan-absensi') ? 'active' : ''}}">
                  <a href="{{route('pengaturan.absensi.index')}}">
                    <i class="fas fa-cog"></i>
                    <p>Pengaturan Absensi</p>
                    {{-- <span class="badge badge-secondary">1</span> --}}
                  </a>
                </li>
              @endif

              @if(auth()->user()->hasRole(['Kepala Balai','pegawai']))
                
              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Absensi</h4>
              </li>
                <li class="nav-item {{Request::is('absensi') ? 'active' : ''}}">
                    <a href="{{route('absensi.index')}}">
                    <i class="fas fa-user"></i>
                    <p>Absensi</p>
                    </a>
                  </li>
                @endif
                
            @if(auth()->user()->hasRole('Admin'))
                  <li class="nav-section ">
                  <span class="sidebar-mini-icon">
                    <i class="fa fa-ellipsis-h"></i>
                  </span>
                  <h4 class="text-section">Laporan</h4>
              </li>
              <li class="nav-item {{ Request::is('laporan') ? 'active' : '' }}">
                    <a href="{{ route('laporan.index') }}">
                    <i class="fas fa-file-alt"></i>
                    <p>Laporan</p>
                    </a>
                </li>

                  @php
                      $userMenuActive = Request::routeIs([
                          'users.*',
                          'roles.*',
                          'kategori.employee.*'
                      ]);
                  @endphp

            <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Manajemen User</h4>
            </li>
             <li class="nav-item {{ $userMenuActive ? 'active' : '' }}">
                <a data-bs-toggle="collapse" href="#base" aria-expanded="{{ $userMenuActive ? 'true' : 'false' }}">
                  <i class="fas fa-bars"></i>
                  <p>Manajemen User</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse {{ $userMenuActive ? 'show' : '' }}" id="base">
                  <ul class="nav nav-collapse">
                    <li class="{{ Request::routeIs('users.*') ? 'active' : '' }}">
                      <a href="{{ route('users.index') }}">
                        <span class="sub-item">User</span>
                      </a>
                    </li>
                    <li class="{{ Request::routeIs('roles.*') ? 'active' : '' }}">
                      <a href="{{ route('roles.index') }}">
                        <span class="sub-item">Role</span>
                      </a>
                    </li>
                    <li class="{{ Request::routeIs('kategori.employee.*') ? 'active' : '' }}">
                      <a href="{{ route('kategori.employee.index') }}">
                        <span class="sub-item">Kategori</span>
                      </a>
                    </li>
                   
                  </ul>
                </div>
              </li>
              <li class="nav-item {{Request::is('activity-logs') ? 'active' : ''}}">
                    <a href="{{ route('activity-logs.index') }}">
                    <i class="fas fa-history"></i>
                    <p>Log Aktifitas</p>
                    {{-- <span class="badge badge-secondary">1</span> --}}
                    </a>
                </li>
              @endif
            </ul>
          </div>
        </div>
      </div>