<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .menu-active {
            background-color: #f0f6ff;
        }

        .content-scroll {
            height: 100vh;
            overflow-y: auto;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            transition: transform 0.3s ease;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                background: white;
                z-index: 1050;
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.3);
                z-index: 1040;
                display: none;
            }

            .overlay.show {
                display: block;
            }
        }
    </style>
</head>

<body>

    <div class="d-flex">

        <!-- Sidebar -->
        <div class="bg-white text-dark d-flex flex-column border-end sidebar">
            <div class="p-3 border-bottom d-flex align-items-center gap-3">
                <div class="d-flex justify-content-center align-items-center bg-primary text-white rounded"
                    style="width: 40px; height: 40px;">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <h5 class="mb-0">SML</h5>
                    <small class="text-muted">Sistem Leasing</small>
                </div>
            </div>

            <nav class="flex-grow-1 p-3">
                <ul class="list-unstyled">

                    @php
                        $menuItems = [];

                        if (auth()->user()->role === 'admin') {
                            $menuItems = [
                                ['label' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'bi-speedometer2'],
                                ['label' => 'Data Pengguna', 'url' => '/admin/DataPengguna', 'icon' => 'bi-person-badge'],
                                ['label' => 'Data Pelanggan', 'url' => '/admin/DataPelanggan', 'icon' => 'bi-person-vcard'],
                                ['label' => 'Data Kendaraan', 'url' => '/admin/DataKendaraan', 'icon' => 'bi-car-front-fill'],
                                ['label' => 'Kontrak Leasing', 'url' => '/admin/KontrakLeasing', 'icon' => 'bi-journal-text'],
                                ['label' => 'Pembayaran', 'url' => '/admin/Pembayaran', 'icon' => 'bi-cash-stack'],
                                ['label' => 'Laporan', 'url' => '/admin/Laporan', 'icon' => 'bi-bar-chart-line'],
                                ['label' => 'Profil', 'url' => '/profil/profil', 'icon' => 'bi-person-circle'],
                            ];
                        } elseif (auth()->user()->role === 'pelanggan') {
                            $menuItems = [
                                ['label' => 'Kontrak Saya', 'url' => '/pelanggan/home', 'icon' => 'bi-house-door'],
                                ['label' => 'Riwayat Bayar', 'url' => '/pelanggan/riwayat', 'icon' => 'bi-clock-history'],
                                ['label' => 'Bayar Cicilan', 'url' => '/pelanggan/bayar', 'icon' => 'bi-credit-card'],
                                ['label' => 'Profil', 'url' => '/profil/profil', 'icon' => 'bi-person-circle'],
                            ];
                        } elseif (auth()->user()->role === 'manajer') {
                            $menuItems = [
                                ['label' => 'Dashboard', 'url' => '/manajer/dashboard', 'icon' => 'bi-speedometer2'],
                                ['label' => 'Analisis Kontrak', 'url' => '/manajer/AnalisisKontrak', 'icon' => 'bi-journal-text'],
                                ['label' => 'Analisis Pembayaran', 'url' => '/manajer/AnalisisPembayaran', 'icon' => 'bi-cash-stack'],
                                ['label' => 'Laporan Pendapatan', 'url' => '/manajer/LaporanPendapatan', 'icon' => 'bi-bar-chart-line'],
                                ['label' => 'Marketing Performance', 'url' => '/manajer/MarketingPerformance', 'icon' => 'bi-graph-up-arrow'],
                                ['label' => 'Profil', 'url' => '/profil/profil', 'icon' => 'bi-person-circle'],
                            ];
                        } elseif (auth()->user()->role === 'marketing') {
                            $menuItems = [
                                ['label' => 'Dashboard', 'url' => route('marketing.dashboard'), 'icon' => 'bi-speedometer2'],
                                ['label' => 'Ajukan Kontrak', 'url' => route('marketing.ajukanKontrak'), 'icon' => 'bi-journal-plus'],
                                ['label' => 'Data Pelanggan', 'url' => route('marketing.pelanggan.index'), 'icon' => 'bi-person-vcard'],
                                ['label' => 'Pengajuan Saya', 'url' => route('marketing.ajuan'), 'icon' => 'bi-file-earmark-text'],
                                ['label' => 'Pengingat Pembayaran', 'url' => route('marketing.pengingat'), 'icon' => 'bi-bell'],
                                ['label' => 'Profil', 'url' => '/profil/profil', 'icon' => 'bi-person-circle'],
                            ];
                        }
                    @endphp

                    @foreach ($menuItems as $item)
                        <li class="mb-2">
                            <a href="{{ $item['url'] }}" onclick="handleMenuClick()"
                                class="d-flex align-items-center gap-2 px-3 py-2 rounded
                               {{ request()->is(ltrim($item['url'], '/') . '*') ? 'menu-active text-primary' : 'text-dark text-decoration-none' }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach

                </ul>
            </nav>

            <div class="p-3 border-top">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger w-100 d-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Overlay -->
        <div class="overlay" onclick="toggleSidebar()"></div>

        <!-- Content -->
        <div class="flex-grow-1 p-4 content-scroll">
            <button class="btn btn-outline-primary d-md-none mb-3" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>

            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
            document.querySelector('.overlay').classList.toggle('show');
        }

        function handleMenuClick() {
            if (window.innerWidth <= 768) {
                document.querySelector('.sidebar').classList.remove('show');
                document.querySelector('.overlay').classList.remove('show');
            }
        }
    </script>

</body>

</html>