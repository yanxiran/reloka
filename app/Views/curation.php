<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$steps = [
    ['01', 'bag', 'Seleksi awal', 'Kami memilih item berdasarkan material, potongan, relevansi gaya, dan potensi usia pakainya. Pakaian dengan kerusakan berat atau material yang sudah rapuh tidak dilanjutkan.', ['Siluet tetap relevan', 'Material masih layak', 'Tidak ada kerusakan struktural']],
    ['02', 'shield', 'Inspeksi menyeluruh', 'Setiap bagian diperiksa di bawah pencahayaan terang—mulai dari kerah, jahitan, kancing, ritsleting, lapisan dalam, hingga area yang paling sering bergesekan.', ['Noda dan perubahan warna', 'Jahitan dan kelengkapan', 'Fungsi kancing dan ritsleting']],
    ['03', 'pen', 'Pengukuran & grading', 'Ukuran label sering berbeda antar merek dan era. Karena itu, kami mengukur pakaian secara manual lalu menentukan grade kondisi berdasarkan standar yang sama.', ['Ukuran aktual dicatat', 'Kondisi diberi grade', 'Kekurangan didokumentasikan']],
    ['04', 'refresh', 'Perawatan ringan', 'Item yang lolos dibersihkan dan dirapikan sesuai karakter materialnya. Kami tidak menyamarkan tanda pemakaian yang penting untuk diketahui pembeli.', ['Dibersihkan sesuai material', 'Uap dan perapian', 'Perbaikan ringan bila aman']],
    ['05', 'box', 'Foto & pengemasan', 'Pakaian difoto dengan warna senatural mungkin, diberi deskripsi yang jujur, lalu dikemas menggunakan material seperlunya agar siap berpindah rumah.', ['Foto aktual produk', 'Deskripsi transparan', 'Kemasan minim material']],
];
?>

<section class="kr-hero">
    <p class="eyebrow green sm">DI BALIK SETIAP PILIHAN</p>
    <h1 class="serif">Cara kami mengkurasi.</h1>
    <p class="lead">Bukan sekadar terlihat bagus. Setiap pakaian melewati lima tahap pemeriksaan agar kondisi, ukuran, dan ceritanya sampai kepadamu dengan jujur.</p>
    <div class="kr-chips">
        <span><?= icon('check', 14) ?> Diperiksa manual</span>
        <span><?= icon('check', 14) ?> Foto produk aktual</span>
        <span><?= icon('check', 14) ?> Grade transparan</span>
    </div>
</section>

<section class="kr-main">
    <div class="kr-banner-wrap">
        <div class="kr-banner" style="background-image:url('<?= base_url('images/curation-hero.png') ?>')">
            <div>
                <p class="eyebrow gold sm">PEMERIKSAAN MANUSIA, BUKAN ALGORITMA</p>
                <p class="serif">Setiap item disentuh, dilihat, dan dinilai langsung oleh tim kurasi kami.</p>
            </div>
        </div>
    </div>

    <div class="kr-wrap">
        <p class="eyebrow green sm center" style="margin-top:78px">LIMA TAHAP KURASI</p>
        <h2 class="serif center kr-h2">Dari lemari lama ke rumah baru.</h2>

        <?php foreach ($steps as [$no, $ic, $title, $text, $checks]): ?>
            <article class="kr-step">
                <div class="kr-num"><b><?= $no ?></b><span><?= icon($ic, 18) ?></span></div>
                <div class="kr-mid"><h3 class="serif"><?= $title ?></h3><p><?= $text ?></p></div>
                <div class="kr-chk">
                    <h5>YANG KAMI PERIKSA</h5>
                    <ul><?php foreach ($checks as $c): ?><li><i><?= icon('check', 12) ?></i> <?= $c ?></li><?php endforeach; ?></ul>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="kr-grade" id="grade">
    <div class="kr-wrap">
        <p class="eyebrow green sm">PANDUAN KONDISI</p>
        <div class="kr-g-head">
            <h2 class="serif">Grade yang mudah dipahami.</h2>
            <p class="muted">Grade menunjukkan kondisi fisik, bukan nilai gaya. Item Grade B bisa sama menariknya dengan Grade A—bedanya hanya pada tanda pemakaian yang terlihat.</p>
        </div>
        <div class="kr-cards">
            <div class="kr-card a"><span class="gp">GRADE A</span><h3 class="serif">Sangat baik</h3><p>Minim tanda pemakaian. Bentuk, warna, dan fungsi masih terjaga sangat baik.</p><footer>Siap dipakai tanpa catatan berarti</footer></div>
            <div class="kr-card b"><span class="gp">GRADE B</span><h3 class="serif">Baik</h3><p>Ada tanda pemakaian ringan yang tidak mengganggu fungsi dan selalu dijelaskan.</p><footer>Karakter terlihat, fungsi tetap baik</footer></div>
            <div class="kr-card c"><span class="gp">TIDAK LOLOS</span><h3 class="serif">Belum layak</h3><p>Kerusakan struktural, noda berat, bau menetap, atau material yang sudah rapuh.</p><footer>Tidak masuk ke katalog Reloka</footer></div>
        </div>
    </div>
</section>

<section class="kr-pack">
    <div class="kr-pack-img" style="background-image:url('<?= base_url('images/curation-pack.png') ?>')"></div>
    <div class="kr-pack-body">
        <p class="eyebrow gold sm">SAMPAI KE TANGANMU</p>
        <h2 class="serif">Dikemas aman, tanpa berlebihan.</h2>
        <p>Kami menggunakan kemasan yang cukup untuk melindungi pakaian selama perjalanan, tanpa lapisan dekoratif yang langsung menjadi sampah.</p>
        <ul>
            <li><?= icon('check', 14) ?> Kardus atau mailer yang dapat didaur ulang</li>
            <li><?= icon('check', 14) ?> Tanpa gantungan plastik sekali pakai</li>
            <li><?= icon('check', 14) ?> Kartu perawatan dalam jumlah minimum</li>
        </ul>
    </div>
</section>

<section class="kr-final">
    <span class="mint-ic"><?= icon('shield', 22) ?></span>
    <h2 class="serif">Masih tidak sesuai saat tiba?</h2>
    <p class="muted">Jika kondisi barang berbeda dari deskripsi kami, hubungi Reloka Care dalam 2×24 jam setelah paket diterima. Transparansi tetap menjadi tanggung jawab kami.</p>
    <div class="ab-btns center">
        <a href="<?= site_url('koleksi') ?>" class="btn btn-primary">Lihat koleksi terkurasi <?= icon('arrow', 16) ?></a>
        <a href="#" class="btn btn-outline-w">Baca kebijakan retur</a>
    </div>
</section>
<?= $this->endSection() ?>