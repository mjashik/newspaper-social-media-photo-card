<?php
/**
 * Admin Settings Class
 * Handles the admin settings page for News Photo Card plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class MJASHIK_NPC_Admin_Settings {
    
    /**
     * All available Bangla fonts
     */
    private function mjashik_get_font_list() {
        return array(
            'SolaimanLipi'         => __('SolaimanLipi', 'newspaper-social-media-photo-card'),
            'Nikosh'               => __('Nikosh', 'newspaper-social-media-photo-card'),
            'SiyamRupali'          => __('SiyamRupali', 'newspaper-social-media-photo-card'),
            'Kalpurush'            => __('Kalpurush', 'newspaper-social-media-photo-card'),
            'Mukti'                => __('Mukti', 'newspaper-social-media-photo-card'),
            'AdorshoLipi'          => __('AdorshoLipi', 'newspaper-social-media-photo-card'),
            'AponaLohit'           => __('AponaLohit', 'newspaper-social-media-photo-card'),
            'BalooDa2'             => __('Baloo Da 2', 'newspaper-social-media-photo-card'),
            'Bensen'               => __('Bensen', 'newspaper-social-media-photo-card'),
            'BensenHandwriting'    => __('Bensen Handwriting', 'newspaper-social-media-photo-card'),
            'CharuChandan'         => __('Charu Chandan', 'newspaper-social-media-photo-card'),
            'CharuChandan3D'       => __('Charu Chandan 3D', 'newspaper-social-media-photo-card'),
            'CharuChandanHardStroke' => __('Charu Chandan Hard Stroke', 'newspaper-social-media-photo-card'),
            'CharukolaUltraLight'  => __('Charukola Ultra Light', 'newspaper-social-media-photo-card'),
            'EkusheyLohit'         => __('Ekushey Lohit', 'newspaper-social-media-photo-card'),
            'LohitBengali'         => __('Lohit Bengali', 'newspaper-social-media-photo-card'),
            'NotoSerifBengali'     => __('Noto Serif Bengali', 'newspaper-social-media-photo-card'),
            'TiroBangla'           => __('Tiro Bangla', 'newspaper-social-media-photo-card'),
            'Vrinda'               => __('Vrinda', 'newspaper-social-media-photo-card'),
            'BanglaFont'           => __('Bangla', 'newspaper-social-media-photo-card'),
        );
    }

    public function __construct() {
        add_action('admin_menu', array($this, 'mjashik_add_admin_menu'));
        add_action('admin_init', array($this, 'mjashik_register_settings'));
        add_action('admin_init', array($this, 'mjashik_process_settings_reset'));
        add_action('admin_enqueue_scripts', array($this, 'mjashik_enqueue_admin_scripts'));
    }
    
    /**
     * Add admin menu
     */
    public function mjashik_add_admin_menu() {
        add_menu_page(
            __('News Photo Card', 'newspaper-social-media-photo-card'),
            __('Photo Card', 'newspaper-social-media-photo-card'),
            'manage_options',
            'newspaper-social-media-photo-card',
            array($this, 'mjashik_settings_page'),
            'dashicons-format-image',
            30
        );
    }
    
    /**
     * Register settings
     */
    public function mjashik_register_settings() {
        // Card template design
        register_setting('mjashik_npc_settings', 'mjashik_npc_card_template', array(
            'sanitize_callback' => array($this, 'mjashik_sanitize_template'),
        ));

        // Tagline / Slogan (used in Center Logo Notch template)
        register_setting('mjashik_npc_settings', 'mjashik_npc_tagline', array(
            'sanitize_callback' => 'sanitize_text_field',
        ));

        // Logo setting
        register_setting('mjashik_npc_settings', 'mjashik_npc_logo_url', array(
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        // Title font color
        register_setting('mjashik_npc_settings', 'mjashik_npc_font_color', array(
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        
        // Logo shadow color
        register_setting('mjashik_npc_settings', 'mjashik_npc_logo_shadow_color', array(
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        
        // Title area background color
        register_setting('mjashik_npc_settings', 'mjashik_npc_title_area_bg_color', array(
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Date badge background color
        register_setting('mjashik_npc_settings', 'mjashik_npc_date_bg_color', array(
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Date badge text color
        register_setting('mjashik_npc_settings', 'mjashik_npc_date_text_color', array(
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Footer background color
        register_setting('mjashik_npc_settings', 'mjashik_npc_footer_bg_color', array(
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Footer text color
        register_setting('mjashik_npc_settings', 'mjashik_npc_footer_text_color', array(
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Date format
        register_setting('mjashik_npc_settings', 'mjashik_npc_date_format', array(
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        // Show download button
        register_setting('mjashik_npc_settings', 'mjashik_npc_show_download_button', array(
            'sanitize_callback' => array($this, 'mjashik_sanitize_yes_no'),
        ));
        
        // Title font size
        register_setting('mjashik_npc_settings', 'mjashik_npc_title_font_size', array(
            'sanitize_callback' => 'absint',
        ));
        
        // Date font size
        register_setting('mjashik_npc_settings', 'mjashik_npc_date_font_size', array(
            'sanitize_callback' => 'absint',
        ));
        
        // Footer font size
        register_setting('mjashik_npc_settings', 'mjashik_npc_footer_font_size', array(
            'sanitize_callback' => 'absint',
        ));
        
        // Website URL
        register_setting('mjashik_npc_settings', 'mjashik_npc_website_url', array(
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        // Watermark opacity
        register_setting('mjashik_npc_settings', 'mjashik_npc_watermark_opacity', array(
            'sanitize_callback' => 'absint',
        ));

        // Title font
        register_setting('mjashik_npc_settings', 'mjashik_npc_title_font', array(
            'sanitize_callback' => array($this, 'mjashik_sanitize_font'),
        ));

        // Date font
        register_setting('mjashik_npc_settings', 'mjashik_npc_date_font', array(
            'sanitize_callback' => array($this, 'mjashik_sanitize_font'),
        ));

        // Footer Ad Banner settings
        register_setting('mjashik_npc_settings', 'mjashik_npc_ad_enabled', array(
            'sanitize_callback' => array($this, 'mjashik_sanitize_yes_no'),
        ));
        register_setting('mjashik_npc_settings', 'mjashik_npc_ad_banner_url', array(
            'sanitize_callback' => 'esc_url_raw',
        ));
        register_setting('mjashik_npc_settings', 'mjashik_npc_ad_banner_height', array(
            'sanitize_callback' => 'absint',
        ));

        // Social Links JSON
        register_setting('mjashik_npc_settings', 'mjashik_npc_social_links', array(
            'sanitize_callback' => array($this, 'mjashik_sanitize_social_links'),
        ));
    }

    /**
     * Sanitize Social Links JSON
     */
    public function mjashik_sanitize_social_links($value) {
        $decoded = json_decode($value, true);
        if (!is_array($decoded)) {
            return '[]';
        }

        $sanitized = array();
        foreach ($decoded as $link) {
            $type = isset($link['type']) ? sanitize_text_field($link['type']) : 'facebook';
            $text = isset($link['text']) ? sanitize_text_field($link['text']) : '';
            $custom_img = isset($link['custom_img']) ? esc_url_raw($link['custom_img']) : '';
            
            $sanitized[] = array(
                'type' => $type,
                'text' => $text,
                'custom_img' => $custom_img
            );
        }

        return json_encode($sanitized);
    }
    
    /**
     * Sanitize card template selection
     */
    public function mjashik_sanitize_template($value) {
        $allowed = array(
            'classic',
            'notch_red',
            'prothomalo',
            'jagonews',
            'dhaka-post',
            'jugantor',
            'kaler-kantho',
            'modern-split',
        );
        return in_array($value, $allowed, true) ? $value : 'classic';
    }

    /**
     * Sanitize yes/no dropdown values
     */
    public function mjashik_sanitize_yes_no($value) {
        return in_array($value, array('yes', 'no'), true) ? $value : 'yes';
    }

    /**
     * Sanitize font selection — must be one of the allowed font keys
     */
    public function mjashik_sanitize_font($value) {
        $allowed = array_keys($this->mjashik_get_font_list());
        return in_array($value, $allowed, true) ? $value : 'SolaimanLipi';
    }
    
    /**
     * Get SVG code for social icons
     */
    public function mjashik_get_social_icon_svg($type, $color = 'currentColor') {
        $size = '20';
        $style = 'width:'.$size.'px; height:'.$size.'px; fill:'.$color.';';
        switch ($type) {
            case 'facebook':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7h-2.54V12h2.54V9.79c0-2.5 1.5-3.89 3.77-3.89 1.1 0 2.23.2 2.23.2v2.45h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.95h-2.33v7C18.34 21.19 22 17.06 22 12.06c0-5.53-4.5-10.02-10-10.02z"/></svg>';
            case 'twitter':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>';
            case 'instagram':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m8.4 2.4c.54 0 1 .45 1 1 0 .56-.46 1.01-1 1.01s-1-.45-1-1.01c0-.55.46-1 1-1m-4 1.2c2.2 0 4 1.8 4 4s-1.8 4-4 4-4-1.8-4-4 1.8-4 4-4m0 1.6c-1.32 0-2.4 1.08-2.4 2.4 0 1.32 1.08 2.4 2.4 2.4s2.4-1.08 2.4-2.4c0-1.32-1.08-2.4-2.4-2.4z"/></svg>';
            case 'youtube':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3z"/></svg>';
            case 'linkedin':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.56c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.66H9.33V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.36-1.85 3.6 0 4.26 2.37 4.26 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM3.55 20.45h3.57V9H3.55v11.45zM22 2H2v20h20V2z"/></svg>';
        }
        return '';
    }
    
    /**
     * Process reset to defaults
     */
    public function mjashik_process_settings_reset() {
        if (isset($_POST['mjashik_npc_reset_settings']) && isset($_POST['mjashik_npc_reset_nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mjashik_npc_reset_nonce'])), 'mjashik_npc_reset_action')) {
                wp_die(__('Security check failed', 'newspaper-social-media-photo-card'));
            }
            
            if (!current_user_can('manage_options')) {
                wp_die(__('You do not have permission', 'newspaper-social-media-photo-card'));
            }
            
            // Delete all plugin options EXECPT the logo
            delete_option('mjashik_npc_card_template');
            delete_option('mjashik_npc_tagline');
            delete_option('mjashik_npc_ad_enabled');
            delete_option('mjashik_npc_ad_banner_url');
            delete_option('mjashik_npc_ad_banner_height');
            delete_option('mjashik_npc_logo_shadow_color');
            delete_option('mjashik_npc_font_color');
            delete_option('mjashik_npc_title_area_bg_color');
            delete_option('mjashik_npc_date_bg_color');
            delete_option('mjashik_npc_date_text_color');
            delete_option('mjashik_npc_footer_bg_color');
            delete_option('mjashik_npc_footer_text_color');
            delete_option('mjashik_npc_date_format');
            delete_option('mjashik_npc_show_download_button');
            delete_option('mjashik_npc_title_font_size');
            delete_option('mjashik_npc_date_font_size');
            delete_option('mjashik_npc_footer_font_size');
            delete_option('mjashik_npc_website_url');
            delete_option('mjashik_npc_watermark_opacity');
            delete_option('mjashik_npc_title_font');
            delete_option('mjashik_npc_date_font');
            delete_option('mjashik_npc_social_links');
            
            add_settings_error('mjashik_npc_messages', 'mjashik_npc_message', __('Settings restored to default values', 'newspaper-social-media-photo-card'), 'updated');
        }
    }
    
    /**
     * Enqueue admin scripts
     */
    public function mjashik_enqueue_admin_scripts($hook) {
        if ($hook !== 'toplevel_page_newspaper-social-media-photo-card') {
            return;
        }
        
        wp_enqueue_media();
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');

        wp_enqueue_style(
            'mjashik-npc-bangla-fonts',
            MJASHIK_NPC_PLUGIN_URL . 'assets/css/bangla-fonts.css',
            array(),
            MJASHIK_NPC_VERSION
        );
        
        wp_enqueue_style(
            'mjashik-npc-admin',
            MJASHIK_NPC_PLUGIN_URL . 'assets/css/admin.css',
            array('mjashik-npc-bangla-fonts'),
            MJASHIK_NPC_VERSION
        );

        wp_enqueue_style(
            'mjashik-npc-studio-css',
            MJASHIK_NPC_PLUGIN_URL . 'assets/css/photocard-studio.css',
            array('mjashik-npc-bangla-fonts'),
            MJASHIK_NPC_VERSION
        );
        
        wp_enqueue_script(
            'mjashik-npc-admin',
            MJASHIK_NPC_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery', 'wp-color-picker'),
            MJASHIK_NPC_VERSION,
            true
        );

        wp_enqueue_script(
            'mjashik-npc-studio-js',
            MJASHIK_NPC_PLUGIN_URL . 'assets/js/photocard-studio.js',
            array(),
            MJASHIK_NPC_VERSION,
            true
        );
    }
    
    /**
     * Get SVG code for subtle halftone dot grid (used in Center Logo Notch design)
     */
    private function mjashik_get_halftone_svg($side = 'left') {
        $dots = '';
        $cols = 16;
        $rows = 12;
        $step = 13;
        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                $dx = ($side === 'left') ? ($c * $step + 6) : (($cols - 1 - $c) * $step + 6);
                $dy = $r * $step + 6;
                $fade_x = max(0, 1 - ($c / ($cols - 1)));
                $fade_y = max(0, 0.15 + 0.85 * ($r / ($rows - 1)));
                $opacity = round($fade_x * $fade_y * 0.095, 3);
                if ($opacity > 0.008) {
                    $size = round(2.2 + ($fade_x * $fade_y * 2.2), 2);
                    $offset = round($size / 2, 2);
                    $dots .= '<rect x="' . round($dx - $offset, 2) . '" y="' . round($dy - $offset, 2) . '" width="' . $size . '" height="' . $size . '" rx="0.8" fill="#ff5a5a" fill-opacity="' . $opacity . '"/>';
                }
            }
        }
        $w = $cols * $step;
        $h = $rows * $step;
        return '<svg width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '" xmlns="http://www.w3.org/2000/svg" style="display:block;">' . $dots . '</svg>';
    }

    /**
     * Settings page HTML
     */
    public function mjashik_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('News Photo Card Settings', 'newspaper-social-media-photo-card'); ?></h1>

            <!-- Top Full-Width Notice Strip: Rating Request + Laravel Promo -->
            <div style="display:flex; gap:16px; flex-wrap:wrap; align-items:stretch; margin-top:12px;">

                <!-- Left: Rating & Custom Design Request Banner -->
                <div style="flex:1 1 360px; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; background:#fffbeb; border:1px solid #fcd34d; border-left:4px solid #f59e0b; border-radius:8px; padding:13px 16px; color:#78350f; box-shadow:0 2px 8px rgba(120,53,15,0.06); font-family:'Noto Sans Bengali', -apple-system, BlinkMacSystemFont, sans-serif;">
                    <div style="flex:1 1 220px;">
                        <div style="font-size:14px; font-weight:700; color:#451a03; margin-bottom:4px;">
                            ⭐⭐⭐⭐⭐ নতুন কোনো ফটোকার্ড ডিজাইন চান?
                        </div>
                        <div style="font-size:12.5px; line-height:1.5; color:#78350f;">
                            একটি রেটিং দিয়ে রিভিউতে আপনার পছন্দের ডিজাইনের রিকোয়েস্ট করুন — <strong>৭ দিনের মধ্যেই</strong> সেই ডিজাইনটি প্লাগিনে আপডেট করে দেওয়া হবে!
                        </div>
                    </div>
                    <a href="https://wordpress.org/support/plugin/newspaper-social-media-photo-card/reviews/#new-post" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; white-space:nowrap; background:#f59e0b; color:#1c1917; text-decoration:none; font-size:12.5px; font-weight:700; padding:9px 14px; border-radius:6px; flex-shrink:0;">
                        ⭐ রেটিং দিন ও ডিজাইন চান →
                    </a>
                </div>

                <!-- Right: Promo Ad Box — Laravel Newspaper Website Demo -->
                <div style="flex:1 1 360px; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; background:linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); border-radius:8px; padding:13px 16px; color:#fff; box-shadow:0 4px 14px rgba(15,23,42,0.16); font-family:'Noto Sans Bengali', -apple-system, BlinkMacSystemFont, sans-serif;">
                    <div style="flex:1 1 220px;">
                        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                            <span style="display:inline-block; background:#f59e0b; color:#0f172a; font-size:9.5px; font-weight:800; letter-spacing:0.5px; padding:2px 8px; border-radius:50px; text-transform:uppercase;">⚡ 1 SEC LOAD</span>
                            <span style="font-size:14px; font-weight:700; color:#ffffff;">অ্যাডভান্সড লারাভেল নিউজপেপার ওয়েবসাইট</span>
                        </div>
                        <div style="font-size:12px; line-height:1.45; color:#dbeafe; margin-bottom:5px;">
                            মাত্র ১ সেকেন্ডে লোড! সকল অ্যাডভান্স ফিচার, SEO-ফ্রেন্ডলি ও মডার্ন ডিজাইন সহ পূর্ণাঙ্গ নিউজ পোর্টাল — এখনই লাইভ ডেমো দেখুন।
                        </div>
                        <div style="font-size:12px; line-height:1.4; color:#fef3c7;">
                            🎁 <strong>৫০% ডিসকাউন্ট!</strong> কেনার সময় এই প্লাগিনের রেফারেন্স দিলেই পাবেন বিশেষ ৫০% ছাড়।
                        </div>
                    </div>
                    <a href="https://laravel-newspaper.hostbuy.bd/" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; white-space:nowrap; background:#ffffff; color:#0f172a; text-decoration:none; font-size:12.5px; font-weight:700; padding:9px 14px; border-radius:6px; box-shadow:0 2px 8px rgba(0,0,0,0.2); flex-shrink:0;">
                        🚀 Live Demo →
                    </a>
                </div>

            </div>

            <!-- Two-column layout: Settings Left, Preview Right -->
            <div style="display:flex; gap:30px; align-items:flex-start; margin-top:15px;">

            <!-- LEFT COLUMN: Settings Form -->
            <div style="flex:1 1 0; min-width:400px;">
            <form method="post" action="options.php" id="mjashik_npc_main_form">
                <?php settings_fields('mjashik_npc_settings'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label><?php echo esc_html__('Card Design Template', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <?php
                            $selected_template = get_option('mjashik_npc_card_template', 'classic');
                            $template_choices = array(
                                'classic'      => __('Classic (Top Logo & Date Pill)', 'newspaper-social-media-photo-card'),
                                'notch_red'    => __('Center Logo Notch (Broadcast)', 'newspaper-social-media-photo-card'),
                                'prothomalo'   => __('Prothom Alo Style (1080×1080)', 'newspaper-social-media-photo-card'),
                                'jagonews'     => __('JagoNews Classic', 'newspaper-social-media-photo-card'),
                                'dhaka-post'   => __('Dhaka Post Classic', 'newspaper-social-media-photo-card'),
                                'jugantor'     => __('Jugantor Dark Gradient', 'newspaper-social-media-photo-card'),
                                'kaler-kantho' => __('Kaler Kantho Dark', 'newspaper-social-media-photo-card'),
                                'modern-split' => __('Modern Editorial Glass', 'newspaper-social-media-photo-card'),
                            );
                            ?>
                            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:10px;">
                                <?php foreach ($template_choices as $tpl_key => $tpl_label): ?>
                                    <label style="display:flex; align-items:center; gap:8px; padding:9px 12px; border:2px solid <?php echo $selected_template === $tpl_key ? '#2271b1' : '#dcdcde'; ?>; border-radius:6px; background:<?php echo $selected_template === $tpl_key ? '#f0f6fc' : '#fff'; ?>; cursor:pointer; font-weight:600; font-size:13px;" class="mjashik-template-option">
                                        <input type="radio" name="mjashik_npc_card_template" value="<?php echo esc_attr($tpl_key); ?>" <?php checked($selected_template, $tpl_key); ?> />
                                        <?php echo esc_html($tpl_label); ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p class="description"><?php esc_html_e('Select the default template. Visitors & editors can also switch between all 8 designs inside the popup modal!', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label><?php echo esc_html__('Logo Image', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="mjashik_npc_logo_url" 
                                   name="mjashik_npc_logo_url" 
                                   value="<?php echo esc_attr(get_option('mjashik_npc_logo_url')); ?>" 
                                   class="regular-text" />
                            <button type="button" class="button mjashik-upload-button" data-target="mjashik_npc_logo_url">
                                <?php echo esc_html__('Upload Logo', 'newspaper-social-media-photo-card'); ?>
                            </button>
                            <div class="mjashik-image-preview">
                                <?php if (get_option('mjashik_npc_logo_url')): ?>
                                    <img src="<?php echo esc_url(get_option('mjashik_npc_logo_url')); ?>" style="max-width: 200px; margin-top: 10px;" />
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- ============ FONT SETTINGS ============ -->
                    <tr>
                        <td colspan="2" style="padding: 15px 0 6px;">
                            <h2 style="margin:0; padding: 8px 12px; background:#2c3e50; color:#fff; border-radius:4px; font-size:14px;">
                                🔤 <?php esc_html_e('Font Settings', 'newspaper-social-media-photo-card'); ?>
                            </h2>
                        </td>
                    </tr>

                    <!-- Title Font -->
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_title_font"><?php esc_html_e('📝 Title Font', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <?php
                            $selected_title_font = get_option('mjashik_npc_title_font', 'SolaimanLipi');
                            ?>
                            <select id="mjashik_npc_title_font" name="mjashik_npc_title_font" style="font-size:14px;">
                                <?php foreach ($this->mjashik_get_font_list() as $font_key => $font_label) : ?>
                                    <option value="<?php echo esc_attr($font_key); ?>"
                                        style="font-family:<?php echo esc_attr($font_key); ?>, sans-serif;"
                                        <?php selected($selected_title_font, $font_key); ?>>
                                        <?php echo esc_html($font_label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description"><?php esc_html_e('Font for the news title on the photo card. Default: SolaimanLipi', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>

                    <!-- Date Font -->
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_date_font"><?php esc_html_e('📅 Date Badge Font', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <?php
                            $selected_date_font = get_option('mjashik_npc_date_font', 'SolaimanLipi');
                            ?>
                            <select id="mjashik_npc_date_font" name="mjashik_npc_date_font" style="font-size:14px;">
                                <?php foreach ($this->mjashik_get_font_list() as $font_key => $font_label) : ?>
                                    <option value="<?php echo esc_attr($font_key); ?>"
                                        style="font-family:<?php echo esc_attr($font_key); ?>, sans-serif;"
                                        <?php selected($selected_date_font, $font_key); ?>>
                                        <?php echo esc_html($font_label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description"><?php esc_html_e('Font for the date badge on the photo card. Default: SolaimanLipi', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>

                    <!-- ============ COLOR SETTINGS ============ -->
                    <tr>
                        <td colspan="2" style="padding: 15px 0 6px;">
                            <h2 style="margin:0; padding: 8px 12px; background:#2c3e50; color:#fff; border-radius:4px; font-size:14px;">
                                🎨 <?php esc_html_e('Color Settings', 'newspaper-social-media-photo-card'); ?>
                            </h2>
                        </td>
                    </tr>

                    <!-- Logo Shadow Color -->
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_logo_shadow_color"><?php esc_html_e('🖼️ Logo Shadow Color', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="color"
                                   id="mjashik_npc_logo_shadow_color"
                                   name="mjashik_npc_logo_shadow_color"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_logo_shadow_color', '#000000')); ?>"
                                   style="width:60px; height:36px; padding:2px; cursor:pointer; border:1px solid #ccc; border-radius:4px;" />
                            <p class="description"><?php esc_html_e('Adds a faint drop shadow behind the logo (helps visibility on light backgrounds).', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>

                    <!-- Title Area Colors -->
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_font_color"><?php esc_html_e('📝 Title Text Color', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="color"
                                   id="mjashik_npc_font_color"
                                   name="mjashik_npc_font_color"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_font_color', '#ffffff')); ?>"
                                   style="width:60px; height:36px; padding:2px; cursor:pointer; border:1px solid #ccc; border-radius:4px;" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_title_area_bg_color"><?php esc_html_e('📝 Title Area Background', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="color"
                                   id="mjashik_npc_title_area_bg_color"
                                   name="mjashik_npc_title_area_bg_color"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_title_area_bg_color', '#AA0001')); ?>"
                                   style="width:60px; height:36px; padding:2px; cursor:pointer; border:1px solid #ccc; border-radius:4px;" />
                            <p class="description"><?php esc_html_e('Background color of the title/headline area.', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>

                    <!-- Date Badge Colors -->
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_date_bg_color"><?php esc_html_e('📅 Date Badge Background', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="color"
                                   id="mjashik_npc_date_bg_color"
                                   name="mjashik_npc_date_bg_color"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_date_bg_color', '#AA0001')); ?>"
                                   style="width:60px; height:36px; padding:2px; cursor:pointer; border:1px solid #ccc; border-radius:4px;" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_date_text_color"><?php esc_html_e('📅 Date Badge Text Color', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="color"
                                   id="mjashik_npc_date_text_color"
                                   name="mjashik_npc_date_text_color"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_date_text_color', '#ffffff')); ?>"
                                   style="width:60px; height:36px; padding:2px; cursor:pointer; border:1px solid #ccc; border-radius:4px;" />
                        </td>
                    </tr>

                    <!-- Footer Colors -->
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_footer_bg_color"><?php esc_html_e('🌐 Footer Background', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="color"
                                   id="mjashik_npc_footer_bg_color"
                                   name="mjashik_npc_footer_bg_color"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_footer_bg_color', '#AA0001')); ?>"
                                   style="width:60px; height:36px; padding:2px; cursor:pointer; border:1px solid #ccc; border-radius:4px;" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_footer_text_color"><?php esc_html_e('🌐 Footer Text Color', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="color"
                                   id="mjashik_npc_footer_text_color"
                                   name="mjashik_npc_footer_text_color"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_footer_text_color', '#ffffff')); ?>"
                                   style="width:60px; height:36px; padding:2px; cursor:pointer; border:1px solid #ccc; border-radius:4px;" />
                        </td>
                    </tr>

                    <!-- Watermark Opacity -->
                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_watermark_opacity"><?php esc_html_e('🔍 Watermark Opacity', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <?php $wm_opacity = (int) get_option('mjashik_npc_watermark_opacity', 8); ?>
                            <input type="range"
                                   id="mjashik_npc_watermark_opacity"
                                   name="mjashik_npc_watermark_opacity"
                                   value="<?php echo esc_attr($wm_opacity); ?>"
                                   min="0" max="30" step="1"
                                   style="width:200px; vertical-align:middle;" 
                                   oninput="document.getElementById('wm_opacity_val').textContent=this.value+'%'" />
                            <span id="wm_opacity_val" style="font-weight:600; margin-left:8px;"><?php echo esc_html($wm_opacity); ?>%</span>
                            <p class="description"><?php esc_html_e('Set to 0 to hide watermark. Default: 8%', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>

                    
                    <tr>
                        <th scope="row">
                            <label for="mjashik_npc_title_font_size"><?php echo esc_html__('Title Font Size', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="number" 
                                   id="mjashik_npc_title_font_size" 
                                   name="mjashik_npc_title_font_size" 
                                   value="<?php echo esc_attr(get_option('mjashik_npc_title_font_size', '42')); ?>" 
                                   min="10" 
                                   max="100" />
                            <span class="description"><?php echo esc_html__('Font size in pixels (Default: 42)', 'newspaper-social-media-photo-card'); ?></span>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mjashik_npc_date_font_size"><?php echo esc_html__('Date Font Size', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="number" 
                                   id="mjashik_npc_date_font_size" 
                                   name="mjashik_npc_date_font_size" 
                                   value="<?php echo esc_attr(get_option('mjashik_npc_date_font_size', '18')); ?>" 
                                   min="10" 
                                   max="50" />
                            <span class="description"><?php echo esc_html__('Font size in pixels (Default: 18)', 'newspaper-social-media-photo-card'); ?></span>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="mjashik_npc_footer_font_size"><?php echo esc_html__('Website Text Size', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="number" 
                                   id="mjashik_npc_footer_font_size" 
                                   name="mjashik_npc_footer_font_size" 
                                   value="<?php echo esc_attr(get_option('mjashik_npc_footer_font_size', '22')); ?>" 
                                   min="10" 
                                   max="50" />
                            <span class="description"><?php echo esc_html__('Font size in pixels (Default: 22)', 'newspaper-social-media-photo-card'); ?></span>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mjashik_npc_date_format"><?php echo esc_html__('Date Format', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="mjashik_npc_date_format" 
                                   name="mjashik_npc_date_format" 
                                   value="<?php echo esc_attr(get_option('mjashik_npc_date_format', 'd F Y')); ?>" 
                                   class="regular-text" />
                            <p class="description">
                                <?php echo esc_html__('PHP date format. Example: d F Y', 'newspaper-social-media-photo-card'); ?>
                            </p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mjashik_npc_website_url"><?php echo esc_html__('Website URL', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="mjashik_npc_website_url" 
                                   name="mjashik_npc_website_url" 
                                   value="<?php echo esc_attr(get_option('mjashik_npc_website_url', 'www.hostbuybd.com')); ?>" 
                                   class="regular-text" 
                                   placeholder="www.yourwebsite.com" />
                            <p class="description">
                                <?php echo esc_html__('Website URL to display at the bottom of photo card', 'newspaper-social-media-photo-card'); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="mjashik_npc_tagline"><?php echo esc_html__('Footer Tagline / Slogan', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="mjashik_npc_tagline" 
                                   name="mjashik_npc_tagline" 
                                   value="<?php echo esc_attr(get_option('mjashik_npc_tagline', '')); ?>" 
                                   class="regular-text" 
                                   placeholder="<?php echo esc_attr('সত্যের পথে সর্বদা'); ?>" />
                            <p class="description">
                                <?php echo esc_html__('Displayed in the center of the footer in the Center Logo Notch template.', 'newspaper-social-media-photo-card'); ?>
                            </p>
                        </td>
                    </tr>
                    
                    <!-- ============ FOOTER AD BANNER (ADS) SECTION ============ -->
                    <tr>
                        <td colspan="2" style="padding: 15px 0 6px;">
                            <h2 style="margin:0; padding: 8px 12px; background:#2c3e50; color:#fff; border-radius:4px; font-size:14px;">
                                📢 <?php esc_html_e('Footer Ad Banner Settings', 'newspaper-social-media-photo-card'); ?>
                            </h2>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_ad_enabled"><?php esc_html_e('Enable Ad Banner', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <select id="mjashik_npc_ad_enabled" name="mjashik_npc_ad_enabled">
                                <option value="no" <?php selected(get_option('mjashik_npc_ad_enabled', 'yes'), 'no'); ?>><?php esc_html_e('Disabled', 'newspaper-social-media-photo-card'); ?></option>
                                <option value="yes" <?php selected(get_option('mjashik_npc_ad_enabled', 'yes'), 'yes'); ?>><?php esc_html_e('Enabled (Show at bottom of card)', 'newspaper-social-media-photo-card'); ?></option>
                            </select>
                            <p class="description"><?php esc_html_e('Attaches the ad banner image below the footer on all 8 templates. You can disable or remove it anytime.', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_ad_banner_url"><?php esc_html_e('Ad Banner Image', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <?php
                            $default_ad_url = MJASHIK_NPC_PLUGIN_URL . 'assets/images/demo-ad-banner-800x85.png';
                            $ad_banner_url  = get_option('mjashik_npc_ad_banner_url', $default_ad_url);
                            ?>
                            <input type="text"
                                   id="mjashik_npc_ad_banner_url"
                                   name="mjashik_npc_ad_banner_url"
                                   value="<?php echo esc_attr($ad_banner_url); ?>"
                                   class="regular-text"
                                   placeholder="https://..." />
                            <button type="button" class="button mjashik-upload-button" data-target="mjashik_npc_ad_banner_url">
                                <?php esc_html_e('Upload Banner', 'newspaper-social-media-photo-card'); ?>
                            </button>
                            <button type="button" class="button mjashik-remove-image-button" data-target="mjashik_npc_ad_banner_url" style="color:#d63638; border-color:#d63638; <?php echo empty($ad_banner_url) ? 'display:none;' : ''; ?>">
                                <?php esc_html_e('Remove', 'newspaper-social-media-photo-card'); ?>
                            </button>
                            <p class="description"><?php esc_html_e('Recommended size: 800 × 85 px (full width horizontal banner). PNG or JPG.', 'newspaper-social-media-photo-card'); ?></p>
                            <div class="mjashik-image-preview">
                                <?php if (!empty($ad_banner_url)): ?>
                                    <img src="<?php echo esc_url($ad_banner_url); ?>" style="max-width: 360px; max-height: 90px; margin-top: 10px; border: 1px solid #ddd; padding: 3px; display:block;" />
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row" style="padding-left:20px;">
                            <label for="mjashik_npc_ad_banner_height"><?php esc_html_e('Banner Height (px)', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <input type="number"
                                   id="mjashik_npc_ad_banner_height"
                                   name="mjashik_npc_ad_banner_height"
                                   value="<?php echo esc_attr(get_option('mjashik_npc_ad_banner_height', 85)); ?>"
                                   min="40"
                                   max="200" />
                            <span class="description"><?php esc_html_e('Height of the ad banner in pixels (Default: 85). Width is always 800px.', 'newspaper-social-media-photo-card'); ?></span>
                        </td>
                    </tr>

                    <!-- ============ SOCIAL MEDIA SETTINGS ============ -->
                    <tr>
                        <th scope="row" style="padding-top:20px;">
                            <label><?php esc_html_e('Social Media Badges', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td style="padding-top:20px;">
                            <!-- Hidden input to store JSON -->
                            <input type="hidden" id="mjashik_npc_social_links" name="mjashik_npc_social_links" value="<?php echo esc_attr(get_option('mjashik_npc_social_links', '[]')); ?>" />
                            
                            <!-- Container where repeating fields will be rendered by JS -->
                            <div id="mjashik_npc_social_repeater" style="display:flex; flex-direction:column; gap:10px; margin-bottom:15px;"></div>
                            
                            <button type="button" class="button" id="mjashik_npc_add_social_link">
                                <?php esc_html_e('+ Add Social Link', 'newspaper-social-media-photo-card'); ?>
                            </button>
                            <p class="description"><?php esc_html_e('Add icons and text to display next to the Website URL in the footer.', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="mjashik_npc_show_download_button"><?php echo esc_html__('Show Download Button (Frontend)', 'newspaper-social-media-photo-card'); ?></label>
                        </th>
                        <td>
                            <select id="mjashik_npc_show_download_button" name="mjashik_npc_show_download_button">
                                <option value="yes" <?php selected(get_option('mjashik_npc_show_download_button', 'yes'), 'yes'); ?>><?php esc_html_e('Yes, show below posts', 'newspaper-social-media-photo-card'); ?></option>
                                <option value="no" <?php selected(get_option('mjashik_npc_show_download_button', 'yes'), 'no'); ?>><?php esc_html_e('No, admin only', 'newspaper-social-media-photo-card'); ?></option>
                            </select>
                            <p class="description"><?php esc_html_e('If Yes, site visitors will see the generate button at the bottom of single news posts.', 'newspaper-social-media-photo-card'); ?></p>
                        </td>
                    </tr>
                </table>
            </form>

            <!-- Buttons Layout: Side by Side (valid HTML5) -->
            <div style="display:flex; align-items:center; gap:15px; margin-top:20px; padding:10px 0;">
                
                <!-- Save Button (Hooks into form via form attribute) -->
                <button type="submit" form="mjashik_npc_main_form" class="button button-primary">
                    <?php esc_html_e('Save Changes', 'newspaper-social-media-photo-card'); ?>
                </button>
                
                <!-- Reset Form -->
                <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=newspaper-social-media-photo-card')); ?>" style="margin:0;">
                    <button type="submit" name="mjashik_npc_reset_settings" value="1" class="button" onclick="return confirm('<?php esc_attr_e('Are you sure you want to reset all settings to their default values? This cannot be undone.', 'newspaper-social-media-photo-card'); ?>');">
                        <?php esc_html_e('Reset to Defaults', 'newspaper-social-media-photo-card'); ?>
                    </button>
                    <?php wp_nonce_field('mjashik_npc_reset_action', 'mjashik_npc_reset_nonce'); ?>
                </form>
                
            </div>
            
            </div><!-- /LEFT COLUMN -->

            <?php
            // Current settings for preview
            $prev_template     = get_option('mjashik_npc_card_template', 'classic');
            $prev_tagline      = get_option('mjashik_npc_tagline', '');
            $prev_logo         = get_option('mjashik_npc_logo_url');
            $prev_logo_shadow  = get_option('mjashik_npc_logo_shadow_color', '#000000');
            $prev_font_color   = get_option('mjashik_npc_font_color', '#ffffff');
            $prev_title_bg     = get_option('mjashik_npc_title_area_bg_color', '#AA0001');
            $prev_date_bg      = get_option('mjashik_npc_date_bg_color', '#AA0001');
            $prev_date_color   = get_option('mjashik_npc_date_text_color', '#ffffff');
            $prev_footer_bg    = get_option('mjashik_npc_footer_bg_color', '#AA0001');
            $prev_footer_color = get_option('mjashik_npc_footer_text_color', '#ffffff');
            $prev_title_size   = (int) get_option('mjashik_npc_title_font_size', 42);
            $prev_date_size    = (int) get_option('mjashik_npc_date_font_size', 18);
            $prev_footer_size  = (int) get_option('mjashik_npc_footer_font_size', 22);
            $prev_date_fmt     = get_option('mjashik_npc_date_format', 'd F Y');
            $prev_website      = get_option('mjashik_npc_website_url', 'www.hostbuybd.com');
            $prev_title_font   = get_option('mjashik_npc_title_font', 'SolaimanLipi');
            $prev_date_font    = get_option('mjashik_npc_date_font', 'SolaimanLipi');
            $prev_social_raw   = get_option('mjashik_npc_social_links', '[]');
            $prev_social       = json_decode($prev_social_raw, true);
            if (!is_array($prev_social)) $prev_social = array();

            // Footer Ad Banner settings for preview
            $default_ad_url    = MJASHIK_NPC_PLUGIN_URL . 'assets/images/demo-ad-banner-800x85.png';
            $prev_ad_enabled   = get_option('mjashik_npc_ad_enabled', 'yes');
            $prev_ad_url       = get_option('mjashik_npc_ad_banner_url', $default_ad_url);
            $prev_ad_h         = (int) get_option('mjashik_npc_ad_banner_height', 85);
            if ($prev_ad_h < 40) $prev_ad_h = 85;
            if ($prev_ad_h > 200) $prev_ad_h = 200;
            $prev_show_ad      = ($prev_ad_enabled === 'yes' && !empty($prev_ad_url));

            // Demo values
            $demo_title = 'সুপার ফাস্ট নিউজপেপার হোস্টিং কিনুন HOSTBUY.BD থেকে';
            $demo_date  = date_i18n($prev_date_fmt, current_time('timestamp'));

            // Scale: render card at 800×(800+ad) then CSS-scale to 50%
            $scale        = 0.5;
            $card_w       = 800;
            $card_h       = 800;
            $total_card_h = $prev_show_ad ? ($card_h + $prev_ad_h) : $card_h;
            $footer_h     = 70;
            $scaled_w     = (int)($card_w * $scale);
            $scaled_h     = (int)($total_card_h * $scale);

            // Title area bg
            $title_bg_style = "background-color:" . esc_attr($prev_title_bg) . ";";
            ?>

            <!-- RIGHT COLUMN: Preview (sticky) -->
            <div style="flex:0 0 420px; position:sticky; top:40px;">
                <h3 style="margin-top:0; margin-bottom:10px;">📸 <?php esc_html_e('Photo Card Preview', 'newspaper-social-media-photo-card'); ?></h3>
                <p class="description" style="margin-bottom:15px;"><?php esc_html_e('Save changes to refresh.', 'newspaper-social-media-photo-card'); ?></p>

            <div style="display:flex; flex-direction:column; gap:20px; align-items:flex-start;">

                <!-- Outer wrapper holds scaled space (400×400+) -->
                <div id="npc-preview-classic" style="width:<?php echo esc_attr($scaled_w); ?>px; height:<?php echo esc_attr($scaled_h); ?>px; flex-shrink:0; position:relative; <?php echo $prev_template === 'classic' ? '' : 'display:none;'; ?>">
                    <!-- Scale wrapper (800×total → 50%) -->
                    <div style="transform-origin:top left; transform:scale(<?php echo esc_attr($scale); ?>); width:<?php echo esc_attr($card_w); ?>px; height:<?php echo esc_attr($total_card_h); ?>px; box-shadow:0 8px 40px rgba(0,0,0,0.22); border-radius:6px; overflow:hidden; position:absolute; top:0; left:0;">
                        <!-- Card: flex column, image grows, title auto, footer fixed -->
                        <div style="width:<?php echo esc_attr($card_w); ?>px; height:<?php echo esc_attr($card_h); ?>px; position:relative; overflow:hidden; font-family:'Noto Sans Bengali',sans-serif; background:#fff; display:flex; flex-direction:column;">

                            <!-- 1. IMAGE AREA — flex:1 fills remaining space -->
                            <div style="position:relative; width:100%; flex:1 1 auto; min-height:200px; overflow:hidden; background:linear-gradient(135deg,#dde3ea 0%,#b2bec3 100%);">

                                <!-- Gradient overlay — z-index:10 -->
                                <div style="position:absolute; bottom:0; left:0; width:100%; height:160px; background:linear-gradient(to top,rgba(0,0,0,0.65),transparent); z-index:10;"></div>

                                <!-- Logo (Top Left) -->
                                <div style="position:absolute; top:28px; left:28px; z-index:30; filter:drop-shadow(0 2px 6px <?php echo esc_attr($prev_logo_shadow); ?>);">
                                    <?php if ($prev_logo): ?>
                                        <img id="npc-logo-img" data-shadow="<?php echo esc_attr($prev_logo_shadow); ?>" src="<?php echo esc_url($prev_logo); ?>" style="height:auto; width:auto; max-width:240px; display:block;" crossorigin="anonymous">
                                    <?php else: ?>
                                        <div style="background:rgba(255,255,255,0.9); color:#2c3e50; padding:8px 18px; font-size:24px; font-weight:700; border-radius:4px;">YOUR LOGO</div>
                                    <?php endif; ?>
                                </div>

                                <!-- Date badge — z-index:30 -->
                                <div style="position:absolute; top:28px; right:28px; background:<?php echo esc_attr($prev_date_bg); ?>; color:<?php echo esc_attr($prev_date_color); ?>; padding:10px 22px; font-weight:bold; font-size:18px; border-radius:50px; box-shadow:0 4px 12px rgba(0,0,0,0.3); z-index:30; border:2px solid rgba(255,255,255,0.5); font-family:<?php echo esc_attr($prev_date_font); ?>,sans-serif;">
                                    <?php echo esc_html($demo_date); ?>
                                </div>
                            </div>


                            <!-- 2. TITLE AREA — flex:0 auto height, custom bg & text color -->
                            <div style="position:relative; width:100%; flex:0 0 auto; border-top:5px solid <?php echo esc_attr($prev_date_bg); ?>; box-sizing:border-box; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:28px 50px; text-align:center; overflow:hidden; <?php echo esc_attr($title_bg_style); ?>">
                                <!-- Watermark logo -->
                                <?php if ($prev_logo): ?>
                                <?php $wm_opac_val = ((int) get_option('mjashik_npc_watermark_opacity', 8)) / 100; ?>
                                <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); opacity:<?php echo esc_attr($wm_opac_val); ?>; width:55%; z-index:2;">
                                    <img src="<?php echo esc_url($prev_logo); ?>" style="width:100%; height:auto;" />
                                </div>
                                <?php endif; ?>

                                <!-- Headline -->
                                <div style="position:relative; z-index:10; width:100%;">
                                    <h1 style="margin:0; padding:0; font-size:<?php echo esc_attr($prev_title_size); ?>px; line-height:1.5; font-weight:700; color:<?php echo esc_attr($prev_font_color); ?>; width:100%; text-shadow:0 1px 2px rgba(0,0,0,0.06); font-family:<?php echo esc_attr($prev_title_font); ?>,sans-serif;">
                                        <?php echo esc_html($demo_title); ?>
                                    </h1>
                                </div>
                            </div>

                            <!-- 3. FOOTER — fixed height, custom colors -->
                            <div style="width:100%; height:<?php echo esc_attr($footer_h); ?>px; background:<?php echo esc_attr($prev_footer_bg); ?>; color:<?php echo esc_attr($prev_footer_color); ?>; display:flex; align-items:center; justify-content:center; gap:20px; font-size:<?php echo esc_attr($prev_footer_size); ?>px; font-weight:600; letter-spacing:1px; flex:0 0 <?php echo esc_attr($footer_h); ?>px; position:relative; overflow:hidden;">
                                <div style="position:absolute; top:0; left:0; width:100%; height:4px; background:rgba(255,255,255,0.1);"></div>
                                
                                <!-- Web URL -->
                                <?php if (!empty($prev_website)): ?>
                                    <span style="text-shadow:0 2px 4px rgba(0,0,0,0.2); white-space:nowrap;"><?php echo esc_html($prev_website); ?></span>
                                <?php endif; ?>

                                <!-- Social Links -->
                                <?php if (!empty($prev_social)): ?>
                                    <?php if (!empty($prev_website)): ?>
                                    <span style="opacity:0.4;">|</span>
                                    <?php endif; ?>
                                    
                                    <div style="display:flex; align-items:center; gap:18px;">
                                        <?php foreach ($prev_social as $link): 
                                            if (empty($link['text']) && empty($link['custom_img']) && $link['type'] !== 'custom') continue;
                                        ?>
                                            <div style="display:flex; align-items:center; gap:6px;">
                                                <?php if ($link['type'] === 'custom' && !empty($link['custom_img'])): ?>
                                                    <img src="<?php echo esc_url($link['custom_img']); ?>" style="width:22px; height:22px; border-radius:4px; object-fit:cover;" crossorigin="anonymous">
                                                <?php else: ?>
                                                    <span style="display:flex; align-items:center;">
                                                        <?php echo $this->mjashik_get_social_icon_svg($link['type'], $prev_footer_color); ?>
                                                    </span>
                                                <?php endif; ?>

                                                <?php if (!empty($link['text'])): ?>
                                                    <span style="text-shadow:0 2px 4px rgba(0,0,0,0.2); font-size:<?php echo esc_attr(max(10, $prev_footer_size - 4)); ?>px;"><?php echo esc_html($link['text']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                        <?php if ($prev_show_ad): ?>
                            <div style="width:<?php echo esc_attr($card_w); ?>px; height:<?php echo esc_attr($prev_ad_h); ?>px; background:#ffffff; overflow:hidden; line-height:0;">
                                <img src="<?php echo esc_url($prev_ad_url); ?>" style="width:100%; height:100%; object-fit:cover; display:block;" crossorigin="anonymous" />
                            </div>
                        <?php endif; ?>
                    </div><!-- /.scale-wrapper -->
                </div><!-- /.outer-wrapper (classic) -->

                <!-- Center Logo Notch Template Preview (400×400 scaled from 800×800) -->
                <?php
                $prev_wm_opac     = ((int) get_option('mjashik_npc_watermark_opacity', 8)) / 100;
                $demo_tagline     = !empty($prev_tagline) ? $prev_tagline : 'সত্যের পথে সর্বদা';
                $prev_footer_tfs  = max(14, min(20, $prev_footer_size - 3));
                $prev_date_tfs    = max(14, min(20, $prev_date_size));
                $prev_social_items = array();
                if (!empty($prev_social)) {
                    foreach ($prev_social as $link) {
                        if (!empty($link['text']) || !empty($link['custom_img']) || $link['type'] === 'custom') {
                            $prev_social_items[] = $link;
                        }
                    }
                }
                $prev_dots_bottom = !empty($prev_social_items) ? 94 : 54;
                ?>
                <div id="npc-preview-notch_red" style="width:<?php echo esc_attr($scaled_w); ?>px; height:<?php echo esc_attr($scaled_h); ?>px; flex-shrink:0; position:relative; <?php echo $prev_template === 'notch_red' ? '' : 'display:none;'; ?>">
                    <div style="transform-origin:top left; transform:scale(<?php echo esc_attr($scale); ?>); width:<?php echo esc_attr($card_w); ?>px; height:<?php echo esc_attr($total_card_h); ?>px; box-shadow:0 8px 40px rgba(0,0,0,0.22); border-radius:6px; overflow:hidden; position:absolute; top:0; left:0;">
                        <div style="width:<?php echo esc_attr($card_w); ?>px; height:<?php echo esc_attr($card_h); ?>px; position:relative; overflow:hidden; font-family:'Noto Sans Bengali',sans-serif; background:<?php echo esc_attr($prev_title_bg); ?>; display:flex; flex-direction:column;">

                            <!-- 1. IMAGE AREA -->
                            <div style="position:relative; width:100%; flex:1 1 auto; min-height:240px; overflow:hidden; background:linear-gradient(135deg,#dde3ea 0%,#b2bec3 100%);"></div>

                            <!-- 2. BOTTOM PANEL (Notch + Headline + Footer) -->
                            <div style="position:relative; width:100%; flex:0 0 auto; background-color:<?php echo esc_attr($prev_title_bg); ?>; background-image:radial-gradient(ellipse at 50% 62%, rgba(255,60,60,0.14) 0%, rgba(0,0,0,0.34) 100%); display:flex; flex-direction:column; overflow:visible;">

                                <!-- Background effects wrapper (clipped so dots/vignette never spill onto image) -->
                                <div style="position:absolute; top:0; left:0; width:100%; height:100%; overflow:hidden; pointer-events:none; z-index:0;">
                                    <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:linear-gradient(180deg, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0) 28%, rgba(0,0,0,0.20) 100%);"></div>
                                    <div style="position:absolute; bottom:<?php echo esc_attr($prev_dots_bottom); ?>px; left:0;">
                                        <?php echo $this->mjashik_get_halftone_svg('left'); ?>
                                    </div>
                                    <div style="position:absolute; bottom:<?php echo esc_attr($prev_dots_bottom); ?>px; right:0;">
                                        <?php echo $this->mjashik_get_halftone_svg('right'); ?>
                                    </div>
                                    <?php if ($prev_logo && $prev_wm_opac > 0): ?>
                                    <div style="position:absolute; top:48%; left:50%; transform:translate(-50%,-50%); opacity:<?php echo esc_attr($prev_wm_opac); ?>; width:46%;">
                                        <img src="<?php echo esc_url($prev_logo); ?>" style="width:100%; height:auto;" />
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Center Logo Notch Tab (seamless curve) -->
                                <div style="position:absolute; top:-61px; left:50%; transform:translateX(-50%); width:348px; height:64px; z-index:20;">
                                    <svg width="348" height="64" viewBox="0 0 348 64" xmlns="http://www.w3.org/2000/svg" style="display:block; position:absolute; top:0; left:0;">
                                        <path d="M 0,64 C 34,64 46,50 50,26 L 52,15 C 54,5 62,0 74,0 L 274,0 C 286,0 294,5 296,15 L 298,26 C 302,50 314,64 348,64 Z" fill="<?php echo esc_attr($prev_title_bg); ?>"/>
                                        <path d="M 0,64 C 34,64 46,50 50,26 L 52,15 C 54,5 62,0 74,0 L 274,0 C 286,0 294,5 296,15 L 298,26 C 302,50 314,64 348,64 Z" fill="#000000" fill-opacity="0.22"/>
                                    </svg>
                                    <div style="position:relative; z-index:2; width:100%; height:100%; display:flex; align-items:center; justify-content:center; padding:8px 58px 4px; box-sizing:border-box;">
                                        <?php if ($prev_logo): ?>
                                            <img src="<?php echo esc_url($prev_logo); ?>" style="max-height:54px; max-width:225px; width:auto; height:auto; display:block; filter:drop-shadow(0 2px 4px <?php echo esc_attr($prev_logo_shadow); ?>);" crossorigin="anonymous">
                                        <?php else: ?>
                                            <div style="color:#ffffff; font-size:22px; font-weight:800; letter-spacing:1.5px; text-transform:uppercase;">YOUR LOGO</div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Headline Area (tight, balanced padding; auto-grows with text) -->
                                <div style="position:relative; z-index:10; width:100%; display:flex; align-items:center; justify-content:center; padding:34px 46px 32px; box-sizing:border-box; text-align:center;">
                                    <h1 style="margin:0; padding:0; font-size:<?php echo esc_attr($prev_title_size); ?>px; line-height:1.4; font-weight:700; color:<?php echo esc_attr($prev_font_color); ?>; width:100%; text-shadow:0 2px 6px rgba(0,0,0,0.22); font-family:<?php echo esc_attr($prev_title_font); ?>,sans-serif;">
                                        <?php echo esc_html($demo_title); ?>
                                    </h1>
                                </div>

                                <!-- 3. FOOTER BAR (Date | Tagline | Website) -->
                                <div style="position:relative; z-index:10; width:100%; height:54px; flex:0 0 54px; border-top:1px solid rgba(255,255,255,0.20); background-color:<?php echo esc_attr($prev_footer_bg); ?>; background-image:linear-gradient(180deg, rgba(0,0,0,0.28) 0%, rgba(0,0,0,0.42) 100%); color:<?php echo esc_attr($prev_footer_color); ?>; display:flex; align-items:center; justify-content:space-between; padding:0 30px; box-sizing:border-box; font-weight:500; font-family:<?php echo esc_attr($prev_date_font); ?>,sans-serif;">
                                    <span style="flex:1 1 0; text-align:left; white-space:nowrap; font-size:<?php echo esc_attr($prev_date_tfs); ?>px;">
                                        <?php echo esc_html($demo_date); ?>
                                    </span>
                                    <span style="flex:1 1 0; text-align:center; white-space:nowrap; font-size:<?php echo esc_attr($prev_footer_tfs); ?>px; font-weight:600;">
                                        <?php echo esc_html($demo_tagline); ?>
                                    </span>
                                    <span style="flex:1 1 0; text-align:right; white-space:nowrap; font-size:<?php echo esc_attr($prev_footer_tfs); ?>px; letter-spacing:0.2px;">
                                        <?php echo esc_html($prev_website); ?>
                                    </span>
                                </div>

                                <?php if (!empty($prev_social_items)): ?>
                                <div style="position:relative; z-index:10; width:100%; height:40px; flex:0 0 40px; border-top:1px solid rgba(255,255,255,0.12); background-color:<?php echo esc_attr($prev_footer_bg); ?>; background-image:linear-gradient(180deg, rgba(0,0,0,0.40) 0%, rgba(0,0,0,0.52) 100%); color:<?php echo esc_attr($prev_footer_color); ?>; display:flex; align-items:center; justify-content:center; gap:24px; padding:0 24px; box-sizing:border-box; font-size:<?php echo esc_attr(max(12, $prev_footer_tfs - 2)); ?>px; font-weight:500; font-family:'Noto Sans Bengali',sans-serif;">
                                    <?php foreach ($prev_social_items as $link): ?>
                                        <div style="display:flex; align-items:center; gap:6px;">
                                            <?php if ($link['type'] === 'custom' && !empty($link['custom_img'])): ?>
                                                <img src="<?php echo esc_url($link['custom_img']); ?>" style="width:16px; height:16px; border-radius:3px; object-fit:cover;" crossorigin="anonymous">
                                            <?php else: ?>
                                                <?php
                                                $prev_svg = $this->mjashik_get_social_icon_svg($link['type'], $prev_footer_color);
                                                $prev_svg = str_replace(array('width:20px;', 'height:20px;'), array('width:16px;', 'height:16px;'), $prev_svg);
                                                ?>
                                                <span style="display:flex; align-items:center;"><?php echo $prev_svg; ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($link['text'])): ?>
                                                <span style="white-space:nowrap;"><?php echo esc_html($link['text']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                            </div>
                        </div>
                        <?php if ($prev_show_ad): ?>
                            <div style="width:<?php echo esc_attr($card_w); ?>px; height:<?php echo esc_attr($prev_ad_h); ?>px; background:#ffffff; overflow:hidden; line-height:0;">
                                <img src="<?php echo esc_url($prev_ad_url); ?>" style="width:100%; height:100%; object-fit:cover; display:block;" crossorigin="anonymous" />
                            </div>
                        <?php endif; ?>
                    </div>
                </div><!-- /.outer-wrapper (notch_red) -->

                <!-- Dynamic JS Preview Container for the 6 mydailyamol Templates -->
                <div id="npc-preview-studio" style="width:<?php echo esc_attr($scaled_w); ?>px; flex-shrink:0; position:relative; <?php echo ($prev_template !== 'classic' && $prev_template !== 'notch_red') ? '' : 'display:none;'; ?>">
                    <div id="npc-settings-scale-box" class="pc-scale-box" style="box-shadow:0 8px 40px rgba(0,0,0,0.22); border-radius:6px;">
                        <div id="npc-settings-canvas-root" class="pc-canvas-root"></div>
                    </div>
                </div>
                <script>
                    window.NPC_ADMIN_PREVIEW_DATA = <?php echo wp_json_encode(array(
                        'activeTemplate' => $prev_template,
                        'title'          => $demo_title,
                        'date'           => $demo_date,
                        'category'       => 'জাতীয়',
                        'thumbUrl'       => '',
                        'logoUrl'        => (string) $prev_logo,
                        'logoShadow'     => (string) $prev_logo_shadow,
                        'fontColor'      => (string) $prev_font_color,
                        'titleBg'        => (string) $prev_title_bg,
                        'dateBg'         => (string) $prev_date_bg,
                        'dateColor'      => (string) $prev_date_color,
                        'footerBg'       => (string) $prev_footer_bg,
                        'footerColor'    => (string) $prev_footer_color,
                        'websiteUrl'     => (string) $prev_website,
                        'tagline'        => (string) $demo_tagline,
                        'titleFs'        => (int) $prev_title_size,
                        'dateFs'         => (int) $prev_date_size,
                        'footerFs'       => (int) $prev_footer_size,
                        'titleFont'      => (string) $prev_title_font,
                        'dateFont'       => (string) $prev_date_font,
                        'wmOpacity'      => (int) get_option('mjashik_npc_watermark_opacity', 8),
                        'socialLinks'    => $prev_social,
                        'adEnabled'      => (string) $prev_ad_enabled,
                        'adBannerUrl'    => (string) $prev_ad_url,
                        'adBannerHeight' => (int) $prev_ad_h,
                    )); ?>;
                </script>

                <!-- Info Box -->
                <div style="width:<?php echo esc_attr($scaled_w); ?>px; box-sizing:border-box;">
                    <div style="background:#f8f9fa; border:1px solid #dee2e6; border-radius:8px; padding:20px;">
                        <h3 style="margin-top:0; color:#2c3e50;">📋 Preview Info</h3>
                        <ul style="margin:0; padding-left:18px; color:#555; line-height:2;">
                            <li><?php esc_html_e('Image expands when title is short', 'newspaper-social-media-photo-card'); ?></li>
                            <li><?php esc_html_e('Image shrinks as title grows', 'newspaper-social-media-photo-card'); ?></li>
                            <li><?php esc_html_e('Footer is always fixed at bottom', 'newspaper-social-media-photo-card'); ?></li>
                            <li><?php esc_html_e('Card size: 800 × 800 px PNG', 'newspaper-social-media-photo-card'); ?></li>
                        </ul>
                        <hr>
                        <p style="margin:0; color:#888; font-size:13px;"><?php esc_html_e('Save changes to refresh the preview.', 'newspaper-social-media-photo-card'); ?></p>
                    </div>
                </div>

            </div><!-- /.preview-cards -->
            </div><!-- /RIGHT COLUMN -->

            </div><!-- /.two-column-layout -->

        </div><!-- /.wrap -->
        <?php
    }
}
