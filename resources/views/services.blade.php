@extends('layouts.app')

@section('title', 'Layanan IT Profesional - Akenpro')
@section('meta_description', 'Layanan IT lengkap dari Akenpro: servis komputer, instalasi OS, jaringan, CCTV, website, dan solusi IT profesional dengan harga kompetitif.')

@section('content')
<!-- Hero Section -->
<section class="hero" style="padding: 8rem 0 4rem;">
    <div class="hero-content">
        <h1 class="hero-title">Layanan IT Profesional</h1>
        <p class="hero-description">
            Solusi lengkap untuk semua kebutuhan teknologi bisnis Anda dengan harga kompetitif dan kualitas terjamin.
        </p>
    </div>
</section>

<!-- Services Section -->
<section class="services section">
    <div class="container">
        <!-- Software Packages Section -->
        @if(isset($softwarePackages) && $softwarePackages->count() > 0)
        <section id="software" class="category-section" style="margin-bottom: var(--spacing-2xl);">
            <div class="category-header" style="text-align: center; margin-bottom: var(--spacing-xl);">
                <h2 class="category-title" style="font-size: 2rem; color: var(--text-primary); margin-bottom: var(--spacing-sm);">Pilihan Paket Software</h2>
                <p class="category-description" style="color: var(--text-muted);">Pilih paket sesuai skala bisnis — dari kios kecil hingga enterprise.</p>
            </div>
            
            <div class="pricing-grid">
                @foreach($softwarePackages as $product)
                <div class="pricing-card {{ $product->is_featured ? 'popular' : '' }}">
                    @if($product->is_featured)
                    <div class="popular-badge">Populer</div>
                    @endif
                    
                    <div class="pricing-header">
                        <h3 class="pricing-title">{{ $product->name }}</h3>
                        <div class="pricing-price">{{ $product->price }}</div>
                        <p class="pricing-desc">{{ $product->description }}</p>
                    </div>
                    
                    <div class="pricing-features">
                        @if(is_array($product->features))
                            @foreach($product->features as $feature)
                            <div class="feature-item">
                                <span class="check">✓</span> {{ $feature }}
                            </div>
                            @endforeach
                        @endif
                    </div>
                    
                    <div class="pricing-action">
                        <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20tertarik%20dengan%20paket%20{{ $product->name }}" target="_blank" class="btn btn-primary btn-block">
                            Daftar Paket
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <div class="services-grid">
            @foreach($services as $service)
            <div class="service-card fade-in">
                <div class="service-icon">{{ $service->icon }}</div>
                <h3 class="service-title">{{ $service->title }}</h3>
                <p class="service-description">{{ $service->description }}</p>
                
                @if($service->price_start)
                <div style="margin: var(--spacing-md) 0;">
                    <p class="service-price">{{ $service->price_start }}</p>
                </div>
                @endif

                @if($service->features && count($service->features) > 0)
                <div style="text-align: left; margin-top: var(--spacing-md);">
                    <strong>Yang Anda Dapatkan:</strong>
                    <ul style="margin-top: var(--spacing-sm); padding-left: var(--spacing-md);">
                        @foreach($service->features as $feature)
                        <li style="margin-bottom: 0.5rem;">{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20info%20tentang%20{{ urlencode($service->title) }}" 
                   class="btn btn-primary" 
                   target="_blank"
                   style="margin-top: var(--spacing-md); width: 100%;">
                    Pesan Sekarang
                </a>
            </div>
            @endforeach
        </div>



        <div style="text-align: center; margin-top: var(--spacing-xl); padding: var(--spacing-xl); background: var(--glass-bg); border-radius: var(--radius-lg); backdrop-filter: blur(10px);">
            <h3 style="margin-bottom: var(--spacing-md);">Butuh Konsultasi?</h3>
            <p style="margin-bottom: var(--spacing-lg);">Tim kami siap membantu Anda menemukan solusi IT yang tepat untuk bisnis Anda.</p>
            <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20konsultasi%20mengenai%20layanan%20IT." 
               class="btn btn-primary" 
               target="_blank">
                Konsultasi Gratis via WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
