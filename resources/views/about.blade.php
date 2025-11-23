@extends('layouts.app')

@section('title', 'Tentang Kami - Akenpro')
@section('meta_description', $page->meta_description ?? 'Akenpro adalah penyedia solusi IT terpercaya dengan pengalaman lebih dari 10 tahun dalam industri teknologi informasi.')

@section('content')
<!-- Hero Section -->
<section class="hero" style="padding: 8rem 0 4rem;">
    <div class="hero-content">
        <h1 class="hero-title">{{ $page->title }}</h1>
        <p class="hero-description">
            Mitra terpercaya untuk solusi teknologi bisnis Anda
        </p>
    </div>
</section>

<!-- About Content -->
<section class="services section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <!-- Company Introduction -->
            <div class="service-card fade-in" style="text-align: center; margin-bottom: var(--spacing-2xl);">
                <h2 class="gradient-text" style="margin-bottom: var(--spacing-lg);">Tentang Akenpro</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-secondary);">
                    Akenpro adalah penyedia solusi IT terpercaya yang telah melayani berbagai bisnis di Indonesia 
                    selama lebih dari 10 tahun. Kami berspesialisasi dalam menyediakan software kasir, aplikasi custom, 
                    perangkat POS, instalasi CCTV, jaringan komputer, dan berbagai layanan IT profesional lainnya.
                </p>
            </div>

            <!-- Vision & Mission -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-lg); margin-bottom: var(--spacing-2xl);">
                <div class="service-card fade-in">
                    <div class="service-icon">🎯</div>
                    <h3 class="service-title">Visi Kami</h3>
                    <p style="line-height: 1.8;">
                        Menjadi penyedia solusi teknologi informasi terdepan yang membantu bisnis Indonesia 
                        bertransformasi digital dengan solusi yang inovatif, terjangkau, dan berkualitas tinggi.
                    </p>
                </div>

                <div class="service-card fade-in">
                    <div class="service-icon">🚀</div>
                    <h3 class="service-title">Misi Kami</h3>
                    <p style="line-height: 1.8;">
                        Memberikan solusi IT yang tepat guna, mudah digunakan, dan terjangkau untuk membantu 
                        bisnis meningkatkan efisiensi operasional dan produktivitas melalui teknologi.
                    </p>
                </div>
            </div>

            <!-- Core Values -->
            <div style="margin-bottom: var(--spacing-2xl);">
                <h2 class="section-title gradient-text text-center">Nilai-Nilai Kami</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--spacing-md); margin-top: var(--spacing-xl);">
                    <div class="service-card fade-in" style="text-align: center;">
                        <div class="service-icon">⭐</div>
                        <h4 style="margin-bottom: var(--spacing-sm);">Kualitas</h4>
                        <p style="font-size: 0.95rem;">Mengutamakan kualitas dalam setiap produk dan layanan</p>
                    </div>
                    <div class="service-card fade-in" style="text-align: center;">
                        <div class="service-icon">🤝</div>
                        <h4 style="margin-bottom: var(--spacing-sm);">Kepercayaan</h4>
                        <p style="font-size: 0.95rem;">Membangun hubungan jangka panjang dengan klien</p>
                    </div>
                    <div class="service-card fade-in" style="text-align: center;">
                        <div class="service-icon">💡</div>
                        <h4 style="margin-bottom: var(--spacing-sm);">Inovasi</h4>
                        <p style="font-size: 0.95rem;">Terus berinovasi mengikuti perkembangan teknologi</p>
                    </div>
                    <div class="service-card fade-in" style="text-align: center;">
                        <div class="service-icon">⚡</div>
                        <h4 style="margin-bottom: var(--spacing-sm);">Responsif</h4>
                        <p style="font-size: 0.95rem;">Cepat tanggap terhadap kebutuhan klien</p>
                    </div>
                    <div class="service-card fade-in" style="text-align: center;">
                        <div class="service-icon">💰</div>
                        <h4 style="margin-bottom: var(--spacing-sm);">Terjangkau</h4>
                        <p style="font-size: 0.95rem;">Harga kompetitif tanpa mengorbankan kualitas</p>
                    </div>
                    <div class="service-card fade-in" style="text-align: center;">
                        <div class="service-icon">🎓</div>
                        <h4 style="margin-bottom: var(--spacing-sm);">Profesional</h4>
                        <p style="font-size: 0.95rem;">Tim berpengalaman dan bersertifikat</p>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us -->
            <div style="margin-bottom: var(--spacing-2xl);">
                <h2 class="section-title gradient-text text-center">Mengapa Memilih Akenpro?</h2>
                <div style="display: grid; gap: var(--spacing-md); margin-top: var(--spacing-xl);">
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">✅ Pengalaman 10+ Tahun</h4>
                        <p>Kami telah membantu ratusan bisnis di berbagai industri untuk implementasi solusi IT yang tepat.</p>
                    </div>
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">✅ Garansi & Support</h4>
                        <p>Semua produk dan layanan kami dilengkapi dengan garansi dan dukungan teknis profesional.</p>
                    </div>
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">✅ Harga Kompetitif</h4>
                        <p>Kami menawarkan solusi berkualitas dengan harga yang terjangkau dan transparan.</p>
                    </div>
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">✅ Konsultasi Gratis</h4>
                        <p>Tim kami siap memberikan konsultasi gratis untuk membantu Anda menemukan solusi yang tepat.</p>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div style="text-align: center; padding: var(--spacing-xl); background: var(--glass-bg); border-radius: var(--radius-lg); backdrop-filter: blur(10px);">
                <h3 style="margin-bottom: var(--spacing-md);">Siap Bertransformasi Digital?</h3>
                <p style="margin-bottom: var(--spacing-lg);">Hubungi kami sekarang untuk konsultasi gratis!</p>
                <div style="display: flex; gap: var(--spacing-md); justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('contact') }}" class="btn btn-primary">Hubungi Kami</a>
                    <a href="{{ route('services') }}" class="btn btn-secondary">Lihat Layanan</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
