@extends('layouts.app')

@section('title', 'Produk IT & POS System - Akenpro')
@section('meta_description', 'Produk IT berkualitas dari Akenpro: POS system, mini PC, CCTV, printer thermal, dan perangkat IT lainnya dengan harga terbaik.')

@section('content')
<!-- Hero Section -->
<section class="hero" style="padding: 8rem 0 4rem;">
    <div class="hero-content">
        <h1 class="hero-title">Produk IT Berkualitas</h1>
        <p class="hero-description">
            Paket lengkap siap pakai untuk bisnis Anda dengan garansi resmi dan support profesional.
        </p>
    </div>
</section>

<!-- Products Section -->
<section class="products section">
    <div class="container">
        @foreach($productsByCategory as $category => $categoryProducts)
        <div style="margin-bottom: var(--spacing-2xl);">
            <h2 class="section-title gradient-text">
                @if($category == 'pos') 💻 Komputer Kasir & POS System
                @elseif($category == 'minipc') 🖥️ Mini PC & Hardware
                @elseif($category == 'cctv') 📹 Paket CCTV
                @else 🖨️ Printer & Peripheral
                @endif
            </h2>
            
            <div class="products-grid">
                @foreach($categoryProducts as $product)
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
                        
                        @if($product->specifications && count($product->specifications) > 0)
                        <div style="text-align: left; margin: var(--spacing-md) 0;">
                            <strong>Spesifikasi:</strong>
                            <ul style="margin-top: var(--spacing-sm); padding-left: var(--spacing-md); font-size: 0.9rem;">
                                @foreach($product->specifications as $spec)
                                <li style="margin-bottom: 0.3rem;">{{ $spec }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        @if($product->features && count($product->features) > 0)
                        <div style="text-align: left; margin: var(--spacing-md) 0;">
                            <strong>Keunggulan:</strong>
                            <ul style="margin-top: var(--spacing-sm); padding-left: var(--spacing-md); font-size: 0.9rem;">
                                @foreach($product->features as $feature)
                                <li style="margin-bottom: 0.3rem;">{{ $feature }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20info%20tentang%20{{ urlencode($product->name) }}%20({{ urlencode($product->price) }})" 
                           class="btn btn-primary" 
                           target="_blank"
                           style="margin-top: var(--spacing-md); width: 100%;">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        <div style="text-align: center; margin-top: var(--spacing-xl); padding: var(--spacing-xl); background: var(--glass-bg); border-radius: var(--radius-lg); backdrop-filter: blur(10px);">
            <h3 style="margin-bottom: var(--spacing-md);">Butuh Paket Custom?</h3>
            <p style="margin-bottom: var(--spacing-lg);">Kami dapat menyesuaikan spesifikasi sesuai kebutuhan bisnis Anda.</p>
            <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20paket%20custom." 
               class="btn btn-primary" 
               target="_blank">
                Konsultasi Custom Package
            </a>
        </div>
    </div>
</section>
@endsection
