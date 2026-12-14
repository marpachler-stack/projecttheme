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
<h2>1. About this website</h2>
<p>This website was created as part of the course “Web Design &amp; Development” at FH JOANNEUM during the winter semester 2026/27.</p>
<p>It is a non-commercial student project created for educational purposes only. The company, brand, products and services presented on this website are fictional.</p>
<h2>2. Data Controller</h2>
<p>The student operating this website is responsible for the processing of personal data related to their website.</p>
<p>Name: Marie-Christine Pachler<br>Contact address: Gallmeyergasse 15/15<br>Email: <a href="mailto:marie.pachler@edu.fh-joanneum.at">marie.pachler@edu.fh-joanneum.at</a></p>
<h2>3. Hosting and Server Log Files</h2>
<p>This website is hosted using shared hosting services provided by:</p>
<p>easyname GmbH<br>Canettistraße 5/10<br>1100 Vienna, Austria<br><a href="https://www.easyname.at/" rel="noopener">https://www.easyname.at/</a></p>
<p>The hosting provider processes technical information necessary to deliver the website and ensure its functionality, stability and security. This may include IP addresses, access times, requested resources and browser information.</p>
<p>If access logs are enabled, IP addresses are anonymised after 24 hours, and the logs are deleted within a maximum of three months.</p>
<p>The hosting servers and backups are located in Vienna, Austria.</p>
<p>The legal basis for this processing is the legitimate interest in providing and maintaining a secure and functional website pursuant to Article 6(1)(f) GDPR.</p>
<p>Further information: <a href="https://www.easyname.at/de/support/webhosting/grundlegendes-wissen-webhosting/wie-lange-werden-daten-bei-uns-gespeichert" rel="noopener">easyname data retention information</a></p>
<h2>4. Cookies and Consent Management – Usercentrics (optional)</h2>
<p>This website uses the Usercentrics Consent Management Platform (CMP) to manage consent for cookies and external services.</p>
<p>Provider:<br>Usercentrics GmbH<br>Sendlinger Straße 7<br>80331 Munich, Germany</p>
<p>The service records and manages visitors' privacy preferences. The following information may be processed:</p>
<ul><li>IP address</li><li>Consent ID</li><li>Consent preferences</li><li>Date and time of consent</li><li>Browser and device information</li></ul>
<p>The processing serves to document consent decisions and comply with legal obligations pursuant to Article 6(1)(c) GDPR.</p>
<p>Visitors can change or withdraw their consent at any time using the cookie settings available on this website.</p>
<p>Consent data is retained for [applicable retention period according to the CMP configuration and provider documentation].</p>
<p>Further information: <a href="https://usercentrics.com/privacy-policy-cmp/" rel="noopener">Usercentrics privacy policy</a></p>
<h2>5. Google Tag Manager (optional)</h2>
<p>This website uses Google Tag Manager, provided by Google Ireland Limited, Gordon House, Barrow Street, Dublin, Ireland.</p>
<p>Google Tag Manager is used to manage and deploy website scripts and tracking technologies. It does not itself provide visitor analytics.</p>
<p>Technical information may be processed when connecting to Google's servers. According to Google, standard HTTP request logs associated with Google Tag Manager are deleted within 14 days.</p>
<p>Consent-dependent tags are only activated after the visitor has provided consent.</p>
<p>Legal basis: [Applicable legal basis according to the implementation.]</p>
<p>International data transfers and safeguards: [Complete according to the applicable Google service terms.]</p>
<p>Further information: <a href="https://support.google.com/tagmanager/answer/9323295" rel="noopener">Google Tag Manager information</a></p>
<h2>6. Google Analytics 4 (optional)</h2>
<p>This website uses Google Analytics 4, provided by Google Ireland Limited, to understand how visitors interact with the website.</p>
<p>The service may process information such as:</p>
<ul><li>Page views</li><li>Website interactions</li><li>Session duration</li><li>Device and browser information</li><li>Traffic sources</li><li>Online identifiers</li></ul>
<p>Google Analytics is only activated after the visitor has provided consent pursuant to Article 6(1)(a) GDPR.</p>
<p>Consent can be withdrawn at any time through the cookie settings.</p>
<p>Data retention period: [Retention period configured in Google Analytics.]</p>
<p>International data transfers and safeguards: [Complete according to the applicable Google service terms.]</p>
<p>Further information: <a href="https://policies.google.com/privacy" rel="noopener">Google privacy policy</a></p>
<h2>7. External Services (optional)</h2>
<p>This website uses the following external services:</p>
<p>Adobe Fonts</p>
<p>For each external service, provide the following information:</p>
<ul><li>Service and provider</li><li>Purpose of the service</li><li>Personal data processed</li><li>Legal basis</li><li>Data retention period</li><li>International data transfers and applicable safeguards</li><li>Link to the provider's privacy policy</li></ul>
<p>Services requiring consent are only activated after the visitor has provided consent.</p>
<h2>8. Contact Forms (optional)</h2>
<p>If you contact us using the contact form on this website, the information you provide may be processed to respond to your enquiry.</p>
<p>This may include:</p>
<ul><li>Name</li><li>Email address</li><li>Message</li></ul>
<p>The legal basis for processing is the legitimate interest in responding to enquiries pursuant to Article 6(1)(f) GDPR, where applicable.</p>
<p>The data will be deleted when it is no longer required to respond to the enquiry, unless further retention is legally required.</p>
<p>Data recipients: [Relevant hosting or email service providers.]</p>
<p>This website is a fictional student project. Please do not submit sensitive personal information.</p>
<h2>9. Your Data Protection Rights</h2>
<p>Under the General Data Protection Regulation (GDPR), you have the following rights, subject to the applicable legal conditions:</p>
<ul><li>Right of access</li><li>Right to rectification</li><li>Right to erasure</li><li>Right to restriction of processing</li><li>Right to data portability</li><li>Right to object</li><li>Right to withdraw consent at any time, without affecting the lawfulness of processing before withdrawal</li></ul>
<p>You also have the right to lodge a complaint with a data protection supervisory authority.</p>
<p>Austrian Data Protection Authority<br>Österreichische Datenschutzbehörde<br><a href="https://www.dsb.gv.at/" rel="noopener">https://www.dsb.gv.at/</a></p>
<p>For questions regarding the processing of your personal data, please contact the data controller listed above.</p>
<p><em>Last updated: 14.12.2026</em></p>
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
