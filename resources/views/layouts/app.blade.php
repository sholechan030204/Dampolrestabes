<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} - Sistem Laporan Polisi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Inline Critical CSS -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0b0707ff 0%, #c22828ff 100%);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .sidebar-item {
            transition: all 0.3s ease;
        }

        .sidebar-item:hover {
            background: rgba(102, 126, 234, 0.1);
            border-left: 4px solid #f60000ff;
            padding-left: 20px;
        }

        .sidebar-item.active {
            background: rgba(102, 126, 234, 0.15);
            border-left: 4px solid #ea6666ff;
            padding-left: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .stats-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-pulse-slow {
            animation: pulse 3s infinite;
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .submenu.open {
            max-height: 300px;
        }

        /* SIDEBAR MINIMIZE STYLES - CRITICAL */
        .app-container {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .app-sidebar {
            width: 256px;
            min-width: 256px;
            height: 100vh;
            position: relative;
            z-index: 30;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            overflow-x: hidden;
            /* Prevent horizontal scroll */
        }

        .app-sidebar.minimized {
            width: 64px;
            min-width: 64px;
        }

        .app-main {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            /* Prevent horizontal scroll */
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-text {
            opacity: 1;
            transition: opacity 0.2s ease;
            white-space: nowrap;
            overflow: hidden;
        }

        .app-sidebar.minimized .sidebar-text {
            opacity: 0;
        }

        .app-sidebar.minimized .submenu {
            max-height: 0 !important;
        }

        /* Hide scrollbars but keep functionality */
        .app-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .app-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .app-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
        }

        .app-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Firefox scrollbar */
        .app-sidebar {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
        }

        /* Tooltip */
        .sidebar-tooltip {
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%);
            background: rgba(17, 24, 39, 0.95);
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
            z-index: 50;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .sidebar-tooltip::before {
            content: '';
            position: absolute;
            right: 100%;
            top: 50%;
            transform: translateY(-50%);
            border: 6px solid transparent;
            border-right-color: rgba(17, 24, 39, 0.95);
        }

        .app-sidebar.minimized .sidebar-item:hover .sidebar-tooltip {
            opacity: 1;
        }

        /* Icon alignment */
        .sidebar-icon {
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Toggle button */
        .sidebar-toggle {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
    </style>
    <link rel="icon" type="image/png" href="{{ asset('images/libas.png') }}">
</head>

<body class="bg-gray-50">
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="app-sidebar gradient-bg text-white shadow-2xl" id="appSidebar">
            <!-- Header -->
            <div class="p-6 border-b border-white border-opacity-10">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 min-w-0">
                        <img src="{{ asset('images/libas.png') }}" alt="Logo POLRI" class="w-10 h-10 object-contain flex-shrink-0">
                        <div class="sidebar-text min-w-0">
                            <h1 class="text-xl font-bold truncate">DAM</h1>
                            <p class="text-xs text-white text-opacity-70 truncate">POLRESTABES</p>
                            <p class="text-xs text-white text-opacity-70 truncate">SEMARANG</p>
                        </div>
                    </div>

                    <button class="sidebar-toggle flex-shrink-0" id="sidebarToggle" onclick="toggleAppSidebar()">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Navigation -->
                <!-- Main Menu -->
                <div class="px-2 mb-4">
                    <p class="sidebar-text text-xs font-semibold text-white text-opacity-60 uppercase tracking-wider">
                        MAIN MENU</p>
                </div>

                <div class="relative">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-white text-opacity-80 hover:text-white rounded-lg">
                        <i class="fas fa-tachometer-alt sidebar-icon mr-3"></i>
                        <span class="sidebar-text font-medium">Dashboard</span>
                        <div class="sidebar-tooltip">Dashboard</div>
                    </a>
                </div>

                <!-- Users Section -->
                <div class="px-2 mb-4 mt-8">
                    <p class="sidebar-text text-xs font-semibold text-white text-opacity-60 uppercase tracking-wider">
                        USERS</p>
                </div>

                <div class="relative">
                    <button onclick="toggleAppSubmenu('users-menu', this)"
                        class="sidebar-item flex items-center w-full px-4 py-3 text-white text-opacity-80 hover:text-white text-left rounded-lg">
                        <i class="fas fa-users sidebar-icon mr-3"></i>
                        <span class="sidebar-text font-medium flex-1 text-left">Keanggotaan</span>
                        <i class="sidebar-text fas fa-chevron-down transition-transform duration-300"
                            id="users-chevron"></i>
                        <div class="sidebar-tooltip">Keanggotaan</div>
                    </button>

                    <div class="submenu ml-4" id="users-menu">
                        <div class="relative">
                            <a href="{{ route('users.index') }}"
                                class="flex items-center px-8 py-2 text-sm text-white text-opacity-70 hover:text-white hover:bg-white hover:bg-opacity-10 transition-colors rounded-lg">
                                <i class="fas fa-circle sidebar-icon mr-3 text-xs"></i>
                                <span class="sidebar-text">Polisi</span>
                                <div class="sidebar-tooltip">Polisi</div>
                            </a>
                        </div>
                        <div class="relative">
                            <a href="{{ route('polsek.index') }}"
                                class="flex items-center px-8 py-2 text-sm text-white text-opacity-70 hover:text-white hover:bg-white hover:bg-opacity-10 transition-colors rounded-lg">
                                <i class="fas fa-circle sidebar-icon mr-3 text-xs"></i>
                                <span class="sidebar-text">Polsek</span>
                                <div class="sidebar-tooltip">Polsek</div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Kategori Section -->
                <div class="px-2 mb-4 mt-8">
                    <p class="sidebar-text text-xs font-semibold text-white text-opacity-60 uppercase tracking-wider">
                        KATEGORI</p>
                </div>

                <div class="relative">
                    <button onclick="toggleAppSubmenu('kategori-menu', this)"
                        class="sidebar-item flex items-center w-full px-4 py-3 text-white text-opacity-80 hover:text-white text-left rounded-lg">
                        <i class="fas fa-tags sidebar-icon mr-3"></i>
                        <span class="sidebar-text font-medium flex-1 text-left">Kategori</span>
                        <i class="sidebar-text fas fa-chevron-down transition-transform duration-300"
                            id="kategori-chevron"></i>
                        <div class="sidebar-tooltip">Kategori</div>
                    </button>

                    <div class="submenu ml-4" id="kategori-menu">
                        <div class="relative">
                            <a href="{{ route('wilayah.index') }}"
                                class="flex items-center px-8 py-2 text-sm text-white text-opacity-70 hover:text-white hover:bg-white hover:bg-opacity-10 transition-colors rounded-lg">
                                <i class="fas fa-circle sidebar-icon mr-3 text-xs"></i>
                                <span class="sidebar-text">Wilayah Hukum</span>
                                <div class="sidebar-tooltip">Wilayah Hukum</div>
                            </a>
                        </div>
                        <div class="relative">
                            <a href="{{ route('kategori-laporan.index') }}"
                                class="flex items-center px-8 py-2 text-sm text-white text-opacity-70 hover:text-white hover:bg-white hover:bg-opacity-10 transition-colors rounded-lg">
                                <i class="fas fa-circle sidebar-icon mr-3 text-xs"></i>
                                <span class="sidebar-text">Kategori Laporan</span>
                                <div class="sidebar-tooltip">Kategori Laporan</div>
                            </a>
                        </div>
                        <div class="relative">
                            <a href="{{ route('kanal-laporan.index') }}"
                                class="flex items-center px-8 py-2 text-sm text-white text-opacity-70 hover:text-white hover:bg-white hover:bg-opacity-10 transition-colors rounded-lg">
                                <i class="fas fa-circle sidebar-icon mr-3 text-xs"></i>
                                <span class="sidebar-text">Kanal Laporan</span>
                                <div class="sidebar-tooltip">Kanal Laporan</div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Laporan Section -->
                <div class="px-2 mb-4 mt-8">
                    <p class="sidebar-text text-xs font-semibold text-white text-opacity-60 uppercase tracking-wider">
                        LAPORAN</p>
                </div>

                <div class="relative">
                    <a href="{{ route('laporan.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-white text-opacity-80 hover:text-white rounded-lg">
                        <i class="fas fa-file-alt sidebar-icon mr-3"></i>
                        <span class="sidebar-text font-medium">Laporan</span>
                        <div class="sidebar-tooltip">Laporan</div>
                    </a>
                </div>
            </nav>

            <!-- Profile Section -->
            <div class="p-4 border-t border-white border-opacity-10">
                <div class="glass-effect rounded-lg p-3">
                    <div class="flex items-center space-x-2">
                        <img src="https://ui-avatars.com/api/?name=Admin&color=667eea&background=ffffff" alt="Profile"
                            class="w-8 h-8 rounded-full flex-shrink-0">
                        <div class="sidebar-text flex-1 min-w-0">
                            <p class="text-xs font-medium text-white truncate">Administrator</p>
                            <p class="text-xs text-white text-opacity-60">Online</p>
                        </div>
                        <div class="flex items-center space-x-1 flex-shrink-0">
                            <a href="{{ route('profile.edit') }}"
                                class="text-white text-opacity-60 hover:text-white p-1 rounded transition-colors"
                                title="Edit Profile">
                                <i class="fas fa-user-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit"
                                    class="text-white text-opacity-60 hover:text-white p-1 rounded transition-colors"
                                    title="Logout">
                                    <i class="fas fa-sign-out-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="app-main">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $title ?? 'Dashboard' }}</h2>
                            <p class="text-gray-600 mt-1">
                                {{ $subtitle ?? 'Selamat datang di sistem manajemen laporan' }}</p>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-2 bg-gray-50 rounded-lg px-3 py-2">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <span class="text-sm text-gray-600" id="currentDate"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-6">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Set current date
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        document.getElementById('currentDate').textContent = now.toLocaleDateString('id-ID', options);

        // Sidebar toggle function - STANDALONE
        function toggleAppSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const isMinimized = sidebar.classList.contains('minimized');

            if (isMinimized) {
                // Expand
                sidebar.classList.remove('minimized');
                toggleBtn.innerHTML = '<i class="fas fa-bars text-lg"></i>';
                localStorage.setItem('app-sidebar-minimized', 'false');
            } else {
                // Minimize
                sidebar.classList.add('minimized');
                toggleBtn.innerHTML = '<i class="fas fa-arrow-right text-lg"></i>';
                localStorage.setItem('app-sidebar-minimized', 'true');

                // Close all submenus when minimizing
                document.querySelectorAll('.submenu').forEach(submenu => {
                    submenu.classList.remove('open');
                });
                document.querySelectorAll('[id$="-chevron"]').forEach(icon => {
                    icon.classList.remove('rotate-180');
                });
            }
        }

        // Submenu toggle function
        function toggleAppSubmenu(menuId, button) {
            const sidebar = document.getElementById('appSidebar');

            // Don't open submenu if sidebar is minimized
            if (sidebar.classList.contains('minimized')) {
                return;
            }

            const menu = document.getElementById(menuId);
            const chevron = button.querySelector('i:last-child');

            // Close all other submenus
            document.querySelectorAll('.submenu').forEach(submenu => {
                if (submenu.id !== menuId) {
                    submenu.classList.remove('open');
                }
            });

            // Reset all chevrons
            document.querySelectorAll('[id$="-chevron"]').forEach(icon => {
                if (icon !== chevron) {
                    icon.classList.remove('rotate-180');
                }
            });

            // Toggle current submenu
            menu.classList.toggle('open');
            if (chevron) {
                chevron.classList.toggle('rotate-180');
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('appSidebar');
            const toggleBtn = document.getElementById('sidebarToggle');

            // Load saved state
            const isMinimized = localStorage.getItem('app-sidebar-minimized') === 'true';
            if (isMinimized) {
                sidebar.classList.add('minimized');
                toggleBtn.innerHTML = '<i class="fas fa-arrow-right text-lg"></i>';
            }

            // Active sidebar item
            const currentPath = window.location.pathname;
            document.querySelectorAll('.sidebar-item').forEach(link => {
                if (link.getAttribute && link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });

            // Auto-open submenu for active items (only if not minimized)
            if (!isMinimized) {
                document.querySelectorAll('.submenu a').forEach(link => {
                    if (link.getAttribute('href') === currentPath) {
                        const submenu = link.closest('.submenu');
                        if (submenu) {
                            submenu.classList.add('open');
                            const button = submenu.previousElementSibling;
                            const chevron = button.querySelector('i:last-child');
                            if (chevron) {
                                chevron.classList.add('rotate-180');
                            }
                        }
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
