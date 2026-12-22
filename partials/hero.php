<?php [$first, $last] = explode(' ', $profile['name'], 2); ?>
<section id="home" class="hero">
    <canvas id="wind" class="hero__wind" aria-hidden="true"></canvas>
    <div class="wrap hero__in">
        <h1 class="hero__name" aria-label="<?= e($profile['name']) ?>"><span class="hero__word" aria-hidden="true"><?= e($first) ?></span><span class="hero__word" aria-hidden="true"><?= e($last) ?></span></h1>
        <div class="hero__text" data-solid>
            <div>
                <p class="hero__role"><?= e(t($profile['role'])) ?></p>
                <p class="hero__intro"><?= e(t($profile['intro'])) ?></p>
            </div>
            <div class="hero__cta">
                <a href="#projects" class="btn btn--accent"><?= e(ui('hero_cta_projects')) ?></a>
                <a href="#contact" class="btn btn--line"><?= e(ui('hero_cta_contact')) ?></a>
            </div>
        </div>
        <div class="gauge" data-solid>
            <label for="bft"><?= e(ui('wind_label')) ?></label>
            <input type="range" id="bft" min="0" max="12" step="1" value="5" autocomplete="off">
            <p><output id="bftOut" for="bft"></output><span id="bftSrc" hidden><span></span></span><button type="button" id="bftLive" hidden><?= e(ui('wind_back')) ?></button></p>
        </div>
    </div>
</section>
