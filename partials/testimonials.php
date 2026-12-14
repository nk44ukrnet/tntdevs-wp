<section id="testimonials" aria-labelledby="reviews-heading" aria-roledescription="carousel">
    <div class="wrap-t split">
        <div>
            <small>Testimonials</small>
            <h2 id="reviews-heading"><?= esc_html(tnt_home('reviews_heading')) ?></h2>
            <a href="<?= esc_url(tnt_option('upwork')) ?>" target="_blank" rel="noopener noreferrer"><?= esc_html(tnt_option('review_label')) ?> ↗</a>
            <div class="review-controls" hidden>
                <button type="button" aria-label="Previous testimonial">←</button>
                <span role="status" aria-atomic="true"></span>
                <button type="button" aria-label="Next testimonial">→</button>
            </div>
        </div>
        <div class="quotes">
            <?php foreach (tnt_items('testimonial') as $review):
                $rating = max(1, min(5, (int)$review['rating'])); ?>
                <figure>
                    <span class="rating" role="img" aria-label="<?= $rating ?> out of 5 stars"><?= str_repeat('★', $rating) ?></span>
                    <blockquote>&ldquo;<?= esc_html($review['quote']) ?>&rdquo;</blockquote>
                    <figcaption><?= esc_html($review['title']) ?></figcaption>
                </figure>
            <?php endforeach ?>
        </div>
    </div>
</section>
