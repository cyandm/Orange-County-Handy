<?php

/**
 * Templates helper
 * for every folder on partial you must create a function
 * @package CyanTheme
 */

namespace Cyan\Theme\Helpers;

class Templates
{

	public static function getPart($partial, $args = [])
	{
		if (! empty($args) && is_array($args)) {
			set_query_var('args', $args);
		}
		get_template_part('partials/parts/' . $partial);
	}

	public static function getCard($partial, $args = [])
	{
		if (! empty($args) && is_array($args)) {
			set_query_var('args', $args);
		}
		get_template_part('partials/cards/' . $partial);
	}

	/**
	 * render an email template and return its markup instead of printing it
	 * @param string $partial template file name without extension, e.g. 'contact-form'
	 * @param array $args data available inside the template through get_query_var('args')
	 * @return string
	 */
	public static function getEmail($partial, $args = [])
	{
		if (! empty($args) && is_array($args)) {
			set_query_var('args', $args);
		}

		ob_start();
		get_template_part('partials/emails/' . $partial);

		return (string) ob_get_clean();
	}

	/**
	 * get permalink of the page assigned to a page template
	 * @param string $template template file name without extension, e.g. 'get-quote'
	 * @param string $fallback url used when no page has the template assigned
	 * @return string
	 */
	public static function getPageUrl($template, $fallback = '')
	{
		$page_ids = get_posts(['post_type' => 'page', 'meta_key' => '_wp_page_template', 'meta_value' => 'templates/' . $template . '.php', 'numberposts' => 1, 'fields' => 'ids']);

		return $page_ids ? get_permalink($page_ids[0]) : $fallback;
	}

	/**
	 * Header CTA from Customize: quote page or phone call
	 * @return array{url: string, label: string, aria: string}
	 */
	public static function getHeaderCta()
	{
		$action = get_option('header_cta_action', 'quote');
		$action = in_array($action, ['quote', 'phone'], true) ? $action : 'quote';

		if ($action === 'phone') {
			$phone = trim((string) get_option('phone_number', ''));
			$tel = preg_replace('/[^0-9+]/', '', $phone);

			if ($phone !== '' && $tel !== '') {
				return [
					'url' => 'tel:' . $tel,
					'label' => __('call us', 'orange-county-handy'),
					'aria' => sprintf(__('Call %s', 'orange-county-handy'), $phone),
				];
			}
		}

		$quote_url = self::getPageUrl('get-quote');

		if ($quote_url) {
			return [
				'url' => $quote_url,
				'label' => __('get quote', 'orange-county-handy'),
				'aria' => __('Get a quote', 'orange-county-handy'),
			];
		}

		return ['url' => '', 'label' => '', 'aria' => ''];
	}
}
