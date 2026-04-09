<!DOCTYPE html>
<html lang="id">
<head>
  @include('components._head') 
</head>
<body class="font-[Poppins] bg-[#F9F9FC]" style="padding-bottom: 0;">

  

    <!--NAVBAR-->
    @include('components._navbar')
    <!--GALERI-->
    @include('components._galeri')
    <!-- INFORMASI TERKINI & AGENDA SEKOLAH -->
    <section class="max-w-[1130px] mx-auto" style="margin-top: 72px;">
        <div class="flex" style="gap: 30px;">
        <!--INFORMASI-->
            @include('components._informasi')
        <!--AGENDA-->
            @include('components._agenda')
           
        </div>
    </section>

    <!-- PETA SEKOLAH -->
            @include('components._peta')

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
                    <span id="modalKategoriBadge" style="background:rgba(69, 12, 228, 0.92); color:white; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; padding:5px 12px; border-radius:50px;"></span>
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
   @include('components._footer')

    <!-- SCRIPTS -->
    @include('components._scripts')
</body>
</html>