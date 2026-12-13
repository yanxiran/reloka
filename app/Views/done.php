<?= $this->extend('layouts/checkout') ?>

<?= $this->section('content') ?>
<section class="stepper-wrap"><?= view('partials/stepper', ['step' => 4]) ?></section>
<main class="container co-main">
    <div class="card done">
        <span class="note-ic big"><?= icon('check', 26) ?></span>
        <h1 class="serif">Terima kasih, <?= esc($order['nama']) ?>!</h1>
        <p class="muted">Pesanan <b><?= esc($order['no']) ?></b> (<?= $order['items'] ?> item) sedang menunggu pembayaran.</p>
        <p class="serif" style="font-size:36px;margin:16px 0"><?= rupiah($order['total']) ?></p>
        <a href="<?= site_url('koleksi') ?>" class="btn btn-primary">Lanjut belanja</a>
    </div>
</main>
<?= $this->endSection() ?>