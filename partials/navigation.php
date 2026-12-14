<noscript><style>#tn-toggle{display:none}#tn-links{display:block!important}</style></noscript>
<header class="tn">
    <div class="wrap-t">
        <a class="brand" href="<?= esc_url(home_url('/')) ?>" aria-label="TNTdevs home"><?php get_template_part('partials/brand'); ?></a>
        <button id="tn-toggle" aria-expanded="false" aria-controls="tn-links">Menu</button>
        <nav id="tn-links" aria-label="Main">
        <?php $groups = tnt_sections();
        foreach (['About','Services','Industries','Portfolio','Free Tools','Insights','Pricing'] as $label):
            $slug = sanitize_title($label);
            $url = esc_url(tnt_link($slug));
            if (isset($groups[$label])): ?>
            <details>
                <summary><?= esc_html($label) ?></summary>
                <div class="tn-panel">
                    <a href="<?= $url ?>">Explore <?= esc_html($label) ?> →</a>
                    <?php foreach ($groups[$label] as $title => $description): ?>
                    <a href="<?= esc_url(tnt_link($slug.'/'.sanitize_title($title))) ?>"><?= esc_html($title) ?></a>
                    <?php endforeach ?>
                </div>
            </details>
            <?php else: ?><a href="<?= $url ?>"><?= esc_html($label) ?></a><?php endif;
        endforeach ?>
        </nav>
        <a class="action-t" href="<?= esc_url(tnt_link('contact')) ?>"><?= esc_html(tnt_option('contact_label')) ?> <span aria-hidden="true">↗</span></a>
    </div>
</header>
