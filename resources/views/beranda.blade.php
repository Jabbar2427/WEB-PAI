<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <link href="{{ asset('main.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css" />
    <title> Website Galeri Sekolah</title>
</head>
<body class="font-[Poppins] bg-[#F9F9FC]" style="padding-bottom: 0;">

    <!-- NAVBAR MINIMALIS -->
    <nav id="Navbar" class="max-w-[1130px] mx-auto flex justify-between items-center bg-white rounded-full" style="margin-top: 20px; padding: 10px 12px 10px 20px; box-shadow: 0 2px 16px rgba(0,0,0,0.04);">
        <a href="{{ route('home') }}" class="flex items-center" style="gap: 10px;">
            <img src="{{ asset('assets/images/icons/logo-smk-ah-small.png') }}" alt="Logo" style="height: 34px;" />
            <span class="font-bold" style="font-size: 14px; color: #1A1D26; letter-spacing: -0.3px;">SMK Indonesia Digital</span>
        </a>

        <div class="flex items-center" style="gap: 4px;">
            <a href="{{ route('home') }}#Galeri-Sekolah" class="nav-link">Galeri</a>
            <a href="{{ route('home') }}#Informasi-Terkini" class="nav-link">Informasi</a>
            <a href="{{ route('home') }}#Agenda-Sekolah" class="nav-link">Agenda</a>
            <a href="{{ route('home') }}#Peta-Sekolah" class="nav-link">Peta</a>
            <div style="width: 1px; height: 20px; background: #E8EBF4; margin: 0 8px;"></div>
            @auth
            <a href="{{ url('/admin') }}" class="nav-cta">Dashboard</a>
            @else
            <a href="{{ url('/admin') }}" class="nav-cta">Login</a>
            @endauth
        </div>
    </nav>

    <!-- GALERI KEGIATAN SEKOLAH (CAROUSEL DINAMIS) -->
    <section id="Galeri-Sekolah" style="margin-top: 48px;">
        <div class="max-w-[1130px] mx-auto text-center" style="margin-bottom: 28px;">
            <span class="section-badge">GALERI SEKOLAH</span>
            <h2 class="section-title">Dokumentasi Kegiatan<br>Keagamaan SMK Al-Hafidz</h2>
        </div>

        <div class="main-carousel max-w-[1130px] mx-auto">
            @forelse($galeries as $galery)
                @php
                    $firstFoto = $galery->fotos->first();
                    $postJudul = $galery->post->judul ?? 'Galeri Sekolah';
                    $postUser = $galery->post->user->name ?? 'Admin';
                    $postDate = $galery->created_at->translatedFormat('d F, Y');
                @endphp
                <div class="featured-news-card relative w-full flex shrink-0 overflow-hidden gallery-card group" style="height: 440px; border-radius: 16px; cursor: pointer;"
                    data-judul="{{ $postJudul }}"
                    data-kategori="{{ $galery->post->kategori->judul ?? 'Galeri Sekolah' }}"
                    data-tanggal="{{ $postDate }}"
                    data-user="{{ $postUser }}"
                    data-deskripsi="{{ $galery->post->isi ?? '' }}"
                    data-url="{{ route('post.show', $galery->post) }}"
                    data-foto="{{ $firstFoto ? asset('storage/' . $firstFoto->file) : asset('assets/images/thumbnails/cover.png') }}"
                    data-total-foto="{{ $galery->fotos->count() }}">
                    @if($firstFoto)
                        <img src="{{ asset('storage/' . $firstFoto->file) }}" class="thumbnail absolute w-full h-full object-cover" alt="{{ $postJudul }}" />
                    @else
                        <div class="absolute w-full h-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-500">Tidak ada foto</span>
                        </div>
                    @endif
                    <div class="absolute w-full h-full z-10" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 50%, transparent 100%);"></div>
                    <!-- Overlay Hover tulisan 'Detail' -->
                    <div class="absolute inset-0 bg-black/40 z-20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="bg-[#FF6B18] text-white font-bold px-6 py-3 rounded-full uppercase tracking-wider text-sm shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">Detail</span>
                    </div>
                    <!-- Ikon klik untuk lihat detail (Tetap ada di pojok) -->
                    <div class="absolute top-4 right-4 z-30" style="background: rgba(255,255,255,0.18); backdrop-filter: blur(6px); border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" style="width:18px;height:18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                        </svg>
                    </div>
                    <div class="w-full flex items-end justify-between relative z-20" style="padding: 40px;">
                        <div class="flex flex-col" style="gap: 8px; max-width: 680px;">
                            <span style="color: rgba(255,255,255,0.5); font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">
                                {{ $galery->post->kategori->judul ?? 'Galeri Sekolah' }}
                            </span>
                            <span class="font-bold text-white" style="font-size: 30px; line-height: 1.25;">
                                {{ $postJudul }}
                            </span>
                            <p style="color: rgba(255,255,255,0.45); font-size: 13px;">{{ $postDate }} · Oleh {{ $postUser }}</p>
                        </div>
                        <div class="flex items-center" style="gap: 10px; margin-bottom: 20px;">
                            <button class="button--previous slider-btn" onclick="event.stopPropagation()"><img src="{{ asset('assets/images/icons/arrow.svg') }}" alt="arrow" style="width: 14px; height: 14px;" /></button>
                            <button class="button--next slider-btn rotate-180" onclick="event.stopPropagation()"><img src="{{ asset('assets/images/icons/arrow.svg') }}" alt="arrow" style="width: 14px; height: 14px;" /></button>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Fallback jika belum ada galeri -->
                <div class="featured-news-card relative w-full flex shrink-0 overflow-hidden" style="height: 440px; border-radius: 16px;">
                    <img src="{{ asset('assets/images/thumbnails/cover.png') }}" class="thumbnail absolute w-full h-full object-cover" alt="galeri" />
                    <div class="absolute w-full h-full z-10" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 50%, transparent 100%);"></div>
                    <div class="w-full flex items-end justify-between relative z-20" style="padding: 40px;">
                        <div class="flex flex-col" style="gap: 8px; max-width: 680px;">
                            <span style="color: rgba(255,255,255,0.5); font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">Galeri Sekolah</span>
                            <span class="font-bold text-white" style="font-size: 30px; line-height: 1.25;">
                                Belum Ada Galeri — Tambahkan via Dashboard
                            </span>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- INFORMASI TERKINI & AGENDA SEKOLAH -->
    <section class="max-w-[1130px] mx-auto" style="margin-top: 72px;">
        <div class="flex" style="gap: 30px;">

            <!-- INFORMASI TERKINI (DINAMIS DARI POSTS) -->
            <div id="Informasi-Terkini" class="flex flex-col" style="gap: 24px; width: 66.6%;">
                <div class="flex justify-between items-end">
                    <div>
                        <span class="section-badge" style="text-align: left;">INFORMASI TERKINI</span>
                        <h2 class="section-title" style="text-align: left; font-size: 22px; margin-top: 6px;">Berita & Prestasi Terbaru</h2>
                    </div>
                    <a href="{{ route('home') }}#Informasi-Terkini" class="font-semibold text-[#FF6B18] text-sm hover:underline">Lihat Semua →</a>
                </div>

                <div class="flex" style="gap: 20px;">
                    @forelse($posts->take(2) as $post)
                        @php
                            // Ambil foto pertama dari galeri pertama post ini
                            $thumbnail = null;
                            if ($post->galeries->isNotEmpty()) {
                                $firstGalery = $post->galeries->first();
                                if ($firstGalery->fotos->isNotEmpty()) {
                                    $thumbnail = $firstGalery->fotos->first()->file;
                                }
                            }
                        @endphp
                        <div class="card-news gallery-card group" style="width: 50%; cursor: pointer;"
                            data-judul="{{ $post->judul }}"
                            data-kategori="{{ $post->kategori->judul ?? 'BERITA' }}"
                            data-tanggal="{{ $post->created_at->translatedFormat('d M, Y') }}"
                            data-user="{{ $post->user->name ?? 'Admin' }}"
                            data-deskripsi="{{ $post->isi ?? '' }}"
                            data-url="{{ route('post.show', $post) }}"
                            data-foto="{{ $thumbnail ? asset('storage/' . $thumbnail) : asset('assets/images/thumbnails/th-building.png') }}"
                            data-total-foto="{{ $post->galeries->flatMap->fotos->count() ?? 0 }}">
                            <div class="news-card-inner relative overflow-hidden">
                                <div class="news-thumb relative">
                                    <span class="card-badge z-30">{{ strtoupper($post->kategori->judul ?? 'BERITA') }}</span>
                                    @if($thumbnail)
                                        <img src="{{ asset('storage/' . $thumbnail) }}" class="object-cover w-full h-full news-img" alt="{{ $post->judul }}" />
                                    @else
                                        <img src="{{ asset('assets/images/thumbnails/th-building.png') }}" class="object-cover w-full h-full news-img" alt="{{ $post->judul }}" />
                                    @endif
                                    <!-- Overlay Hover 'Detail' -->
                                    <div class="absolute inset-0 bg-black/40 z-20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <span class="bg-[#FF6B18] text-white font-bold px-4 py-2 rounded-full uppercase tracking-wider text-xs shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">Detail</span>
                                    </div>
                                </div>
                                <div class="flex flex-col" style="gap: 6px; padding: 4px 2px 0;">
                                    <h3 class="font-bold" style="font-size: 14px; line-height: 1.5; color: #1A1D26;">{{ $post->judul }}</h3>
                                    <p class="text-[#A3A6AE]" style="font-size: 12px; margin-top: auto;">{{ $post->created_at->translatedFormat('d M, Y') }}</p>
                                </div>
                            </div>
                            </div>
                        </div>
                    @empty
                        <!-- Fallback jika belum ada post -->
                        <div class="flex items-center justify-center w-full text-[#A3A6AE] font-medium" style="padding: 60px 0; background: #F1F5F9; border-radius: 16px;">
                            Belum ada informasi — Tambahkan post via Dashboard
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- AGENDA SEKOLAH (DINAMIS DARI POSTS) -->
            <div id="Agenda-Sekolah" class="flex flex-col" style="gap: 24px; width: 33.4%;">
                <div>
                    <span class="section-badge" style="text-align: left;">AGENDA SEKOLAH</span>
                    <h2 class="section-title" style="text-align: left; font-size: 22px; margin-top: 6px;">Jadwal Mendatang</h2>
                </div>

                <div class="flex flex-col" style="gap: 12px;">
                    @forelse($posts->skip(2)->take(3) as $post)
                        <a href="{{ route('post.show', $post) }}" class="card">
                            <div class="agenda-card-inner">
                                <div class="agenda-date">
                                    <span class="font-bold" style="font-size: 20px; line-height: 1;">{{ $post->created_at->format('d') }}</span>
                                    <span class="font-semibold" style="font-size: 10px;">{{ strtoupper($post->created_at->translatedFormat('M')) }}</span>
                                </div>
                                <div class="flex flex-col" style="gap: 4px; min-width: 0;">
                                    <h3 class="font-semibold line-clamp-2" style="font-size: 13px; line-height: 1.45; color: #1A1D26;">{{ $post->judul }}</h3>
                                    <p class="text-[#A3A6AE]" style="font-size: 11px;">{{ $post->kategori->judul ?? 'Umum' }}</p>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="flex items-center justify-center text-[#A3A6AE] font-medium" style="padding: 40px 0; background: #F1F5F9; border-radius: 16px; text-align: center; font-size: 13px;">
                            Belum ada agenda
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- PETA SEKOLAH -->
    <section id="Peta-Sekolah" class="max-w-[1130px] mx-auto" style="margin-top: 72px;">
        <div class="text-center" style="margin-bottom: 28px;">
            <span class="section-badge">LOKASI SEKOLAH</span>
            <h2 class="section-title">Peta & Lokasi<br>SMK Al-Hafidz Leuwiliang</h2>
        </div>

        <div class="bg-white overflow-hidden flex" style="border-radius: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid #EEF0F7;">
            <div class="flex flex-col justify-center" style="width: 40%; padding: 48px 40px; gap: 16px;">
                <h3 class="font-bold" style="font-size: 20px; color: #1A1D26;">Kunjungi Kami</h3>
                <p class="text-[#A3A6AE]" style="font-size: 13px; line-height: 1.7;">
                    SMK Al-Hafidz Leuwiliang berlokasi strategis dan mudah dijangkau. Kunjungi kami untuk melihat langsung fasilitas dan lingkungan belajar kami.
                </p>
                <a href="https://maps.google.com/?q=SMK+Al+Hafidz+Leuwiliang" target="_blank" class="nav-cta" style="width: fit-content; margin-top: 8px; display: inline-flex; align-items: center; gap: 6px;">
                    Buka di Google Maps ↗
                </a>
            </div>
            <div style="width: 60%; height: 360px;" class="relative">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3307.728070938201!2d106.63161827410235!3d-6.636816764877295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69d7529a258b63%3A0x25d4e941025584e4!2sSMK%20Al%20Hafidz%20Leuwiliang!5e1!3m2!1sid!2sid!4v1775446448697!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    <!-- MODAL DETAIL FOTO GALERI -->
    <div id="fotoModal" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center;">
        <!-- Overlay -->
        <div id="modalOverlay" style="position:absolute; inset:0; background:rgba(10,12,20,0.75); backdrop-filter:blur(6px);"></div>
        <!-- Card -->
        <div style="position:relative; z-index:10; background:white; border-radius:20px; overflow:hidden; max-width:820px; width:90%; max-height:90vh; display:flex; flex-direction:column; box-shadow:0 24px 60px rgba(0,0,0,0.25);">
            <!-- Foto -->
            <div style="position:relative; width:100%; height:360px; background:#1A1D26; flex-shrink:0; overflow:hidden;">
                <img id="modalFoto" src="" alt="" style="width:100%; height:100%; object-fit:cover;" />
                <div style="position:absolute; inset:0; background:linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 50%);"></div>
                <!-- Badge kategori -->
                <div style="position:absolute; top:16px; left:16px;">
                    <span id="modalKategoriBadge" style="background:rgba(255,107,24,0.92); color:white; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; padding:5px 12px; border-radius:50px;"></span>
                </div>
                <!-- Tombol tutup -->
                <button id="modalClose" style="position:absolute; top:14px; right:14px; background:rgba(255,255,255,0.15); backdrop-filter:blur(4px); border:none; border-radius:50%; width:36px; height:36px; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <!-- Total foto badge -->
                <div id="modalTotalFoto" style="position:absolute; bottom:14px; right:14px; background:rgba(0,0,0,0.5); color:white; font-size:11px; font-weight:600; padding:4px 10px; border-radius:50px; display:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:12px;height:12px;display:inline;margin-right:4px;vertical-align:middle;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M4.5 19.5h15a.75.75 0 00.75-.75V6.75A.75.75 0 0019.5 6H4.5a.75.75 0 00-.75.75v12c0 .414.336.75.75.75z"/></svg>
                    <span id="modalTotalFotoText"></span> Foto
                </div>
            </div>
            <!-- Info -->
            <div style="padding:28px 32px 24px; display:flex; flex-direction:column; gap:12px;">
                <h2 id="modalJudul" style="font-size:20px; font-weight:800; color:#1A1D26; line-height:1.35;"></h2>
                <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:6px; color:#A3A6AE; font-size:12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                        <span id="modalTanggal"></span>
                    </div>
                    <div style="display:flex; align-items:center; gap:6px; color:#A3A6AE; font-size:12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        <span id="modalUser"></span>
                    </div>
                </div>
                <p id="modalDeskripsi" style="font-size:13px; color:#6B7280; line-height:1.7; display:none;"></p>
                <div style="display:flex; gap:10px; margin-top:4px;">
                    <a id="modalLihatDetail" href="#" style="background:#FF6B18; color:white; font-size:13px; font-weight:700; padding:10px 22px; border-radius:50px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                        Lihat Selengkapnya →
                    </a>
                    <button id="modalTutup2" style="background:#F1F5F9; color:#6B7280; font-size:13px; font-weight:600; padding:10px 22px; border-radius:50px; border:none; cursor:pointer;">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer style="margin-top: 80px; border-top: 1px solid #EEF0F7; background: white;">
        <div class="max-w-[1130px] mx-auto flex justify-between items-center" style="padding: 24px 0;">
            <a href="{{ route('home') }}" class="flex items-center" style="gap: 8px;">
                <img src="{{ asset('assets/images/icons/logo-smk-ah-small.png') }}" alt="Logo" style="height: 26px;" />
                <span class="font-semibold text-[#A3A6AE]" style="font-size: 12px;">SMK Indonesia Digital</span>
            </a>
            <p class="text-[#A3A6AE]" style="font-size: 12px;">&copy; {{ date('Y') }} · Uji Kompetensi Keahlian PPLG</p>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <script>
        $('.main-carousel').flickity({
            cellAlign: 'left',
            contain: true,
            prevNextButtons: false,
            pageDots: false,
            autoPlay: 4000,
            wrapAround: true
        });
        var $carousel = $('.main-carousel').flickity();
        $('.button--previous').on('click', function() { $carousel.flickity('previous'); });
        $('.button--next').on('click', function() { $carousel.flickity('next'); });

        // =====================
        // MODAL DETAIL FOTO
        // =====================
        function openModal(card) {
            var judul      = card.getAttribute('data-judul') || '';
            var kategori   = card.getAttribute('data-kategori') || '';
            var tanggal    = card.getAttribute('data-tanggal') || '';
            var user       = card.getAttribute('data-user') || '';
            var deskripsi  = card.getAttribute('data-deskripsi') || '';
            var url        = card.getAttribute('data-url') || '#';
            var foto       = card.getAttribute('data-foto') || '';
            var totalFoto  = parseInt(card.getAttribute('data-total-foto') || '0');

            document.getElementById('modalFoto').src = foto;
            document.getElementById('modalFoto').alt = judul;
            document.getElementById('modalJudul').textContent = judul;
            document.getElementById('modalKategoriBadge').textContent = kategori;
            document.getElementById('modalTanggal').textContent = tanggal;
            document.getElementById('modalUser').textContent = 'Oleh ' + user;
            document.getElementById('modalLihatDetail').href = url;

            var deskEl = document.getElementById('modalDeskripsi');
            var stripped = deskripsi.replace(/<[^>]*>/g, '').trim();
            if (stripped.length > 0) {
                deskEl.textContent = stripped.length > 200 ? stripped.substring(0, 200) + '...' : stripped;
                deskEl.style.display = 'block';
            } else {
                deskEl.style.display = 'none';
            }

            var totalEl = document.getElementById('modalTotalFoto');
            if (totalFoto > 1) {
                document.getElementById('modalTotalFotoText').textContent = totalFoto;
                totalEl.style.display = 'inline-flex';
            } else {
                totalEl.style.display = 'none';
            }

            var modal = document.getElementById('fotoModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('fotoModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        // Klik pada card galeri
        $(document).on('click', '.gallery-card', function() {
            openModal(this);
        });

        // Tutup modal
        document.getElementById('modalClose').addEventListener('click', closeModal);
        document.getElementById('modalTutup2').addEventListener('click', closeModal);
        document.getElementById('modalOverlay').addEventListener('click', closeModal);

        // Tutup dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
    </script>
</body>
</html>