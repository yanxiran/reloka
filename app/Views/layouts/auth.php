<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'Reloka') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- CSS utama Reloka -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <!-- CSS khusus halaman login dan register -->
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>

<body class="auth-body">

    <?= $this->renderSection('content') ?>

    <script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>
</html>