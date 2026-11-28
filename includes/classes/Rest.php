<?php

/**
 * Rest API
 * this class is used to register rest routes and handle requests
 * @package Cyan\Theme\Classes
 */

namespace Cyan\Theme\Classes;

use WP_REST_Request;
use WP_REST_Response;

class Rest
{

	protected static $namespace = 'cyn/v1';

	public static function init()
	{
		add_action('rest_api_init', [__CLASS__, 'registerRoutes']);
	}

	public static function registerRoutes()
	{
		self::makeRoute('/contact_form', 'POST', [__CLASS__, 'createForm']);
		self::makeRoute('/quote_form', 'POST', [__CLASS__, 'createQuote']);
		self::makeRoute('/quote_form/fast', 'POST', [__CLASS__, 'createFastQuote']);
		self::makeRoute('/form-notify', 'POST', [FormNotify::class, 'handleRest']);
		self::makeRoute('/icon', 'GET', [__CLASS__, 'getIcon'], function () {
			return current_user_can('edit_posts');
		});
		self::makeRoute('/icons', 'GET', [__CLASS__, 'searchIcons'], function () {
			return current_user_can('edit_posts');
		});
		self::makeRoute('/telegram/test', 'POST', [__CLASS__, 'testTelegram'], function () {
			return current_user_can('customize');
		});
		self::makeRoute('/whatsapp/test', 'POST', [__CLASS__, 'testWhatsApp'], function () {
			return current_user_can('customize');
		});
		self::makeRoute('/twilio/test', 'POST', [__CLASS__, 'testTwilio'], function () {
			return current_user_can('customize');
		});
	}

	public static function testTelegram(WP_REST_Request $request)
	{
		$token = sanitize_text_field((string) ($request->get_param('token') ?: ''));
		$chat_id = sanitize_text_field((string) ($request->get_param('chat_id') ?: ''));
		$result = TelegramBot::sendTest($token !== '' ? $token : null, $chat_id !== '' ? $chat_id : null);

		if (! empty($result['ok'])) {
			return new WP_REST_Response(['message' => __('Test message sent. Check Telegram.', 'orange-county-handy')], 200);
		}

		$error = $result['error'] !== '' ? $result['error'] : __('Test failed.', 'orange-county-handy');

		return new WP_REST_Response(['error' => $error, 'message' => $error], 400);
	}

	public static function testWhatsApp(WP_REST_Request $request)
	{
		$token = sanitize_text_field((string) ($request->get_param('token') ?: ''));
		$phone_number_id = sanitize_text_field((string) ($request->get_param('phone_number_id') ?: ''));
		$to = sanitize_text_field((string) ($request->get_param('to') ?: ''));
		$template = sanitize_key((string) ($request->get_param('template') ?: ''));
		$language = sanitize_text_field((string) ($request->get_param('language') ?: ''));
		$result = WhatsAppBot::sendTest(
			$token !== '' ? $token : null,
			$phone_number_id !== '' ? $phone_number_id : null,
			$to !== '' ? $to : null,
			$template !== '' ? $template : null,
			$language !== '' ? $language : null
		);

		if (! empty($result['ok'])) {
			return new WP_REST_Response(['message' => __('Test message sent. Check WhatsApp.', 'orange-county-handy')], 200);
		}

		$error = $result['error'] !== '' ? $result['error'] : __('Test failed.', 'orange-county-handy');

		return new WP_REST_Response(['error' => $error, 'message' => $error], 400);
	}

	public static function testTwilio(WP_REST_Request $request)
	{
		$sid = sanitize_text_field((string) ($request->get_param('sid') ?: ''));
		$token = sanitize_text_field((string) ($request->get_param('token') ?: ''));
		$from = sanitize_text_field((string) ($request->get_param('from') ?: ''));
		$to = sanitize_text_field((string) ($request->get_param('to') ?: ''));
		$result = TwilioSms::sendTest(
			$sid !== '' ? $sid : null,
			$token !== '' ? $token : null,
			$from !== '' ? $from : null,
			$to !== '' ? $to : null
		);

		if (! empty($result['ok'])) {
			return new WP_REST_Response(['message' => __('Test SMS sent. Check your phone.', 'orange-county-handy')], 200);
		}

		$error = $result['error'] !== '' ? $result['error'] : __('Test failed.', 'orange-county-handy');

		return new WP_REST_Response(['error' => $error, 'message' => $error], 400);
	}

	public static function getIcon(WP_REST_Request $request)
	{
		$name = sanitize_text_field((string) $request->get_param('name'));

		if ($name === '' || ! \Cyan\Theme\Helpers\Icon::exists($name)) {
			return new WP_REST_Response(['error' => 'Icon not found'], 404);
		}

		return new WP_REST_Response([
			'name' => $name,
			'svg' => \Cyan\Theme\Helpers\Icon::get($name),
		], 200);
	}

	public static function searchIcons(WP_REST_Request $request)
	{
		$result = \Cyan\Theme\Helpers\Icon::search(
			(string) $request->get_param('search'),
			(int) ($request->get_param('page') ?: 1),
			(int) ($request->get_param('per_page') ?: 10)
		);

		return new WP_REST_Response($result, 200);
	}

	public static function createQuote(WP_REST_Request $request)
	{
		$result = QuoteForm::submit($request->get_body_params(), $request->get_file_params());
		$body = $result['success'] ? ['message' => $result['message']] : ['error' => $result['message']];

		return new WP_REST_Response($body, $result['status']);
	}

	public static function createFastQuote(WP_REST_Request $request)
	{
		$result = QuoteForm::submitFast($request->get_body_params());
		$body = $result['success'] ? ['message' => $result['message']] : ['error' => $result['message']];

		return new WP_REST_Response($body, $result['status']);
	}

	public static function createForm(WP_REST_Request $request)
	{
		$result = ContactForm::submit($request->get_body_params());
		$body = $result['success'] ? ['message' => $result['message']] : ['error' => $result['message']];

		return new WP_REST_Response($body, $result['status']);
	}

	/**
	 * make route
	 * @param string $route route path
	 * @param string $methods GET, POST, PUT, DELETE, etc.
	 * @param callable $callback callback function
	 * @param callable $permission_callback permission callback function
	 * @return void
	 */
	private static function makeRoute($route, $methods, $callback, $permission_callback = '__return_true')
	{
		register_rest_route(self::$namespace, $route, [
			'methods' => $methods,
			'callback' => $callback,
			'permission_callback' => $permission_callback
		]);
	}
}
