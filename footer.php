</main><!-- #main-content -->

<footer id="site-footer" class="site-footer">

	<!-- Footer Top: Brand -->
	<div class="footer-top">
		<div class="footer-top__inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo" rel="home" aria-label="<?php bloginfo( 'name' ); ?> — Home">
				<img
					src="<?php echo esc_url( content_url( 'uploads/ks-logo.jpeg' ) ); ?>"
					alt="<?php bloginfo( 'name' ); ?>"
					width="120"
					height="auto"
					loading="lazy"
				>
			</a>
			<p class="footer-tagline"><?php bloginfo( 'description' ); ?></p>
		</div>
	</div>

	<!-- Footer Middle: Columns -->
	<div class="footer-middle">
		<div class="footer-middle__inner">

			<!-- Column 1: Main Pages -->
			<div class="footer-col">
				<h3 class="footer-col__heading"><?php esc_html_e( 'Main Pages', 'claude-demo' ); ?></h3>
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer-main',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => function() {
						echo '<ul class="footer-menu">';
						echo '<li><a href="#">Home</a></li>';
						echo '<li><a href="#">About</a></li>';
						echo '<li><a href="#">Services</a></li>';
						echo '<li><a href="#">Portfolio</a></li>';
						echo '<li><a href="#">Contact</a></li>';
						echo '</ul>';
					},
					'depth'          => 1,
				] );
				?>
			</div>

			<!-- Column 2: Useful Links -->
			<div class="footer-col">
				<h3 class="footer-col__heading"><?php esc_html_e( 'Useful Links', 'claude-demo' ); ?></h3>
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer-useful',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => function() {
						echo '<ul class="footer-menu">';
						echo '<li><a href="#">Blog</a></li>';
						echo '<li><a href="#">FAQs</a></li>';
						echo '<li><a href="#">Support</a></li>';
						echo '<li><a href="#">Careers</a></li>';
						echo '</ul>';
					},
					'depth'          => 1,
				] );
				?>
			</div>

			<!-- Column 3: Legal -->
			<div class="footer-col">
				<h3 class="footer-col__heading"><?php esc_html_e( 'Legal', 'claude-demo' ); ?></h3>
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer-legal',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => function() {
						echo '<ul class="footer-menu">';
						echo '<li><a href="#">Privacy Policy</a></li>';
						echo '<li><a href="#">Terms of Service</a></li>';
						echo '<li><a href="#">Cookie Policy</a></li>';
						echo '<li><a href="#">Disclaimer</a></li>';
						echo '</ul>';
					},
					'depth'          => 1,
				] );
				?>
			</div>

			<!-- Column 4: Contact & Social -->
			<div class="footer-col footer-col--contact">
				<h3 class="footer-col__heading"><?php esc_html_e( 'Contact', 'claude-demo' ); ?></h3>
				<address class="footer-contact">
					<p>
						<span class="footer-contact__label"><?php esc_html_e( 'Email:', 'claude-demo' ); ?></span>
						<a href="mailto:hello@example.com">hello@example.com</a>
					</p>
					<p>
						<span class="footer-contact__label"><?php esc_html_e( 'Phone:', 'claude-demo' ); ?></span>
						<a href="tel:+10000000000">+1 (000) 000-0000</a>
					</p>
					<p>
						<span class="footer-contact__label"><?php esc_html_e( 'Address:', 'claude-demo' ); ?></span>
						123 Main Street, Suite 100<br>
						City, State 00000
					</p>
				</address>

				<!-- Social Icons -->
				<div class="footer-social" aria-label="Social media links">
					<a href="#" class="footer-social__link" aria-label="Facebook" rel="noopener noreferrer" target="_blank">
						<!-- Facebook SVG -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">
							<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
						</svg>
					</a>
					<a href="#" class="footer-social__link" aria-label="Instagram" rel="noopener noreferrer" target="_blank">
						<!-- Instagram SVG -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
							<circle cx="12" cy="12" r="4"/>
							<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
						</svg>
					</a>
					<a href="#" class="footer-social__link" aria-label="LinkedIn" rel="noopener noreferrer" target="_blank">
						<!-- LinkedIn SVG -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">
							<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
							<rect x="2" y="9" width="4" height="12"/>
							<circle cx="4" cy="4" r="2"/>
						</svg>
					</a>
					<a href="#" class="footer-social__link" aria-label="YouTube" rel="noopener noreferrer" target="_blank">
						<!-- YouTube SVG -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">
							<path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/>
							<polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#fff"/>
						</svg>
					</a>
				</div>
			</div>

		</div><!-- .footer-middle__inner -->
	</div><!-- .footer-middle -->

	<!-- Footer Bottom Bar -->
	<div class="footer-bottom">
		<div class="footer-bottom__inner">
			<p class="footer-copyright">
				&copy; <?php echo esc_html( date( 'Y' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
				<?php esc_html_e( 'All rights reserved.', 'claude-demo' ); ?>
			</p>
			<nav class="footer-bottom-nav" aria-label="Footer legal links">
				<a href="#"><?php esc_html_e( 'Privacy Policy', 'claude-demo' ); ?></a>
				<a href="#"><?php esc_html_e( 'Terms of Service', 'claude-demo' ); ?></a>
			</nav>
		</div>
	</div><!-- .footer-bottom -->

</footer><!-- #site-footer -->

<!-- Mobile menu & dropdown toggle -->
<script>
(function () {
	var btn    = document.getElementById('hamburger-btn');
	var header = document.getElementById('site-header');

	if (btn && header) {
		btn.addEventListener('click', function () {
			var expanded = this.getAttribute('aria-expanded') === 'true';
			this.setAttribute('aria-expanded', String(!expanded));
			header.classList.toggle('nav-open');
		});
	}

	/* Dropdown: toggle sub-menus on click/touch for touch devices */
	var parents = document.querySelectorAll('.nav-menu .menu-item-has-children > a');
	parents.forEach(function (link) {
		link.addEventListener('click', function (e) {
			if (window.innerWidth <= 768) {
				e.preventDefault();
				var li = this.parentElement;
				li.classList.toggle('sub-open');
			}
		});
	});
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
