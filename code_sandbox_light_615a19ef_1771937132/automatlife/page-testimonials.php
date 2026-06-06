<?php
/**
 * Template Name: Testimonials Page
 *
 * @package AutomatLife
 */

get_header();
?>

<!-- =============================================
     PAGE HERO
     ============================================= -->
<div class="page-testimonials">
<section class="page-hero" aria-labelledby="testimonials-page-heading">
  <div class="container">
    <span class="eyebrow reveal"><?php esc_html_e( 'Social Proof', 'automatlife' ); ?></span>
    <h1 id="testimonials-page-heading" class="reveal">
      <?php esc_html_e( 'What Our Clients Say', 'automatlife' ); ?>
    </h1>
    <p class="reveal">
      <?php esc_html_e( 'Real businesses. Real results. Discover how AutomatLife has transformed operations, boosted revenue, and freed up time for hundreds of teams.', 'automatlife' ); ?>
    </p>

    <!-- Stats row -->
    <div style="display:flex; gap:2rem; justify-content:center; margin-top:2.5rem; flex-wrap:wrap;" class="reveal">
      <div style="text-align:center;">
        <div style="font-size:2.5rem; font-weight:800; background:linear-gradient(135deg,#fff 30%,#837cff 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">500+</div>
        <div style="font-size:0.875rem; color:var(--color-text-muted);"><?php esc_html_e( 'Happy Clients', 'automatlife' ); ?></div>
      </div>
      <div style="text-align:center;">
        <div style="font-size:2.5rem; font-weight:800; background:linear-gradient(135deg,#fff 30%,#837cff 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">4.9</div>
        <div style="font-size:0.875rem; color:var(--color-text-muted);"><?php esc_html_e( 'Average Rating', 'automatlife' ); ?></div>
      </div>
      <div style="text-align:center;">
        <div style="font-size:2.5rem; font-weight:800; background:linear-gradient(135deg,#fff 30%,#837cff 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">20h+</div>
        <div style="font-size:0.875rem; color:var(--color-text-muted);"><?php esc_html_e( 'Saved Per Week', 'automatlife' ); ?></div>
      </div>
      <div style="text-align:center;">
        <div style="font-size:2.5rem; font-weight:800; background:linear-gradient(135deg,#fff 30%,#837cff 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">3x</div>
        <div style="font-size:0.875rem; color:var(--color-text-muted);"><?php esc_html_e( 'Average ROI', 'automatlife' ); ?></div>
      </div>
    </div>
  </div>
</section>


<!-- =============================================
     VIDEO TESTIMONIAL SECTION
     ============================================= -->
<section class="section" style="background:var(--color-bg-2);" aria-labelledby="video-testimonials-heading">
  <div class="container">
    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'In Their Own Words', 'automatlife' ); ?></span>
      <h2 id="video-testimonials-heading"><?php esc_html_e( 'Video Testimonials', 'automatlife' ); ?></h2>
    </header>

    <div class="grid-2 reveal">

      <!-- Video Testimonial 1 -->
      <!--
        REPLACE WITH ACTUAL VIDEO:
        <video controls preload="none" poster="assets/images/testimonial-1-thumb.jpg" loading="lazy">
          <source src="assets/videos/testimonial-1.mp4" type="video/mp4">
        </video>
      -->
      <div class="testimonial-video-wrap" aria-label="<?php esc_attr_e( 'Video testimonial from Sarah Mitchell', 'automatlife' ); ?>">
        <div class="play-icon" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Play testimonial video', 'automatlife' ); ?>">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M5 3l14 9-14 9V3z"/>
          </svg>
        </div>
        <p><?php esc_html_e( 'Sarah Mitchell — Elevate Digital Agency', 'automatlife' ); ?></p>
        <p style="font-size:0.75rem;"><?php esc_html_e( '(Replace with actual video)', 'automatlife' ); ?></p>
      </div>

      <!-- Video Testimonial 2 -->
      <div class="testimonial-video-wrap" aria-label="<?php esc_attr_e( 'Video testimonial from James Rodriguez', 'automatlife' ); ?>">
        <div class="play-icon" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Play testimonial video', 'automatlife' ); ?>">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M5 3l14 9-14 9V3z"/>
          </svg>
        </div>
        <p><?php esc_html_e( 'James Rodriguez — ScaleUp Co.', 'automatlife' ); ?></p>
        <p style="font-size:0.75rem;"><?php esc_html_e( '(Replace with actual video)', 'automatlife' ); ?></p>
      </div>
    </div>
  </div>
</section>


<!-- =============================================
     FULL TESTIMONIALS GRID
     ============================================= -->
<section class="section" style="background:var(--color-bg);" aria-labelledby="all-testimonials-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'All Reviews', 'automatlife' ); ?></span>
      <h2 id="all-testimonials-heading"><?php esc_html_e( 'Stories from Our Community', 'automatlife' ); ?></h2>
    </header>

    <!-- Featured testimonial (wide card) -->
    <div class="testimonials-full-grid" style="margin-bottom:var(--space-xl);">
      <article class="testimonial-featured reveal">
        <svg style="width:36px;height:36px;color:var(--color-primary);opacity:.7;margin-bottom:1.5rem;" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p style="font-size:1.125rem;font-style:italic;color:var(--color-text-secondary);margin:1.25rem 0 2rem;line-height:1.8;">
          "<?php esc_html_e( 'Switching to AutomatLife was the single best business decision we made last year. They automated our lead nurturing, follow-up sequences, and client onboarding. We scaled from 8 clients to 34 in under 4 months — without hiring a single extra person. The ROI speaks for itself.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">TW</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Thomas Watson', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Founder & CEO, Watson Consulting Group', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <!-- Side testimonial -->
      <article class="testimonial-card reveal">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'Our chatbot handles 200+ conversations a day. Zero added staff cost. AutomatLife paid for itself in week one.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">NK</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Nalini Kumar', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'E-Commerce Brand Owner', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>
    </div>

    <!-- Standard 3-col testimonials grid -->
    <div class="testimonials-full-grid">

      <article class="testimonial-card reveal reveal-delay-1">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'The content creator system is phenomenal. I post 7 reels a week and barely spend 2 hours on content anymore. My engagement is through the roof.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">LC</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Liam Carter', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Fitness Coach & Creator', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <article class="testimonial-card reveal reveal-delay-2">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'We integrated AutomatLife with our CRM and Stripe. Now every new payment triggers an automated onboarding sequence. Clients love the experience.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">ZA</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Zara Ahmed', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'SaaS Product Manager', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <article class="testimonial-card reveal reveal-delay-3">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'As a one-person agency, AutomatLife gave me the leverage of a 10-person team. I can now take on 3x more projects without burning out.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">MB</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Marcus Bell', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Freelance Marketing Consultant', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <article class="testimonial-card reveal reveal-delay-1">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'Our response time went from 6 hours to under 2 minutes thanks to the AI chatbot. Customer satisfaction scores jumped 40% in the first month.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">PO</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Priya Oberoi', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Customer Success Lead, TechFlow', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <article class="testimonial-card reveal reveal-delay-2">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'Honestly, I was skeptical. After 30 days — 47 qualified leads through the chatbot, zero manual effort. The numbers don\'t lie.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">RS</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Ryan Stafford', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Real Estate Broker', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <article class="testimonial-card reveal reveal-delay-3">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'The team built our entire automation stack in under a week. It was seamless, professional, and exactly what we needed to grow fast.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">DL</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Diana Lee', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Founder, Bloom Beauty Studio', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

    </div><!-- .testimonials-full-grid -->
  </div>
</section>


<!-- =============================================
     CTA SECTION
     ============================================= -->
<section class="section cta-section">
  <div class="container">
    <div class="cta-section__inner reveal">
      <span class="eyebrow" style="display:block;margin-bottom:1rem;"><?php esc_html_e( 'Your Turn', 'automatlife' ); ?></span>
      <h2><?php esc_html_e( 'Join 500+ Businesses Running on AutomatLife', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Book your free strategy call today and start your automation journey.', 'automatlife' ); ?></p>
      <div class="btn-group">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg"><?php esc_html_e( 'Book Free Demo', 'automatlife' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn--outline btn--lg"><?php esc_html_e( 'View Services', 'automatlife' ); ?></a>
      </div>
    </div>
  </div>
</section>

</div><!-- .page-testimonials -->

<?php get_footer(); ?>
