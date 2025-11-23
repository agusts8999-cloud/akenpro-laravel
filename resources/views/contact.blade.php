@extends('layouts.app')

@section('title', 'Hubungi Kami - Akenpro')
@section('meta_description', 'Hubungi Akenpro untuk konsultasi gratis mengenai solusi IT untuk bisnis Anda. Kami siap membantu 24/7 via WhatsApp.')

@section('content')
<!-- Hero Section -->
<section class="hero" style="padding: 8rem 0 4rem;">
    <div class="hero-content">
        <h1 class="hero-title">Hubungi Kami</h1>
        <p class="hero-description">
            Kami siap membantu Anda menemukan solusi IT yang tepat untuk bisnis Anda
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="services section">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto;">
            <!-- Contact Methods -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--spacing-lg); margin-bottom: var(--spacing-2xl);">
                <div class="service-card fade-in" style="text-align: center;">
                    <div class="service-icon">📱</div>
                    <h3 class="service-title">WhatsApp</h3>
                    <p style="margin-bottom: var(--spacing-md);">{{ formatPhone(setting('whatsapp_number')) }}</p>
                    <a href="https://wa.me/{{ setting('whatsapp_number') }}?text=Halo%20Akenpro%2C%20saya%20ingin%20bertanya." 
                       class="btn btn-primary" 
                       target="_blank">
                        Chat Sekarang
                    </a>
                </div>

                <div class="service-card fade-in" style="text-align: center;">
                    <div class="service-icon">📧</div>
                    <h3 class="service-title">Email</h3>
                    <p style="margin-bottom: var(--spacing-md);">{{ setting('email', 'info@akenpro.com') }}</p>
                    <a href="mailto:{{ setting('email', 'info@akenpro.com') }}" 
                       class="btn btn-secondary">
                        Kirim Email
                    </a>
                </div>

                <div class="service-card fade-in" style="text-align: center;">
                    <div class="service-icon">🕐</div>
                    <h3 class="service-title">Jam Operasional</h3>
                    <p style="margin-bottom: var(--spacing-md);">{{ setting('office_hours', 'Senin - Jumat: 09:00 - 17:00') }}</p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary);">WhatsApp 24/7</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="service-card fade-in" style="margin-bottom: var(--spacing-2xl);">
                <h2 class="section-title gradient-text text-center" style="margin-bottom: var(--spacing-lg);">Kirim Pesan</h2>
                <form action="{{ route('contact.submit') }}" method="POST" style="max-width: 600px; margin: 0 auto;">
                    @csrf
                    <div style="margin-bottom: var(--spacing-md);">
                        <label for="name" style="display: block; margin-bottom: var(--spacing-sm); font-weight: 600;">Nama Lengkap *</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required 
                               style="width: 100%; padding: var(--spacing-md); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); background: rgba(255,255,255,0.05); color: var(--text-primary); font-size: 1rem;">
                    </div>

                    <div style="margin-bottom: var(--spacing-md);">
                        <label for="email" style="display: block; margin-bottom: var(--spacing-sm); font-weight: 600;">Email *</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               style="width: 100%; padding: var(--spacing-md); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); background: rgba(255,255,255,0.05); color: var(--text-primary); font-size: 1rem;">
                    </div>

                    <div style="margin-bottom: var(--spacing-md);">
                        <label for="phone" style="display: block; margin-bottom: var(--spacing-sm); font-weight: 600;">Nomor Telepon *</label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               required 
                               style="width: 100%; padding: var(--spacing-md); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); background: rgba(255,255,255,0.05); color: var(--text-primary); font-size: 1rem;">
                    </div>

                    <div style="margin-bottom: var(--spacing-md);">
                        <label for="service" style="display: block; margin-bottom: var(--spacing-sm); font-weight: 600;">Layanan yang Diminati</label>
                        <select id="service" 
                                name="service" 
                                style="width: 100%; padding: var(--spacing-md); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); background: rgba(255,255,255,0.05); color: var(--text-primary); font-size: 1rem;">
                            <option value="">-- Pilih Layanan --</option>
                            <option value="Software Kasir">Software Kasir</option>
                            <option value="Aplikasi Custom">Aplikasi Custom</option>
                            <option value="Perangkat POS">Perangkat POS</option>
                            <option value="CCTV & Instalasi">CCTV & Instalasi</option>
                            <option value="Jaringan & Server">Jaringan & Server</option>
                            <option value="Website WordPress">Website WordPress</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div style="margin-bottom: var(--spacing-lg);">
                        <label for="message" style="display: block; margin-bottom: var(--spacing-sm); font-weight: 600;">Pesan *</label>
                        <textarea id="message" 
                                  name="message" 
                                  required 
                                  rows="5" 
                                  style="width: 100%; padding: var(--spacing-md); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-md); background: rgba(255,255,255,0.05); color: var(--text-primary); font-size: 1rem; resize: vertical;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Kirim via WhatsApp
                    </button>
                </form>
            </div>

            <!-- Office Location -->
            <div class="service-card fade-in" style="margin-bottom: var(--spacing-2xl);">
                <h2 class="section-title gradient-text text-center" style="margin-bottom: var(--spacing-lg);">Lokasi Kantor</h2>
                <div style="text-align: center; margin-bottom: var(--spacing-lg);">
                    <p style="font-size: 1.1rem; line-height: 1.8;">
                        📍 {{ setting('address', 'Jakarta, Indonesia') }}
                    </p>
                </div>
                <div style="text-align: center;">
                    <a href="https://maps.google.com/?q={{ urlencode(setting('address')) }}" 
                       class="btn btn-secondary" 
                       target="_blank">
                        Lihat di Google Maps
                    </a>
                </div>
            </div>

            <!-- FAQ -->
            <div>
                <h2 class="section-title gradient-text text-center" style="margin-bottom: var(--spacing-xl);">Pertanyaan Umum</h2>
                <div style="display: grid; gap: var(--spacing-md);">
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">❓ Apakah ada biaya konsultasi?</h4>
                        <p>Tidak, konsultasi awal kami gratis. Anda bisa menghubungi kami via WhatsApp untuk diskusi kebutuhan Anda.</p>
                    </div>
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">❓ Berapa lama waktu pengerjaan?</h4>
                        <p>Waktu pengerjaan bervariasi tergantung jenis layanan. Untuk servis komputer biasanya 1-3 hari, instalasi CCTV 1-2 hari, dan custom software 2-4 minggu.</p>
                    </div>
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">❓ Apakah ada garansi?</h4>
                        <p>Ya, semua produk dan layanan kami dilengkapi dengan garansi. Garansi bervariasi dari 7 hari hingga 1 tahun tergantung jenis layanan.</p>
                    </div>
                    <div class="service-card fade-in">
                        <h4 style="margin-bottom: var(--spacing-sm);">❓ Bagaimana cara memesan?</h4>
                        <p>Anda bisa langsung menghubungi kami via WhatsApp atau mengisi form di atas. Tim kami akan segera merespons dan membantu proses pemesanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
