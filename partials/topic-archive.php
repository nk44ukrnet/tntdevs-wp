<?php get_header(); ?>
<main class="studio editorial">
    <div class="wrap-t">
        <nav class="crumb" aria-label="Breadcrumb">
            <a href="<?= esc_url(home_url('/')) ?>">Home</a> / <a href="<?= esc_url(tnt_link('insights')) ?>">Insights</a>
        </nav>
        <header class="story-head"><small>Insights</small><h1><?php single_cat_title(); ?></h1></header>
        <div class="journal-layout journal-index">
            <?php get_template_part('partials/topics'); ?>
            <?php global $wp_query; tnt_article_results($wp_query); ?>
        </div>
    </div>
</main>
<footer class="wrap-t end-t">© <?= esc_html(wp_date('Y')) ?> TNTdevs <?php the_privacy_policy_link(); ?> <a href="#top">Back to top ↑</a></footer>
</div>
<?php wp_footer(); ?>
</body></html>
