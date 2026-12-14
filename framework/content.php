<?php
add_action('init', function () {
    foreach (['portfolio'=>['Portfolio','Project','dashicons-portfolio'],
              'testimonial'=>['Testimonials','Testimonial','dashicons-format-quote']] as $type => [$plural,$single,$icon]) {
        register_post_type($type, [
            'labels'=>['name'=>$plural,'singular_name'=>$single,'add_new_item'=>'Add '.$single],
            'public'=>false, 'show_ui'=>true, 'menu_icon'=>$icon,
            'supports'=>['title','page-attributes','revisions'],
            'rewrite'=>false, 'can_export'=>true
        ]);
    }
}, 5);

add_action('acf/init', function () {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(['page_title'=>'TNTdevs Settings','menu_slug'=>'tnt-settings',
            'capability'=>'manage_options','redirect'=>false,'icon_url'=>'dashicons-admin-settings']);
    }
});

function tnt_defaults() {
    static $data;
    return $data ?? ($data = json_decode(file_get_contents(__DIR__.'/defaults.json'), true));
}

function tnt_value($key, $id, $fallback = '') {
    $value = $id && function_exists('get_field') ? get_field($key, $id) : null;
    return $value === null || $value === false || $value === '' ? $fallback : $value;
}

function tnt_home($key) {
    return tnt_value($key, (int)get_option('page_on_front'), tnt_defaults()['home'][$key] ?? '');
}

function tnt_option($key) {
    return tnt_value($key, 'option', tnt_defaults()['options'][$key] ?? '');
}

function tnt_items($type) {
    $fallback = tnt_defaults()[$type];
    if (!function_exists('get_field')) return $fallback;
    $posts = get_posts(['post_type'=>$type, 'post_status'=>'publish', 'numberposts'=>-1,
        'orderby'=>['menu_order'=>'ASC','ID'=>'ASC']]);
    if (!$posts && !get_option('tnt_managed_'.$type)) return $fallback;
    $items = [];
    foreach ($posts as $post) {
        $item = ['title'=>$post->post_title];
        $keys = $type === 'portfolio' ? ['project_url','description','industry','technologies','screenshot'] : ['quote','rating'];
        foreach ($keys as $key) $item[$key] = tnt_value($key, $post->ID);
        if ($type === 'portfolio' && !$item['screenshot']) {
            $item['screenshot'] = tnt_gallery_ids($post->ID)[0] ?? 0;
        }
        if ($item[$type === 'portfolio' ? 'project_url' : 'quote']) $items[] = $item;
    }
    return $items;
}

add_action('transition_post_status', function ($new, $old, $post) {
    if ($new === 'publish' && in_array($post->post_type, ['portfolio','testimonial'], true)) {
        update_option('tnt_managed_'.$post->post_type, 1);
    }
}, 10, 3);

function tnt_more($path, $label) {
    $url = tnt_link($path);
    if (strpos($url, '#') === false) {
        echo '<p><a href="'.esc_url($url).'">'.esc_html($label).' ↗</a></p>';
    }
}

function tnt_cover($id, $lazy = true) {
    if (has_post_thumbnail($id)) {
        echo get_the_post_thumbnail($id,'large');
        return;
    }
    $gallery = tnt_gallery_ids($id);
    if ($gallery) {
        echo wp_get_attachment_image($gallery[0],'large',false,['class'=>'project-cover']);
        return;
    }
    $art = sanitize_key(get_post_meta($id,'tnt_art',true));
    if (!$art || !is_file(get_theme_file_path("img/editorial-$art.webp"))) return;
    printf('<img src="%s" width="764" height="335" alt="" loading="%s">', esc_url(get_theme_file_uri("img/editorial-$art.webp")), $lazy ? 'lazy' : 'eager');
}

function tnt_cards($entries) {
    if (!$entries) return;
    echo '<div class="reading-grid">';
    foreach ($entries as $entry) {
        echo '<a href="'.esc_url(get_permalink($entry)).'">';
        tnt_cover($entry->ID);
        echo '<div>';
        if ($entry->post_type === 'post' && ($topic = tnt_topic($entry->ID))) echo '<small>'.esc_html($topic->name).'</small>';
        echo '<h2>'.esc_html($entry->post_title).' ↗</h2><p>'.esc_html($entry->post_excerpt).'</p></div></a>';
    }
    echo '</div>';
}

// Match project cards and their editorial pages without hard-coded WordPress IDs.
function tnt_gallery_owner($id) {
    if (get_post_type($id) === 'portfolio') return $id;
    $parent = wp_get_post_parent_id($id);
    if (!$parent || get_post_field('post_name', $parent) !== 'portfolio') return 0;
    $url = get_post_meta($id, 'tnt_external', true);
    if (!$url) return $id;
    static $owners;
    if (!isset($owners)) {
        $owners = [];
        foreach (get_posts(['post_type'=>'portfolio','numberposts'=>-1,'post_status'=>'publish']) as $entry) {
            $owners[untrailingslashit(get_post_meta($entry->ID,'project_url',true))] = $entry->ID;
        }
    }
    return $owners[untrailingslashit($url)] ?? $id;
}

add_filter('acf/location/rule_match/page_template', function ($match,$rule,$screen,$group) {
    if (($group['key'] ?? '') !== 'group_tnt_gallery') return $match;
    $id = (int)($screen['post_id'] ?? 0);
    return $match && $id && tnt_gallery_owner($id);
}, 10, 4);

add_filter('acf/prepare_field/key=field_tnt_project_gallery', function ($field) {
    $id = (int)acf_get_form_data('post_id');
    if ($id && ($owner = tnt_gallery_owner($id)) && $owner !== $id) {
        $field['instructions'] .= ' Leave empty to use the gallery from the linked Portfolio entry.';
    }
    return $field;
});

function tnt_gallery_ids($id) {
    if (!function_exists('get_field') || !($owner = tnt_gallery_owner($id))) return [];
    foreach (array_unique([$id,$owner]) as $source) {
        $ids = array_filter(array_map('absint',(array)get_field('project_gallery',$source,false)));
        if (!$ids) continue;
        _prime_post_caches($ids,false,true);
        $valid = array_filter($ids,static function ($image) {
            return get_post_status($image) !== 'trash' && wp_attachment_is_image($image) && wp_get_attachment_image_url($image,'full');
        });
        if ($valid) return array_values(array_unique($valid));
    }
    return [];
}

function tnt_topic_archive() {
    if (is_tag()) return true;
    if (!is_category()) return false;
    $root = get_category_by_slug('insights');
    return $root && (is_category($root->term_id) || cat_is_ancestor_of($root->term_id,get_queried_object_id()));
}

function tnt_topic($id) {
    $root = get_category_by_slug('insights');
    if ($root) {
        foreach (get_the_category($id) as $term) {
            if ((int)$term->parent === (int)$root->term_id) return $term;
        }
    }
    return null;
}

function tnt_article_args() {
    return ['posts_per_page'=>6, 'orderby'=>['date'=>'DESC','ID'=>'DESC']];
}

add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query() || (!$query->is_category() && !$query->is_tag()) || $query->is_feed()) return;
    $root = get_category_by_slug('insights');
    $id = $query->get_queried_object_id();
    if (!$query->is_tag() && (!$root || ($id !== $root->term_id && !cat_is_ancestor_of($root->term_id,$id)))) return;
    foreach (tnt_article_args() as $key=>$value) $query->set($key,$value);
});

function tnt_article_results($query) {
    echo '<div class="article-results">';
    if ($query->posts) tnt_cards($query->posts);
    else echo '<p>No articles found.</p>';
    $links = paginate_links([
        'current'=>max(1,(int)$query->get('paged')),
        'total'=>(int)$query->max_num_pages,
        'mid_size'=>1, 'end_size'=>1,
        'prev_text'=>'← Previous', 'next_text'=>'Next →',
        'type'=>'list',
    ]);
    if ($links) echo '<nav class="article-pages" aria-label="Article pages">'.$links.'</nav>';
    echo '</div>';
}

function tnt_insights_query() {
    static $articles;
    return $articles ?? ($articles = new WP_Query(tnt_article_args() + [
        'post_type'=>'post', 'category_name'=>'insights',
        'paged'=>max(1,(int)get_query_var('paged')),
        'ignore_sticky_posts'=>true,
    ]));
}

add_action('template_redirect', function () {
    $page = (int)get_query_var('paged');
    if (!is_page('insights') || $page < 2) return;
    if ($page > tnt_insights_query()->max_num_pages) {
        global $wp_query;
        $wp_query->set_404();
        remove_action('template_redirect', 'redirect_canonical');
        status_header(404);
        nocache_headers();
        return;
    }
    add_filter('wpseo_canonical', static function () use ($page) {
        return get_pagenum_link($page, false);
    });
    add_filter('wpseo_title', static function ($title) use ($page) {
        return $title.' – Page '.$page;
    });
}, 5);
