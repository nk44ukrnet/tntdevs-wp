    <section id="contact"><div class="wrap-t split">
        <div><small>Contact</small><h2><?= esc_html(tnt_home('contact_heading')) ?></h2>
            <a href="mailto:<?= esc_attr(tnt_option('contact_email')) ?>"><?= esc_attr(tnt_option('contact_email')) ?></a>
            <?php if ($calendar = tnt_option('calendly')): ?>
                <p><a target="_blank" rel="noopener noreferrer" href="<?= esc_url($calendar) ?>">Book a call ↗</a></p>
            <?php endif ?>
            <?php foreach ((array)(tnt_option('social_links') ?: []) as $social): ?>
                <p><a target="_blank" rel="noopener noreferrer" href="<?= esc_url($social['url']) ?>"><?= esc_html($social['network']) ?> ↗</a></p>
            <?php endforeach ?>
        </div>
        <div class="tnt-inquiry">
            <?php if ($form = tnt_inquiry_form()): ?>
                <p class="privacy-note">I’ll use your details to respond to your enquiry. <?php the_privacy_policy_link(); ?></p>
                <?= do_shortcode('[contact-form-7 id="'.$form->ID.'"]') ?>
            <?php else: ?>
                <p>Please email me directly to discuss your project.</p>
            <?php endif ?>
        </div>
    </div></section>
