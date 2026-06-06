<?php
/**
 * Footer Template
 *
 * @package AutomatLife
 */
?>

</main><!-- #main-content -->

<!-- =============================================
     SITE FOOTER
     ============================================= -->
<footer class="site-footer" role="contentinfo" aria-label="<?php esc_attr_e( 'Site footer', 'automatlife' ); ?>">
  <div class="container">

    <!-- FOOTER MAIN GRID -->
    <div class="footer-main">

      <!-- Brand Column -->
      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php esc_attr_e( 'AutomatLife Home', 'automatlife' ); ?>">
          <div class="site-logo__mark" aria-hidden="true">
            <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M10 2L3 6v8l7 4 7-4V6L10 2z" stroke="white" stroke-width="1.5" stroke-linejoin="round"/>
              <path d="M10 2v12M3 6l7 4 7-4" stroke="white" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
          </div>
          <span class="site-logo__text">Automat<span>Life</span></span>
        </a>
        <p>
          <?php esc_html_e( 'Empowering businesses with AI-powered automation, intelligent chatbots, and content systems that scale without limits.', 'automatlife' ); ?>
        </p>

        <!-- Social Links -->
        <div class="footer-social" aria-label="<?php esc_attr_e( 'Social media links', 'automatlife' ); ?>">
          <!-- Twitter / X -->
          <a href="https://twitter.com/automatlife" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Follow on X (Twitter)', 'automatlife' ); ?>">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
          </a>
          <!-- LinkedIn -->
          <a href="https://linkedin.com/company/automatlife" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Connect on LinkedIn', 'automatlife' ); ?>">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/>
              <circle cx="4" cy="4" r="2"/>
            </svg>
          </a>
          <!-- Instagram -->
          <a href="https://instagram.com/automatlife" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Follow on Instagram', 'automatlife' ); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
              <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
            </svg>
          </a>
          <!-- YouTube -->
          <a href="https://youtube.com/@automatlife" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Watch on YouTube', 'automatlife' ); ?>">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 001.46 6.42 29 29 0 001 12a29 29 0 00.46 5.58 2.78 2.78 0 001.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.96A29 29 0 0023 12a29 29 0 00-.46-5.58z"/>
              <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="white"/>
            </svg>
          </a>
        </div>
      </div>

      <!-- Services Column -->
      <div class="footer-col">
        <h5><?php esc_html_e( 'Services', 'automatlife' ); ?></h5>
        <ul>
          <?php if ( has_nav_menu( 'footer-1' ) ) :
            wp_nav_menu( array(
              'theme_location' => 'footer-1',
              'container'      => false,
              'items_wrap'     => '%3$s',
              'fallback_cb'    => false,
            ) );
          else : ?>
          <li><a href="<?php echo esc_url( home_url( '/services/website-chatbot/' ) ); ?>"><?php esc_html_e( 'Website Chatbot', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/services/business-automations/' ) ); ?>"><?php esc_html_e( 'Business Automations', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/services/content-creator-zone/' ) ); ?>"><?php esc_html_e( 'Content Creator Zone', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'All Services', 'automatlife' ); ?></a></li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Company Column -->
      <div class="footer-col">
        <h5><?php esc_html_e( 'Company', 'automatlife' ); ?></h5>
        <ul>
          <?php if ( has_nav_menu( 'footer-2' ) ) :
            wp_nav_menu( array(
              'theme_location' => 'footer-2',
              'container'      => false,
              'items_wrap'     => '%3$s',
              'fallback_cb'    => false,
            ) );
          else : ?>
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>"><?php esc_html_e( 'Testimonials', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>"><?php esc_html_e( 'Careers', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'automatlife' ); ?></a></li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Resources Column -->
      <div class="footer-col">
        <h5><?php esc_html_e( 'Resources', 'automatlife' ); ?></h5>
        <ul>
          <?php if ( has_nav_menu( 'footer-3' ) ) :
            wp_nav_menu( array(
              'theme_location' => 'footer-3',
              'container'      => false,
              'items_wrap'     => '%3$s',
              'fallback_cb'    => false,
            ) );
          else : ?>
          <li><a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>"><?php esc_html_e( 'Case Studies', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'FAQ', 'automatlife' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/docs/' ) ); ?>"><?php esc_html_e( 'Documentation', 'automatlife' ); ?></a></li>
          <li>
            <!-- WhatsApp quick contact -->
            <a href="https://wa.me/1234567890" target="_blank" rel="noopener noreferrer">
              <?php esc_html_e( 'WhatsApp Us', 'automatlife' ); ?>
            </a>
          </li>
          <?php endif; ?>
        </ul>
      </div>

    </div><!-- .footer-main -->

    <!-- FOOTER BOTTOM BAR -->
    <div class="footer-bottom">
      <p>
        &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">AutomatLife</a>.
        <?php esc_html_e( 'All rights reserved.', 'automatlife' ); ?>
      </p>

      <nav class="footer-bottom-links" aria-label="<?php esc_attr_e( 'Legal navigation', 'automatlife' ); ?>">
        <?php if ( has_nav_menu( 'legal' ) ) :
          wp_nav_menu( array(
            'theme_location' => 'legal',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'fallback_cb'    => false,
          ) );
        else : ?>
        <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'automatlife' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>"><?php esc_html_e( 'Terms of Service', 'automatlife' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>"><?php esc_html_e( 'Cookies', 'automatlife' ); ?></a>
        <?php endif; ?>
      </nav>
    </div><!-- .footer-bottom -->

  </div><!-- .container -->
</footer><!-- .site-footer -->

<?php wp_footer(); ?>
</body>
</html>
