<?php
/**
 * Template Name: Business Automations
 *
 * @package AutomatLife
 */

get_header();
?>

<!-- =============================================
     SERVICE HERO
     ============================================= -->
<section class="service-page-hero" aria-labelledby="automations-hero-heading">
  <div class="container">
    <div class="service-hero-grid">

      <div class="service-hero-content">
        <span class="eyebrow reveal"><?php esc_html_e( 'Service 02', 'automatlife' ); ?></span>
        <h1 id="automations-hero-heading" class="reveal">
          <?php esc_html_e( 'Automate Your Business Workflows End-to-End', 'automatlife' ); ?>
        </h1>
        <p class="reveal">
          <?php esc_html_e( 'Eliminate repetitive manual tasks, connect your tools seamlessly, and let intelligent automation handle the heavy lifting — saving your team 20+ hours every week.', 'automatlife' ); ?>
        </p>
        <div class="btn-group reveal">
          <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg">
            <?php esc_html_e( 'Start Automating', 'automatlife' ); ?>
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
              <path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </a>
          <a href="#automation-examples" class="btn btn--outline btn--lg">
            <?php esc_html_e( 'See Examples', 'automatlife' ); ?>
          </a>
        </div>

        <div style="display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;" class="reveal">
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">20h+</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'Saved Per Week', 'automatlife' ); ?></div>
          </div>
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">100+</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'App Integrations', 'automatlife' ); ?></div>
          </div>
          <div>
            <div style="font-size:1.75rem;font-weight:800;color:var(--color-primary);">0</div>
            <div style="font-size:0.8rem;color:var(--color-text-muted);"><?php esc_html_e( 'Coding Required', 'automatlife' ); ?></div>
          </div>
        </div>
      </div>

      <!-- Visual: Workflow Diagram (right side, hidden on mobile) -->
      <div class="service-hero-visual reveal" aria-hidden="true">
        <div class="visual-card">
          <!-- SVG Workflow Illustration Placeholder -->
          <svg viewBox="0 0 360 280" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;" aria-label="<?php esc_attr_e( 'Workflow automation diagram', 'automatlife' ); ?>" role="img">
            <!-- Background -->
            <rect width="360" height="280" rx="16" fill="#13132b"/>
            <!-- Node 1: Trigger -->
            <rect x="20" y="110" width="80" height="60" rx="10" fill="#1a1a35" stroke="#837cff" stroke-width="1.5"/>
            <text x="60" y="135" text-anchor="middle" fill="#837cff" font-size="9" font-weight="600">TRIGGER</text>
            <text x="60" y="150" text-anchor="middle" fill="#9b9bc0" font-size="8">New Lead</text>
            <!-- Arrow 1 -->
            <line x1="100" y1="140" x2="130" y2="140" stroke="#837cff" stroke-width="1.5" stroke-dasharray="4"/>
            <polygon points="128,136 136,140 128,144" fill="#837cff"/>
            <!-- Node 2: CRM -->
            <rect x="136" y="110" width="80" height="60" rx="10" fill="#1a1a35" stroke="#5c56d4" stroke-width="1.5"/>
            <text x="176" y="135" text-anchor="middle" fill="#a9a4ff" font-size="9" font-weight="600">ACTION</text>
            <text x="176" y="150" text-anchor="middle" fill="#9b9bc0" font-size="8">Update CRM</text>
            <!-- Arrow 2 -->
            <line x1="216" y1="140" x2="246" y2="140" stroke="#837cff" stroke-width="1.5" stroke-dasharray="4"/>
            <polygon points="244,136 252,140 244,144" fill="#837cff"/>
            <!-- Node 3: Email -->
            <rect x="252" y="110" width="88" height="60" rx="10" fill="#1a1a35" stroke="#5c56d4" stroke-width="1.5"/>
            <text x="296" y="135" text-anchor="middle" fill="#a9a4ff" font-size="9" font-weight="600">NOTIFY</text>
            <text x="296" y="150" text-anchor="middle" fill="#9b9bc0" font-size="8">Send Email</text>
            <!-- Branch Down from Node 2 -->
            <line x1="176" y1="170" x2="176" y2="195" stroke="#837cff" stroke-width="1.5" stroke-dasharray="4"/>
            <polygon points="172,193 176,201 180,193" fill="#837cff"/>
            <!-- Node 4: Slack -->
            <rect x="136" y="201" width="80" height="58" rx="10" fill="#1a1a35" stroke="#5c56d4" stroke-width="1.5"/>
            <text x="176" y="226" text-anchor="middle" fill="#a9a4ff" font-size="9" font-weight="600">ALERT</text>
            <text x="176" y="241" text-anchor="middle" fill="#9b9bc0" font-size="8">Slack Ping</text>
            <!-- Glow circle center -->
            <circle cx="176" cy="140" r="70" fill="rgba(131,124,255,0.04)"/>
            <!-- Status indicator -->
            <circle cx="332" cy="30" r="6" fill="#22c55e"/>
            <text x="320" y="35" text-anchor="middle" fill="#9b9bc0" font-size="8">LIVE</text>
            <!-- Title -->
            <text x="20" y="35" fill="#f0f0ff" font-size="11" font-weight="700">Lead Nurture Flow</text>
            <text x="20" y="52" fill="#6060a0" font-size="9">AutomatLife — Automation Engine</text>
          </svg>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- =============================================
     WORKFLOW DIAGRAM (Full)
     ============================================= -->
<section class="section" style="background:var(--color-bg-2);" aria-labelledby="workflow-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'How It Flows', 'automatlife' ); ?></span>
      <h2 id="workflow-heading"><?php esc_html_e( 'Any Trigger. Any Action. Infinite Possibilities.', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Connect any tool to any action with our visual automation builder. No code. No complexity.', 'automatlife' ); ?></p>
    </header>

    <div class="workflow-diagram reveal" role="img" aria-label="<?php esc_attr_e( 'Automation workflow diagram showing trigger, filter, action, and notify steps', 'automatlife' ); ?>">
      <div class="workflow-nodes">

        <div class="workflow-node workflow-node--primary">
          <div class="workflow-node__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
            </svg>
          </div>
          <p><?php esc_html_e( 'Trigger', 'automatlife' ); ?></p>
        </div>

        <div class="workflow-arrow" aria-hidden="true"></div>

        <div class="workflow-node">
          <div class="workflow-node__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
          </div>
          <p><?php esc_html_e( 'Filter', 'automatlife' ); ?></p>
        </div>

        <div class="workflow-arrow" aria-hidden="true"></div>

        <div class="workflow-node">
          <div class="workflow-node__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/>
              <polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/>
            </svg>
          </div>
          <p><?php esc_html_e( 'Action', 'automatlife' ); ?></p>
        </div>

        <div class="workflow-arrow" aria-hidden="true"></div>

        <div class="workflow-node">
          <div class="workflow-node__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
              <path d="M13.73 21a2 2 0 01-3.46 0"/>
            </svg>
          </div>
          <p><?php esc_html_e( 'Notify', 'automatlife' ); ?></p>
        </div>

        <div class="workflow-arrow" aria-hidden="true"></div>

        <div class="workflow-node workflow-node--primary">
          <div class="workflow-node__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="9 11 12 14 22 4"/>
              <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
            </svg>
          </div>
          <p><?php esc_html_e( 'Done ✓', 'automatlife' ); ?></p>
        </div>

      </div>
    </div>

  </div>
</section>


<!-- =============================================
     AUTOMATION EXAMPLES
     ============================================= -->
<section class="section" id="automation-examples" style="background:var(--color-bg);" aria-labelledby="examples-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Popular Automations', 'automatlife' ); ?></span>
      <h2 id="examples-heading"><?php esc_html_e( 'Ready-Made Workflows for Your Business', 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Browse our most popular automation templates — fully customizable for your stack.', 'automatlife' ); ?></p>
    </header>

    <div class="automation-examples">

      <div class="automation-example reveal reveal-delay-1">
        <div class="automation-example__header">
          <div class="automation-example__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
            </svg>
          </div>
          <h4><?php esc_html_e( 'Lead Nurture Sequence', 'automatlife' ); ?></h4>
        </div>
        <p><?php esc_html_e( 'New form submission → CRM entry → Email sequence → Slack alert → Follow-up reminder after 3 days.', 'automatlife' ); ?></p>
      </div>

      <div class="automation-example reveal reveal-delay-2">
        <div class="automation-example__header">
          <div class="automation-example__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
              <line x1="1" y1="10" x2="23" y2="10"/>
            </svg>
          </div>
          <h4><?php esc_html_e( 'Payment → Onboarding', 'automatlife' ); ?></h4>
        </div>
        <p><?php esc_html_e( 'Stripe payment → Welcome email → Onboarding checklist → Slack notification → Google Drive folder created.', 'automatlife' ); ?></p>
      </div>

      <div class="automation-example reveal reveal-delay-1">
        <div class="automation-example__header">
          <div class="automation-example__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
            </svg>
          </div>
          <h4><?php esc_html_e( 'Support Ticket Routing', 'automatlife' ); ?></h4>
        </div>
        <p><?php esc_html_e( 'Customer message → AI classification → Assigned to right team → Auto-reply sent → SLA timer started.', 'automatlife' ); ?></p>
      </div>

      <div class="automation-example reveal reveal-delay-2">
        <div class="automation-example__header">
          <div class="automation-example__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
            </svg>
          </div>
          <h4><?php esc_html_e( 'Invoice & Reporting', 'automatlife' ); ?></h4>
        </div>
        <p><?php esc_html_e( 'Project complete → Auto-invoice generated → Sent to client → Added to accounting sheet → Reminder if unpaid after 7 days.', 'automatlife' ); ?></p>
      </div>

    </div><!-- .automation-examples -->
  </div>
</section>


<!-- =============================================
     INDUSTRIES SERVED
     ============================================= -->
<section class="section" style="background:var(--color-bg-2);" aria-labelledby="industries-heading">
  <div class="container">

    <header class="section-header reveal">
      <span class="eyebrow"><?php esc_html_e( 'Industries', 'automatlife' ); ?></span>
      <h2 id="industries-heading"><?php esc_html_e( 'We Automate Across Every Industry', 'automatlife' ); ?></h2>
    </header>

    <div class="industries-grid">
      <?php
      $industries = array(
        'E-Commerce',
        'Real Estate',
        'Healthcare',
        'Finance',
        'Marketing Agencies',
        'Law Firms',
        'Education',
        'Hospitality',
        'Recruitment',
        'Coaching',
        'SaaS',
        'Non-Profits',
      );
      foreach ( $industries as $i => $industry ) :
        $delay = ( $i % 4 ) + 1;
      ?>
      <div class="industry-tag reveal reveal-delay-<?php echo esc_attr( $delay ); ?>">
        <?php echo esc_html( $industry ); ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- =============================================
     CTA SECTION
     ============================================= -->
<section class="section cta-section">
  <div class="container">
    <div class="cta-section__inner reveal">
      <span class="eyebrow" style="display:block;margin-bottom:1rem;"><?php esc_html_e( 'Let\'s Build Your System', 'automatlife' ); ?></span>
      <h2><?php esc_html_e( "Save 20+ Hours a Week. Starting This Week.", 'automatlife' ); ?></h2>
      <p><?php esc_html_e( 'Tell us your workflow and we\'ll design a custom automation system for your business in our free strategy call.', 'automatlife' ); ?></p>
      <div class="btn-group">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary btn--lg"><?php esc_html_e( 'Book Strategy Call', 'automatlife' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>" class="btn btn--outline btn--lg"><?php esc_html_e( 'Client Results', 'automatlife' ); ?></a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
