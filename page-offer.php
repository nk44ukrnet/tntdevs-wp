<?php
/* Template Name: Service or Industry */
get_header();
while (have_posts()): the_post();
    $id = get_the_ID();
    $parent = wp_get_post_parent_id($id);
    $industry = $parent && get_post_field('post_name', $parent) === 'industries';
    $children = get_pages(['parent'=>$id, 'sort_column'=>'menu_order,post_title']);
?>
<main class="studio landing">
    <div class="wrap-t">
        <nav aria-label="Breadcrumb" class="trail">
            <a href="<?= esc_url(home_url('/')) ?>">Home</a>
            <?php if ($parent): ?> / <a href="<?= esc_url(get_permalink($parent)) ?>"><?= esc_html(get_the_title($parent)) ?></a><?php endif ?>
            / <span aria-current="page"><?php the_title(); ?></span>
        </nav>
        <h1><?= $industry ? 'Web design for ' : '' ?><?php the_title(); ?></h1>
        <p class="lead"><?= esc_html(tnt_value('summary',$id)) ?></p>
        <div class="actions">
            <a class="action-t" href="<?= esc_url(home_url('/#contact')) ?>"><?= esc_html(tnt_option('project_label')) ?> ↗</a>
            <a href="<?= esc_url(home_url('/#portfolio')) ?>"><?= esc_html(tnt_option('work_label')) ?> ↗</a>
        </div>
        <?php if (get_post_meta($id,'tnt_art',true) || has_post_thumbnail()): ?>
            <div class="offer-art"><?php tnt_cover($id,false); ?></div>
        <?php endif; the_content(); ?>
        <?php if ($children): ?>
        <div class="directory">
            <?php foreach ($children as $child): ?>
            <a href="<?= esc_url(get_permalink($child)) ?>">
                <h2><?= esc_html($child->post_title) ?> ↗</h2>
                <p><?= esc_html(tnt_value('summary',$child->ID)) ?></p>
            </a>
            <?php endforeach ?>
        </div>
        <?php endif ?>
        <?php foreach (tnt_value('sections',$id) ?: [] as $row):
            if ($row['acf_fc_layout'] === 'content'): ?>
                <section class="split">
                    <h2><?= esc_html($row['heading']) ?></h2>
                    <div><?= wp_kses_post($row['body']) ?></div>
                </section>
            <?php elseif ($row['acf_fc_layout'] === 'image'):
                echo wp_get_attachment_image($row['visual'], 'large');
            elseif ($row['acf_fc_layout'] === 'cta' && !empty($row['button'])):
                $button = $row['button']; ?>
                <a class="action-t" href="<?= esc_url($button['url']) ?>" target="<?= esc_attr($button['target'] ?: '_self') ?>" rel="noopener"><?= esc_html($button['title']) ?></a>
            <?php endif;
        endforeach ?>
        <?php if (tnt_is_service($id)) tnt_service_note($id); ?>
        <?php $path = get_post_meta($id, '_tnt_related_path', true);
        $related = $path ? get_page_by_path($path) : null;
        if ($related && is_post_publicly_viewable($related)): ?>
            <p>Related service · <a href="<?= esc_url(get_permalink($related)) ?>"><?= esc_html(get_the_title($related)) ?> ↗</a></p>
        <?php endif ?>
    </div>
    <div id="discuss"><div class="wrap-t split">
        <h2><?= esc_html(tnt_home('contact_heading')) ?></h2>
        <div class="actions">
            <a class="action-t" href="<?= esc_url(home_url('/#contact')) ?>">Send a brief ↗</a>
            <?php if ($call = tnt_option('calendly')): ?>
                <a href="<?= esc_url($call) ?>" target="_blank" rel="noopener noreferrer">Book a call ↗</a>
            <?php endif ?>
        </div>
    </div></div>
</main>
<?php endwhile; ?>
<footer class="wrap-t end-t">© <?= esc_html(wp_date('Y')) ?> TNTdevs <?php the_privacy_policy_link(); ?> <a href="#top">Back to top ↑</a></footer>
</div>
<?php wp_footer(); ?>
</body></html>
