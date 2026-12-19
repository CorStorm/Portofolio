<section id="contact" class="sec">
    <div class="wrap sec__grid">
        <header class="sec__head">
            <h2><?= e(ui('contact_title')) ?></h2>
            <p><?= e(ui('contact_sub')) ?></p>
        </header>
        <div class="sec__body contact">
            <?php if (!empty($profile['email'])): ?>
                <p class="contact__mail"><span><?= e(ui('email_label')) ?></span><a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></p>
            <?php endif; ?>
            <?php $fsAction = STATIC_BUILD ? str_replace('/ajax/', '/', (string) ($profile['contact_endpoint'] ?? '')) : ''; ?>
            <form id="contactForm" class="form" novalidate<?= $fsAction ? ' action="' . e($fsAction) . '" method="POST"' : '' ?>>
                <?php if (!STATIC_BUILD): ?><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><?php else: ?>
                <input type="hidden" name="_captcha" value="false">
                <input type="hidden" name="_subject" value="Nieuw bericht via portfolio">
                <input type="hidden" name="_template" value="table"><?php endif; ?>
                <!-- Honeypot: hidden for humans -->
                <div class="hp" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <div class="form__row">
                    <div class="field">
                        <label for="cName"><?= e(ui('f_name')) ?></label>
                        <input type="text" id="cName" name="name" required minlength="2" maxlength="80" autocomplete="name">
                        <span class="field__err" role="alert"></span>
                    </div>
                    <div class="field">
                        <label for="cEmail"><?= e(ui('f_email')) ?></label>
                        <input type="email" id="cEmail" name="email" required maxlength="160" autocomplete="email">
                        <span class="field__err" role="alert"></span>
                    </div>
                </div>
                <div class="field">
                    <label for="cMessage"><?= e(ui('f_message')) ?></label>
                    <textarea id="cMessage" name="message" rows="5" required minlength="10" maxlength="2000"></textarea>
                    <span class="field__err" role="alert"></span>
                </div>
                <button type="submit" class="btn btn--accent" id="cSubmit"><span><?= e(ui('f_send')) ?></span><?= icon('arrow-right') ?></button>
            </form>
        </div>
    </div>
</section>
