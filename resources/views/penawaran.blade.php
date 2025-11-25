@extends('layouts.app')

@section('title', 'Permintaan Penawaran - Akenpro')
@section('meta_description', 'Ajukan permintaan penawaran harga untuk kebutuhan IT bisnis Anda. Isi formulir untuk mendapatkan solusi terbaik dari Akenpro.')

@section('content')
<!-- Hero Section -->
<section class="hero" style="padding: 8rem 0 4rem;">
    <div class="hero-content">
        <h1 class="hero-title">Permintaan Penawaran</h1>
        <p class="hero-description">
            Dapatkan penawaran harga terbaik untuk solusi IT bisnis Anda. Silakan isi formulir di bawah ini.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            
            <!-- Info Card -->
            <div class="service-card fade-in" style="margin-bottom: var(--spacing-xl); text-align: center;">
                <div class="service-icon">📝</div>
                <h3 class="service-title">Formulir Penawaran</h3>
                <p style="margin-bottom: var(--spacing-lg);">
                    Mohon lengkapi data berikut agar kami dapat memberikan estimasi biaya dan solusi yang paling tepat untuk kebutuhan Anda. Tim kami akan segera menghubungi Anda setelah formulir diterima.
                </p>
                
                <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="https://forms.gle/yswHtXP4u7SgMoq86" target="_blank" class="btn btn-primary">
                        Buka di Tab Baru ↗
                    </a>
                    <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20minta%20penawaran." target="_blank" class="btn btn-secondary">
                        Chat WhatsApp
                    </a>
                </div>
            </div>

            <!-- Google Form Embed -->
            <div class="service-card fade-in" style="padding: 0; overflow: hidden; background: white;">
                <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSf-yswHtXP4u7SgMoq86/viewform?embedded=true" 
                        width="100%" 
                        height="1200" 
                        frameborder="0" 
                        marginheight="0" 
                        marginwidth="0"
                        style="display: block;">
                    Memuat formulir...
                </iframe>
            </div>

        </div>
    </div>
</section>
@endsection
