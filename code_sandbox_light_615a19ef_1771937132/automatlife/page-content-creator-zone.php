<?php
/**
 * Template Name: Content Creator Zone
 *
 * @package AutomatLife
 */

get_header();
?>

<!-- =============================================
     SERVICE HERO
     ============================================= -->
<section class="service-page-hero" aria-labelledby="creator-hero-heading">
  <div class="container">
    <div class="service-hero-grid">

      <!-- Content -->
      <div class="service-hero-content">
        <span class="eyebrow reveal"><?php esc_html_e( 'Service 03', 'automatlife' ); ?></span>
        <h1 id="creator-hero-heading" class="reveal">
          <?php esc_html_e( 'Create More Content. Spend Less Time.', 'automatlife' ); ?>
        </h1>
        <p class="reveal">
          <?php esc_html_e( 'Our AI-powered Content Creator Zone gives coaches, agencies, and personal brands everything they need to post daily, grow fast, and stay on-brand — without burning out.', 'automatlife' ); ?>
        </p>
        <div class="btn-group reveal">
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg">
            <?php esc_html_e( 'Get Creator Bundle', 'automatlife' ); ?>
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
              <path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </a>
          <a href="#bundles" class="btn btn--outline btn--lg">
            <?php esc_html_e( 'View Bundles', 'automatlife' ); ?>
          </a>
        </div>

        <div style="display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;" class="reveal">
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">7x</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'More Content Output', 'automatlife' ); ?></div>
          </div>
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">90%</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'Time Saved', 'automatlife' ); ?></div>
          </div>
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">3x</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'Avg Follower Growth', 'automatlife' ); ?></div>
          </div>
        </div>
      </div>

      <!-- Visual: Dashboard Mockup -->
      <div class="creator-hero-visual reveal">
        <div class="dashboard-mockup">
          <!-- Browser bar -->
          <div class="dashboard-mockup__bar" aria-hidden="true">
            <span class="mockup-dot mockup-dot--red"></span>
            <span class="mockup-dot mockup-dot--yellow"></span>
            <span class="mockup-dot mockup-dot--green"></span>
            <span style="margin-left:1rem;font-size:0.7rem;color:var(--color-text-muted);">AutomatLife Creator Dashboard</span>
          </div>
          <!-- Dashboard content -->
          <div class="dashboard-mockup__content" role="img" aria-label="<?php esc_attr_e( 'Content creator dashboard showing stats and progress', 'automatlife' ); ?>">

            <div class="dashboard-stat-row">
              <div class="dashboard-stat">
                <span class="dashboard-stat__value">42</span>
                <span class="dashboard-stat__label"><?php esc_html_e( 'Posts This Month', 'automatlife' ); ?></span>
              </div>
              <div class="dashboard-stat">
                <span class="dashboard-stat__value">18k</span>
                <span class="dashboard-stat__label"><?php esc_html_e( 'Reach', 'automatlife' ); ?></span>
              </div>
              <div class="dashboard-stat">
                <span class="dashboard-stat__value">8.4%</span>
                <span class="dashboard-stat__label"><?php esc_html_e( 'Engagement', 'automatlife' ); ?></span>
              </div>
            </div>

            <div class="dashboard-progress">
              <div class="progress-bar-wrap">
                <div class="progress-bar-label">
                  <span><?php esc_html_e( 'Reel Queue', 'automatlife' ); ?></span>
                  <span>14/20</span>
                </div>
                <div class="progress-bar-track">
                  <div class="progress-bar-fill" style="width:70%"></div>
                </div>
              </div>
              <div class="progress-bar-wrap">
                <div class="progress-bar-label">
                  <span><?php esc_html_e( 'Caption Templates', 'automatlife' ); ?></span>
                  <span>28/30</span>
                </div>
                <div class="progress-bar-track">
                  <div class="progress-bar-fill" style="width:93%"></div>
                </div>
              </div>
              <div class="progress-bar-wrap" style="margin-bottom:0;">
                <div class="progress-bar-label">
                  <span><?php esc_html_e( 'Content Calendar', 'automatlife' ); ?></span>
                  <span>31/31</span>
                </div>
                <div class="progress-bar-track">
                  <div class="progress-bar-fill" style="width:100%"></div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- =============================================
     WHAT'S INCLUDED
     ============================================= -->
<section class="section" style="background:var(--color-bg-2);" aria-labelledby="included-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( "What's Included", 'automatlife' ); ?></span>
      <h2 id="included-heading"><?php esc_html_e( 'Everything a Creator Needs to Scale', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'A full-stack content system — not just a tool. Strategy, templates, automation, and AI all in one place.', 'automatlife' ); ?></p>
    </header>

    <div class="feature-cards-grid">

      <article class="feature-card reveal reveal-delay-1">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="23 7 16 12 23 17 23 7"/>
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'AI Reel Bundles', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Pre-produced, AI-scripted video ideas, hooks, and templates for Instagram, TikTok, and YouTube Shorts — ready to record.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( '30 reels/month', 'automatlife' ); ?></span>
      </article>

      <article class="feature-card reveal reveal-delay-2">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'AI Content Calendar', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'A full month of content planned out with optimal posting times, hashtag strategies, and platform-specific formats.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( '30-day plan', 'automatlife' ); ?></span>
      </article>

      <article class="feature-card reveal reveal-delay-3">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Caption Templates', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( '50+ ready-to-use caption frameworks for every content type — educational, entertaining, promotional, and story-based.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( '50+ templates', 'automatlife' ); ?></span>
      </article>

      <article class="feature-card reveal reveal-delay-1">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/>
            <path d="M13 6h3a2 2 0 012 2v7M11 18H8a2 2 0 01-2-2V9"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Auto-Posting System', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Connect Buffer, Later, or Meta Business Suite and auto-schedule your content weeks in advance — fire and forget.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Automated', 'automatlife' ); ?></span>
      </article>

      <article class="feature-card reveal reveal-delay-2">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
            <polyline points="17 6 23 6 23 12"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Growth Analytics', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Track follower growth, engagement rates, reach, and best-performing content types — all from your creator dashboard.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Live tracking', 'automatlife' ); ?></span>
      </article>

      <article class="feature-card reveal reveal-delay-3">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Personal Brand Strategy', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'One-on-one strategy session to define your content pillars, ideal audience, brand voice, and 90-day growth roadmap.', 'automatlife' ); ?></p>
        <span class="feature-card__tag"><?php esc_html_e( 'Done with you', 'automatlife' ); ?></span>
      </article>

    </div>
  </div>
</section>


<!-- =============================================
     BUNDLE PACKAGES
     ============================================= -->
<section class="section" id="bundles" style="background:var(--color-bg);" aria-labelledby="bundles-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'AI Reel Bundles', 'automatlife' ); ?></span>
      <h2 id="bundles-heading"><?php esc_html_e( 'Choose Your Growth Package', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Each bundle is a complete monthly content system. Pick the one that fits your goals and we\'ll handle the rest.', 'automatlife' ); ?></p>
    </header>

    <div class="creator-bundles-grid">

      <!-- Bundle: Starter -->
      <div class="creator-bundle-card reveal reveal-delay-1">
        <div class="bundle-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="23 7 16 12 23 17 23 7"/>
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Starter', 'automatlife' ); ?></h3>
        <p style="color:var(--color-text-muted);font-size:0.875rem;"><?php esc_html_e( 'For creators just getting started', 'automatlife' ); ?></p>
        <ul class="bundle-features">
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( '10 AI Reel Scripts/Month', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( '30-Day Content Calendar', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( '20 Caption Templates', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Hashtag Strategy', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Monthly Performance Report', 'automatlife' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--outline" style="width:100%;justify-content:center;">
          <?php esc_html_e( 'Get Starter', 'automatlife' ); ?>
        </a>
      </div>

      <!-- Bundle: Growth (Featured) -->
      <div class="creator-bundle-card featured reveal reveal-delay-2">
        <div class="bundle-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Growth', 'automatlife' ); ?></h3>
        <p style="color:var(--color-text-muted);font-size:0.875rem;"><?php esc_html_e( 'For serious creators & businesses', 'automatlife' ); ?></p>
        <ul class="bundle-features">
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( '30 AI Reel Scripts/Month', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Full Content Calendar', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( '50 Caption Templates', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Auto-Posting Integration', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Growth Analytics Dashboard', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( '1x Strategy Call/Month', 'automatlife' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary" style="width:100%;justify-content:center;">
          <?php esc_html_e( 'Get Growth Bundle', 'automatlife' ); ?>
        </a>
      </div>

      <!-- Bundle: Elite -->
      <div class="creator-bundle-card reveal reveal-delay-3">
        <div class="bundle-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Elite', 'automatlife' ); ?></h3>
        <p style="color:var(--color-text-muted);font-size:0.875rem;"><?php esc_html_e( 'For agencies & high-volume creators', 'automatlife' ); ?></p>
        <ul class="bundle-features">
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Unlimited Reel Scripts', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Multi-Platform Calendars', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'White-label Templates', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Full Automation Suite', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Dedicated Account Manager', 'automatlife' ); ?></li>
          <li><svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><?php esc_html_e( 'Weekly Strategy Calls', 'automatlife' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--ghost" style="width:100%;justify-content:center;">
          <?php esc_html_e( 'Get Elite Bundle', 'automatlife' ); ?>
        </a>
      </div>

    </div><!-- .creator-bundles-grid -->

  </div>
</section>


<!-- =============================================
     GROWTH SYSTEMS SECTION
     ============================================= -->
<section class="section" style="background:var(--color-bg-2);" aria-labelledby="growth-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Growth Systems', 'automatlife' ); ?></span>
      <h2 id="growth-heading"><?php esc_html_e( 'From Content to Clients — Automated', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Content creation is just the start. We build full-funnel systems that turn viewers into followers, followers into leads, and leads into clients.', 'automatlife' ); ?></p>
    </header>

    <div class="grid-3">

      <div class="step-card reveal reveal-delay-1">
        <div class="step-card__number" aria-hidden="true"><span>01</span></div>
        <div class="step-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="23 7 16 12 23 17 23 7"/>
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Create Content at Scale', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Use AI scripts and templates to produce 7 pieces of content in the time it used to take to produce 1.', 'automatlife' ); ?></p>
      </div>

      <div class="step-card reveal reveal-delay-2">
        <div class="step-card__number" aria-hidden="true"><span>02</span></div>
        <div class="step-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Attract & Grow Your Audience', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Strategic posting, hashtag systems, and engagement automations build your following consistently — without daily hustle.', 'automatlife' ); ?></p>
      </div>

      <div class="step-card reveal reveal-delay-3">
        <div class="step-card__number" aria-hidden="true"><span>03</span></div>
        <div class="step-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="1" x2="12" y2="23"/>
            <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Convert to Clients', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'DM automation, link-in-bio funnels, and lead magnets turn your audience into paying clients on autopilot.', 'automatlife' ); ?></p>
      </div>

    </div>

  </div>
</section>


<!-- =============================================
     CTA SECTION
     ============================================= -->
<section class="section cta-section">
  <div class="container">
    <div class="cta-section__inner reveal">
      <span class="eyebrow" style="display:block;margin-bottom:1rem;"><?php esc_html_e( 'Start Creating', 'automatlife' ); ?></span>
      <h2><?php esc_html_e( 'Your Content Machine Awaits.', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( "Stop struggling with content. Let AutomatLife's AI systems do the heavy lifting while you focus on your audience.", 'automatlife' ); ?></p>
      <div class="btn-group">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg"><?php esc_html_e( 'Get My Content System', 'automatlife' ); ?></a>
        <a href="#bundles" class="btn btn--outline btn--lg"><?php esc_html_e( 'View Bundles', 'automatlife' ); ?></a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
