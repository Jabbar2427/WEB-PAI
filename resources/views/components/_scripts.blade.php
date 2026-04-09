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