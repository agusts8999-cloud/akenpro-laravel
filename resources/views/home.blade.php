@extends('layouts.app')

@section('title', 'Akenpro - Solusi Digital & Teknologi untuk Bisnis Anda')
@section('meta_description', 'Akenpro menyediakan solusi IT lengkap: software kasir, aplikasi custom, CCTV, jaringan, dan layanan IT profesional untuk bisnis Anda.')

@section('content')
<!-- Slider Section -->
@if($sliders->count() > 0)
<section class="slider-section">
    <div class="slider-container">
        @foreach($sliders as $index => $slider)
        <div class="slide {{ $index === 0 ? 'active' : '' }}" style="background-image: url('{{ Storage::url($slider->image) }}');">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                @if($slider->subtitle)
                <p class="slide-subtitle">{{ $slider->subtitle }}</p>
                @endif
                <h1 class="slide-title">{{ $slider->title }}</h1>
                @if($slider->description)
                <p class="slide-description">{{ $slider->description }}</p>
                @endif
                @if($slider->button_text && $slider->button_url)
                <div class="slide-buttons">
                    <a href="{{ $slider->button_url }}" class="btn btn-primary">{{ $slider->button_text }}</a>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    
    @if($sliders->count() > 1)
    <button class="slider-prev" onclick="changeSlide(-1)">❮</button>
    <button class="slider-next" onclick="changeSlide(1)">❯</button>
    
    <div class="slider-dots">
        @foreach($sliders as $index => $slider)
        <span class="dot {{ $index === 0 ? 'active' : '' }}" onclick="currentSlide({{ $index }})"></span>
        @endforeach
    </div>
    @endif
</section>
@else
<!-- Fallback Hero Section -->
<section class="hero">
    <div class="floating-element floating-1"></div>
    <div class="floating-element floating-2"></div>
    
    <div class="hero-content">
        <p class="hero-subtitle">🚀 Solusi Digital Terpercaya</p>
        <h1 class="hero-title">Solusi Digital & Teknologi untuk Bisnis Anda</h1>
        <p class="hero-description">
            Dari software kasir hingga infrastruktur IT lengkap, kami menyediakan solusi teknologi 
            yang tepat untuk mengembangkan bisnis Anda dengan harga kompetitif dan kualitas terjamin.
        </p>
        <div class="hero-buttons">
            <a href="{{ route('products') }}" class="btn btn-primary">Lihat Produk</a>
            <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20konsultasi%20gratis." class="btn btn-secondary" target="_blank">Konsultasi Gratis</a>
        </div>
    </div>
</section>
@endif

<!-- Services Section -->
<section class="services section" id="services">
    <div class="container">
        <h2 class="section-title gradient-text text-center">Layanan Kami</h2>
        <p class="section-subtitle">Solusi IT lengkap untuk semua kebutuhan bisnis Anda</p>
        
        <div class="services-grid">
            @foreach($services as $service)
            <div class="service-card fade-in">
                <div class="service-icon">{{ $service->icon }}</div>
                <h3 class="service-title">{{ $service->title }}</h3>
                <p class="service-description">{{ $service->description }}</p>
                @if($service->price_start)
                <p class="service-price">{{ $service->price_start }}</p>
                @endif
                <a href="{{ route('services') }}" class="service-link">Selengkapnya →</a>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: var(--spacing-xl);">
            <a href="{{ route('services') }}" class="btn btn-primary">Lihat Semua Layanan</a>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products section" id="products">
    <div class="container">
        <h2 class="section-title gradient-text text-center">Produk Unggulan</h2>
        <p class="section-subtitle">Paket lengkap siap pakai untuk bisnis Anda</p>
        
        <div class="products-grid">
            @foreach($products as $product)
            <div class="product-card fade-in">
                <div class="product-image">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                    <div style="font-size: 4rem; text-align: center; padding: 2rem;">
                        @if($product->category == 'pos') 🖥️
                        @elseif($product->category == 'minipc') 💻
                        @elseif($product->category == 'cctv') 📹
                        @else 🖨️
                        @endif
                    </div>
                    @endif
                </div>
                <div class="product-content">
                    <h3 class="product-title">{{ $product->name }}</h3>
                    <p class="product-price">{{ $product->price }}</p>
                    <p class="product-description">
                        @if($product->specifications)
                        @foreach(array_slice($product->specifications, 0, 3) as $spec)
                        • {{ $spec }}<br>
                        @endforeach
                        @endif
                    </p>
                    <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20info%20tentang%20{{ urlencode($product->name) }}" class="product-link" target="_blank">
                        Pesan Sekarang →
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: var(--spacing-xl);">
            <a href="{{ route('products') }}" class="btn btn-primary">Lihat Semua Produk</a>
        </div>
    </div>
</section>



<!-- Customers Section -->
@if(isset($customers) && $customers->count() > 0)
<section class="customers section">
    <div class="container">
        <h2 class="section-title gradient-text text-center">Dipercaya Oleh</h2>
        <p class="section-subtitle">Ratusan bisnis telah mempercayai Akenpro untuk solusi IT mereka</p>
        
        <div class="customers-grid">
            @foreach($customers as $customer)
            <div class="customer-logo fade-in">
                @if($customer->logo)
                <img src="{{ asset('storage/' . $customer->logo) }}" alt="{{ $customer->name }}" title="{{ $customer->name }}">
                @else
                <div class="customer-placeholder">
                    <span>{{ substr($customer->name, 0, 2) }}</span>
                </div>
                @endif
                <p class="customer-name">{{ $customer->name }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Testimonials Section -->
@if(isset($testimonials) && $testimonials->count() > 0)
<section class="testimonials section">
    <div class="container">
        <h2 class="section-title gradient-text text-center">Apa Kata Mereka?</h2>
        <p class="section-subtitle">Testimoni dari customer yang puas dengan layanan kami</p>
        
        <div class="testimonials-grid">
            @foreach($testimonials as $testimonial)
            <div class="testimonial-card fade-in {{ $testimonial->is_featured ? 'featured' : '' }}">
                <div class="testimonial-rating">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $testimonial->rating)
                        <span class="star filled">★</span>
                        @else
                        <span class="star">☆</span>
                        @endif
                    @endfor
                </div>
                
                <p class="testimonial-text">"{{ $testimonial->testimonial }}"</p>
                
                <div class="testimonial-author">
                    @if($testimonial->photo)
                    <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->customer_name }}" class="author-photo">
                    @else
                    <div class="author-photo-placeholder">
                        {{ substr($testimonial->customer_name, 0, 1) }}
                    </div>
                    @endif
                    
                    <div class="author-info">
                        <p class="author-name">{{ $testimonial->customer_name }}</p>
                        @if($testimonial->position || $testimonial->company)
                        <p class="author-position">
                            {{ $testimonial->position }}{{ $testimonial->position && $testimonial->company ? ' - ' : '' }}{{ $testimonial->company }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- About Preview -->
<section class="services section">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h2 class="section-title gradient-text">Mengapa Memilih Akenpro?</h2>
            <p class="hero-description">
                Dengan pengalaman lebih dari 10 tahun dalam industri teknologi informasi, kami telah membantu 
                ratusan bisnis di Indonesia untuk bertransformasi digital. Tim profesional kami siap memberikan 
                solusi terbaik untuk kebutuhan IT Anda.
            </p>
            <div style="display: flex; gap: var(--spacing-md); justify-content: center; flex-wrap: wrap; margin-top: var(--spacing-xl);">
                <a href="{{ route('about') }}" class="btn btn-primary">Tentang Kami</a>
                <a href="{{ route('contact') }}" class="btn btn-secondary">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>
@endsection
