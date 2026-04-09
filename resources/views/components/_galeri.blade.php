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