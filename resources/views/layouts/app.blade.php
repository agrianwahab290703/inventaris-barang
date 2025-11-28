<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris Peminjaman Barang')</title>
    <meta name="description" content="Sistem Inventaris Peminjaman Barang - Efisien dan Terorganisir">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Mobile Menu Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>
            <h2>Inventaris Peminjaman</h2>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('categories.index') }}"
                class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i>
                <span>Kategori</span>
            </a>
            <a href="{{ route('items.index') }}" class="nav-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                <span>Barang</span>
            </a>
            <a href="{{ route('borrowings.index') }}"
                class="nav-item {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i>
                <span>Peminjaman</span>
            </a>
            <a href="{{ route('reports.index') }}"
                class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan</span>
            </a>
        </nav>
        <!-- Close Button for Mobile -->
        <button class="sidebar-close" id="sidebarClose">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <div class="main-content">
            <header class="header">
                <div class="header-left">
                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="header-right">
                    <!-- Search Bar -->
                    <div class="search-container">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="form-control search-input"
                            placeholder="Cari barang, kategori, atau peminjaman..." id="globalSearch">
                    </div>



                    <!-- Notifications -->
                    <div class="notifications">
                        <button class="notification-btn" id="notificationBtn">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">
                                {{ isset($overdueBorrowings) ? $overdueBorrowings : (isset($itemsLowStock) ? $itemsLowStock->count() : 0) + (isset($itemsOutOfStock) ? $itemsOutOfStock->count() : 0) }}
                            </span>
                        </button>
                        <div class="notification-dropdown" id="notificationDropdown">
                            <h3>Notifikasi</h3>

                            {{-- Dynamic notifications for overdue borrowings --}}
                            @if(isset($overdueBorrowings) && $overdueBorrowings > 0)
                            <div class="notification-item">
                                <div class="notification-icon red">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="notification-content">
                                    <p>{{ $overdueBorrowings }} peminjaman terlambat dikembalikan</p>
                                    <span class="notification-time">Perlu perhatian segera</span>
                                </div>
                            </div>
                            @endif

                            {{-- Dynamic notifications for low stock items --}}
                            @if(isset($itemsLowStock) && $itemsLowStock->count() > 0)
                            <div class="notification-item">
                                <div class="notification-icon orange">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="notification-content">
                                    <p>{{ $itemsLowStock->count() }} barang dengan stok menipis</p>
                                    <span class="notification-time">Segera lakukan penambahan stok</span>
                                </div>
                            </div>
                            @endif

                            {{-- Dynamic notifications for out of stock items --}}
                            @if(isset($itemsOutOfStock) && $itemsOutOfStock->count() > 0)
                            <div class="notification-item">
                                <div class="notification-icon red">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                                <div class="notification-content">
                                    <p>{{ $itemsOutOfStock->count() }} barang telah habis</p>
                                    <span class="notification-time">Tidak dapat dipinjam</span>
                                </div>
                            </div>
                            @endif

                            {{-- Default notification when no critical issues --}}
                            @if((!isset($overdueBorrowings) || $overdueBorrowings == 0) && (!isset($itemsLowStock) ||
                            $itemsLowStock->count() == 0) && (!isset($itemsOutOfStock) || $itemsOutOfStock->count() ==
                            0))
                            <div class="notification-item">
                                <div class="notification-icon green">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="notification-content">
                                    <p>Sistem inventaris berjalan normal</p>
                                    <span class="notification-time">Semua barang dalam kondisi baik</span>
                                </div>
                            </div>
                            @endif

                            <a href="{{ route('reports.index') }}" class="notification-link">Lihat Semua Laporan</a>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="user-profile">
                        <button class="user-profile-btn" id="userProfileBtn">
                            <div class="user-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ Auth::check() ? Auth::user()->name : 'User' }}&background=3b82f6&color=fff"
                                    alt="{{ Auth::check() ? Auth::user()->name : 'User' }}">
                            </div>
                            <div class="user-info-text">
                                <span class="user-name">{{ Auth::check() ? Auth::user()->name : 'User' }}</span>
                                <span
                                    class="user-role">{{ Auth::check() ? (Auth::user()->role == 'admin' ? 'Administrator' : 'Pengguna') : 'Guest' }}</span>
                            </div>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="profile-dropdown" id="profileDropdown">
                            <div class="profile-header">
                                <div class="profile-avatar">
                                    <img src="https://ui-avatars.com/api/?name={{ Auth::check() ? Auth::user()->name : 'User' }}&background=3b82f6&color=fff&size=128"
                                        alt="{{ Auth::check() ? Auth::user()->name : 'User' }}">
                                </div>
                                <h3>{{ Auth::check() ? Auth::user()->name : 'Guest' }}</h3>
                                <p>{{ Auth::check() ? Auth::user()->email : 'guest@example.com' }}</p>
                            </div>
                            <ul class="profile-menu">
                                <li><a href="#"><i class="fas fa-user"></i> Profil Saya</a></li>
                                <li><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
                                <li><a href="#" id="shortcutsHelp"><i class="fas fa-keyboard"></i> Pintasan Keyboard</a>
                                </li>

                                <li class="divider"></li>
                                <li><a href="{{ route('logout') }}"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <div class="content">
                @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>Memuat...</p>
        </div>
    </div>

    <!-- Keyboard Shortcuts Modal -->
    <div class="modal" id="shortcutsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-keyboard"></i> Pintasan Keyboard</h3>
                <button class="modal-close" id="shortcutsModalClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="shortcuts-list">
                    <div class="shortcut-item">
                        <div class="shortcut-keys">
                            <kbd>Ctrl</kbd> + <kbd>/</kbd>
                        </div>
                        <div class="shortcut-desc">
                            Buka/Tutup Sidebar
                        </div>
                    </div>

                    <div class="shortcut-item">
                        <div class="shortcut-keys">
                            <kbd>Ctrl</kbd> + <kbd>K</kbd>
                        </div>
                        <div class="shortcut-desc">
                            Fokus ke Pencarian
                        </div>
                    </div>
                    <div class="shortcut-item">
                        <div class="shortcut-keys">
                            <kbd>Esc</kbd>
                        </div>
                        <div class="shortcut-desc">
                            Tutup Modal/Sidebar
                        </div>
                    </div>
                    <div class="shortcut-item">
                        <div class="shortcut-keys">
                            <kbd>G</kbd> + <kbd>D</kbd>
                        </div>
                        <div class="shortcut-desc">
                            Pergi ke Dashboard
                        </div>
                    </div>
                    <div class="shortcut-item">
                        <div class="shortcut-keys">
                            <kbd>G</kbd> + <kbd>B</kbd>
                        </div>
                        <div class="shortcut-desc">
                            Pergi ke Barang
                        </div>
                    </div>
                    <div class="shortcut-item">
                        <div class="shortcut-keys">
                            <kbd>G</kbd> + <kbd>P</kbd>
                        </div>
                        <div class="shortcut-desc">
                            Pergi ke Peminjaman
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" id="shortcutsModalClose2">
                        <i class="fas fa-check"></i> Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>

</html>