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
