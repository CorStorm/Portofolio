<?php $all = array_merge(...array_column($skills, 'items')); ?>
<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        <?php for ($r = 0; $r < 2; $r++): foreach ($all as $s): ?>
            <span class="marquee-item"><i class="bi bi-code-slash me-2"></i><?= e($s) ?></span>
        <?php endforeach; endfor; ?>
    </div>
</div>
