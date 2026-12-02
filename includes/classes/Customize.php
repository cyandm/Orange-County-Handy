<?php

/**
 * Customize
 * this class is used to register customize in theme
 * @package CyanTheme
 */

namespace Cyan\Theme\Classes;

class Customize
{

	private static $wpCustomize;

	public static function init()
	{
		add_action('customize_register', [__CLASS__, 'register']);
		add_action('customize_controls_enqueue_scripts', [__CLASS__, 'enqueueControls']);
	}

	public static function enqueueControls()
	{
		wp_register_script('cyn-customize-notify-tests', false, ['customize-controls', 'jquery'], THEME_VERSION, true);
		wp_enqueue_script('cyn-customize-notify-tests');
		wp_localize_script('cyn-customize-notify-tests', 'cynTelegramCustomize', [
			'restUrl' => esc_url_raw(rest_url('cyn/v1/telegram/test')),
			'nonce' => wp_create_nonce('wp_rest'),
			'sending' => __('Sending…', 'orange-county-handy'),
			'success' => __('Test message sent. Check Telegram.', 'orange-county-handy'),
			'failed' => __('Test failed.', 'orange-county-handy'),
			'missing' => __('Enter Bot Token and User ID first.', 'orange-county-handy'),
		]);
		wp_localize_script('cyn-customize-notify-tests', 'cynWhatsAppCustomize', [
			'restUrl' => esc_url_raw(rest_url('cyn/v1/whatsapp/test')),
			'nonce' => wp_create_nonce('wp_rest'),
			'sending' => __('Sending…', 'orange-county-handy'),
			'success' => __('Test message sent. Check WhatsApp.', 'orange-county-handy'),
			'failed' => __('Test failed.', 'orange-county-handy'),
			'missing' => __('Enter Access Token, Phone Number ID and recipient number first.', 'orange-county-handy'),
		]);
		wp_localize_script('cyn-customize-notify-tests', 'cynTwilioCustomize', [
			'restUrl' => esc_url_raw(rest_url('cyn/v1/twilio/test')),
			'nonce' => wp_create_nonce('wp_rest'),
			'sending' => __('Sending…', 'orange-county-handy'),
			'success' => __('Test SMS sent. Check your phone.', 'orange-county-handy'),
			'failed' => __('Test failed.', 'orange-county-handy'),
			'missing' => __('Enter Account SID, Auth Token, From number and recipient number(s) first.', 'orange-county-handy'),
		]);
		wp_add_inline_script(
			'cyn-customize-notify-tests',
			<<<'JS'
(function ($) {
	function val(id) {
		try { return String(wp.customize(id)() || '').trim(); } catch (e) { return ''; }
	}
	$(document).on('click', '#cyn-telegram-test-btn', function (e) {
		e.preventDefault();
		var $btn = $(this);
		var $result = $('#cyn-telegram-test-result');
		var token = val('telegram_bot_token');
		var chatId = val('telegram_user_id');
		if (!token || !chatId) {
			$result.css('color', '#b32d2e').text(cynTelegramCustomize.missing);
			return;
		}
		$btn.prop('disabled', true);
		$result.css('color', '#1d2327').text(cynTelegramCustomize.sending);
		$.ajax({
			url: cynTelegramCustomize.restUrl,
			method: 'POST',
			beforeSend: function (xhr) { xhr.setRequestHeader('X-WP-Nonce', cynTelegramCustomize.nonce); },
			data: { token: token, chat_id: chatId },
		}).done(function (res) {
			$result.css('color', '#00a32a').text((res && res.message) || cynTelegramCustomize.success);
		}).fail(function (xhr) {
			var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error)) || cynTelegramCustomize.failed;
			$result.css('color', '#b32d2e').text(msg);
		}).always(function () {
			$btn.prop('disabled', false);
		});
	});
	$(document).on('click', '#cyn-whatsapp-test-btn', function (e) {
		e.preventDefault();
		var $btn = $(this);
		var $result = $('#cyn-whatsapp-test-result');
		var token = val('whatsapp_access_token');
		var phoneId = val('whatsapp_phone_number_id');
		var to = val('whatsapp_to');
		if (!token || !phoneId || !to) {
			$result.css('color', '#b32d2e').text(cynWhatsAppCustomize.missing);
			return;
		}
		$btn.prop('disabled', true);
		$result.css('color', '#1d2327').text(cynWhatsAppCustomize.sending);
		$.ajax({
			url: cynWhatsAppCustomize.restUrl,
			method: 'POST',
			beforeSend: function (xhr) { xhr.setRequestHeader('X-WP-Nonce', cynWhatsAppCustomize.nonce); },
			data: {
				token: token,
				phone_number_id: phoneId,
				to: to,
				template: val('whatsapp_template_name'),
				language: val('whatsapp_template_language')
			},
		}).done(function (res) {
			$result.css('color', '#00a32a').text((res && res.message) || cynWhatsAppCustomize.success);
		}).fail(function (xhr) {
			var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error)) || cynWhatsAppCustomize.failed;
			$result.css('color', '#b32d2e').text(msg);
		}).always(function () {
			$btn.prop('disabled', false);
		});
	});
	$(document).on('click', '#cyn-twilio-test-btn', function (e) {
		e.preventDefault();
		var $btn = $(this);
		var $result = $('#cyn-twilio-test-result');
		var sid = val('twilio_account_sid');
		var token = val('twilio_auth_token');
		var from = val('twilio_from');
		var to = val('twilio_to');
		if (!sid || !token || !from || !to) {
			$result.css('color', '#b32d2e').text(cynTwilioCustomize.missing);
			return;
		}
		$btn.prop('disabled', true);
		$result.css('color', '#1d2327').text(cynTwilioCustomize.sending);
		$.ajax({
			url: cynTwilioCustomize.restUrl,
			method: 'POST',
			beforeSend: function (xhr) { xhr.setRequestHeader('X-WP-Nonce', cynTwilioCustomize.nonce); },
			data: { sid: sid, token: token, from: from, to: to },
		}).done(function (res) {
			$result.css('color', '#00a32a').text((res && res.message) || cynTwilioCustomize.success);
		}).fail(function (xhr) {
			var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error)) || cynTwilioCustomize.failed;
			$result.css('color', '#b32d2e').text(msg);
		}).always(function () {
			$btn.prop('disabled', false);
		});
	});
})(jQuery);
JS
		);
	}


	public static function register($wp_customize)
	{
		self::$wpCustomize = $wp_customize;
		self::registerPanelCustomCode();
		self::registerPanelInformation();
	}

	/** @return bool */
	private static function canUseNotifyTestControl()
	{
		return class_exists('WP_Customize_Control');
	}

	private static function addControl($section, $type, $id, $label, $description = '')
	{

		$sanitize = 'sanitize_text_field';
		if ($type === 'textarea') {
			$sanitize = str_contains($id, '_code_') ? static fn($value) => is_string($value) ? $value : '' : 'sanitize_textarea_field';
		} elseif ($type === 'file') {
			$sanitize = 'esc_url_raw';
		} elseif (str_contains($id, 'email')) {
			$sanitize = 'sanitize_email';
		}

		self::$wpCustomize->add_setting(
			$id,
			['type' => 'option', 'sanitize_callback' => $sanitize]
		);


		if ($type == "file") {
			self::$wpCustomize->add_control(
				new \WP_Customize_Upload_Control(
					self::$wpCustomize,
					$id,
					[
						'label' => $label,
						'section' => $section,
						'settings' => $id,
						'description' => $description,
					]
				)
			);
		}

		if ($type != 'file') {
			self::$wpCustomize->add_control(
				$id,
				[
					'label' => $label,
					'section' => $section,
					'settings' => $id,
					'type' => $type,
					'description' => $description,
				]
			);
		}
	}

	private static function registerPanelCustomCode()
	{
		self::$wpCustomize->add_panel('custom_code', ['title' => __('Custom code settings', 'orange-county-handy'), 'priority' => 1]);

		self::$wpCustomize->add_section('head_section', ['title' => __('Inside head tag', 'orange-county-handy'), 'priority' => 1, 'panel' => 'custom_code']);

		for ($i = 1; $i <= 10; $i++) {
			self::addControl('head_section', 'textarea', "cyn_head_code_$i", sprintf(__('Custom code %d', 'orange-county-handy'), $i));
		}

		self::$wpCustomize->add_section('start_body_section', ['title' => __('Start of body tag', 'orange-county-handy'), 'priority' => 1, 'panel' => 'custom_code']);

		for ($i = 1; $i <= 10; $i++) {
			self::addControl('start_body_section', 'textarea', "cyn_start_body_code_$i", sprintf(__('Custom code %d', 'orange-county-handy'), $i));
		}

		self::$wpCustomize->add_section('end_body_section', ['title' => __('End of body tag', 'orange-county-handy'), 'priority' => 1, 'panel' => 'custom_code']);

		for ($i = 1; $i <= 10; $i++) {
			self::addControl('end_body_section', 'textarea', "cyn_end_body_code_$i", sprintf(__('Custom code %d', 'orange-county-handy'), $i));
		}
	}

	private static function registerPanelInformation()
	{
		self::$wpCustomize->add_panel('information', ['title' => 'Site Information', 'priority' => 1]);

		self::$wpCustomize->add_section('social_section', ['title' => 'Social Media', 'priority' => 1, 'panel' => 'information']);
		self::$wpCustomize->add_section('address_section', ['title' => 'Contact Info', 'priority' => 1, 'panel' => 'information']);
		self::$wpCustomize->add_section('logo_section', ['title' => 'Other Logos', 'priority' => 1, 'panel' => 'information']);
		self::$wpCustomize->add_section('reviews_section', ['title' => 'Reviews Archive', 'priority' => 1, 'panel' => 'information']);
		self::$wpCustomize->add_section('blog_section', ['title' => 'Blog Archive', 'priority' => 1, 'panel' => 'information']);
		self::$wpCustomize->add_section('services_section', ['title' => 'Services Archive', 'priority' => 1, 'panel' => 'information']);
		self::$wpCustomize->add_section('faq_section', ['title' => 'FAQ Section', 'priority' => 1, 'panel' => 'information']);

		self::addControl('social_section', 'text', 'instagram_link', 'Instagram URL');
		self::addControl('social_section', 'text', 'whatsapp_number', 'WhatsApp URL');
		self::addControl('social_section', 'text', 'twitter_link', 'X (Twitter) URL');
		self::addControl('social_section', 'text', 'facebook_link', 'Facebook URL');
		self::addControl('social_section', 'text', 'linkedin_link', 'LinkedIn URL');

		self::addControl('address_section', 'text', 'phone_number', 'Phone Number');
		self::addControl('address_section', 'text', 'phone_number_support', 'Support Phone Number');
		self::$wpCustomize->add_setting('header_cta_action', [
			'type' => 'option',
			'default' => 'quote',
			'sanitize_callback' => static fn($value) => in_array($value, ['quote', 'phone'], true) ? $value : 'quote',
		]);
		self::$wpCustomize->add_control('header_cta_action', [
			'label' => __('Header button action', 'orange-county-handy'),
			'description' => __('Desktop and mobile header CTA: open the Get Quote page, or dial the Phone Number above.', 'orange-county-handy'),
			'section' => 'address_section',
			'settings' => 'header_cta_action',
			'type' => 'select',
			'choices' => [
				'quote' => __('Get Quote page', 'orange-county-handy'),
				'phone' => __('Phone number (call)', 'orange-county-handy'),
			],
		]);
		self::addControl('address_section', 'text', 'email_address', 'Email');
		self::addControl('address_section', 'text', 'receiver_form_email_one', 'Forms Recipient 1', 'Primary inbox for Contact and Quote forms. Empty slots are skipped; if all three are empty, falls back to Email above.');
		self::addControl('address_section', 'text', 'receiver_form_email_two', 'Forms Recipient 2', 'Optional second inbox. Left empty = skipped.');
		self::addControl('address_section', 'text', 'receiver_form_email_three', 'Forms Recipient 3', 'Optional third inbox. Left empty = skipped.');
		self::addControl('address_section', 'text', 'telegram_bot_token', 'Telegram Bot Token', 'From @BotFather. When both token and User ID are set, every form submission is also sent to Telegram.');
		self::addControl('address_section', 'text', 'telegram_user_id', 'Telegram User ID', 'Numeric chat ID that receives notifications. Start a chat with your bot first so it can message you.');
		if (self::canUseNotifyTestControl()) {
			self::$wpCustomize->add_setting('telegram_test_button', ['type' => 'option', 'default' => '', 'sanitize_callback' => '__return_empty_string']);
			self::$wpCustomize->add_control(new TelegramTestControl(self::$wpCustomize, 'telegram_test_button', [
				'label' => __('Telegram test', 'orange-county-handy'),
				'description' => __('Sends a test message with the Token and User ID currently entered above (Publish not required).', 'orange-county-handy'),
				'section' => 'address_section',
				'settings' => 'telegram_test_button',
			]));
		}
		self::addControl('address_section', 'text', 'twilio_account_sid', 'Twilio Account SID', 'From Twilio Console → Account Info. Starts with AC…');
		self::addControl('address_section', 'textarea', 'twilio_auth_token', 'Twilio Auth Token', 'From Twilio Console → Account Info. Keep private.');
		self::addControl('address_section', 'text', 'twilio_from', 'Twilio From Number', 'Your Twilio phone number in E.164, e.g. +19495551234.');
		self::addControl('address_section', 'text', 'twilio_to', 'SMS Recipients', 'Cell number(s) that receive form alerts, E.164. Comma-separate for more than one.');
		if (self::canUseNotifyTestControl()) {
			self::$wpCustomize->add_setting('twilio_test_button', ['type' => 'option', 'default' => '', 'sanitize_callback' => '__return_empty_string']);
			self::$wpCustomize->add_control(new TwilioTestControl(self::$wpCustomize, 'twilio_test_button', [
				'label' => __('Twilio SMS test', 'orange-county-handy'),
				'description' => __('Uses the Twilio fields above (Publish not required).', 'orange-county-handy'),
				'section' => 'address_section',
				'settings' => 'twilio_test_button',
			]));
		}
		self::addControl('address_section', 'textarea', 'whatsapp_access_token', 'WhatsApp Access Token', 'Meta System User token with whatsapp_business_messaging. From Meta Business Suite / App Dashboard → WhatsApp → API Setup.');
		self::addControl('address_section', 'text', 'whatsapp_phone_number_id', 'WhatsApp Phone Number ID', 'Numeric Phone number ID from WhatsApp → API Setup (not the display phone number).');
		self::addControl('address_section', 'text', 'whatsapp_to', 'WhatsApp Recipient', 'کارفرما number in E.164, e.g. +19495551234. This WhatsApp receives form alerts.');
		self::addControl('address_section', 'text', 'whatsapp_template_name', 'WhatsApp Template Name', 'Required for production. Create a Utility template in WhatsApp Manager with 4 body variables: {{1}} type, {{2}} name, {{3}} contact, {{4}} summary. Example name: form_lead_alert');
		self::addControl('address_section', 'text', 'whatsapp_template_language', 'WhatsApp Template Language', 'Language code of the approved template, e.g. en_US or en. Default en_US.');
		if (self::canUseNotifyTestControl()) {
			self::$wpCustomize->add_setting('whatsapp_test_button', ['type' => 'option', 'default' => '', 'sanitize_callback' => '__return_empty_string']);
			self::$wpCustomize->add_control(new WhatsAppTestControl(self::$wpCustomize, 'whatsapp_test_button', [
				'label' => __('WhatsApp test', 'orange-county-handy'),
				'description' => __('Uses the WhatsApp fields above (Publish not required). With a template name set, sends a template; otherwise free-form text (only works inside an open 24h WhatsApp window).', 'orange-county-handy'),
				'section' => 'address_section',
				'settings' => 'whatsapp_test_button',
			]));
		}
		self::addControl('address_section', 'text', 'service_areas', 'Service Areas');
		self::addControl('address_section', 'text', 'work_hours', 'Work Hours', 'e.g. Mon - Sat: 7:00 AM - 7:00 PM');
		self::addControl('address_section', 'text', 'copyright_text', 'Copyright Text');

		self::addControl('logo_section', 'file', 'logo_mobile_menu', 'Mobile Menu Logo');
		self::addControl('logo_section', 'file', 'logo_footer', 'Footer Logo');

		self::addControl('reviews_section', 'text', 'reviews_archive_title', 'Archive Title');
		self::addControl('reviews_section', 'text', 'reviews_archive_subtitle', 'Archive Subtitle');
		self::addControl('reviews_section', 'text', 'reviews_average_rating', 'Average Rating', 'Leave empty to calculate from published reviews, e.g. 4.9');
		self::addControl('reviews_section', 'text', 'reviews_average_label', 'Average Rating Label', 'Leave empty for default: Average Rating');
		self::addControl('reviews_section', 'text', 'reviews_happy_customers', 'Happy Customers', 'Leave empty to use the published review count, e.g. 120');
		self::addControl('reviews_section', 'text', 'reviews_happy_customers_label', 'Happy Customers Label', 'Leave empty for default: Happy customers all around orange county');
		self::addControl('reviews_section', 'text', 'reviews_satisfaction_rate', 'Satisfaction Rate', 'Leave empty to calculate from published reviews, e.g. 98');
		self::addControl('reviews_section', 'text', 'reviews_satisfaction_label', 'Satisfaction Rate Label', 'Leave empty for default: customer satisfaction rate');
		self::addControl('reviews_section', 'text', 'reviews_thumbtack_hires', 'Hires on Thumbtack', 'Entered manually, e.g. 231+');
		self::addControl('reviews_section', 'text', 'reviews_thumbtack_label', 'Hires on Thumbtack Label', 'Leave empty for default: Hires on Thumbtack');

		self::addControl('blog_section', 'text', 'blog_archive_title', 'Archive Title', 'Shown on the blog archive, category and tag pages use the term name');

		self::addControl('services_section', 'text', 'services_archive_title', 'Archive Title');
		self::addControl('services_section', 'textarea', 'services_archive_text', 'Archive Text');
		self::addControl('services_section', 'file', 'services_archive_image', 'Hero Image');
		self::addControl('services_section', 'text', 'services_grid_title', 'Services Title');

		self::addControl('faq_section', 'text', 'faq_section_title', 'FAQ Title', 'Default title, pages can override it');
		self::addControl('faq_section', 'text', 'faq_cta_title', 'CTA Title');
		self::addControl('faq_section', 'textarea', 'faq_cta_text', 'CTA Text');
	}
}
