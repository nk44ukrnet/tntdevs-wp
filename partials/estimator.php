<?php
$audit = is_page('wordpress-audit');
$redo = is_page('redesign-cost-calculator');
$checks = [
    'Can a new visitor explain what you offer after reading the first screen?',
    'Can you reach the main action with just a keyboard?',
    'Can you read the navigation at 200% zoom?',
    'Does the mobile layout fit without sideways scrolling?',
    'Does each important page have a distinct title?',
    'Do the main links lead to the intended pages?',
    'Can a visitor recover from a form error without losing the message?',
    'Have you confirmed a test enquiry reaches the right inbox?',
    'Are key images clear and appropriately sized on a phone?',
    'Does someone own the next round of updates and backups?'
];
?>
<div class="estimator" data-mode="<?= $audit ? 'audit' : ($redo ? 'redesign' : 'new') ?>">
<?php if ($audit): ?>
    <h2>Check what works today</h2>
    <?php foreach ($checks as $label): ?><label><input type="checkbox"> <?= esc_html($label) ?></label><?php endforeach ?>
<?php else: ?>
    <h2>Estimate the work</h2>
    <label>Distinct layouts <input type="number" min="1" max="50" value="4"></label>
    <label><?= $redo ? 'Pages to migrate' : 'Pages to populate' ?> <input type="number" min="0" max="500" value="8"></label>
    <label>Hourly rate (USD) <input type="number" min="1" max="500" value="30"></label>
    <label><input type="checkbox" value="16"> Include custom design in Figma</label>
    <label><input type="checkbox" value="24"> Include a basic WooCommerce setup</label>
    <label><input type="checkbox" value="6"> Connect a form to a CRM</label>
    <p>Planning assumptions: <?= $redo ? '12 hours for review, setup and redirects, 5 hours per layout and 45 minutes per migrated page' : '8 hours for setup, 6 hours per layout and 30 minutes per content page' ?>. Extras add 16, 24 and 6 hours respectively. The upper estimate includes a 25% allowance.</p>
<?php endif ?>
    <output aria-live="polite"></output>
    <noscript>Enable JavaScript to see your result.</noscript>
</div>
