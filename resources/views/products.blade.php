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
        @foreach($groupedProducts as $mainCategory => $categories)
            <!-- Main Category Section -->
            <div class="main-category-section" style="margin-bottom: var(--spacing-2xl);">
                <div class="category-header" style="text-align: center; margin-bottom: var(--spacing-xl);">
                    <h2 class="section-title gradient-text">
                        @if($mainCategory == 'hardware')
                            🖥️ Produk Hardware
                        @else
                            💻 Produk Software
                        @endif
                    </h2>
                    <p class="section-subtitle">
                        @if($mainCategory == 'hardware')
                            Perangkat keras berkualitas untuk kebutuhan bisnis Anda
                        @else
                            Solusi software untuk meningkatkan efisiensi bisnis
                        @endif
                    </p>
                </div>

                @foreach($categories as $category => $categoryProducts)
                    <!-- Subcategory Section -->
                    @if($mainCategory == 'software' && $category == 'software')
                        <!-- Software Packages (Pricing Table Style) -->
                        <section id="{{ $category }}" class="category-section" style="margin-bottom: var(--spacing-2xl);">
                            <div class="category-header">
                                <h3 class="category-title">Pilihan Paket Software</h3>
                                <p class="category-description">Pilih paket sesuai skala bisnis — dari kios kecil hingga enterprise.</p>
                            </div>
                            
                            <div class="pricing-grid">
                                @foreach($categoryProducts->sortBy('order') as $product)
                                <div class="pricing-card {{ $product->is_featured ? 'popular' : '' }}">
                                    @if($product->is_featured)
                                    <div class="popular-badge">Populer</div>
                                    @endif
                                    
                                    <div class="pricing-header">
                                        <h3 class="pricing-title">{{ $product->name }}</h3>
                                        <div class="pricing-price">{{ $product->price }}</div>
                                        @if($product->description)
                                        <p class="pricing-desc">{{ $product->description }}</p>
                                        @endif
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
                    @else
                        <!-- Hardware/Other Products (Card Style) -->
                        <section id="{{ $category }}" class="category-section" style="margin-bottom: var(--spacing-2xl);">
                            <div class="category-header">
                                <h3 class="category-title">
                                    @if($category == 'pos') POS System
                                    @elseif($category == 'minipc') Mini PC
                                    @elseif($category == 'cctv') CCTV & Security
                                    @elseif($category == 'peripheral') Peripheral
                                    @elseif($category == 'kasir') Software Kasir
                                    @elseif($category == 'inventory') Software Inventory
                                    @elseif($category == 'accounting') Software Accounting
                                    @elseif($category == 'custom') Custom Application
                                    @else {{ ucfirst($category) }}
                                    @endif
                                </h3>
                            </div>
                            
                            <div class="products-grid">
                                @foreach($categoryProducts->sortBy('order') as $product)
                                <div class="product-card fade-in" style="text-align: center; padding: var(--spacing-xl);">
                                    <div class="product-image" style="margin-bottom: var(--spacing-md); background: transparent; height: auto; min-height: 150px;">
                                        @if($product->image)
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" style="max-height: 150px; width: auto; border-radius: var(--radius-md);">
                                        @else
                                        <div class="placeholder-image" style="width: 100px; height: 100px; margin: 0 auto; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--primary-start); color: white; font-size: 2rem;">
                                            <span>{{ substr($product->name, 0, 1) }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <h3 class="product-title">{{ $product->name }}</h3>
                                    @if($product->description)
                                    <p class="product-description">{{ $product->description }}</p>
                                    @endif
                                    
                                    <div style="margin: var(--spacing-md) 0;">
                                        <p class="product-price" style="color: var(--primary); font-weight: 600; font-size: 1.25rem;">{{ $product->price }}</p>
                                    </div>
                                    
                                    @if($product->specifications)
                                    <div style="text-align: left; margin-top: var(--spacing-md);">
                                        <strong>Spesifikasi:</strong>
                                        <ul style="margin-top: var(--spacing-sm); padding-left: var(--spacing-md); color: var(--text-muted);">
                                            @foreach(array_slice($product->specifications, 0, 4) as $spec)
                                            <li style="margin-bottom: 0.5rem;">{{ $spec }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                    
                                    <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20tertarik%20dengan%20produk%20{{ $product->name }}" 
                                       class="btn btn-primary" 
                                       style="margin-top: var(--spacing-md); width: 100%;">
                                        Pesan via WhatsApp
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach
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
