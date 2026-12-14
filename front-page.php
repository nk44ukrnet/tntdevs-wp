<?php
get_header();
$groups = tnt_sections();
$error = get_query_var('tnt_error');
?>
<main class="studio">
    <section class="intro wrap-t">
        <div>
            <p class="availability"><?= esc_html(tnt_home('availability')) ?></p>
            <h1><?= esc_html(tnt_home('headline')) ?><br><em><?= esc_html(tnt_home('highlight')) ?></em><br><?= esc_html(tnt_home('role')) ?> <span>&amp;</span><br><?= esc_html(tnt_home('specialty')) ?></h1>
            <p class="lead"><?= esc_html(tnt_home('intro')) ?></p>
            <div class="actions">
                <a class="action-t" href="#contact"><?= esc_html(tnt_option('project_label')) ?> <span aria-hidden="true">↗</span></a>
                <a href="#portfolio"><?= esc_html(tnt_option('work_label')) ?> <span aria-hidden="true">↓</span></a>
            </div>
        </div>
        <figure>
            <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><clipPath id="viktor-outline" clipPathUnits="objectBoundingBox"><path d="M0 .80 Q.14 .71 .23 .68 Q.27 .63 .35 .60 L.31 .49 Q.276 .48 .259 .38 Q.255 .34 .294 .36 C.274 .21 .38 .061 .50 .059 C.64 .06 .744 .21 .723 .36 Q.768 .34 .754 .4 Q.739 .49 .704 .494 L.67 .61 Q.779 .63 .824 .706 Q.94 .771 1 .85 V1 H0Z"/></clipPath></defs></svg>
            <div class="portrait<?= tnt_home('portrait') ? ' custom' : '' ?>"><img src="<?= esc_url(tnt_home('portrait') ?: get_theme_file_uri('img/viktor.webp')) ?>" width="400" height="400" fetchpriority="high" alt="<?= esc_html(tnt_home('name')) ?>"></div>
            <svg class="rays" viewBox="0 0 90 94" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round" aria-hidden="true">
                <path d="M9 49 Q14 26 29 6 M30 63 Q50 40 75 30 M44 84 L83 78"/>
            </svg>
            <span class="code" aria-hidden="true">&lt;/&gt;</span>
            <figcaption><?= esc_html(tnt_home('name')) ?>
                <svg viewBox="0 0 95 68" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M89 59Q36 72 13 10M5 33L12 7L37 20"/></svg>
            </figcaption>
        </figure>
    </section>
    <div class="proof"><div class="wrap-t">
        <div><b><?= esc_html(tnt_home('completed')) ?></b> Projects completed</div>
        <div><b><?= esc_html(tnt_home('success')) ?></b> Upwork Job Success</div>
        <div><b><?= esc_html(tnt_home('collaboration')) ?></b> Direct collaboration</div>
    </div></div>
    <section class="wrap-t split" id="services">
        <div><small>Services</small><h2><?= esc_html(tnt_home('services_heading')) ?></h2></div>
        <div><?php foreach ($groups['Services'] as $title => $copy): ?>
            <details id="<?= esc_attr(sanitize_title($title)) ?>">
                <summary><?= esc_html($title) ?></summary>
                <p><?= esc_html($copy) ?></p>
                <?php $link = tnt_link('services/'.sanitize_title($title)); ?>
                <a href="<?= strpos($link,'#') === false ? esc_url($link) : '#contact' ?>"><?= strpos($link,'#') === false ? 'Explore this service' : 'Discuss your project' ?> ↗</a>
            </details>
        <?php endforeach ?></div>
    </section>
    <section class="wash" id="portfolio"><div class="wrap-t">
        <small>Portfolio</small><h2><?= esc_html(tnt_home('work_heading')) ?></h2>
        <div class="projects">
            <?php get_template_part("partials/projects"); ?>
        </div>
        <div class="portfolio-cta"><?php tnt_more('portfolio','Explore project stories'); ?>
            <a class="action-t" href="<?= esc_url(tnt_option('upwork')) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc_html(tnt_option('profile_label')) ?> (opens in a new tab)"><?= esc_html(tnt_option('profile_label')) ?> <span aria-hidden="true">↗</span></a>
        </div>
    </div></section>
    <?php get_template_part('partials/testimonials'); ?>
    <section class="wrap-t split" id="about">
        <div><small>About</small><h2><?= esc_html(tnt_home('about_heading')) ?></h2><?php tnt_more('about','More about me'); ?></div>
        <div><p><?= esc_html(tnt_home('about')) ?></p>
        <p><?= esc_html(tnt_home('about_more')) ?></p></div>
    </section>
    <?php foreach (['Industries','Free Tools'] as $section): ?>
    <section class="wrap-t split" id="<?= esc_attr(sanitize_title($section)) ?>">
        <div><small><?= esc_html($section) ?></small><h2><?= $section === 'Industries' ? esc_html(tnt_home('industries_heading')) : esc_html(tnt_home('tools_heading')) ?></h2>
        <?php if ($section === 'Free Tools'): ?><p><?= esc_html(tnt_home('tools_intro')) ?></p><a href="#contact">Send your brief ↗</a><?php endif ?></div>
        <div><?php foreach ($groups[$section] as $title => $copy): ?>
            <?php $destination = tnt_link(sanitize_title($section).'/'.sanitize_title($title)); ?>
            <article id="<?= esc_attr(sanitize_title($title)) ?>">
                <h3><?php if (strpos($destination, '#') === false): ?>
                    <a href="<?= esc_url($destination) ?>"><?= esc_html($title) ?> ↗</a>
                <?php else: echo esc_html($title); endif ?></h3>
                <p><?= esc_html($copy) ?></p>
            </article>
        <?php endforeach ?></div>
    </section>
    <?php endforeach ?>
    <section class="wrap-t split" id="insights">
        <div><small>Insights</small><h2><?= esc_html(tnt_home('insights_heading')) ?></h2><?php tnt_more('insights','All articles'); ?></div>
        <div><h3><?= esc_html(tnt_home('insight_title')) ?></h3><p><?= esc_html(tnt_home('insight')) ?></p></div>
        <?php tnt_cards(get_posts(['numberposts'=>3,'category_name'=>'insights','orderby'=>['date'=>'DESC','ID'=>'DESC']])); ?>
    </section>
    <section class="wrap-t split" id="pricing">
        <div><small>Pricing</small><h2><?= esc_html(tnt_home('pricing_heading')) ?></h2><?php tnt_more('pricing','How estimates work'); ?></div>
        <div><p><?= esc_html(tnt_home('pricing')) ?></p></div>
    </section>
    <?php get_template_part('partials/inquiry'); ?>
</main>
<footer class="wrap-t end-t">© <?= esc_html(wp_date('Y')) ?> TNTdevs <?php the_privacy_policy_link(); ?> <a href="#top">Back to top ↑</a></footer>
</div>
<?php wp_footer(); ?>
</body></html>
