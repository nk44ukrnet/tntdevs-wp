<?php $images = $args['images']; ?>
<section class="project-gallery" aria-label="Project screenshots">
    <?php foreach ($images as $index => $image):
        $caption = wp_strip_all_tags(wp_get_attachment_caption($image) ?: '');
        $alt = trim(get_post_meta($image,'_wp_attachment_image_alt',true)) ?: ($caption ?: get_the_title().' screenshot '.($index+1)); ?>
        <a href="<?= esc_url(wp_get_attachment_image_url($image,'full')) ?>" data-caption="<?= esc_attr($caption) ?>" aria-label="<?= esc_attr('Enlarge '.$alt) ?>">
            <?= wp_get_attachment_image($image,'large',false,['alt'=>$alt,'loading'=>$index ? 'lazy' : 'eager']) ?>
            <span aria-hidden="true">⤢</span>
        </a>
    <?php endforeach ?>
</section>
<dialog class="project-viewer" aria-label="Project screenshot viewer">
    <div class="viewer-controls">
        <button type="button" data-zoom aria-label="Zoom in" aria-pressed="false">+</button>
        <button type="button" data-close aria-label="Close gallery" autofocus>×</button>
    </div>
    <div class="viewer-stage" tabindex="0"><img alt=""></div>
    <div class="viewer-nav">
        <button type="button" data-prev aria-label="Previous screenshot">←</button>
        <span aria-live="polite" aria-atomic="true"></span>
        <button type="button" data-next aria-label="Next screenshot">→</button>
    </div>
</dialog>
