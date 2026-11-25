<?php

/**
 * WhatsApp Cloud API notifications for form submissions
 * Docs: https://developers.facebook.com/docs/whatsapp/cloud-api/guides/send-messages
 * Outside a 24h customer-service window Meta requires an approved template message.
 * @package Cyan\Theme\Classes
 */

namespace Cyan\Theme\Classes;

class WhatsAppBot
{

	const API_VERSION = 'v22.0';

	/**
	 * @return string
	 */
	public static function token()
	{
		return trim((string) get_option('whatsapp_access_token', ''));
	}

	/**
	 * Business phone number ID from Meta WhatsApp → API Setup
	 * @return string
	 */
	public static function phoneNumberId()
	{
		return trim((string) get_option('whatsapp_phone_number_id', ''));
	}

	/**
	 * Recipient WhatsApp number (کارفرما), E.164 preferred e.g. +19495551234
	 * @return string
	 */
	public static function to()
	{
		return self::normalizePhone((string) get_option('whatsapp_to', ''));
	}

	/**
	 * Approved template name in WhatsApp Manager (utility), e.g. form_lead_alert
	 * @return string
	 */
	public static function templateName()
	{
		return sanitize_key((string) get_option('whatsapp_template_name', ''));
	}

	/**
	 * Template language code, e.g. en_US or en
	 * @return string
	 */
	public static function templateLanguage()
	{
		$lang = trim((string) get_option('whatsapp_template_language', 'en_US'));

		return $lang !== '' ? $lang : 'en_US';
	}

	/**
	 * @return bool
	 */
	public static function isConfigured()
	{
		return self::token() !== '' && self::phoneNumberId() !== '' && self::to() !== '';
	}

	/**
	 * @param string $phone
	 * @return string digits with optional leading +
	 */
	public static function normalizePhone($phone)
	{
		$phone = trim((string) $phone);
		if ($phone === '') return '';

		$has_plus = str_starts_with($phone, '+');
		$digits = preg_replace('/\D+/', '', $phone);

		if ($digits === '') return '';

		return $has_plus ? '+' . $digits : $digits;
	}

	/**
	 * @param string $text
	 * @param string|null $token
	 * @param string|null $phone_number_id
	 * @param string|null $to
	 * @return array{ok: bool, error: string, skipped?: bool}
	 */
	public static function sendText($text, $token = null, $phone_number_id = null, $to = null)
	{
		$token = trim((string) ($token ?? self::token()));
		$phone_number_id = trim((string) ($phone_number_id ?? self::phoneNumberId()));
		$to = self::normalizePhone((string) ($to ?? self::to()));

		if ($token === '' || $phone_number_id === '' || $to === '') {
			return [
				'ok' => false,
				'error' => __('Set WhatsApp Access Token, Phone Number ID and recipient number first.', 'orange-county-handy'),
				'skipped' => true,
			];
		}

		return self::request($phone_number_id, $token, [
			'messaging_product' => 'whatsapp',
			'recipient_type' => 'individual',
			'to' => $to,
			'type' => 'text',
			'text' => [
				'preview_url' => true,
				'body' => self::truncate((string) $text, 4096),
			],
		]);
	}

	/**
	 * Send an approved template with body parameters {{1}}…{{n}}
	 * @param array<int, string> $body_params
	 * @param string|null $template
	 * @param string|null $language
	 * @param string|null $token
	 * @param string|null $phone_number_id
	 * @param string|null $to
	 * @return array{ok: bool, error: string, skipped?: bool}
	 */
	public static function sendTemplate(array $body_params, $template = null, $language = null, $token = null, $phone_number_id = null, $to = null)
	{
		$token = trim((string) ($token ?? self::token()));
		$phone_number_id = trim((string) ($phone_number_id ?? self::phoneNumberId()));
		$to = self::normalizePhone((string) ($to ?? self::to()));
		$template = sanitize_key((string) ($template ?? self::templateName()));
		$language = trim((string) ($language ?? self::templateLanguage()));

		if ($token === '' || $phone_number_id === '' || $to === '') {
			return [
				'ok' => false,
				'error' => __('Set WhatsApp Access Token, Phone Number ID and recipient number first.', 'orange-county-handy'),
				'skipped' => true,
			];
		}

		if ($template === '') {
			return [
				'ok' => false,
				'error' => __('Set an approved WhatsApp template name in Customizer.', 'orange-county-handy'),
				'skipped' => true,
			];
		}

		$parameters = [];
		foreach ($body_params as $param) {
			$parameters[] = [
				'type' => 'text',
				'text' => self::templateParam((string) $param),
			];
		}

		$payload = [
			'messaging_product' => 'whatsapp',
			'recipient_type' => 'individual',
			'to' => $to,
			'type' => 'template',
			'template' => [
				'name' => $template,
				'language' => ['code' => $language !== '' ? $language : 'en_US'],
			],
		];

		if ($parameters) {
			$payload['template']['components'] = [
				[
					'type' => 'body',
					'parameters' => $parameters,
				],
			];
		}

		return self::request($phone_number_id, $token, $payload);
	}

	/**
	 * Prefer template when configured; otherwise free-form text (24h window only)
	 * @param string $text full notification body
	 * @param array<int, string> $template_params
	 * @return array{ok: bool, error: string, skipped?: bool}
	 */
	public static function notify($text, array $template_params = [])
	{
		if (! self::isConfigured()) {
			return [
				'ok' => false,
				'error' => __('Set WhatsApp Access Token, Phone Number ID and recipient number first.', 'orange-county-handy'),
				'skipped' => true,
			];
		}

		if (self::templateName() !== '') {
			if (! $template_params) {
				$template_params = [self::truncate($text, 600)];
			}

			return self::sendTemplate($template_params);
		}

		return self::sendText($text);
	}

	/**
	 * @param string|null $token
	 * @param string|null $phone_number_id
	 * @param string|null $to
	 * @param string|null $template
	 * @param string|null $language
	 * @return array{ok: bool, error: string, skipped?: bool}
	 */
	public static function sendTest($token = null, $phone_number_id = null, $to = null, $template = null, $language = null)
	{
		$site = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
		$time = current_time('Y-m-d H:i:s');
		$template = sanitize_key((string) ($template ?? self::templateName()));

		if ($template !== '') {
			return self::sendTemplate(
				[
					__('Test notification', 'orange-county-handy'),
					$site,
					$time,
					__('If you received this, WhatsApp form alerts are working.', 'orange-county-handy'),
				],
				$template,
				$language,
				$token,
				$phone_number_id,
				$to
			);
		}

		$text = implode("\n", [
			'✅ ' . __('WhatsApp test message', 'orange-county-handy'),
			'',
			sprintf(__('Site: %s', 'orange-county-handy'), $site),
			sprintf(__('Time: %s', 'orange-county-handy'), $time),
			'',
			__('If you received this, form notifications can reach this WhatsApp number.', 'orange-county-handy'),
			__('Note: free-form text only works inside an open 24h customer service window. For production, create a Meta-approved template.', 'orange-county-handy'),
		]);

		return self::sendText($text, $token, $phone_number_id, $to);
	}

	/**
	 * @param array $data quote meta + edit_url
	 * @return array{ok: bool, error: string, skipped?: bool}
	 */
	public static function notifyQuote($data)
	{
		$lines = [
			'🧾 ' . __('New quote request', 'orange-county-handy'),
			'',
		];

		$map = [
			'_source' => __('Source', 'orange-county-handy'),
			'_name' => __('Name', 'orange-county-handy'),
			'_phone' => __('Phone', 'orange-county-handy'),
			'_email' => __('Email', 'orange-county-handy'),
			'_service' => __('Service', 'orange-county-handy'),
			'_zip' => __('Zip', 'orange-county-handy'),
			'_property_type' => __('Property', 'orange-county-handy'),
			'_timeframe' => __('Timeframe', 'orange-county-handy'),
			'_preferred_date' => __('Preferred date', 'orange-county-handy'),
			'_contact_method' => __('Contact method', 'orange-county-handy'),
			'_description' => __('Project', 'orange-county-handy'),
			'_notes' => __('Notes', 'orange-county-handy'),
		];

		foreach ($map as $key => $label) {
			$value = trim((string) ($data[$key] ?? ''));
			if ($value === '') continue;
			$lines[] = $label . ': ' . $value;
		}

		$photos = is_array($data['_photos'] ?? null) ? $data['_photos'] : [];
		if ($photos) {
			$lines[] = __('Photos', 'orange-county-handy') . ': ' . count($photos);
		}

		if (! empty($data['edit_url'])) {
			$lines[] = '';
			$lines[] = __('Admin', 'orange-county-handy') . ': ' . $data['edit_url'];
		}

		$name = trim((string) ($data['_name'] ?? '')) ?: __('Customer', 'orange-county-handy');
		$contact = trim((string) ($data['_phone'] ?? '')) ?: trim((string) ($data['_email'] ?? ''));
		$summary = trim(implode(' · ', array_filter([
			(string) ($data['_service'] ?? ''),
			(string) ($data['_zip'] ?? ''),
			(string) ($data['edit_url'] ?? ''),
		])));

		return self::notify(implode("\n", $lines), [
			__('Quote request', 'orange-county-handy'),
			$name,
			$contact !== '' ? $contact : '—',
			$summary !== '' ? $summary : '—',
		]);
	}

	/**
	 * @param array $data contact payload
	 * @return array{ok: bool, error: string, skipped?: bool}
	 */
	public static function notifyContact($data)
	{
		$lines = [
			'✉️ ' . __('New contact message', 'orange-county-handy'),
			'',
		];

		$map = [
			'name' => __('Name', 'orange-county-handy'),
			'phone' => __('Phone', 'orange-county-handy'),
			'email' => __('Email', 'orange-county-handy'),
			'subject' => __('Subject', 'orange-county-handy'),
			'message' => __('Message', 'orange-county-handy'),
		];

		foreach ($map as $key => $label) {
			$value = trim((string) ($data[$key] ?? ''));
			if ($value === '') continue;
			$lines[] = $label . ': ' . $value;
		}

		if (! empty($data['edit_url'])) {
			$lines[] = '';
			$lines[] = __('Admin', 'orange-county-handy') . ': ' . $data['edit_url'];
		}

		$name = trim((string) ($data['name'] ?? '')) ?: __('Customer', 'orange-county-handy');
		$contact = trim((string) ($data['phone'] ?? '')) ?: trim((string) ($data['email'] ?? ''));
		$summary = trim(implode(' · ', array_filter([
			(string) ($data['subject'] ?? ''),
			(string) ($data['edit_url'] ?? ''),
		])));

		return self::notify(implode("\n", $lines), [
			__('Contact message', 'orange-county-handy'),
			$name,
			$contact !== '' ? $contact : '—',
			$summary !== '' ? $summary : '—',
		]);
	}

	/**
	 * @param int $post_id
	 * @param array{ok: bool, error: string, skipped?: bool} $result
	 * @return void
	 */
	public static function applyResult($post_id, $result)
	{
		$post_id = (int) $post_id;

		if ($post_id <= 0) return;
		if (! empty($result['skipped'])) return;

		update_post_meta($post_id, '_whatsapp_sent_at', current_time('mysql'));
		update_post_meta($post_id, '_whatsapp_to', self::to());

		if (! empty($result['ok'])) {
			update_post_meta($post_id, '_whatsapp_sent', '1');
			delete_post_meta($post_id, '_whatsapp_error');
			return;
		}

		update_post_meta($post_id, '_whatsapp_sent', '0');
		update_post_meta($post_id, '_whatsapp_error', $result['error'] ?? __('Unknown WhatsApp error.', 'orange-county-handy'));
	}

	/**
	 * @param string $phone_number_id
	 * @param string $token
	 * @param array $payload
	 * @return array{ok: bool, error: string}
	 */
	private static function request($phone_number_id, $token, array $payload)
	{
		$url = sprintf(
			'https://graph.facebook.com/%s/%s/messages',
			self::API_VERSION,
			rawurlencode($phone_number_id)
		);

		$response = wp_remote_post($url, [
			'timeout' => 20,
			'headers' => [
				'Authorization' => 'Bearer ' . $token,
				'Content-Type' => 'application/json',
			],
			'body' => wp_json_encode($payload),
		]);

		if (is_wp_error($response)) {
			return ['ok' => false, 'error' => $response->get_error_message()];
		}

		$code = (int) wp_remote_retrieve_response_code($response);
		$body = json_decode((string) wp_remote_retrieve_body($response), true);

		if ($code >= 200 && $code < 300 && ! empty($body['messages'][0]['id'])) {
			return ['ok' => true, 'error' => ''];
		}

		$api_error = '';
		if (is_array($body)) {
			$api_error = (string) ($body['error']['message'] ?? $body['error']['error_user_msg'] ?? '');
			if ($api_error === '' && ! empty($body['error']['error_data']['details'])) {
				$api_error = (string) $body['error']['error_data']['details'];
			}
		}

		$error = $api_error !== '' ? $api_error : sprintf(__('WhatsApp API error (HTTP %d).', 'orange-county-handy'), $code);

		return ['ok' => false, 'error' => $error];
	}

	/**
	 * Template variables cannot be empty and should avoid newlines / leading spaces
	 * @param string $value
	 * @return string
	 */
	private static function templateParam($value)
	{
		$value = trim(preg_replace('/\s+/u', ' ', (string) $value) ?? '');
		$value = self::truncate($value, 600);

		return $value !== '' ? $value : '—';
	}

	/**
	 * @param string $text
	 * @param int $max
	 * @return string
	 */
	private static function truncate($text, $max = 4096)
	{
		$max = max(1, (int) $max);

		if (function_exists('mb_strlen') && mb_strlen($text) > $max) {
			return mb_substr($text, 0, $max - 1) . '…';
		}

		if (strlen($text) > $max) {
			return substr($text, 0, $max - 1) . '…';
		}

		return $text;
	}
}
