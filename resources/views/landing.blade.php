@extends('layout.app')

@section('title', 'Halawa & Partners — Luxury Mockup')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
@endsection

@section('content')
    <!-- Header -->
    <header>
        <div class="container nav">
            <div class="brand">
                <!-- <img src="logo.jpg" alt="Logo Halawa & Partners" /> -->
                <span>HALAWA & PARTNERS</span>
            </div>
            <nav class="menu">
                <a href="#beranda">Beranda</a>
                <a href="#layanan">Layanan</a>
                <a href="#artikel">Artikel</a>
                <a href="#kontak">Kontak</a>
            </nav>
            <a class="cta" href="#kontak">
              Konsultasi Gratis
            </a>


        </div>
    </header>

    <!-- Hero -->
    <section id="beranda" class="hero">
        <div class="container hero-inner">
            <div>
                <!-- <span class="badge">Law Firm Hybrid</span> -->
                <h1>Memberikan Pelayanan Hukum dengan Pengalaman lebih dari 30 tahun dan Integritas adalah Kunci bagi kami <br/>dan kami dapat menjadi Mitra Strategis bagi Bisnis anda</h1>
                <!-- <p>Pidana • Perdata • PTUN • Korporasi — dilengkapi platform digital: dashboard kasus, otomatisasi kontrak, reminder izin & pajak.</p> -->
                <!-- <div class="actions">
                    <a class="btn primary" href="#kontak">Konsultasi Gratis</a>
                    <a class="btn ghost" href="#model">Lihat Blueprint</a>
                </div> -->
            </div>
            <!-- Divider (garis pemisah) -->
            <div class="divider"></div>
            <div class="hero-logo">
                <img src="logo-crop.jpg" alt="Logo Halawa & Partners Besar"/>
            </div>
        </div>
    </section>

    <!-- Layanan Inti (B) -->
    <section id="layanan">
  <div class="container">
    <h2 class="section-title">Layanan Inti</h2>
    <p class="section-sub">
      Tiga layer terpadu untuk kebutuhan klien dari hulu ke hilir: hukum substantif, tata kelola bisnis, dan teknologi pendukung.
    </p>
    <div class="grid col-3">

      <!-- Kolom 1 -->
      <div class="card timeline">
        <h3>⚖ Legal Core Services</h3>
        <div class="step">Konsultasi & Pendampingan Hukum <br><small>(kontrak, perdata, pidana bisnis)</small></div>
        <div class="step">Penyelesaian Sengketa & Litigasi <br><small>(PN, PTUN, banding, kasasi)</small></div>
        <div class="step">Kepailitan & Restrukturisasi Usaha <br><small>(PKPU, kurator, restrukturisasi utang)</small></div>
        <div class="step">Hukum Ketenagakerjaan <br><small>(PHK, perjanjian kerja, perselisihan industrial)</small></div>
      </div>

      <!-- Kolom 2 -->
      <div class="card timeline">
        <h3>🏢 Business & Institutional Services</h3>
        <div class="step">Konsultasi Bisnis</div>
        <div class="step">Kontrak & Legalitas Usaha</div>
        <div class="step">Perencanaan Bisnis & Pajak</div>
        <div class="step">
          Institutional & Government Legal Advisory <br>
          <small>(20 tahun staf ahli hukum di beberapa Pemda, pengacara di lembaga non-pemerintahaan)</small>
        </div>
      </div>

      <!-- Kolom 3 -->
      <!-- <div class="card timeline">
        <h3>🖥 Technology Layer</h3>
        <div class="step">Dashboard kasus</div>
        <div class="step">Contract automation (AI)</div>
        <div class="step">Task & reminder (pajak/izin/sidang)</div>
        <div class="step">Secure storage & integrasi eCourt/DJP/OSS</div>
      </div> -->

    </div>
  </div>
</section>


    <!-- Alur Kerja Klien (A) -->
    <section id="alur">
        <div class="container">
            <h2 class="section-title">Alur Kerja Klien</h2>
            <p class="section-sub">Masuk → Diagnosis → Analisa Risiko → Solusi Hybrid → Output Digital.</p>
            <div class="grid col-3">
                <div class="card timeline">
                    <h3>1) Masuk Klien</h3>
                    <div class="step">Klien datang (litigasi/kontrak/izin/pajak/restrukturisasi).</div>
                    <div class="step">Data awal diisi via <em>form digital</em>.</div>
                </div>
                <div class="card timeline">
                    <h3>2) Screening & Diagnosis</h3>
                    <div class="step">Legal Check: status hukum, regulasi, potensi sengketa.</div>
                    <div class="step">Business Check: struktur, keuangan, operasional.</div>
                    <div class="step">Tech Check: tingkat digitalisasi klien.</div>
                </div>
                <div class="card timeline">
                    <h3>3) Analisa & Rekomendasi</h3>
                    <div class="step">Profil risiko terukur (hukum × bisnis × teknologi).</div>
                    <div class="step">Solusi Hybrid + rencana eksekusi & SLA.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Output (C) & Monetisasi (D) -->
    <section id="model">
        <div class="container">
            <h2 class="section-title">Output untuk Klien & Monetisasi</h2>
            <div class="grid col-4" style="margin-bottom:24px">
                <div class="card"><h3>📊 Laporan Digital</h3><p>Akses via aplikasi: status kasus, dokumen, jadwal, KPI.</p></div>
                <div class="card"><h3>🛡 Keamanan Aset</h3><p>Kepastian hukum & efisiensi operasional.</p></div>
                <div class="card"><h3>📈 Data‑Driven</h3><p>Keputusan berbasis ROI vs risiko hukum.</p></div>
                <div class="card"><h3>💸 Efisiensi Biaya</h3><p>Otomatisasi kontrak & monitoring.</p></div>
            </div>

            <div class="grid col-4">
                <div class="card"><h3>🤝 Retainer Hybrid</h3><p>Paket Basic • Pro • Enterprise (legal + advisory + dashboard).</p></div>
                <div class="card"><h3>📁 Project‑Based</h3><p>Litigasi, merger, due diligence, akta notaris.</p></div>
                <div class="card"><h3>🔐 Subscription Tech</h3><p>Akses dashboard, contract automation, reminder hukum.</p></div>
                <div class="card"><h3>🎯 Premium Advisory</h3><p>Investasi, JV, perencanaan pajak & warisan usaha.</p></div>
            </div>
        </div>
    </section>

    <!-- Artikel / Berita Hukum -->
    <section id="artikel">
        <div class="container">
            <h2 class="section-title">Artikel & Berita Hukum</h2>
            <p class="section-sub">Konten edukasi untuk membangun otoritas & SEO.</p>
            <div class="grid col-3">
                @foreach($artikels as $artikel)
                    <div class="article">
                        <h3>{{ $artikel->judul }}</h3>
                        <p>{{ Str::limit($artikel->konten, 100) }}</p>
                        <small>{{ $artikel->tanggal }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Band -->
    <section id="kontak">
        <div class="container">
            <div class="cta-band">
                <h3>Siap mengamankan bisnis Anda dengan pendekatan hybrid?</h3>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a class="btn primary" 
                    href="https://api.whatsapp.com/send?phone=62811667612&text=Nama%3A%20%0AKota%3A%20%0APertanyaan%3A%20" 
                    target="_blank" 
                    rel="noopener noreferrer">
                    Chat WhatsApp
                  </a>
                    <a class="btn ghost" 
                    href="https://api.whatsapp.com/send?phone=62811667612&text=Nama%3A%20%0AKota%3A%20%0APertanyaan%3A%20" 
                    target="_blank" 
                    rel="noopener noreferrer">
                    Konsultasi Gratis
                  </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container footer-cols">
            
            <!-- Logo dan Info -->
            <div>
                <!-- <img src="logo.jpg" alt="Logo kecil" style="height:50px; filter:drop-shadow(0 4px 12px rgba(146,111,52,.25))"/> -->
                <h4>Halawa & Partners — Law Office</h4>
                <p style="margin:10px 0 0;">Medan, Sumatera Utara</p>
            </div>
            
            <!-- Navigasi Horizontal -->
            <div>
                <!-- <h4>Navigasi</h4> -->
                <nav style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                    <a href="#beranda">Beranda</a> |
                    <a href="#layanan">Layanan</a> |
                    <a href="#alur">Alur</a> |
                    <a href="#artikel">Artikel</a>
                </nav>
            </div>
            
            
            <!-- Kontak -->
             <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->

            <div>
              <h4>Kontak</h4>
              <p>
                📞 <a href="https://wa.me/62811667612" target="_blank" rel="noopener noreferrer">
                  +62811-667-612
                </a><br/>

                <!-- Instagram -->
                <a href="https://instagram.com/hnp.lawyers" class="instagram-link" target="_blank" rel="noopener noreferrer">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="white" style="vertical-align:middle; margin-right:6px;">
                    <path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 2 .2 2.5.4.6.2 1 .4 1.5.9.5.5.7.9.9 1.5.2.5.3 1.3.4 2.5.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.2 2-.4 2.5-.2.6-.4 1-0.9 1.5-.5.5-.9.7-1.5.9-.5.2-1.3.3-2.5.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-2-.2-2.5-.4-.6-.2-1-.4-1.5-.9-.5-.5-.7-.9-.9-1.5-.2-.5-.3-1.3-.4-2.5-.1-1.3-.1-1.7-.1-4.9s0-3.6.1-4.9c.1-1.2.2-2 .4-2.5.2-.6.4-1 0.9-1.5.5-.5.9-.7 1.5-.9.5-.2 1.3-.3 2.5-.4C8.4 2.2 8.8 2.2 12 2.2m0-2.2C8.7 0 8.3 0 7 .1 5.7.2 4.6.4 3.7.8 2.8 1.2 2.1 1.7 1.4 2.4.7 3.1.2 3.8-.2 4.7c-.4.9-.6 2-.7 3.3C-.9 9.3-1 9.7-1 13s0 3.7.1 5c.1 1.3.3 2.4.7 3.3.4.9.9 1.6 1.6 2.3.7.7 1.4 1.2 2.3 1.6.9.4 2 .6 3.3.7 1.3.1 1.7.1 5 .1s3.7 0 5-.1c1.3-.1 2.4-.3 3.3-.7.9-.4 1.6-.9 2.3-1.6.7-.7 1.2-1.4 1.6-2.3.4-.9.6-2 .7-3.3.1-1.3.1-1.7.1-5s0-3.7-.1-5c-.1-1.3-.3-2.4-.7-3.3-.4-.9-.9-1.6-1.6-2.3-.7-.7-1.4-1.2-2.3-1.6-.9-.4-2-.6-3.3-.7C15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4zm0 10.2a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                  </svg>
                  @hnp.lawyers
                </a><br/>

                🕘 Senin–Jumat 09.00–17.00
              </p>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="copy">
            © 2025 Halawa & Partners. All rights reserved.
        </div>
    </footer>

    <script>
        // Smooth scroll behavior for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Header background change on scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(0, 0, 0, 0.98)';
                header.style.backdropFilter = 'saturate(120%) blur(15px)';
            } else {
                header.style.background = 'rgba(0, 0, 0, 0.95)';
                header.style.backdropFilter = 'saturate(120%) blur(10px)';
            }
        });

        // Add fade-in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        }, observerOptions);

        // Observe all cards and sections
        document.querySelectorAll('.card, .article, section').forEach(el => {
            observer.observe(el);
        });
    </script>

@endsection