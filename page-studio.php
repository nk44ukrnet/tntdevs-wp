<?php
/* Template Name: TNTdevs editorial */
get_header();
while (have_posts()): the_post();
    $id = get_the_ID();
    $slug = get_post_field('post_name',$id);
    $parent = wp_get_post_parent_id($id);
    $article = is_singular('post');
    $gallery = tnt_gallery_ids($id);
    $hub = !$article && in_array($slug,['insights','free-tools','portfolio'],true);
?>
<main class="studio editorial">
    <div class="wrap-t">
        <nav class="crumb" aria-label="Breadcrumb">
            <a href="<?= esc_url(home_url('/')) ?>">Home</a>
            <?php if ($article): ?> / <a href="<?= esc_url(tnt_link('insights')) ?>">Insights</a>
            <?php elseif ($parent): ?> / <a href="<?= esc_url(get_permalink($parent)) ?>"><?= esc_html(get_the_title($parent)) ?></a><?php endif ?>
        </nav>
        <?php if ($article): ?>
        <div class="journal-layout">
            <article>
        <?php endif ?>
        <header class="story-head">
            <?php if ($article): ?><small><?= esc_html(get_the_author()==='root' ? tnt_home('name') : get_the_author()) ?> · <?= esc_html(get_the_date()) ?></small><?php endif ?>
            <h1><?php the_title(); ?></h1>
            <?php if (has_excerpt()): ?><p class="lead"><?= esc_html(get_the_excerpt()) ?></p><?php endif ?>
            <?php if (!$hub && !$gallery) tnt_cover($id,false); ?>
        </header>
        <?php if ($gallery) get_template_part('partials/gallery', null, ['images'=>$gallery]); ?>
        <div class="story">
            <?php the_content();
            if ($parent && get_post_field('post_name',$parent)==='free-tools') get_template_part('partials/estimator');
            $external = get_post_meta($id,'tnt_external',true);
            if ($external): ?>
                <a href="<?= esc_url($external) ?>" target="_blank" rel="noopener noreferrer">Visit website ↗</a>
            <?php endif;
            if ($review = get_post_meta($id,'tnt_review',true)): ?>
                <blockquote>“<?= esc_html($review) ?>”<cite>Client feedback on Upwork</cite></blockquote>
            <?php endif;
            if (($related = get_post_meta($id,'tnt_related',true)) && ($service = get_page_by_path($related))) tnt_more($related,'Explore '.get_the_title($service));
            ?>
        </div>
        <?php if ($article): ?>
            <?php the_tags('<nav class="tnt-tags" aria-label="Article tags">', ' ', '</nav>'); ?>
            </article>
            <?php get_template_part('partials/topics'); ?>
        </div>
        <?php endif ?>
        <?php if ($hub):
            if ($slug === 'insights') {
                $articles = tnt_insights_query();
                echo '<div class="journal-layout journal-index">';
                get_template_part('partials/topics');
                tnt_article_results($articles);
                echo '</div>';
            } else {
                tnt_cards(get_pages(['parent'=>$id,'sort_column'=>'menu_order,post_title']));
            }
            if ($slug==='portfolio'): ?>
                <div class="portfolio-cta"><a class="action-t" href="<?= esc_url(tnt_option('upwork')) ?>" target="_blank" rel="noopener noreferrer"><?= esc_html(tnt_option('profile_label')) ?> ↗</a></div>
            <?php endif;
        endif;
        if ($article):
            $topic = tnt_topic($id);
            $next = get_posts(['numberposts'=>3,'category_name'=>$topic ? $topic->slug : 'insights','post__not_in'=>[$id],'orderby'=>['date'=>'DESC','ID'=>'DESC']]);
            if ($next): ?><section class="related-stories"><h2 class="more-title">More insights</h2><?php tnt_cards($next); ?></section><?php endif;
        endif; ?>
    </div>
    <?php if ($slug==='contact'): get_template_part('partials/inquiry'); else: ?>
    <div id="discuss"><div class="wrap-t split">
        <h2><?= esc_html(tnt_home('contact_heading')) ?></h2>
        <div class="actions">
            <a class="action-t" href="<?= esc_url(tnt_link('contact')) ?>">Send a brief ↗</a>
            <?php if ($call=tnt_option('calendly')): ?><a href="<?= esc_url($call) ?>" target="_blank" rel="noopener noreferrer">Book a call ↗</a><?php endif ?>
        </div>
    </div></div>
    <?php endif ?>
</main>
<?php endwhile; ?>
<footer class="wrap-t end-t">© <?= esc_html(wp_date('Y')) ?> TNTdevs <?php the_privacy_policy_link(); ?> <a href="#top">Back to top ↑</a></footer>
</div>
<?php wp_footer(); ?>
</body></html>
