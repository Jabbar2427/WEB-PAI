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