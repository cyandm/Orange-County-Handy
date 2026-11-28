<?php

/**
 * Twilio SMS notifications for form submissions
 * Docs: https://www.twilio.com/docs/sms/api/message-resource
 * @package Cyan\Theme\Classes
 */

namespace Cyan\Theme\Classes;

class TwilioSms
{

	/**
	 * @return string
	 */
	public static function accountSid()
	{
		return trim((string) (get_option('twilio_account_sid', '') ?: get_option('och_tw_sid', '')));
	}

	/**
	 * @return string
	 */
	public static function authToken()
	{
		return trim((string) (get_option('twilio_auth_token', '') ?: get_option('och_tw_token', '')));
	}

	/**
	 * Twilio phone number (From), E.164 preferred
	 * @return string
	 */
	public static function from()
	{
		return self::normalizePhone((string) (get_option('twilio_from', '') ?: get_option('och_tw_from', '')));
	}

	/**
	 * Recipient numbers that receive lead alerts
	 * @return array<int, string>
	 */
	public static function recipients()
	{
		$raw = (string) (get_option('twilio_to', '') ?: get_option('och_sms_to', ''));
		$numbers = [];

		foreach (preg_split('/\s*,\s*/', $raw) ?: [] as $part) {
			$phone = self::normalizePhone($part);
			if ($phone !== '' && ! in_array($phone, $numbers, true)) {
				$numbers[] = $phone;
			}
		}

		return $numbers;
	}

	/**
	 * @return bool
	 */
	public static function isConfigured()
	{
		return self::accountSid() !== '' && self::authToken() !== '' && self::from() !== '' && self::recipients();
	}

	/**
	 * @param string $phone
	 * @return string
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
	 * @param string|null $sid
	 * @param string|null $token
	 * @param string|null $from
	 * @param array<int, string>|null $to
	 * @return array{ok: bool, error: string, to: string, skipped?: bool}
	 */
	public static function send($text, $sid = null, $token = null, $from = null, $to = null)
	{
		$sid = trim((string) ($sid ?? self::accountSid()));
		$token = trim((string) ($token ?? self::authToken()));
		$from = self::normalizePhone((string) ($from ?? self::from()));
		$recipients = is_array($to) ? $to : self::recipients();
		$recipients = array_values(array_unique(array_filter(array_map([__CLASS__, 'normalizePhone'], $recipients))));
		$to_display = implode(', ', $recipients);

		if ($sid === '' || $token === '' || $from === '' || ! $recipients) {
			return [
				'ok' => false,
				'error' => __('Set Twilio Account SID, Auth Token, From number and recipient number(s) first.', 'orange-county-handy'),
				'to' => $to_display,
				'skipped' => true,
			];
		}

		$text = self::truncate((string) $text);
		$url = 'https://api.twilio.com/2010-04-01/Accounts/' . rawurlencode($sid) . '/Messages.json';
		$auth = 'Basic ' . base64_encode($sid . ':' . $token);
		$errors = [];

		foreach ($recipients as $number) {
			$response = wp_remote_post($url, [
				'timeout' => 15,
				'headers' => ['Authorization' => $auth],
				'body' => [
					'To' => $number,
					'From' => $from,
					'Body' => $text,
				],
			]);

			if (is_wp_error($response)) {
				$errors[] = $number . ': ' . $response->get_error_message();
				continue;
			}

			$code = (int) wp_remote_retrieve_response_code($response);
			$body = json_decode((string) wp_remote_retrieve_body($response), true);

			if ($code >= 200 && $code < 300) continue;

			$api_error = is_array($body) ? (string) ($body['message'] ?? '') : '';
			$errors[] = $number . ': ' . ($api_error !== '' ? $api_error : sprintf(__('Twilio API error (HTTP %d).', 'orange-county-handy'), $code));
		}

		if (! $errors) {
			return ['ok' => true, 'error' => '', 'to' => $to_display];
		}

		return ['ok' => false, 'error' => implode(' | ', $errors), 'to' => $to_display];
	}

	/**
	 * @param string|null $sid
	 * @param string|null $token
	 * @param string|null $from
	 * @param string|null $to comma-separated
	 * @return array{ok: bool, error: string, to: string, skipped?: bool}
	 */
	public static function sendTest($sid = null, $token = null, $from = null, $to = null)
	{
		$site = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
		$text = implode("\n", [
			__('OC Handy: SMS test', 'orange-county-handy'),
			sprintf(__('Site: %s', 'orange-county-handy'), $site),
			sprintf(__('Time: %s', 'orange-county-handy'), current_time('Y-m-d H:i:s')),
			__('If you received this, form SMS alerts are working.', 'orange-county-handy'),
		]);

		$recipients = null;
		if (is_string($to) && trim($to) !== '') {
			$recipients = array_filter(array_map([__CLASS__, 'normalizePhone'], preg_split('/\s*,\s*/', $to) ?: []));
		}

		return self::send($text, $sid, $token, $from, $recipients);
	}

	/**
	 * Short SMS body for quote leads
	 * @param array $data
	 * @return array{ok: bool, error: string, to: string, skipped?: bool}
	 */
	public static function notifyQuote($data)
	{
		$name = trim((string) ($data['_name'] ?? '')) ?: __('Customer', 'orange-county-handy');
		$service = trim((string) ($data['_service'] ?? ''));
		$title = $service !== '' ? $name . ' - ' . $service : $name;
		$lines = [
			__('OC Handy: New quote request', 'orange-county-handy'),
			$title,
		];

		foreach (
			[
				'_phone' => __('Phone', 'orange-county-handy'),
				'_zip' => __('Zip', 'orange-county-handy'),
				'_email' => __('Email', 'orange-county-handy'),
			] as $key => $label
		) {
			$value = trim((string) ($data[$key] ?? ''));
			if ($value === '' || str_contains($title, $value)) continue;
			$lines[] = $label . ': ' . $value;
		}

		return self::send(implode("\n", $lines));
	}

	/**
	 * Short SMS body for contact leads
	 * @param array $data
	 * @return array{ok: bool, error: string, to: string, skipped?: bool}
	 */
	public static function notifyContact($data)
	{
		$name = trim((string) ($data['name'] ?? '')) ?: __('Customer', 'orange-county-handy');
		$lines = [
			__('OC Handy: New contact message', 'orange-county-handy'),
			$name,
		];

		foreach (
			[
				'phone' => __('Phone', 'orange-county-handy'),
				'email' => __('Email', 'orange-county-handy'),
			] as $key => $label
		) {
			$value = trim((string) ($data[$key] ?? ''));
			if ($value === '' || str_contains($name, $value)) continue;
			$lines[] = $label . ': ' . $value;
		}

		$subject = trim((string) ($data['subject'] ?? ''));
		if ($subject !== '') {
			$lines[] = __('Subject', 'orange-county-handy') . ': ' . $subject;
		}

		return self::send(implode("\n", $lines));
	}

	/**
	 * @param int $post_id
	 * @param array{ok: bool, error: string, to?: string, skipped?: bool} $result
	 * @return void
	 */
	public static function applyResult($post_id, $result)
	{
		$post_id = (int) $post_id;

		if ($post_id <= 0) return;
		if (! empty($result['skipped'])) return;

		update_post_meta($post_id, '_sms_sent_at', current_time('mysql'));
		update_post_meta($post_id, '_sms_to', $result['to'] ?? implode(', ', self::recipients()));

		if (! empty($result['ok'])) {
			update_post_meta($post_id, '_sms_sent', '1');
			delete_post_meta($post_id, '_sms_error');
			return;
		}

		update_post_meta($post_id, '_sms_sent', '0');
		update_post_meta($post_id, '_sms_error', $result['error'] ?? __('Unknown SMS error.', 'orange-county-handy'));
	}

	/**
	 * @param string $text
	 * @return string
	 */
	private static function truncate($text)
	{
		$max = 1500;

		if (function_exists('mb_strlen') && mb_strlen($text) > $max) {
			return mb_substr($text, 0, $max - 1) . '…';
		}

		if (strlen($text) > $max) {
			return substr($text, 0, $max - 1) . '…';
		}

		return $text;
	}
}
