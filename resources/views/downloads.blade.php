@extends('layouts.app')

@section('title', 'Support & Downloads - Akenpro')
@section('meta_description', 'Download dokumentasi, utility, dan driver untuk produk Akenpro. Gratis dan mudah diakses.')

@section('content')
<!-- Hero Section -->
<section class="hero" style="padding: var(--spacing-2xl) 0;">
    <div class="hero-content" style="text-align: center;">
        <p class="hero-subtitle">📥 Support & Downloads</p>
        <h1 class="hero-title">Download Center</h1>
        <p class="hero-description">
            Unduh dokumentasi, utility, dan driver untuk produk Akenpro.<br>
            Semua file gratis dan mudah diakses.
        </p>
    </div>
</section>

<!-- Downloads Section -->
<section class="section">
    <div class="container">
        @foreach(['documentation' => ['title' => '📄 Dokumentasi', 'desc' => 'Manual, panduan, dan tutorial produk'], 'utility' => ['title' => '🛠️ Utility', 'desc' => 'Software tools dan konfigurasi'], 'driver' => ['title' => '💿 Driver', 'desc' => 'Driver untuk printer, scanner, dan perangkat lainnya']] as $category => $info)
            @if(isset($downloadsByCategory[$category]) && $downloadsByCategory[$category]->count() > 0)
            <div class="category-section" style="margin-bottom: var(--spacing-2xl);">
                <div class="category-header" style="margin-bottom: var(--spacing-xl);">
                    <h2 class="section-title gradient-text">{{ $info['title'] }}</h2>
                    <p class="section-subtitle">{{ $info['desc'] }}</p>
                </div>

                <div class="downloads-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: var(--spacing-lg);">
                    @foreach($downloadsByCategory[$category]->sortBy('order') as $download)
                    <div class="download-card" style="background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: var(--radius-lg); padding: var(--spacing-xl); backdrop-filter: blur(10px); transition: all var(--transition-normal);">
                        <div style="display: flex; align-items: start; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
                            <div class="file-icon" style="width: 50px; height: 50px; border-radius: var(--radius-md); background: linear-gradient(135deg, var(--primary-start), var(--primary-end)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.25rem; flex-shrink: 0;">
                                {{ $download->file_extension }}
                            </div>
                            
                            <div style="flex: 1; min-width: 0;">
                                <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.25rem;">
                                    {{ $download->title }}
                                </h3>
                                
                                <div style="display: flex; gap: var(--spacing-sm); flex-wrap: wrap; font-size: 0.875rem; color: var(--text-muted);">
                                    @if($download->version)
                                    <span style="background: var(--bg-lighter); padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                        v{{ $download->version }}
                                    </span>
                                    @endif
                                    <span>{{ $download->formatted_file_size }}</span>
                                    <span>•</span>
                                    <span>{{ $download->download_count }} downloads</span>
                                </div>
                            </div>
                        </div>

                        @if($download->description)
                        <p style="color: var(--text-secondary); margin-bottom: var(--spacing-md); line-height: 1.6;">
                            {{ $download->description }}
                        </p>
                        @endif

                        <div style="display: flex; gap: var(--spacing-sm); align-items: center; justify-content: space-between; padding-top: var(--spacing-md); border-top: 1px solid var(--glass-border);">
                            <div style="font-size: 0.875rem; color: var(--text-muted);">
                                @if($download->product)
                                <span>Untuk: <strong>{{ $download->product->name }}</strong></span>
                                @endif
                                @if($download->release_date)
                                <br><span>Rilis: {{ $download->release_date->format('d M Y') }}</span>
                                @endif
                            </div>
                            
                            <a href="{{ route('downloads.file', $download->id) }}" 
                               class="btn btn-primary" 
                               style="white-space: nowrap;">
                                <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    Download
                                </span>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

        @if($downloads->count() === 0)
        <div style="text-align: center; padding: var(--spacing-2xl); background: var(--glass-bg); border-radius: var(--radius-lg); backdrop-filter: blur(10px);">
            <div style="font-size: 4rem; margin-bottom: var(--spacing-md);">📦</div>
            <h3 style="margin-bottom: var(--spacing-sm);">Belum Ada File</h3>
            <p style="color: var(--text-muted);">File download akan segera tersedia.</p>
        </div>
        @endif

        <!-- Help Section -->
        <div style="margin-top: var(--spacing-2xl); text-align: center; padding: var(--spacing-xl); background: var(--glass-bg); border-radius: var(--radius-lg); backdrop-filter: blur(10px);">
            <h3 style="margin-bottom: var(--spacing-md);">Butuh Bantuan?</h3>
            <p style="margin-bottom: var(--spacing-lg); color: var(--text-secondary);">
                Tidak menemukan file yang Anda cari? Hubungi tim support kami.
            </p>
            <div style="display: flex; gap: var(--spacing-md); justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('contact') }}" class="btn btn-primary">
                    Hubungi Support
                </a>
                <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20butuh%20bantuan%20download." 
                   class="btn btn-secondary" 
                   target="_blank">
                    Chat WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.download-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary);
    box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
}

@media (max-width: 768px) {
    .downloads-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection
