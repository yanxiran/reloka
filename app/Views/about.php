<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO -->
<section class="ab-hero">
    <div class="ab-hero-text">
        <p class="eyebrow green sm">TENTANG RELOKA</p>
        <h1 class="serif">Pakaian baik layak mendapat cerita kedua.</h1>
        <p class="ab-lead">Reloka hadir untuk mempertemukan pakaian preloved berkualitas dengan orang baru yang akan memakainya lagi—lebih lama, lebih bermakna.</p>
        <div class="ab-btns">
            <a href="<?= site_url('koleksi') ?>" class="btn btn-primary btn-sm">Jelajahi koleksi <?= icon('arrow', 14) ?></a>
            <a href="#standar" class="ab-link">Cara kami mengkurasi <?= icon('chev-right', 14) ?></a>
        </div>
    </div>
    <div class="ab-hero-img" style="background-image:url('<?= base_url('images/about.png') ?>')">
        <div class="ab-quote">
            <p class="serif">“Bukan sekadar lama. Dipilih untuk kembali dicintai.”</p>
            <span>EST. 2024 · JAKARTA</span>
        </div>
    </div>
</section>

<!-- KENAPA -->
<section class="ab-why">
    <div class="ab-wrap ab-why-grid">
        <div>
            <p class="eyebrow green sm">KENAPA KAMI ADA</p>
            <h2 class="serif">Lemari penuh, tetapi selalu merasa tak punya baju?</h2>
        </div>
        <div class="ab-why-text">
            <p>Industri pakaian bergerak sangat cepat. Banyak pakaian bagus berhenti dipakai jauh sebelum kualitasnya habis, sementara kita terus didorong untuk membeli yang baru.</p>
            <p>Reloka memilih jalan yang lebih pelan. Kami mengkurasi pakaian satu per satu, memeriksa kondisinya dengan jujur, lalu menghadirkannya kembali dengan konteks yang jelas.</p>
            <p class="serif ab-italic">Kami percaya gaya personal tidak harus mengorbankan bumi—atau dompet.</p>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="ab-stats">
    <div class="ab-wrap ab-stats-grid">
        <div><strong class="serif">2.400+</strong><span>PAKAIAN DIRELOKASI</span></div>
        <div><strong class="serif">92%</strong><span>LOLOS KURASI KUALITAS</span></div>
        <div><strong class="serif">4,9/5</strong><span>RATA-RATA KEPUASAN</span></div>
        <div><strong class="serif">31</strong><span>KOTA TUJUAN BARU</span></div>
    </div>
</section>

<!-- STANDAR -->
<section class="ab-std" id="standar">
    <div class="ab-wrap">
        <p class="eyebrow green sm">STANDAR RELOKA</p>
        <h2 class="serif">Kami tidak menjual semua yang datang.</h2>
        <p class="ab-std-sub">Setiap item melalui proses yang sama agar apa yang kamu lihat sesuai dengan apa yang kamu terima.</p>

        <div class="ab-cards">
            <div class="ab-card">
                <div class="ab-card-top"><span class="mint-ic sm"><?= icon('shield', 18) ?></span><i class="serif">01</i></div>
                <h3 class="serif">Diperiksa satu per satu</h3>
                <p>Material, jahitan, noda, dan fungsi diperiksa langsung oleh tim kurasi.</p>
            </div>
            <div class="ab-card">
                <div class="ab-card-top"><span class="mint-ic sm"><?= icon('check', 18) ?></span><i class="serif">02</i></div>
                <h3 class="serif">Dinilai dengan jujur</h3>
                <p>Grade kondisi dan catatan kekurangan ditampilkan apa adanya, tanpa kejutan.</p>
            </div>
            <div class="ab-card">
                <div class="ab-card-top"><span class="mint-ic sm"><?= icon('box', 18) ?></span><i class="serif">03</i></div>
                <h3 class="serif">Disiapkan untuk dipakai</h3>
                <p>Dibersihkan, dirapikan, dan dikemas dengan material seminimal mungkin.</p>
            </div>
        </div>
    </div>
</section>

<!-- RELOKASI -->
<section class="ab-split">
    <div class="ab-split-img" style="background-image:url('<?= base_url('images/reloka.png') ?>')"></div>
    <div class="ab-split-body">
        <p class="eyebrow dark sm">RELOKA BERARTI RELOKASI</p>
        <h2 class="serif">Bukan pakaian bekas. Pakaian yang berpindah rumah.</h2>
        <p>Kami memilih kata “relokasi” karena setiap pakaian membawa kualitas, karakter, dan cerita dari pemilik sebelumnya. Tugas kami adalah membantunya menemukan tempat yang tepat berikutnya.</p>
        <div class="ab-two">
            <div class="g"><b>Lebih sedikit limbah</b><span>Memperpanjang usia pakai pakaian yang masih layak.</span></div>
            <div class="o"><b>Lebih banyak karakter</b><span>Gaya unik yang tidak diproduksi secara massal.</span></div>
        </div>
    </div>
</section>

<!-- PRINSIP -->
<section class="ab-prin">
    <div class="ab-wrap">
        <p class="eyebrow green sm center">YANG KAMI PEGANG</p>
        <h2 class="serif center">Tiga prinsip, di setiap pilihan.</h2>
        <div class="ab-prin-grid">
            <div><span class="mint-ic lg"><?= icon('shield', 24) ?></span><h3 class="serif">Jujur</h3><p>Kondisi dijelaskan dengan terbuka, termasuk setiap tanda pemakaian.</p></div>
            <div><span class="mint-ic lg"><?= icon('heart', 24) ?></span><h3 class="serif">Penuh perhatian</h3><p>Dari kurasi hingga kemasan, setiap langkah dikerjakan dengan kepedulian.</p></div>
            <div><span class="mint-ic lg"><?= icon('refresh', 24) ?></span><h3 class="serif">Sirkular</h3><p>Pilihan baik adalah yang terus dipakai, bukan sekadar terus diproduksi.</p></div>
        </div>

        <div class="ab-cta">
            <p class="eyebrow gold sm">GILIRANMU MENEMUKAN CERITA BARU</p>
            <h2 class="serif">Temukan pakaian yang terasa seperti memang dibuat untukmu.</h2>
            <p>Satu pilihan lebih sadar hari ini bisa membuat pakaian baik dipakai bertahun-tahun lagi.</p>
            <div class="ab-btns center">
                <a href="<?= site_url('koleksi') ?>" class="btn btn-gold btn-sm">Belanja koleksi</a>
                <a href="#" class="btn btn-ghost btn-sm">Titip jual pakaian</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>