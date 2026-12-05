<?php
/**
 * Plugin Name: Portfolio AI Content Assistant
 * Description: Generate a review-only plain-text draft from an explicitly submitted brief.
 * Version: 0.1.0
 * Requires at least: 6.3
 * Requires PHP: 8.1
 * License: GPL-2.0-or-later
 */
namespace Portfolio\Content;
if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/core.php';
add_action('admin_menu', static function (): void {
    add_management_page('AI Content Assistant', 'AI Content Assistant', 'manage_options', 'portfolio-ai-content', __NAMESPACE__ . '\\page');
});
function page(): void {
    if (!current_user_can('manage_options')) { wp_die('Access denied.', '', ['response'=>403]); return; }
    $draft = ''; $error = '';
    if (isset($_POST['portfolio_generate'])) {
        check_admin_referer('portfolio_generate');
        try {
            if (($_POST['consent'] ?? '') !== 'yes') { throw new \RuntimeException('Consent required'); }
            if (!defined('PORTFOLIO_AI_KEY') || !defined('PORTFOLIO_AI_MODEL') || !PORTFOLIO_AI_KEY) { throw new \RuntimeException('Provider not configured'); }
            $brief = $_POST['brief'] ?? '';
            if (!is_string($brief)) { throw new \RuntimeException('Invalid brief'); }
            $body = request_body(wp_unslash($brief), PORTFOLIO_AI_MODEL);
            $r = wp_safe_remote_post('https://api.openai.com/v1/responses', [
                'headers'=>['Authorization'=>'Bearer '.PORTFOLIO_AI_KEY,'Content-Type'=>'application/json'],
                'body'=>wp_json_encode($body), 'timeout'=>30, 'redirection'=>0, 'limit_response_size'=>65536,
            ]);
            if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) { throw new \RuntimeException('Provider request failed'); }
            $draft = extract_text(json_decode(wp_remote_retrieve_body($r), true, 32, JSON_THROW_ON_ERROR));
        } catch (\Throwable $e) { $error = 'Draft unavailable. Check consent, configuration, input and provider status.'; }
    }
    echo '<div class="wrap"><h1>AI Content Assistant</h1><p>Only submit non-confidential text. The brief is sent to OpenAI and may incur charges. Review all output before copying it. Nothing is published automatically.</p>';
    if ($error !== '') { echo '<p role="alert">'.esc_html($error).'</p>'; }
    echo '<form method="post">'; wp_nonce_field('portfolio_generate');
    echo '<p><label for="portfolio-brief">Content brief</label><br><textarea id="portfolio-brief" name="brief" rows="6" cols="60" maxlength="4000" required></textarea></p><p><label><input type="checkbox" name="consent" value="yes" required> I authorize this external request and its possible cost.</label></p>';
    submit_button('Generate review-only draft', 'primary', 'portfolio_generate'); echo '</form>';
    if ($draft !== '') { echo '<h2>Draft for human review</h2><pre style="white-space:pre-wrap">'.esc_html($draft).'</pre>'; }
    echo '</div>';
}
