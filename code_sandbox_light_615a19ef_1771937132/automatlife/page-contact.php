<?php
/**
 * Template Name: Contact Page
 *
 * @package AutomatLife
 */

get_header();
?>

<!-- =============================================
     CONTACT SECTION
     ============================================= -->
<section class="section contact-section" aria-labelledby="contact-heading">
  <div class="container">

    <div class="contact-grid">

      <!-- ── LEFT: Contact Info ── -->
      <div class="contact-info reveal">

        <span class="eyebrow" style="display:block;margin-bottom:1rem;">
          <?php esc_html_e( 'Get In Touch', 'automatlife' ); ?>
        </span>

        <h1 id="contact-heading">
          <?php esc_html_e( "Let's Build Something Powerful Together", 'automatlife' ); ?>
        </h1>

        <p>
          <?php esc_html_e( "Book a free strategy session, ask a question, or get a custom quote. We'll get back to you within 4 business hours.", 'automatlife' ); ?>
        </p>

        <!-- Contact Details -->
        <div class="contact-info__item">
          <div class="contact-info__item-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>
          <div>
            <strong><?php esc_html_e( 'Email Us', 'automatlife' ); ?></strong>
            <span>
              <a href="mailto:hello@automatlife.com" style="color:var(--color-primary);">
                hello@automatlife.com
              </a>
            </span>
          </div>
        </div>

        <div class="contact-info__item">
          <div class="contact-info__item-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.08 12 19.79 19.79 0 012.12 3.5 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
            </svg>
          </div>
          <div>
            <strong><?php esc_html_e( 'Call / WhatsApp', 'automatlife' ); ?></strong>
            <span>
              <a href="tel:+1234567890" style="color:var(--color-primary);">+1 (234) 567-890</a>
            </span>
          </div>
        </div>

        <div class="contact-info__item">
          <div class="contact-info__item-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/>
              <polyline points="12 6 12 12 16 14"/>
            </svg>
          </div>
          <div>
            <strong><?php esc_html_e( 'Response Time', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Within 4 business hours', 'automatlife' ); ?></span>
          </div>
        </div>

        <!-- WhatsApp CTA Block -->
        <a href="https://wa.me/1234567890?text=Hi%20AutomatLife!%20I'm%20interested%20in%20your%20services."
           target="_blank"
           rel="noopener noreferrer"
           class="whatsapp-cta"
           aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'automatlife' ); ?>">
          <div class="whatsapp-cta__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
          </div>
          <div>
            <strong><?php esc_html_e( 'Chat on WhatsApp', 'automatlife' ); ?></strong>
            <span><?php esc_html_e( 'Quick replies — usually within 30 minutes', 'automatlife' ); ?></span>
          </div>
        </a>

      </div><!-- .contact-info -->

      <!-- ── RIGHT: Contact Form ── -->
      <div class="contact-form-wrap reveal">

        <h3 style="margin-bottom:1.5rem;font-size:1.25rem;">
          <?php esc_html_e( 'Send Us a Message', 'automatlife' ); ?>
        </h3>

        <!--
          WORDPRESS BACKEND NOTE:
          This form submits via AJAX to the wp_ajax handler registered in functions.php.
          For production, also consider Contact Form 7 or WPForms as an alternative.
          Replace action="automatlife_contact" with your preferred form plugin shortcode.
        -->
        <form
          id="contact-form"
          class="contact-form"
          novalidate
          aria-label="<?php esc_attr_e( 'Contact form', 'automatlife' ); ?>"
        >

          <?php wp_nonce_field( 'automatlife_nonce', 'contact_nonce' ); ?>

          <!-- Honeypot (spam protection) -->
          <div class="form-honeypot" aria-hidden="true">
            <label for="website_url"><?php esc_html_e( 'Leave this field empty', 'automatlife' ); ?></label>
            <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
          </div>

          <!-- Name + Email row -->
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="contact-name">
                <?php esc_html_e( 'Full Name', 'automatlife' ); ?>
                <span aria-hidden="true" style="color:var(--color-primary);">*</span>
              </label>
              <input
                type="text"
                id="contact-name"
                name="name"
                class="form-input"
                placeholder="<?php esc_attr_e( 'John Smith', 'automatlife' ); ?>"
                required
                autocomplete="name"
              >
            </div>

            <div class="form-group">
              <label class="form-label" for="contact-email">
                <?php esc_html_e( 'Email Address', 'automatlife' ); ?>
                <span aria-hidden="true" style="color:var(--color-primary);">*</span>
              </label>
              <input
                type="email"
                id="contact-email"
                name="email"
                class="form-input"
                placeholder="<?php esc_attr_e( 'john@company.com', 'automatlife' ); ?>"
                required
                autocomplete="email"
              >
            </div>
          </div>

          <!-- Business Type -->
          <div class="form-group">
            <label class="form-label" for="contact-business">
              <?php esc_html_e( 'Business Type', 'automatlife' ); ?>
            </label>
            <select
              id="contact-business"
              name="business_type"
              class="form-select"
              aria-label="<?php esc_attr_e( 'Select your business type', 'automatlife' ); ?>"
            >
              <option value="" disabled selected><?php esc_html_e( 'Select your business type', 'automatlife' ); ?></option>
              <option value="ecommerce"><?php esc_html_e( 'E-Commerce / Retail', 'automatlife' ); ?></option>
              <option value="agency"><?php esc_html_e( 'Marketing / Digital Agency', 'automatlife' ); ?></option>
              <option value="saas"><?php esc_html_e( 'SaaS / Technology', 'automatlife' ); ?></option>
              <option value="coach"><?php esc_html_e( 'Coach / Consultant', 'automatlife' ); ?></option>
              <option value="creator"><?php esc_html_e( 'Content Creator', 'automatlife' ); ?></option>
              <option value="realestate"><?php esc_html_e( 'Real Estate', 'automatlife' ); ?></option>
              <option value="healthcare"><?php esc_html_e( 'Healthcare / Wellness', 'automatlife' ); ?></option>
              <option value="other"><?php esc_html_e( 'Other', 'automatlife' ); ?></option>
            </select>
          </div>

          <!-- Service Interest -->
          <div class="form-group">
            <label class="form-label" for="contact-service">
              <?php esc_html_e( 'I\'m Interested In', 'automatlife' ); ?>
            </label>
            <select
              id="contact-service"
              name="service_interest"
              class="form-select"
              aria-label="<?php esc_attr_e( 'Select service interest', 'automatlife' ); ?>"
            >
              <option value="" disabled selected><?php esc_html_e( 'Which service interests you?', 'automatlife' ); ?></option>
              <option value="chatbot"><?php esc_html_e( 'Website Chatbot', 'automatlife' ); ?></option>
              <option value="automations"><?php esc_html_e( 'Business Automations', 'automatlife' ); ?></option>
              <option value="content"><?php esc_html_e( 'Content Creator Zone', 'automatlife' ); ?></option>
              <option value="all"><?php esc_html_e( 'All Services / Not Sure Yet', 'automatlife' ); ?></option>
            </select>
          </div>

          <!-- Message -->
          <div class="form-group">
            <label class="form-label" for="contact-message">
              <?php esc_html_e( 'Message', 'automatlife' ); ?>
              <span aria-hidden="true" style="color:var(--color-primary);">*</span>
            </label>
            <textarea
              id="contact-message"
              name="message"
              class="form-textarea"
              placeholder="<?php esc_attr_e( "Tell us about your business and what you'd like to automate...", 'automatlife' ); ?>"
              required
              rows="5"
              aria-describedby="message-hint"
            ></textarea>
            <span id="message-hint" style="font-size:0.75rem;color:var(--color-text-muted);margin-top:0.4rem;display:block;">
              <?php esc_html_e( 'Minimum 20 characters. Be as detailed as you like.', 'automatlife' ); ?>
            </span>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn btn--primary btn--lg" style="width:100%;justify-content:center;" id="contact-submit">
            <span class="btn-label"><?php esc_html_e( 'Send Message', 'automatlife' ); ?></span>
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
              <path d="M4 9h10M9 4l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </button>

          <!-- Form feedback messages -->
          <div id="form-success" role="alert" aria-live="polite" style="display:none; margin-top:1rem; padding:1rem; background:rgba(34,197,94,0.12); border:1px solid rgba(34,197,94,0.3); border-radius:var(--radius-md); color:#4ade80; font-size:0.875rem; text-align:center;">
          </div>
          <div id="form-error" role="alert" aria-live="polite" style="display:none; margin-top:1rem; padding:1rem; background:rgba(239,68,68,0.12); border:1px solid rgba(239,68,68,0.3); border-radius:var(--radius-md); color:#f87171; font-size:0.875rem; text-align:center;">
          </div>

        </form>

      </div><!-- .contact-form-wrap -->

    </div><!-- .contact-grid -->

    <!-- ── Google Map Placeholder ── -->
    <div class="map-placeholder reveal" style="margin-top:var(--space-4xl);" aria-label="<?php esc_attr_e( 'Location map placeholder', 'automatlife' ); ?>">
      <!--
        REPLACE THIS BLOCK WITH GOOGLE MAPS EMBED:
        <iframe
          src="https://www.google.com/maps/embed?pb=YOUR_EMBED_CODE"
          width="100%"
          height="320"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="AutomatLife office location"
        ></iframe>
      -->
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
        <circle cx="12" cy="10" r="3"/>
      </svg>
      <p><?php esc_html_e( 'Google Map Placeholder — Replace with embedded map', 'automatlife' ); ?></p>
      <span style="font-size:0.75rem;color:var(--color-text-muted);">
        <?php esc_html_e( 'AutomatLife HQ — Serving clients globally', 'automatlife' ); ?>
      </span>
    </div>

  </div>
</section>

<?php get_footer(); ?>
