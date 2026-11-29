<?php

class ShowAvatarEmailEscapingTest extends WP_UnitTestCase {
	function testShowAvatarEscapesEmailInLink() {
		$email     = "x'onmouseover=alertXSS-POC-0//@example.com";
		$user_id   = self::factory()->user->create( array( 'user_email' => $email ) );
		$shortcode = new ShowAvatarShortcode();
		$html      = $shortcode->shortcode_handler( array(
			'id'         => $user_id,
			'show_email' => '1',
		) );

		$expected_email_markup = '<div class="email"><a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a></div>';

		$this->assertNotFalse( strpos( $html, $expected_email_markup ) );
		$this->assertSame( 0, preg_match( '/<a\b[^>]*\bonmouseover\s*=/i', $html ) );
	}
}