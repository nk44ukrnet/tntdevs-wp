<?php
function tnt_sections() {
    $sections = [
        'Services' => [
            'WordPress Development' => 'Bring your copy and brand assets. I’ll plan the pages, design the layouts and build an editable site in WordPress.',
            'Website Redesign' => 'Keep the content and URLs that work. I’ll simplify navigation, refresh the design and map redirects before launch.',
            'Figma to WordPress' => 'I turn your Figma components into responsive blocks your team can reuse across pages.',
            'WordPress Speed Optimization' => 'I trace slow page loads to their source, then measure the impact of changes to images, scripts and caching.',
            'WooCommerce Development' => 'I build product pages, configure payments and test the path from cart to order confirmation.',
            'Custom WordPress Themes' => 'I build lightweight themes with Gutenberg and ACF so editors can change content without breaking layouts.',
            'AI Website Refinement' => 'I refine AI-generated drafts with consistent typography, original layouts and clear calls to action.',
            'GSAP Website Animations' => 'I create scroll effects and transitions with keyboard access and reduced motion in mind.',
            'WordPress Maintenance' => 'I handle updates, backups, bug fixes and ongoing improvements to existing sites.',
            'White Label Development' => 'I work behind the scenes with agencies, from the first estimate through handoff and launch.'
        ],
        'Industries' => [
            'Law Firms' => 'Practice areas, lawyer profiles and consultation requests.',
            'Healthcare' => 'Accessible treatment information and links to patient booking systems.',
            'Real Estate' => 'Searchable listings, property galleries and viewing requests.',
            'Construction' => 'Project galleries, service areas and quote forms.',
            'Consulting' => 'Service pages, client stories and workshop bookings.'
        ],
        'Free Tools' => [
            'Website Cost Calculator' => 'For a new site, send the page count, features and any design files for a personal estimate.',
            'Redesign Cost Calculator' => 'For a redesign, share your URL and what you want to keep or change.',
            'WordPress Audit' => 'Send your site URL and the problem you’d like me to look at first.'
        ]
    ];
    foreach (['Services','Industries'] as $group) {
        foreach ($sections[$group] as $title => $fallback) {
            $page = get_page_by_path(sanitize_title($group).'/'.sanitize_title($title));
            if ($page && is_post_publicly_viewable($page) && !$page->post_password) {
                $sections[$group][$title] = tnt_value('summary', $page->ID, $fallback);
            }
        }
    }
    foreach ($sections['Free Tools'] as $title => $fallback) {
        $page = get_page_by_path('free-tools/'.sanitize_title($title));
        if ($page && is_post_publicly_viewable($page) && !$page->post_password && $page->post_excerpt) {
            $sections['Free Tools'][$title] = $page->post_excerpt;
        }
    }
    return $sections;
}

function tnt_link($path) {
    $page = get_page_by_path($path);
    return $page && is_post_publicly_viewable($page)
        ? get_permalink($page) : home_url('/#'.basename($path));
}

function tnt_inquiry_form() {
    if (!class_exists('WPCF7_ContactForm')) return null;
    $post = get_page_by_path('tntdevs-project-inquiry', OBJECT, ['wpcf7_contact_form']);
    return $post && $post->post_status === 'publish' ? $post : null;
}

add_filter('wpcf7_spam', function ($spam, $submission) {
    $target = tnt_inquiry_form();
    if ($spam || !$target || $submission->get_contact_form()->id() !== $target->ID) return $spam;
    $key = 'tnt_form_'.md5($_SERVER['REMOTE_ADDR'] ?? '');
    return !empty($submission->get_posted_data('company-fax')) || (bool)get_transient($key);
}, 10, 2);

add_action('wpcf7_mail_sent', function ($form) {
    $target = tnt_inquiry_form();
    if ($target && $form->id() === $target->ID) {
        set_transient('tnt_form_'.md5($_SERVER['REMOTE_ADDR'] ?? ''), 1, MINUTE_IN_SECONDS);
    }
});

add_filter('wpcf7_mail_components', function ($parts, $form, $mail) {
    $target = tnt_inquiry_form();
    $email = tnt_option('contact_email');
    if ($target && $form->id() === $target->ID && $mail->name() === 'mail' && is_email($email)) {
        $parts['recipient'] = $email;
    }
    return $parts;
}, 10, 3);
