<?php
/**
 * Custom Footer - California Pirate Party
 * @package Pirate Rogue CA
 */
?>
</main>

<footer class="capirates-footer">
  <div class="footer-inner">
    <div class="footer-left">
      <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/logo-capirates.jpg'); ?>" alt="<?php bloginfo('name'); ?>">
      <p>The California Pirate Party. Fighting for digital rights, civil liberties, and government transparency since 2012.</p>
    </div>
    <div class="footer-links">
      <div class="footer-col">
        <h4>Navigate</h4>
        <a href="<?php echo esc_url(home_url('/platform/')); ?>">Platform</a>
        <a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a>
        <a href="<?php echo esc_url(home_url('/leadership/')); ?>">Leadership</a>
        <a href="<?php echo esc_url(home_url('/news/')); ?>">News</a>
        <a href="<?php echo esc_url(home_url('/events/')); ?>">Events</a>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
      </div>
      <div class="footer-col">
        <h4>Act</h4>
        <a href="<?php echo esc_url(home_url('/join/')); ?>">Join / Register</a>
        <a href="<?php echo esc_url(home_url('/volunteer/')); ?>">Volunteer</a>
        <a href="<?php echo esc_url(home_url('/donate/')); ?>">Donate</a>
        <a href="<?php echo esc_url(home_url('/run-for-office/')); ?>">Run for Office</a>
        <a href="<?php echo esc_url(home_url('/shop/')); ?>">Shop</a>
      </div>
      <div class="footer-col">
        <h4>Connect</h4>
        <a href="https://twitter.com/CAParrrrty" target="_blank" rel="noopener">Twitter / X</a>
        <a href="#">Mastodon</a>
        <a href="#">Discord</a>
        <a href="https://github.com/CaliforniaPirateParty" target="_blank" rel="noopener">GitHub</a>
        <a href="#">Reddit</a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; <?php echo date('Y'); ?> California Pirate Party &middot; Not authorized by any candidate or candidate's committee &middot; capirates.org
  </div>
</footer>

</div><!-- end .container-all -->

<?php wp_footer(); ?>

</body>
</html>
