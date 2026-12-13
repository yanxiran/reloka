<?php $steps = [1 => 'Keranjang', 2 => 'Checkout', 3 => 'Selesai']; ?>
<div class="stepper">
    <?php foreach ($steps as $i => $label): ?>
        <?php $state = $i < $step ? 'done' : ($i === $step ? 'active' : ''); ?>
        <div class="step <?= $state ?>">
            <span class="dot"><?= $state === 'done' ? icon('check', 16) : $i ?></span>
            <span class="lbl"><?= $label ?></span>
        </div>
        <?php if ($i < 3): ?><span class="line <?= $i < $step ? 'on' : '' ?>"></span><?php endif; ?>
    <?php endforeach; ?>
</div>