<?php
/**
 * Creates and synchronizes the legal pages as WordPress drafts.
 *
 * The page copy is kept in the theme so it can be reviewed and deployed with
 * the code. Published pages and drafts edited in WordPress are left untouched.
 */
function projecttheme_create_legal_pages() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$pages = array(
		'legal-notice' => array(
			'title'   => 'Legal Notice',
			'content' => <<<'HTML'
<p><strong>Draft:</strong> Add the city and country and applicable image and content credits before publishing.</p>
<h2>Media owner and responsible for the website</h2>
<p>Marie-Christine Pachler<br>Gallmeyergasse 15/15, [city, country]</p>
<h2>Contact</h2>
<p>Email: <a href="mailto:marie.pachler@gmail.com">marie.pachler@gmail.com</a></p>
<h2>About this website</h2>
<p>This website was created as part of the course “Web Design &amp; Development” at FH JOANNEUM during the winter semester 2026/27. It is a non-commercial student project created for educational purposes only.</p>
<p>The company, brand, products and services presented on this website are fictional. No actual commercial activities, purchases or bookings are offered.</p>
<h2>Image and content credits</h2>
<p>[List sources, authors and licenses of third-party images and other content, where applicable.]</p>
<p><em>Last updated: 9 December 2026</em></p>
HTML,
		),
		'privacy-policy' => array(
			'title'   => 'Privacy Policy',
			'content' => <<<'HTML'
<p><strong>Draft:</strong> Confirm the full contact address and exact hosting service before publishing.</p>
<h2>1. About this website</h2>
<p>This website was created as part of the course “Web Design &amp; Development” at FH JOANNEUM during the winter semester 2026/27. It is a non-commercial student project for educational purposes. The company, brand, products and services presented on this website are fictional.</p>
<h2>2. Data controller</h2>
<p>The student operating this website is responsible for processing personal data related to it.</p>
<p>Name: Marie-Christine Pachler<br>Contact address: Gallmeyergasse 15/15, [postal code, city, country]<br>Email: <a href="mailto:marie.pachler@gmail.com">marie.pachler@gmail.com</a></p>
<h2>3. Hosting and server log files</h2>
<p>The hosting service has been identified as WordPress. Please confirm the exact provider or service (for example WordPress.com or a WordPress installation hosted by another provider) and its applicable data retention and server location details before publication.</p>
<p>The hosting provider processes technical information needed to deliver the website and maintain its functionality, stability and security. This may include IP addresses, access times, requested resources and browser information. The specific retention period, server locations, and applicable legal basis must be confirmed for the hosting service used.</p>
<h2>4. External fonts</h2>
<p>The website loads fonts from Adobe Fonts (Typekit) using Adobe’s servers. When a page is opened, the browser requests the font stylesheet and font files; Adobe may receive the visitor’s IP address and technical information needed to deliver the fonts. Adobe states that the IP address is not stored for this font delivery. See <a href="https://www.adobe.com/privacy/policies/adobe-fonts.html" rel="noopener">Adobe Fonts privacy information</a>.</p>
<h2>5. Analytics and consent tools</h2>
<p>Google Tag Manager, Google Analytics 4 and Usercentrics are optional in the supplied project template. They are not configured in the current WordPress installation. If any of these services are added, this section and the consent setup must be updated before they are enabled.</p>
<h2>6. Contact</h2>
<p>For questions about personal data processed through this website, contact the data controller using the email address above. This is a fictional student project; please do not send sensitive personal information.</p>
<h2>7. Your data protection rights</h2>
<p>Under the GDPR, and subject to the applicable conditions, you may have the right to access, rectify or erase personal data, restrict or object to processing, receive data in a portable format, and withdraw consent at any time where processing is based on consent. You may also lodge a complaint with the Austrian Data Protection Authority (<a href="https://www.dsb.gv.at/" rel="noopener">Österreichische Datenschutzbehörde</a>).</p>
<p><em>Last updated: 9 December 2026</em></p>
HTML,
		),
	);

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		$content_hash = hash( 'sha256', $page['content'] );

		if ( $existing ) {
			if ( 'draft' !== $existing->post_status ) {
				continue;
			}

			$managed_hash = get_post_meta( $existing->ID, '_projecttheme_legal_page_hash', true );
			$current_hash = hash( 'sha256', $existing->post_content );

			// Adopt an existing draft once; later, only sync it if it is unchanged.
			if ( $managed_hash && ! hash_equals( $managed_hash, $current_hash ) ) {
				continue;
			}

			wp_update_post(
				array(
					'ID'           => $existing->ID,
					'post_title'   => $page['title'],
					'post_content' => $page['content'],
				),
				true
			);
			update_post_meta( $existing->ID, '_projecttheme_legal_page_hash', $content_hash );
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_status'    => 'draft',
				'post_title'     => $page['title'],
				'post_name'      => $slug,
				'post_content'   => $page['content'],
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			),
			true
		);

		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_projecttheme_legal_page_hash', $content_hash );
		}
	}
}
add_action( 'admin_init', 'projecttheme_create_legal_pages' );
