<?php
$root = get_category_by_slug('insights');
if (!$root) return;
$topics = get_categories(['parent'=>$root->term_id, 'hide_empty'=>true]);
$active = is_category() ? [get_queried_object_id()] : (is_singular('post') ? wp_get_post_categories(get_the_ID()) : []);
?>
<aside class="topic-sidebar">
    <nav aria-label="Article categories">
        <h2>Categories</h2>
        <a href="<?= esc_url(tnt_link('insights')) ?>" <?= is_page('insights') ? 'aria-current="page"' : '' ?>>
            All articles <span><?= (int)$root->count ?></span>
        </a>
        <?php foreach ($topics as $topic): ?>
            <a href="<?= esc_url(get_category_link($topic)) ?>" <?= in_array($topic->term_id,$active,true) ? 'aria-current="'.(is_category() ? 'page' : 'true').'"' : '' ?>>
                <?= esc_html($topic->name) ?><span><?= (int)$topic->count ?></span>
            </a>
        <?php endforeach ?>
    </nav>
</aside>
