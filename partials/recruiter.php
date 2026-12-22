<section class="invert ask">
    <div class="wrap split">
        <div>
            <h2><?= e(ui('recruiter_title')) ?></h2>
            <p><?= e(ui('recruiter_text')) ?></p>
        </div>
        <form id="askForm" action="<?= e(root()) ?>demos/match/">
            <label for="ask"><?= e(ui('recruiter_label')) ?></label>
            <textarea id="ask" rows="6" maxlength="8000" placeholder="<?= e(ui('recruiter_ph')) ?>"></textarea>
            <button class="btn btn--accent"><?= e(ui('recruiter_cta')) ?></button>
        </form>
    </div>
</section>
