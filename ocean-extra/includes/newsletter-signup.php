<?php
/**
 * OceanWP Newsletter System: the newsletter sign-up of the setup wizard
 *
 * @package Ocean_Extra
 * @category Core
 * @author OceanWP
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * OceanWP Newsletter System
 */
class OceanWP_Newsletter_System {

    /**
     * Class instance.
     *
     * @var     object
     * @access  private
     */
    private static $_instance = null;

    /**
     * Main OceanWP_Newsletter_System Instance
     *
     * @static
     * @return Main OceanWP_Newsletter_System instance
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {

        add_action('wp_ajax_oe_newsletter_subscribe', [$this, 'ajax_subscribe']);
        add_action('wp_ajax_nopriv_oe_newsletter_subscribe', [$this, 'ajax_subscribe']);
    }

    /**
     * AJAX handler
     */
    public function ajax_subscribe() {

        check_ajax_referer('owp-onboarding', 'security');

        $email = isset($_POST['email'])
            ? sanitize_email($_POST['email'])
            : '';

        $user_type = isset($_POST['user_type'])
            ? sanitize_text_field($_POST['user_type'])
            : 'free';

        if (empty($email) || !is_email($email)) {
            wp_send_json_error('Invalid email address.');
        }

        $result = $this->subscribe($email, $user_type);

        if ($result === true) {

            wp_send_json_success('Successfully subscribed!');
        }

        wp_send_json_error($result);
    }

    /**
     * Send the email to OceanWP's sign-up service, which adds it to the mailing list.
     */
    private function subscribe($email, $user_type) {

        $submit_url = 'https://subscribe.oceanwp.org/';

        $body = [
            'email'  => $email,
            'source' => 'pro' === $user_type ? 'wizard-pro' : 'wizard-free',
        ];

        $response = wp_remote_post($submit_url, [
            'method'  => 'POST',
            'timeout' => 15,
            'headers' => [
                'User-Agent' => 'OceanExtra-Onboarding/1.0'
            ],
            'body' => $body
        ]);

        if (is_wp_error($response)) {
            return esc_html__('Connection to mailing server failed.', 'ocean-extra');
        }

        $code = wp_remote_retrieve_response_code($response);

        if ($code !== 200) {
            return esc_html__('Subscription failed. Please try again.', 'ocean-extra');
        }

        return true;
    }
}

/**
 * Initialize
 */
return OceanWP_Newsletter_System::instance();
