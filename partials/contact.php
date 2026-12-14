<section id="contact" class="section">
    <div class="container">
        <header class="section-head reveal">
            <h2><?= e(ui('contact_title')) ?></h2>
            <p><?= e(ui('contact_sub')) ?></p>
        </header>
        <div class="row justify-content-center">
            <div class="col-lg-7 reveal">
                <form id="contactForm" class="glass card-pad needs-validation" novalidate>
                    <?php if (!STATIC_BUILD): ?><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><?php endif; ?>
                    <!-- Honeypot: hidden for humans -->
                    <div class="hp" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <div class="mb-3">
                        <label for="cName" class="form-label"><?= e(ui('f_name')) ?></label>
                        <input type="text" class="form-control form-control-lg" id="cName" name="name" required minlength="2" maxlength="80" autocomplete="name">
                    </div>
                    <div class="mb-3">
                        <label for="cEmail" class="form-label"><?= e(ui('f_email')) ?></label>
                        <input type="email" class="form-control form-control-lg" id="cEmail" name="email" required maxlength="160" autocomplete="email">
                    </div>
                    <div class="mb-4">
                        <label for="cMessage" class="form-label"><?= e(ui('f_message')) ?></label>
                        <textarea class="form-control form-control-lg" id="cMessage" name="message" rows="5" required minlength="10" maxlength="2000"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4 btn-glow" id="cSubmit">
                        <i class="bi bi-send-fill me-2"></i><span><?= e(ui('f_send')) ?></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
