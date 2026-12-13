<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<?php
$login = $mode === 'login';
?>

<div class="auth">

    <!-- PANEL KIRI -->
    <section class="auth-art">

        <div class="auth-art-overlay"></div>

        <div class="auth-art-content">

            <a href="<?= site_url('/') ?>" class="auth-logo">
                reloka
            </a>

            <p class="auth-tag">
                SECOND LIFE, BETTER STYLE
            </p>

            <h1 class="auth-title">
                Thrift terkurasi,<br>
                kondisi transparan.
            </h1>

            <ul class="auth-feats">

                <li>
                    <span class="auth-check">
                        <?= icon('check', 15) ?>
                    </span>
                    <span>Dikurasi &amp; disterilisasi</span>
                </li>

                <li>
                    <span class="auth-check">
                        <?= icon('check', 15) ?>
                    </span>
                    <span>Grade kondisi jelas</span>
                </li>

                <li>
                    <span class="auth-check">
                        <?= icon('check', 15) ?>
                    </span>
                    <span>Panduan ukuran presisi</span>
                </li>

            </ul>

        </div>

        <div class="auth-art-bottom">
            <span>PRELOVED FASHION, A BETTER CHOICE.</span>
        </div>

    </section>


    <!-- PANEL KANAN -->
    <section class="auth-form">

        <div class="auth-card">

            <!-- TAB MASUK DAN DAFTAR -->
            <div class="auth-tabs">

                <a
                    href="<?= site_url('masuk') ?>"
                    class="<?= $login ? 'active' : '' ?>"
                >
                    Masuk
                </a>

                <a
                    href="<?= site_url('daftar') ?>"
                    class="<?= ! $login ? 'active' : '' ?>"
                >
                    Daftar
                </a>

            </div>


            <!-- JUDUL -->
            <div class="auth-heading">

                <h2 class="auth-h">
                    <?= $login
                        ? 'Selamat datang kembali'
                        : 'Mulai cerita keduamu'
                    ?>
                </h2>

                <p class="auth-sub">
                    <?= $login
                        ? 'Masuk untuk melacak pesanan dan menyimpan wishlist-mu.'
                        : 'Daftar untuk menyimpan item favorit dan checkout lebih cepat.'
                    ?>
                </p>

            </div>


            <!-- PESAN ERROR -->
            <?php if (err('form')): ?>

                <div class="auth-alert">
                    <?= icon('warn', 17) ?>
                    <span><?= esc(err('form')) ?></span>
                </div>

            <?php endif; ?>


            <!-- FORM -->
            <form
                method="post"
                action="<?= site_url($login ? 'masuk' : 'daftar') ?>"
                class="auth-form-content"
                novalidate
            >

                <?= csrf_field() ?>


                <!-- EMAIL / WHATSAPP -->
                <div class="auth-field <?= err('identifier') ? 'has-err' : '' ?>">

                    <label for="identifier">
                        Email / Nomor WhatsApp
                    </label>

                    <input
                        class="auth-input"
                        type="text"
                        id="identifier"
                        name="identifier"
                        value="<?= esc(old('identifier')) ?>"
                        placeholder="nama@email.com atau 08..."
                        autocomplete="username"
                        required
                    >

                    <?php if (err('identifier')): ?>

                        <p class="auth-error">
                            <?= icon('warn', 14) ?>
                            <?= esc(err('identifier')) ?>
                        </p>

                    <?php endif; ?>

                </div>


                <!-- PASSWORD -->
                <div class="auth-field <?= err('password') ? 'has-err' : '' ?>">

                    <label for="password">
                        Kata sandi
                    </label>

                    <div class="auth-password">

                        <input
                            class="auth-input"
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 6 karakter"
                            autocomplete="<?= $login ? 'current-password' : 'new-password' ?>"
                            required
                        >

                        <button
                            type="button"
                            class="auth-eye"
                            data-toggle-pass
                            aria-label="Tampilkan kata sandi"
                        >
                            <?= icon('eye', 19) ?>
                        </button>

                    </div>

                    <?php if (err('password')): ?>

                        <p class="auth-error">
                            <?= icon('warn', 14) ?>
                            <?= esc(err('password')) ?>
                        </p>

                    <?php endif; ?>

                </div>


                <!-- INGAT SAYA -->
                <div class="auth-row">

                    <label class="auth-remember">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            checked
                        >

                        <span class="auth-custom-check">
                            <?= icon('check', 12) ?>
                        </span>

                        <span>Ingat saya</span>

                    </label>

                    <a href="#" class="auth-forgot">
                        Lupa kata sandi?
                    </a>

                </div>


                <!-- SUBMIT -->
                <button type="submit" class="auth-submit">

                    <?= $login ? 'Masuk' : 'Daftar' ?>

                </button>

            </form>


            <!-- PEMBATAS -->
            <div class="auth-divider">
                <span>atau</span>
            </div>


            <!-- GOOGLE -->
            <button
                type="button"
                class="auth-google"
                onclick="alert('Login Google belum diaktifkan.')"
            >
                <span class="auth-google-icon">G</span>
                <span>Lanjutkan dengan Google</span>
            </button>


            <!-- SWITCH LOGIN / REGISTER -->
            <p class="auth-switch">

                <?php if ($login): ?>

                    Belum punya akun?

                    <a href="<?= site_url('daftar') ?>">
                        Daftar sekarang
                    </a>

                <?php else: ?>

                    Sudah punya akun?

                    <a href="<?= site_url('masuk') ?>">
                        Masuk
                    </a>

                <?php endif; ?>

            </p>


            <!-- FOOTER CARD -->
            <div class="auth-foot">

                <a href="<?= site_url('/') ?>" class="auth-back">
                    <?= icon('chev-left', 15) ?>
                    Kembali ke beranda
                </a>

                <a href="<?= site_url('/') ?>" class="auth-guest">
                    Lanjut sebagai tamu
                </a>

            </div>


            <!-- KEAMANAN -->
            <p class="auth-safe">
                <?= icon('lock', 15) ?>
                Data-mu aman bersama kami
            </p>

        </div>

    </section>

</div>

<?= $this->endSection() ?>