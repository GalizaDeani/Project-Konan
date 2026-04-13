<aside class="sidebar" id="sidebar">
    <div class="brand">
        <i class="bi bi-pencil-square brand-icon"></i>
        <div class="brand-text">
            <span class="brand-title">KONAN</span>
            <small class="brand-subtitle">Kontrak dan Surat Pesanan</small>
        </div>
        <div class="mobile-only ms-auto">
            <i class="bi bi-x-lg close-sidebar-btn" onclick="toggleSidebar()"></i>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
            <div class="nav-left"><i class="bi bi-house-fill icon-main"></i> Dashboard</div>
        </a>
        
        {{-- MENU KHUSUS ADMIN --}}
        @if(Auth::check() && Auth::user()->role == 'admin')
            <a href="{{ route('kelola-pengguna.index') }}" class="nav-link {{ Request::routeIs('kelola-pengguna*') ? 'active' : '' }}">
                <div class="nav-left"><i class="bi bi-person-lines-fill icon-main"></i> Kelola Pengguna</div>
            </a>

            <a href="{{ route('penandatangan.index') }}" class="nav-link {{ Request::routeIs('penandatangan*') ? 'active' : '' }}">
                <div class="nav-left"><i class="bi bi-pen-fill icon-main"></i> Penandatangan</div>
            </a>

            <a href="{{ route('dipa.index') }}" class="nav-link {{ Request::routeIs('dipa*') ? 'active' : '' }}">
                <div class="nav-left"><i class="bi bi-envelope-fill icon-main"></i> DIPA</div>
            </a>

            @php
                $isTemplateActive = Request::is('templates-pesanan') || Request::is('templates-kontrak') || Request::is('templates*');
                $isAnggaranActive = Request::is('anggaran*'); // Sesuaikan prefix rute anggaran Anda nanti
                $isSatuanActive   = Request::is('satuan*');   // Sesuaikan prefix rute satuan Anda nanti
                
                $isMasterActive   = $isTemplateActive || $isAnggaranActive || $isSatuanActive; 
            @endphp

            <div>
                <button type="button" class="nav-link" onclick="toggleSubmenu('submenu-master', this)">
                    <div class="nav-left"><i class="bi bi-menu-button-wide-fill icon-main"></i> Kelola Master</div>
                    <i class="bi bi-chevron-down chevron-icon {{ $isMasterActive ? 'rotate-down' : '' }}"></i>
                </button>
                
                <div id="submenu-master" class="submenu {{ $isMasterActive ? 'open' : '' }}">
                    
                    <div>
                        <button type="button" class="submenu-link submenu-dropdown-btn" onclick="toggleSubmenu('submenu-anggaran', this)">
                            <div class="nav-left"><i class="bi bi-cash-coin submenu-icon"></i> Anggaran</div>
                            <i class="bi bi-chevron-down chevron-icon chevron-small {{ $isAnggaranActive ? 'rotate-down' : '' }}"></i>
                        </button>
                        
                        <div id="submenu-anggaran" class="submenu {{ $isAnggaranActive ? 'open' : '' }}">
                            <a href="{{ route('program.index') }}" class="submenu-link"> <span class="submenu-bullet"></span> Program</a>
                            <a href="{{ route('kegiatan.index') }}" class="submenu-link"> <span class="submenu-bullet"></span> Kegiatan</a>
                            <a href="{{ route('output.index') }}" class="submenu-link"> <span class="submenu-bullet"></span> Output</a>
                            <a href="{{ route('sub_output.index') }}" class="submenu-link"> <span class="submenu-bullet"></span> Sub Output</a>
                            <a href="{{ route('komponen.index') }}" class="submenu-link"><span class="submenu-bullet"></span> Komponen</a>
                            <a href="{{ route('sub_komponen.index') }}" class="submenu-link"><span class="submenu-bullet"></span> Sub Komponen</a>
                            <a href="{{ route('akun.index') }}" class="submenu-link"><span class="submenu-bullet"></span> Akun</a>
                            <a href="{{ route('detil.index') }}" class="submenu-link"><span class="submenu-bullet"></span> Detil</a>
                        </div>
                    </div>

                    <a href="{{ route('satuan.index') }}" 
                        class="submenu-link {{ request()->routeIs('satuan.*') ? 'active' : '' }}">
    
                        <i class="bi bi-box submenu-icon"></i> Satuan 
                    </a>
                    
                    <div>
                        <button type="button" class="submenu-link submenu-dropdown-btn" onclick="toggleSubmenu('submenu-template', this)">
                            <div class="nav-left"><i class="bi bi-file-earmark-text submenu-icon"></i> Kelola Template</div>
                            <i class="bi bi-chevron-down chevron-icon chevron-small {{ $isTemplateActive ? 'rotate-down' : '' }}"></i>
                        </button>
                        
                        <div id="submenu-template" class="submenu {{ $isTemplateActive ? 'open' : '' }}">
                            <a href="{{ route('templates.jenis', 'pesanan') }}" class="submenu-link {{ Request::is('templates-pesanan') ? 'active' : '' }}">
                                <span class="submenu-bullet"></span> Surat Pesanan
                            </a>
                            <a href="{{ route('templates.jenis', 'kontrak') }}" class="submenu-link {{ Request::is('templates-kontrak') ? 'active' : '' }}">
                                <span class="submenu-bullet"></span> Surat Kontrak
                            </a>
                        </div>
                    </div>
                </div> 
            </div>
            
            <a href="{{ route('rekanan.index') }}" class="nav-link {{ Request::routeIs('rekanan*') ? 'active' : '' }}">
                <div class="nav-left">
                    <i class="bi bi-journal-bookmark-fill icon-main"></i> 
                    Daftar Rekanan
                </div>
            </a>

        @endif 

        {{-- MENU USER --}}
        @php
            // Logika diperbarui agar mendeteksi rute surat-pesanan
            $isBuatSuratActive = Request::is('buat-surat*') || Request::is('surat-pesanan*');
        @endphp
        <div>
            <button type="button" class="nav-link" onclick="toggleSubmenu('submenu-dokumen', this)">
                <div class="nav-left"><i class="bi bi-file-earmark-plus-fill icon-main"></i> Buat Surat</div>
                <i class="bi bi-chevron-down chevron-icon {{ $isBuatSuratActive ? 'rotate-down' : '' }}"></i>
            </button>
            
            <div id="submenu-dokumen" class="submenu {{ $isBuatSuratActive ? 'open' : '' }}">
                
                {{-- Link diperbarui mengarah ke tabel index --}}
                <a href="{{ route('surat-pesanan.index') }}" class="submenu-link {{ Request::is('surat-pesanan*') ? 'active' : '' }}">
                    <span class="submenu-bullet"></span> Surat Pesanan
                </a>
                
                <a href="#" class="submenu-link"><span class="submenu-bullet"></span> Surat Kontrak</a>
            </div>
        </div>

        <a href="{{ route('cetak.index') }}" class="nav-link">
            <div class="nav-left"><i class="bi bi-printer-fill icon-main"></i> Cetak Dokumen</div>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="footer-info">
            <img src="{{ asset('images/logo/logo-bps.png') }}" alt="Logo BPS" width="35" onerror="this.style.display='none'">
            <div class="footer-text">
                <div class="footer-title">BADAN PUSAT STATISTIK</div>
                <div class="footer-subtitle">KOTA SUKABUMI</div>
            </div>
        </div>

        <button onclick="confirmLogout()" class="nav-link btn-logout">
            <i class="bi bi-box-arrow-right icon-main"></i> Log out
        </button>
    </div>
    
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</aside>