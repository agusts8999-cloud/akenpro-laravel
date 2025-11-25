<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Akenpro - Solusi Digital & Teknologi untuk Bisnis Anda')">
    <meta name="keywords" content="@yield('meta_keywords', 'akenpro, IT solutions, software kasir, CCTV, jaringan')">
    <title>@yield('title', 'Akenpro - Solusi Digital & Teknologi')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/slider.css') }}?v={{ time() }}">
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo" style="display: flex; align-items: center; gap: 0.5rem;">
                <img src="{{ asset('images/logo.png') }}" alt="Akenpro Logo" style="height: 40px; width: auto;">
                <span>AKENPRO</span>
            </a>
            <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="{{ route('home') }}" class="nav-link">Home</a></li>
                <li><a href="{{ route('services') }}" class="nav-link">Layanan</a></li>
                <li><a href="{{ route('products') }}" class="nav-link">Produk</a></li>
                <li><a href="{{ route('downloads') }}" class="nav-link">Support</a></li>
                <li><a href="{{ route('penawaran') }}" class="nav-link">Penawaran</a></li>
                <li><a href="{{ route('about') }}" class="nav-link">Tentang Kami</a></li>
                <li><a href="{{ route('contact') }}" class="nav-link">Kontak</a></li>
                <li><a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20bertanya%20mengenai%20produk%20dan%20layanan%20Anda." class="nav-cta" target="_blank">WhatsApp</a></li>
            </ul>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>AKENPRO</h3>
                    <p>Solusi Digital & Teknologi untuk Bisnis Anda</p>
                    <p style="margin-top: var(--spacing-md);">
                        📱 WhatsApp: <a href="https://wa.me/{{ setting('whatsapp_number') }}" target="_blank">{{ formatPhone(setting('whatsapp_number')) }}</a>
                    </p>
                </div>

                @php $footerSections = footer_links(); @endphp

                @if($footerSections && count($footerSections) > 0)
                    @foreach($footerSections as $section)
                    <div class="footer-section">
                        <h3>{{ $section['title'] }}</h3>
                        @foreach($section['links'] as $link)
                        <a href="{{ $link['url'] }}" @if(isset($link['new_tab']) && $link['new_tab']) target="_blank" @endif>{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                    @endforeach
                @else
                    <div class="footer-section">
                        <h3>Layanan</h3>
                        <a href="{{ route('services') }}">Software Kasir</a>
                        <a href="{{ route('services') }}">Aplikasi Custom</a>
                        <a href="{{ route('services') }}">Perangkat POS</a>
                        <a href="{{ route('services') }}">CCTV & Instalasi</a>
                        <a href="{{ route('services') }}">Jaringan & Server</a>
                    </div>

                    <div class="footer-section">
                        <h3>Informasi</h3>
                        <a href="{{ route('about') }}">Tentang Kami</a>
                        <a href="https://akenpro.com/blog/" target="_blank">Blog</a>
                        <a href="https://akenpro.com/syarat-dan-ketentuan/" target="_blank">Syarat & Ketentuan</a>
                        <a href="https://akenpro.com/ketentuan-pembayaran-garansi-retur-pembatalan-proyek/" target="_blank">Kebijakan Retur</a>
                    </div>

                    <div class="footer-section">
                        <h3>Hubungi Kami</h3>
                        <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20bertanya%20mengenai%20produk%20dan%20layanan%20Anda." target="_blank">WhatsApp</a>
                        <a href="{{ route('contact') }}">Konsultasi Gratis</a>
                        <a href="https://akenpro.com/member/" target="_blank">Member Area</a>
                        <a href="{{ route('services') }}">Harga Jasa</a>
                    </div>
                @endif
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Akenpro. All rights reserved. | Solusi Digital & Teknologi Terpercaya</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
