<?php
/**
 * Template Name: Home Page
 *
 * @package AutomatLife
 */

get_header();
?>

<!-- =============================================
     HERO SECTION
     ============================================= -->
<section class="hero" aria-label="<?php esc_attr_e( 'Hero', 'automatlife' ); ?>">

  <!-- Animated gradient background -->
  <div class="hero__bg" aria-hidden="true">
    <div class="hero__grid-lines"></div>
  </div>

  <div class="container">
    <div class="hero__content">

      <!-- Badge -->
      <div class="hero__badge" role="note">
        <span class="hero__badge-dot" aria-hidden="true"></span>
        <?php esc_html_e( 'AI-Powered Business Automation', 'automatlife' ); ?>
      </div>

      <!-- H1 Headline -->
      <h1 class="hero__title">
        <?php esc_html_e( 'Automate Your Business.', 'automatlife' ); ?>
        <br>
        <span class="highlight"><?php esc_html_e( 'Amplify Your Growth.', 'automatlife' ); ?></span>
      </h1>

      <!-- Subheading -->
      <p class="hero__subtitle">
        <?php esc_html_e( 'AutomatLife combines intelligent AI chatbots, powerful workflow automation, and content creation systems to help modern businesses scale — without the overhead.', 'automatlife' ); ?>
      </p>

      <!-- CTA Buttons -->
      <div class="hero__actions">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg">
          <?php esc_html_e( 'Book a Free Demo', 'automatlife' ); ?>
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
            <path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn--outline btn--lg">
          <?php esc_html_e( 'Explore Services', 'automatlife' ); ?>
        </a>
      </div>

      <!-- Social Proof -->
      <div class="hero__social-proof">
        <div class="hero__social-proof-item">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span><?php esc_html_e( '500+ Businesses Automated', 'automatlife' ); ?></span>
        </div>
        <div class="hero__social-proof-item">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span><?php esc_html_e( '99.9% Uptime Guaranteed', 'automatlife' ); ?></span>
        </div>
        <div class="hero__social-proof-item">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span><?php esc_html_e( 'Setup in Under 48 Hours', 'automatlife' ); ?></span>
        </div>
      </div>

    </div><!-- .hero__content -->
  </div>

  <!-- Demo Video Placeholder -->
  <div class="container">
    <div class="hero__video-wrap reveal">
      <div class="hero__video-container">
        <!--
          REPLACE THIS BLOCK WITH ACTUAL VIDEO:
          <video class="hero__video" controls preload="none" poster="assets/images/video-thumb.jpg">
            <source src="assets/videos/automatlife-demo.mp4" type="video/mp4">
            <track kind="captions" src="assets/videos/demo-captions.vtt" srclang="en" label="English">
          </video>
        -->
        <div class="hero__video-placeholder">
          <button class="play-btn" aria-label="<?php esc_attr_e( 'Play demo video', 'automatlife' ); ?>">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M5 3l14 9-14 9V3z"/>
            </svg>
          </button>
          <p><?php esc_html_e( 'Watch the 2-minute product demo', 'automatlife' ); ?></p>
        </div>
      </div>
    </div>
  </div>

</section><!-- .hero -->


<!-- =============================================
     FEATURES SECTION
     ============================================= -->
<section class="section features-section" id="features" aria-labelledby="features-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Why AutomatLife', 'automatlife' ); ?></span>
      <h2 id="features-heading"><?php esc_html_e( 'Everything You Need to Run on Autopilot', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'From intelligent conversations to zero-touch workflows, our platform handles the work so you can focus on what matters.', 'automatlife' ); ?></p>
    </header>

    <div class="feature-cards-grid">

      <!-- Feature 1: AI Chatbot -->
      <article class="feature-card reveal reveal-delay-1">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'AI Website Chatbot', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Deploy a fully trained AI chatbot on your website in 48 hours. Convert visitors 24/7, capture leads, and answer support queries automatically.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( '24/7 Active', 'automatlife' ); ?></span>
      </article>

      <!-- Feature 2: Workflow Automation -->
      <article class="feature-card reveal reveal-delay-2">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/>
            <polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Workflow Automation', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Connect your tools, automate repetitive tasks, and eliminate manual errors. From CRM updates to invoice generation — done automatically.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Zero Touch', 'automatlife' ); ?></span>
      </article>

      <!-- Feature 3: Content Systems -->
      <article class="feature-card reveal reveal-delay-3">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="23 7 16 12 23 17 23 7"/>
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'AI Content Systems', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Generate on-brand reels, posts, and campaigns using AI. Our content bundles are built for creators and businesses that need to stay consistent.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Scale Fast', 'automatlife' ); ?></span>
      </article>

      <!-- Feature 4: Lead Generation -->
      <article class="feature-card reveal reveal-delay-1">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Smart Lead Capture', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Every visitor becomes an opportunity. Our smart forms and chatbot flows qualify leads automatically and push them directly to your CRM.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Always On', 'automatlife' ); ?></span>
      </article>

      <!-- Feature 5: Analytics -->
      <article class="feature-card reveal reveal-delay-2">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="20" x2="18" y2="10"/>
            <line x1="12" y1="20" x2="12" y2="4"/>
            <line x1="6" y1="20" x2="6" y2="14"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Real-time Analytics', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Track performance, conversions, and automation efficiency from a single clean dashboard. Make data-driven decisions with confidence.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Live Data', 'automatlife' ); ?></span>
      </article>

      <!-- Feature 6: Integrations -->
      <article class="feature-card reveal reveal-delay-3">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/>
            <path d="M13 6h3a2 2 0 012 2v7M11 18H8a2 2 0 01-2-2V9"/>
          </svg>
        </div>
        <h3><?php esc_html_e( '100+ Integrations', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Connect with Slack, HubSpot, Shopify, Google Workspace, Zapier, and 100+ other tools. Your stack, supercharged.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Plug & Play', 'automatlife' ); ?></span>
      </article>

    </div><!-- .feature-cards-grid -->

  </div>
</section><!-- .features-section -->


<!-- =============================================
     SERVICES OVERVIEW SECTION
     ============================================= -->
<section class="section services-section" id="services" aria-labelledby="services-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Our Solutions', 'automatlife' ); ?></span>
      <h2 id="services-heading"><?php esc_html_e( 'Built for Modern Businesses', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Three powerful service pillars — each engineered to save time, reduce costs, and generate growth.', 'automatlife' ); ?></p>
    </header>

    <div class="services-grid">

      <!-- Service 1: Website Chatbot -->
      <a href="<?php echo esc_url( home_url( '/services/website-chatbot/' ) ); ?>" class="service-card reveal reveal-delay-1">
        <div class="service-card__bg-glow" aria-hidden="true"></div>
        <div class="service-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Website Chatbot', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'An always-on, AI-trained assistant that captures leads, qualifies prospects, and answers customer questions instantly — even at 3am.', 'automatlife' ); ?></p>
        <span class="service-card__link" aria-hidden="true">
          <?php esc_html_e( 'Learn more', 'automatlife' ); ?>
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M3 8h10M8 3l5 5-5 5"/>
          </svg>
        </span>
      </a>

      <!-- Service 2: Business Automations -->
      <a href="<?php echo esc_url( home_url( '/services/business-automations/' ) ); ?>" class="service-card reveal reveal-delay-2">
        <div class="service-card__bg-glow" aria-hidden="true"></div>
        <div class="service-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
            <line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Business Automations', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Map your critical business processes and let our automation layer handle execution. Save 20+ hours a week on repetitive tasks.', 'automatlife' ); ?></p>
        <span class="service-card__link" aria-hidden="true">
          <?php esc_html_e( 'Learn more', 'automatlife' ); ?>
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M3 8h10M8 3l5 5-5 5"/>
          </svg>
        </span>
      </a>

      <!-- Service 3: Content Creator Zone -->
      <a href="<?php echo esc_url( home_url( '/services/content-creator-zone/' ) ); ?>" class="service-card reveal reveal-delay-3">
        <div class="service-card__bg-glow" aria-hidden="true"></div>
        <div class="service-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="23 7 16 12 23 17 23 7"/>
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Content Creator Zone', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'AI-powered reel bundles, content calendars, and growth systems built specifically for coaches, agencies, and personal brands.', 'automatlife' ); ?></p>
        <span class="service-card__link" aria-hidden="true">
          <?php esc_html_e( 'Learn more', 'automatlife' ); ?>
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M3 8h10M8 3l5 5-5 5"/>
          </svg>
        </span>
      </a>

    </div><!-- .services-grid -->

  </div>
</section><!-- .services-section -->


<!-- =============================================
     HOW IT WORKS SECTION
     ============================================= -->
<section class="section how-it-works" id="how-it-works" aria-labelledby="hiw-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'The Process', 'automatlife' ); ?></span>
      <h2 id="hiw-heading"><?php esc_html_e( 'Up & Running in 3 Simple Steps', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'No complex setup. No developer needed. We handle the heavy lifting so you can start automating immediately.', 'automatlife' ); ?></p>
    </header>

    <div class="steps-grid">

      <!-- Step 1 -->
      <div class="step-card reveal reveal-delay-1">
        <div class="step-card__number" aria-hidden="true">
          <span>01</span>
        </div>
        <div class="step-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Book Your Strategy Call', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( "We learn your business, your goals, and your pain points. No cookie-cutter solutions — every automation is designed for you.", 'automatlife' ); ?></p>
      </div>

      <!-- Step 2 -->
      <div class="step-card reveal reveal-delay-2">
        <div class="step-card__number" aria-hidden="true">
          <span>02</span>
        </div>
        <div class="step-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/>
            <polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'We Build & Deploy', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Our team configures your AI chatbot, automation workflows, or content systems. Most projects go live within 48 hours.', 'automatlife' ); ?></p>
      </div>

      <!-- Step 3 -->
      <div class="step-card reveal reveal-delay-3">
        <div class="step-card__number" aria-hidden="true">
          <span>03</span>
        </div>
        <div class="step-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
            <polyline points="17 6 23 6 23 12"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Watch Your Business Grow', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Sit back while automation handles the workload. Track results in your dashboard and scale as you grow.', 'automatlife' ); ?></p>
      </div>

    </div><!-- .steps-grid -->

  </div>
</section><!-- .how-it-works -->


<!-- =============================================
     TESTIMONIALS PREVIEW SECTION
     ============================================= -->
<section class="section testimonials-section" id="testimonials" aria-labelledby="testimonials-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Client Success', 'automatlife' ); ?></span>
      <h2 id="testimonials-heading"><?php esc_html_e( 'Trusted by Growth-Focused Teams', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Real results from real businesses. See what our clients have achieved with AutomatLife.', 'automatlife' ); ?></p>
    </header>

    <div class="testimonials-grid">

      <!-- Testimonial 1 -->
      <article class="testimonial-card reveal reveal-delay-1">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'AutomatLife transformed how we handle customer inquiries. Our chatbot now qualifies 80% of leads before we even speak to them. Absolute game changer.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <!--
            Replace initials with actual avatar:
            <img src="path/to/avatar.jpg" alt="Sarah M." loading="lazy" width="44" height="44">
          -->
          <div class="testimonial-card__avatar" aria-hidden="true">SM</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Sarah Mitchell', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'CEO, Elevate Digital Agency', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <!-- Testimonial 2 -->
      <article class="testimonial-card reveal reveal-delay-2">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'We automated our entire onboarding workflow. What used to take 3 hours now takes 10 minutes. The ROI was immediate and the team at AutomatLife was incredibly supportive.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">JR</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'James Rodriguez', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Operations Director, ScaleUp Co.', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

      <!-- Testimonial 3 -->
      <article class="testimonial-card reveal reveal-delay-3">
        <svg class="testimonial-card__quote" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
          <path d="M10 8C6.7 8 4 10.7 4 14v10h10V14H8c0-1.1.9-2 2-2V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6c0-1.1.9-2 2-2V8z"/>
        </svg>
        <?php automatlife_stars( 5 ); ?>
        <p class="testimonial-card__text">
          "<?php esc_html_e( 'The content creator bundle is unreal. I went from posting twice a week to every single day — all AI-assisted and completely on-brand. My follower count tripled in 60 days.', 'automatlife' ); ?>"
        </p>
        <div class="testimonial-card__author">
          <div class="testimonial-card__avatar" aria-hidden="true">AP</div>
          <div class="testimonial-card__author-info">
            <strong><?php esc_html_e( 'Aisha Patel', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Business Coach & Content Creator', 'automatlife' ); ?></span>
          </div>
        </div>
      </article>

    </div><!-- .testimonials-grid -->

    <div class="testimonials-cta reveal">
      <a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>" class="btn btn--ghost">
        <?php esc_html_e( 'Read All Success Stories', 'automatlife' ); ?>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
          <path d="M3 8h10M8 3l5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </a>
    </div>

  </div>
</section><!-- .testimonials-section -->


<!-- =============================================
     FINAL CTA SECTION
     ============================================= -->
<section class="section cta-section" id="cta" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta-section__inner reveal">

      <span class="eyebrow" style="display:block; margin-bottom: 1rem;">
        <?php esc_html_e( 'Ready to Automate?', 'automatlife' ); ?>
      </span>

      <h2 id="cta-heading">
        <?php esc_html_e( 'Start Scaling Smarter.', 'automatlife' ); ?>
        <br>
        <span class="text-gradient"><?php esc_html_e( 'Start Automating Today.', 'automatlife' ); ?></span>
      </h2>

      <p><?php esc_html_e( 'Book your free strategy session and discover exactly how AutomatLife can save your team hours, convert more visitors, and grow your revenue — on autopilot.', 'automatlife' ); ?></p>

      <div class="btn-group">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg">
          <?php esc_html_e( 'Book Free Demo', 'automatlife' ); ?>
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
            <path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          </svg>
        </a>
        <a href="https://wa.me/1234567890" target="_blank" rel="noopener noreferrer" class="btn btn--outline btn--lg">
          <!-- WhatsApp icon -->
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
          </svg>
          <?php esc_html_e( 'Chat on WhatsApp', 'automatlife' ); ?>
        </a>
      </div>

    </div>
  </div>
</section><!-- .cta-section -->

<?php get_footer(); ?>
