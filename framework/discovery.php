<?php
function tnt_is_service($id) {
    $parent = wp_get_post_parent_id($id);
    return $parent && get_post_field('post_name', $parent) === 'services';
}

function tnt_service_note($id) {
    $notes = [
        'wordpress-development' => ['What does a WordPress developer need for an estimate?', 'Send a list of page layouts and one example of the hardest task a visitor needs to complete. For a workshop site, describe who pays, how many seats they can reserve and who receives the confirmation.', 'workshop-seat-booking'],
        'website-redesign' => ['Can I keep my existing URLs during a redesign?', 'Yes. I keep useful addresses where the page purpose stays the same. When two pages merge, I map each old address to the closest relevant destination and test the redirect before launch.', 'redesign-url-map'],
        'figma-to-wordpress' => ['Can my team edit a Figma design in WordPress?', 'Yes. I turn recurring layouts into reusable components. Mark the text, images and links that editors need to change, and include a sample with the longest heading so I can test wrapping on phones.', 'figma-handoff'],
        'wordpress-speed-optimization' => ['How do you measure a WordPress speed improvement?', 'I compare the same URL and device profile before and after a change. I check when the main content appears, whether the layout jumps and whether the menu and contact form still work. Send the slowest page you use, even if the homepage feels fast.', 'slow-wordpress-homepage'],
        'woocommerce-development' => ['How do you check a WooCommerce checkout before launch?', 'I run test orders for the payment and delivery options in scope. For a store selling physical products, that includes checking the shipping total, order status, stock change and confirmation email.', 'woocommerce-test-orders'],
        'custom-wordpress-themes' => ['Should a custom theme use ACF or Gutenberg?', 'Use a shared field for a fact that must stay consistent, such as a price shown on several pages. Use blocks when editors need to rearrange a page. I can combine both approaches in one theme.', 'acf-or-blocks'],
        'ai-website-refinement' => ['Can you work from an AI-generated website draft?', 'Yes. Share a preview and flag the parts you want to keep. I review the content hierarchy, check how the design handles real copy on phones and identify which components need rebuilding for WordPress.', 'ai-website-review'],
        'gsap-website-animations' => ['What should an animation brief include?', 'Send a reference and describe what starts the movement, where it ends and what visitors should understand. I plan a reduced-motion version so people can reach the same content without the effect.', 'animation-brief'],
        'wordpress-maintenance' => ['What should be tested after a plugin update?', 'Start with the actions your business relies on. For a lead generation site, submit an enquiry and check the receiving inbox. For a store, place a test order and compare its status with the payment result.', 'website-maintenance-checklist'],
        'white-label-development' => ['How does a white label WordPress handoff work?', 'Your agency chooses who approves the build and who talks to the client. I work from the agreed designs, collect feedback in one place and show the handoff team how to update recurring content.', 'agency-handoff'],
    ];
    $note = $notes[get_post_field('post_name', $id)] ?? null;
    if (!$note) return;
    [$question, $answer, $slug] = $note;
    $guide = get_page_by_path($slug, OBJECT, 'post');
    ?>
    <section class="split">
        <h2><?= esc_html($question) ?></h2>
        <div><p><?= esc_html($answer) ?></p>
        <?php if ($guide && is_post_publicly_viewable($guide)): ?>
            <a href="<?= esc_url(get_permalink($guide)) ?>"><?= esc_html(get_the_title($guide)) ?></a>
        <?php endif ?></div>
    </section>
    <?php
}

// Work inside Yoast's graph so references resolve to one page and one author.
add_filter('wpseo_schema_graph', function ($graph, $context) {
    if (!is_singular(['post','page'])) return $graph;
    $id = get_queried_object_id();
    $service = tnt_is_service($id);
    $post = is_singular('post');
    $url = get_permalink($id);
    $home = home_url('/');
    $types = [];
    foreach ($graph as $i=>$node) {
        foreach ((array)($node['@type'] ?? []) as $type) $types[$type] = $i;
    }
    $page = $types['WebPage'] ?? $types['AboutPage'] ?? null;
    $pageId = $graph[$page]['@id'] ?? $url;
    if ($service || $post || is_front_page() || is_page('about')) {
        $name = tnt_home('name');
        $owner = (int)get_post_field('post_author', get_option('page_on_front'));
        $personId = YoastSEO()->helpers->schema->id->get_user_schema_id($owner, $context) ?: $home.'#viktor-kovtun';
        $person = ['@type'=>'Person','@id'=>$personId,'name'=>$name,
            'url'=>tnt_link('about'),'jobTitle'=>'WordPress Developer and Web Designer',
            'sameAs'=>[tnt_option('upwork')]];
        $article = $types['Article'] ?? $types['BlogPosting'] ?? $types['NewsArticle'] ?? null;
        $author = $graph[$article]['author']['@id'] ?? '';
        foreach ($graph as $i=>$node) {
            if (!in_array('Person',(array)($node['@type'] ?? []),true)) continue;
            if (($node['name'] ?? '') === $name || ($node['@id'] ?? '') === $personId) {
                $person['@id'] = $node['@id'] ?? $person['@id'];
                $person['sameAs'] = array_values(array_unique(array_merge((array)($node['sameAs'] ?? []),$person['sameAs'])));
                $personKey = $i;
                break;
            }
        }
        if (isset($personKey)) $graph[$personKey] = array_merge($graph[$personKey],$person);
        elseif (!$post || !$author) $graph[] = $person;
        $ref = ['@id'=>$person['@id']];
        if ($service && !isset($types['Service'])) {
            $graph[] = ['@type'=>'Service','@id'=>$url.'#service','url'=>$url,'provider'=>$ref,
                'name'=>get_the_title($id),'serviceType'=>get_the_title($id),
                'description'=>wp_strip_all_tags(tnt_value('summary',$id)),'mainEntityOfPage'=>['@id'=>$pageId]];
            if ($page !== null) $graph[$page]['mainEntity'] = ['@id'=>$url.'#service'];
        } elseif ($post && $article === null) {
            $graph[] = ['@type'=>'Article','@id'=>$url.'#article','headline'=>get_the_title($id),
                'author'=>$ref,'datePublished'=>get_the_date(DATE_W3C,$id),'dateModified'=>get_the_modified_date(DATE_W3C,$id),
                'mainEntityOfPage'=>['@id'=>$pageId],'image'=>get_the_post_thumbnail_url($id,'full') ?: get_theme_file_uri('img/viktor.webp')];
        } elseif (is_page('about') && $page !== null) $graph[$page]['mainEntity'] = $ref;
    }
    if (!is_front_page() && !isset($types['BreadcrumbList'])) {
        $trail = [$home=>'Home'];
        if ($post) $trail[tnt_link('insights')] = 'Insights';
        foreach (array_reverse(get_post_ancestors($id)) as $ancestor) $trail[get_permalink($ancestor)] = get_the_title($ancestor);
        $trail[$url] = get_the_title($id);
        $items = [];
        foreach ($trail as $link=>$title) $items[] = ['@type'=>'ListItem','position'=>count($items)+1,'name'=>$title,'item'=>$link];
        $graph[] = ['@type'=>'BreadcrumbList','@id'=>$url.'#breadcrumb','itemListElement'=>$items];
        if ($page !== null) $graph[$page]['breadcrumb'] = ['@id'=>$url.'#breadcrumb'];
    }
    return $graph;
}, 20, 2);
