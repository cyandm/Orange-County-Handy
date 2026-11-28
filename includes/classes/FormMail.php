<?php

/**
 * Form notification email helper — send + record success/failure on the submission post
 * @package Cyan\Theme\Classes
 */

namespace Cyan\Theme\Classes;

class FormMail
{

	/** @var string */
	private static $last_error = '';

	/**
	 * @param string|array<int, string> $to
	 * @param string $subject
	 * @param string $body html
	 * @param string $reply_name
	 * @param string $reply_email
	 * @param array<int, string> $attachments absolute file paths
	 * @return array{ok: bool, error: string, to: string}
	 */
	public static function send($to, $subject, $body, $reply_name = '', $reply_email = '', $attachments = [])
	{
		self::$last_error = '';
		$recipients = self::normalizeRecipients($to);

		if (! $recipients) {
			return [
				'ok' => false,
				'error' => __('No valid recipient email is configured. Set Forms Recipient 1–3 (or Email) in Appearance → Customize → Contact Info.', 'orange-county-handy'),
				'to' => '',
			];
		}

		$on_failed = static function ($error) {
			if (is_wp_error($error)) self::$last_error = $error->get_error_message();
		};

		add_action('wp_mail_failed', $on_failed);

		$headers = ['Content-Type: text/html; charset=UTF-8'];

		if (is_email($reply_email)) {
			$headers[] = 'Reply-To: ' . trim($reply_name !== '' ? $reply_name : $reply_email) . ' <' . $reply_email . '>';
		}

		$files = array_values(array_filter((array) $attachments, static fn($path) => is_string($path) && is_readable($path)));
		$to_display = implode(', ', $recipients);
		$sent = wp_mail($recipients, $subject, $body, $headers, $files);
		remove_action('wp_mail_failed', $on_failed);

		if ($sent) {
			return ['ok' => true, 'error' => '', 'to' => $to_display];
		}

		$error = self::$last_error !== ''
			? self::$last_error
			: __('WordPress could not send the email (wp_mail failed). Check SMTP / mail server settings.', 'orange-county-handy');

		return ['ok' => false, 'error' => $error, 'to' => $to_display];
	}

	/**
	 * Resolve up to three filled form inboxes; fall back to site Email / admin email
	 * @return array<int, string>
	 */
	public static function recipients()
	{
		$emails = [];

		foreach (['receiver_form_email_one', 'receiver_form_email_two', 'receiver_form_email_three'] as $option) {
			$email = sanitize_email((string) get_option($option, ''));
			if ($email !== '' && is_email($email) && ! in_array($email, $emails, true)) {
				$emails[] = $email;
			}
		}

		if (! $emails) {
			$fallback = sanitize_email((string) (get_option('email_address') ?: get_option('admin_email')));
			if ($fallback !== '' && is_email($fallback)) {
				$emails[] = $fallback;
			}
		}

		return $emails;
	}

	/**
	 * Comma-separated list used by contact / quote forms
	 * @return string
	 */
	public static function recipient()
	{
		return implode(', ', self::recipients());
	}

	/**
	 * @param string|array<int, string> $to
	 * @return array<int, string>
	 */
	private static function normalizeRecipients($to)
	{
		if (is_string($to)) {
			$parts = preg_split('/\s*,\s*/', $to) ?: [];
		} elseif (is_array($to)) {
			$parts = $to;
		} else {
			$parts = [];
		}

		$emails = [];

		foreach ($parts as $part) {
			$email = sanitize_email(trim((string) $part));
			if ($email !== '' && is_email($email) && ! in_array($email, $emails, true)) {
				$emails[] = $email;
			}
		}

		return $emails;
	}

	/**
	 * Store mail result on the submission; set Unsend status when delivery failed
	 * @param int $post_id
	 * @param string $post_type
	 * @param array{ok: bool, error: string, to: string} $result
	 * @return void
	 */
	public static function applyResult($post_id, $post_type, $result)
	{
		$post_id = (int) $post_id;

		if ($post_id <= 0) return;

		update_post_meta($post_id, '_email_to', $result['to'] ?? '');
		update_post_meta($post_id, '_email_sent_at', current_time('mysql'));

		if (! empty($result['ok'])) {
			update_post_meta($post_id, '_email_sent', '1');
			delete_post_meta($post_id, '_email_error');
			return;
		}

		update_post_meta($post_id, '_email_sent', '0');
		update_post_meta($post_id, '_email_error', $result['error'] ?? __('Unknown email error.', 'orange-county-handy'));

		$unsent = FormStatuses::unsentStatus($post_type);

		if ($unsent) wp_update_post(['ID' => $post_id, 'post_status' => $unsent]);
	}
}
