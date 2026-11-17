<?php

/**
 * Shared honeypot protection for public forms and blog comments.
 * @package Cyan\Theme\Classes
 */

namespace Cyan\Theme\Classes;

class FormHoneypot
{
    /** Honeypot field name shared by all public forms. */
    const FIELD_NAME = 'cyn_hp_website';

    /** Counter so every rendered field gets a unique id (several forms can share a page). */
    private static $instance = 0;

    /**
     * Hook the honeypot into the native WordPress comment form.
     * Call once from Setup::init().
     *
     * @return void
     */
    public static function init()
    {
        // render inside the comment form (logged-in and logged-out users)
        add_filter('comment_form_field_comment', [__CLASS__, 'appendToCommentField']);

        // runs before WordPress touches the comment, also for direct POSTs to wp-comments-post.php
        add_action('pre_comment_on_post', [__CLASS__, 'guardComment']);
    }

    /**
     * Render a visually-hidden field inside a form.
     * Not focusable by keyboard and hidden from assistive technology.
     *
     * @return void
     */
    public static function render()
    {
        // unique id per render, otherwise <label for> and ids collide when
        // the quote popup (footer) and another form are on the same page
        $id = self::FIELD_NAME . '_' . (++self::$instance);
?>
        <div aria-hidden="true" style="position:absolute!important;left:-10000px!important;top:auto!important;width:1px!important;height:1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;white-space:nowrap!important;">
            <label for="<?php echo esc_attr($id); ?>">Website</label>
            <input
                type="text"
                id="<?php echo esc_attr($id); ?>"
                name="<?php echo esc_attr(self::FIELD_NAME); ?>"
                value=""
                tabindex="-1"
                autocomplete="off"
                autocapitalize="off"
                spellcheck="false">
        </div>
<?php
    }

    /**
     * Determine whether the honeypot was filled or tampered with.
     * Any non-empty value, including an unexpected array/object, is rejected.
     *
     * @param array $data Raw request body parameters.
     * @return bool
     */
    public static function isFilled($data)
    {
        if (! is_array($data) || ! array_key_exists(self::FIELD_NAME, $data)) {
            return false;
        }

        $value = $data[self::FIELD_NAME];

        if (! is_scalar($value)) {
            return true;
        }

        return trim((string) $value) !== '';
    }

    /**
     * Stricter check: the field must be present AND empty.
     * Bots that POST straight to an endpoint without loading the form
     * never send the field, so "missing" is as suspicious as "filled".
     *
     * @param array $data Raw request body parameters.
     * @return bool true when the request looks automated
     */
    public static function isTripped($data)
    {
        if (! is_array($data) || ! array_key_exists(self::FIELD_NAME, $data)) {
            return true;
        }

        return self::isFilled($data);
    }

    /**
     * Comment form: add the honeypot after the comment textarea.
     *
     * @param string $field
     * @return string
     */
    public static function appendToCommentField($field)
    {
        ob_start();
        self::render();

        return $field . ob_get_clean();
    }

    /**
     * Comment submit: silently drop bot comments.
     * Pretends everything worked so the bot gets no signal to adapt.
     *
     * @param int $post_id
     * @return void
     */
    public static function guardComment($post_id)
    {
        if (! self::isTripped(wp_unslash($_POST))) {
            return;
        }

        wp_safe_redirect(get_permalink((int) $post_id) ?: home_url('/'));
        exit;
    }
}