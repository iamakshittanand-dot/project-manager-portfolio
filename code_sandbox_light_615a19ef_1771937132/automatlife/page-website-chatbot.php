<?php
/**
 * Template Name: Website Chatbot
 *
 * @package AutomatLife
 */

get_header();
?>

<!-- =============================================
     SERVICE HERO
     ============================================= -->
<section class="service-page-hero" aria-labelledby="chatbot-hero-heading">
  <div class="container">
    <div class="service-hero-grid">

      <!-- Content -->
      <div class="service-hero-content">
        <span class="eyebrow reveal"><?php esc_html_e( 'Service 01', 'automatlife' ); ?></span>
        <h1 id="chatbot-hero-heading" class="reveal">
          <?php esc_html_e( 'AI Website Chatbot That Converts 24/7', 'automatlife' ); ?>
        </h1>
        <p class="reveal">
          <?php esc_html_e( 'Deploy an intelligent, fully trained AI chatbot on your website in 48 hours. It qualifies leads, answers questions, books appointments, and converts visitors — even while you sleep.', 'automatlife' ); ?>
        </p>

        <div class="btn-group reveal">
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg">
            <?php esc_html_e( 'Get My Chatbot', 'automatlife' ); ?>
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
              <path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </a>
          <a href="#demo" class="btn btn--outline btn--lg">
            <?php esc_html_e( 'See Demo', 'automatlife' ); ?>
          </a>
        </div>

        <!-- Quick stats -->
        <div style="display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;" class="reveal">
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">80%</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'Leads Auto-Qualified', 'automatlife' ); ?></div>
          </div>
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">48h</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'Setup Time', 'automatlife' ); ?></div>
          </div>
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">2min</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'Response Time', 'automatlife' ); ?></div>
          </div>
        </div>
      </div>

      <!-- Visual: Chatbot UI Preview -->
      <div class="service-hero-visual reveal">
        <div class="visual-card">
          <div class="chatbot-ui-preview" role="img" aria-label="<?php esc_attr_e( 'Chatbot interface preview', 'automatlife' ); ?>">
            <!-- Chat Header -->
            <div class="chat-header">
              <div class="chat-dot" aria-hidden="true"></div>
              <strong style="font-size:0.875rem;color:var(--color-text-primary);">AutomatLife Bot</strong>
              <span style="font-size:0.75rem;color:var(--color-text-muted);margin-left:auto;"><?php esc_html_e( 'Online', 'automatlife' ); ?></span>
            </div>
            <!-- Chat messages (static demo) -->
            <div class="chat-bubble" style="margin-top:0.5rem;">
              <?php esc_html_e( "👋 Hi! I'm your AI assistant. How can I help you today?", 'automatlife' ); ?>
            </div>
            <div class="chat-bubble user"><?php esc_html_e( 'I want to know about your pricing.', 'automatlife' ); ?></div>
            <div class="chat-bubble"><?php esc_html_e( 'Great question! I can walk you through our packages. First, what type of business do you run?', 'automatlife' ); ?></div>
            <div class="chat-bubble user"><?php esc_html_e( 'A digital marketing agency.', 'automatlife' ); ?></div>
            <div class="chat-bubble"><?php esc_html_e( 'Perfect! Agencies love our Pro plan. Want me to book a demo call?', 'automatlife' ); ?></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- =============================================
     BENEFITS SECTION
     ============================================= -->
<section class="section" style="background:var(--color-bg-2);" aria-labelledby="chatbot-benefits-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Key Benefits', 'automatlife' ); ?></span>
      <h2 id="chatbot-benefits-heading"><?php esc_html_e( 'Why Our Chatbot is Different', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Not just a scripted bot — a fully trained AI that understands context, handles objections, and knows your business inside out.', 'automatlife' ); ?></p>
    </header>

    <div class="benefits-grid">

      <div class="benefit-item reveal reveal-delay-1">
        <div class="benefit-item__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
        </div>
        <div>
          <h4><?php esc_html_e( 'Fully Trained on Your Business', 'automatlife' ); ?></h4>
          <p><?php esc_html_e( 'We train the AI on your products, services, FAQs, and brand voice. It speaks exactly like your team.', 'automatlife' ); ?></p>
        </div>
      </div>

      <div class="benefit-item reveal reveal-delay-2">
        <div class="benefit-item__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
            <polyline points="17 6 23 6 23 12"/>
          </svg>
        </div>
        <div>
          <h4><?php esc_html_e( 'Lead Qualification Engine', 'automatlife' ); ?></h4>
          <p><?php esc_html_e( 'Automatically qualify visitors with smart questions and push hot leads directly to your CRM or email.', 'automatlife' ); ?></p>
        </div>
      </div>

      <div class="benefit-item reveal reveal-delay-3">
        <div class="benefit-item__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
        </div>
        <div>
          <h4><?php esc_html_e( 'Appointment Booking', 'automatlife' ); ?></h4>
          <p><?php esc_html_e( 'The bot can book meetings directly into your calendar using Calendly, Cal.com, or Google Calendar.', 'automatlife' ); ?></p>
        </div>
      </div>

      <div class="benefit-item reveal reveal-delay-1">
        <div class="benefit-item__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
            <line x1="9" y1="9" x2="9.01" y2="9"/>
            <line x1="15" y1="9" x2="15.01" y2="9"/>
          </svg>
        </div>
        <div>
          <h4><?php esc_html_e( 'Human Handoff When Needed', 'automatlife' ); ?></h4>
          <p><?php esc_html_e( 'If a conversation gets complex, the bot seamlessly hands off to a live agent — no frustration, no repetition.', 'automatlife' ); ?></p>
        </div>
      </div>

      <div class="benefit-item reveal reveal-delay-2">
        <div class="benefit-item__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
          </svg>
        </div>
        <div>
          <h4><?php esc_html_e( 'Multilingual Support', 'automatlife' ); ?></h4>
          <p><?php esc_html_e( 'Engage visitors in their native language. Our AI supports 50+ languages out of the box.', 'automatlife' ); ?></p>
        </div>
      </div>

      <div class="benefit-item reveal reveal-delay-3">
        <div class="benefit-item__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="20" x2="18" y2="10"/>
            <line x1="12" y1="20" x2="12" y2="4"/>
            <line x1="6" y1="20" x2="6" y2="14"/>
          </svg>
        </div>
        <div>
          <h4><?php esc_html_e( 'Analytics Dashboard', 'automatlife' ); ?></h4>
          <p><?php esc_html_e( 'Monitor conversations, conversion rates, most asked questions, and drop-off points in real time.', 'automatlife' ); ?></p>
        </div>
      </div>

    </div><!-- .benefits-grid -->

  </div>
</section>


<!-- =============================================
     USE CASES SECTION
     ============================================= -->
<section class="section" style="background:var(--color-bg);" aria-labelledby="use-cases-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Use Cases', 'automatlife' ); ?></span>
      <h2 id="use-cases-heading"><?php esc_html_e( 'Works for Every Business Type', 'automatlife' ); ?></h2>
    </header>

    <div class="grid-3">

      <div class="feature-card reveal reveal-delay-1">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'E-Commerce', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Answer product questions, handle order tracking, recommend products, and reduce cart abandonment with proactive chat.', 'automatlife' ); ?></p>
      </div>

      <div class="feature-card reveal reveal-delay-2">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            <polyline points="9 22 9 12 15 12 15 22"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Real Estate', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Qualify buyers instantly, schedule property viewings, and answer availability questions around the clock.', 'automatlife' ); ?></p>
      </div>

      <div class="feature-card reveal reveal-delay-3">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Healthcare & Wellness', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Book appointments, answer FAQs about services, collect pre-consultation data, and reduce no-shows automatically.', 'automatlife' ); ?></p>
      </div>

      <div class="feature-card reveal reveal-delay-1">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
            <line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'SaaS & Tech', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Handle onboarding questions, guide free trial users, reduce support tickets, and drive upgrades through smart conversations.', 'automatlife' ); ?></p>
      </div>

      <div class="feature-card reveal reveal-delay-2">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Law & Finance', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Pre-qualify clients, collect case information, schedule consultations, and handle intake forms — before the first call.', 'automatlife' ); ?></p>
      </div>

      <div class="feature-card reveal reveal-delay-3">
        <div class="feature-card__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="23 7 16 12 23 17 23 7"/>
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
          </svg>
        </div>
        <h3><?php esc_html_e( 'Agencies & Coaches', 'automatlife' ); ?></h3>
        <p><?php esc_html_e( 'Qualify discovery call leads, answer service questions, collect briefs, and filter time-wasters before they hit your calendar.', 'automatlife' ); ?></p>
      </div>

    </div>
  </div>
</section>


<!-- =============================================
     DEMO VIDEO SECTION
     ============================================= -->
<section class="section" id="demo" style="background:var(--color-bg-2);" aria-labelledby="demo-heading">
  <div class="container">
    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Live Demo', 'automatlife' ); ?></span>
      <h2 id="demo-heading"><?php esc_html_e( 'See the Chatbot in Action', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Watch how our AI chatbot handles real conversations and converts visitors into qualified leads.', 'automatlife' ); ?></p>
    </header>

    <div style="max-width:800px;margin-inline:auto;" class="reveal">
      <div class="hero__video-container">
        <!--
          REPLACE WITH ACTUAL DEMO VIDEO:
          <video controls preload="none" poster="assets/images/chatbot-demo-thumb.jpg" loading="lazy">
            <source src="assets/videos/chatbot-demo.mp4" type="video/mp4">
            <track kind="captions" src="assets/videos/chatbot-demo.vtt" srclang="en" label="English">
          </video>
        -->
        <div class="hero__video-placeholder">
          <button class="play-btn" aria-label="<?php esc_attr_e( 'Play chatbot demo video', 'automatlife' ); ?>">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3l14 9-14 9V3z"/></svg>
          </button>
          <p><?php esc_html_e( 'Chatbot Demo Video — Replace with actual video', 'automatlife' ); ?></p>
        </div>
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
      <span class="eyebrow" style="display:block;margin-bottom:1rem;"><?php esc_html_e( 'Get Started', 'automatlife' ); ?></span>
      <h2><?php esc_html_e( 'Ready to Deploy Your AI Chatbot?', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Join hundreds of businesses that never miss a lead. Setup takes just 48 hours.', 'automatlife' ); ?></p>
      <div class="btn-group">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg"><?php esc_html_e( 'Get My Chatbot', 'automatlife' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>" class="btn btn--outline btn--lg"><?php esc_html_e( 'Read Success Stories', 'automatlife' ); ?></a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
