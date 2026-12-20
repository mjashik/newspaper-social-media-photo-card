<?php
/**
 * Post Integration Class
 * Handles the integration with WordPress posts
 */

if (!defined('ABSPATH')) {
    exit;
}

class MJASHIK_NPC_Post_Integration {
    
    public function __construct() {
        // Admin Hooks
        add_action('admin_enqueue_scripts', array($this, 'mjashik_admin_enqueue_scripts'));
        add_action('edit_form_after_title', array($this, 'mjashik_add_admin_download_button'));
        add_action('admin_footer', array($this, 'mjashik_render_hidden_card'));

        // Frontend Hooks
        if (get_option('mjashik_npc_show_download_button', 'yes') === 'yes') {
            add_action('wp_enqueue_scripts', array($this, 'mjashik_frontend_enqueue_scripts'));
            add_filter('the_content', array($this, 'mjashik_add_frontend_download_button'));
            add_action('wp_footer', array($this, 'mjashik_render_hidden_card'));
        }
    }
    
    /**
     * Enqueue Admin scripts
     */
    public function mjashik_admin_enqueue_scripts($hook) {
        global $post;
        
        if (($hook == 'post-new.php' || $hook == 'post.php') && get_post_type() == 'post') {
            // Load html2canvas from local assets
            wp_enqueue_script('html2canvas', MJASHIK_NPC_PLUGIN_URL . 'assets/js/html2canvas.min.js', [], '1.4.1', true);
            
            wp_enqueue_style(
                'mjashik-npc-bangla-fonts',
                MJASHIK_NPC_PLUGIN_URL . 'assets/css/bangla-fonts.css',
                array(),
                MJASHIK_NPC_VERSION
            );

            wp_enqueue_style(
                'mjashik-npc-admin-css',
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
                'mjashik-npc-admin-js',
                MJASHIK_NPC_PLUGIN_URL . 'assets/js/admin.js',
                array('jquery', 'html2canvas'),
                MJASHIK_NPC_VERSION,
                true
            );

            wp_enqueue_script(
                'mjashik-npc-studio-js',
                MJASHIK_NPC_PLUGIN_URL . 'assets/js/photocard-studio.js',
                array('html2canvas'),
                MJASHIK_NPC_VERSION,
                true
            );

            wp_localize_script('mjashik-npc-studio-js', 'NPC_STUDIO_DATA', $this->mjashik_get_studio_payload(isset($post) ? $post->ID : 0));
            
            wp_localize_script('mjashik-npc-admin-js', 'mjashik_npc_data', array(
                'post_id' => isset($post) ? $post->ID : 0,
                'generating_text' => __('Generating...', 'newspaper-social-media-photo-card'),
                'download_text' => __('Download Photo Card', 'newspaper-social-media-photo-card'),
            ));
        }
    }
    
    /**
     * Add download button in Admin Edit Screen (After Title)
     */
    public function mjashik_add_admin_download_button($post) {
        if ($post->post_type !== 'post') return;
        
        ?>
        <div class="mjashik-npc-admin-container" style="margin-top: 12px; margin-bottom: 12px;">
            <button type="button" id="mjashik-download-card-btn" class="button button-primary button-large" style="display:inline-flex; align-items:center; justify-content:center; gap:8px; height:44px; min-height:44px; line-height:1; padding:0 22px; font-size:14px; font-weight:600; background:#c91f2a; border:none; border-radius:4px; color:#fff; box-shadow:0 2px 6px rgba(201,31,42,0.28); text-shadow:none; cursor:pointer; vertical-align:middle;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block; flex-shrink:0;"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                <span style="display:inline-block; line-height:1;"><?php esc_html_e('Download Photo Card', 'newspaper-social-media-photo-card'); ?></span>
            </button>
            <span id="mjashik-card-loading" style="display: none; margin-left: 10px; vertical-align: middle;">
                <span class="spinner is-active" style="float: none; margin: 0;"></span> Generating...
            </span>
        </div>
        <?php
    }

    /**
     * Enqueue Frontend scripts
     */
    public function mjashik_frontend_enqueue_scripts() {
        if (is_single() && get_post_type() === 'post') {
            global $post;
            wp_enqueue_script('html2canvas', MJASHIK_NPC_PLUGIN_URL . 'assets/js/html2canvas.min.js', [], '1.4.1', true);
            
            // Enqueue dashicons for the button icon (usually only loaded for logged-in users)
            wp_enqueue_style('dashicons');

            wp_enqueue_style('mjashik-npc-bangla-fonts', MJASHIK_NPC_PLUGIN_URL . 'assets/css/bangla-fonts.css', array(), MJASHIK_NPC_VERSION);

            // Reusing admin CSS/JS for the card rendering and button functionality
            wp_enqueue_style('mjashik-npc-admin-css', MJASHIK_NPC_PLUGIN_URL . 'assets/css/admin.css', array('mjashik-npc-bangla-fonts'), MJASHIK_NPC_VERSION);
            wp_enqueue_style('mjashik-npc-studio-css', MJASHIK_NPC_PLUGIN_URL . 'assets/css/photocard-studio.css', array('mjashik-npc-bangla-fonts'), MJASHIK_NPC_VERSION);
            wp_enqueue_script('mjashik-npc-admin-js', MJASHIK_NPC_PLUGIN_URL . 'assets/js/admin.js', array('jquery', 'html2canvas'), MJASHIK_NPC_VERSION, true);
            wp_enqueue_script('mjashik-npc-studio-js', MJASHIK_NPC_PLUGIN_URL . 'assets/js/photocard-studio.js', array('html2canvas'), MJASHIK_NPC_VERSION, true);
            wp_localize_script('mjashik-npc-studio-js', 'NPC_STUDIO_DATA', $this->mjashik_get_studio_payload(isset($post) ? $post->ID : 0));
            wp_localize_script('mjashik-npc-admin-js', 'mjashik_npc_data', array(
                'post_id' => isset($post) ? $post->ID : 0,
                'generating_text' => esc_html__('Generating...', 'newspaper-social-media-photo-card'),
                'download_text' => esc_html__('Download Photo Card', 'newspaper-social-media-photo-card'),
            ));
        }
    }

    /**
     * Add download button in Frontend Single Post (Appended to content)
     */
    public function mjashik_add_frontend_download_button($content) {
        if (is_single() && get_post_type() === 'post' && in_the_loop() && is_main_query()) {
            ob_start();
            ?>
            <div class="mjashik-npc-frontend-container" style="margin-top: 30px; margin-bottom: 30px; padding: 20px; background: #f9f9f9; border: 1px solid #eee; border-radius: 8px; text-align: center;">
                <h4 style="margin-top: 0; margin-bottom: 15px;"><?php esc_html_e('Share this news as a Photo Card', 'newspaper-social-media-photo-card'); ?></h4>
                <button type="button" id="mjashik-download-card-btn" class="button" style="background: #2271b1; color: #fff; border-color: #2271b1; padding: 10px 20px; font-size: 16px; border-radius: 4px; cursor: pointer;">
                    <span class="dashicons dashicons-camera" style="vertical-align: middle;"></span>
                    <?php esc_html_e('Download Photo Card', 'newspaper-social-media-photo-card'); ?>
                </button>
                <div id="mjashik-card-loading" style="display: none; margin-top: 10px;">
                    <?php esc_html_e('Generating high-quality image, please wait...', 'newspaper-social-media-photo-card'); ?>
                </div>
            </div>
            <?php
            $button_html = ob_get_clean();
            $content .= $button_html;
        }
        return $content;
    }
    
    /**
     * Get SVG code for social icons
     */
    private function mjashik_get_social_icon_svg($type, $color = 'currentColor') {
        $size = '20';
        $style = 'width:'.$size.'px; height:'.$size.'px; fill:'.$color.';';
        switch ($type) {
            case 'facebook':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7h-2.54V12h2.54V9.79c0-2.5 1.5-3.89 3.77-3.89 1.1 0 2.23.2 2.23.2v2.45h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.95h-2.33v7C18.34 21.19 22 17.06 22 12.06c0-5.53-4.5-10.02-10-10.02z"/></svg>';
            case 'twitter':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>';
            case 'instagram':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m8.4 2.4c.54 0 1 .45 1 1 0 .56-.46 1.01-1 1.01s-1-.45-1-1m-4 1.2c2.2 0 4 1.8 4 4s-1.8 4-4 4-4-1.8-4-4 1.8-4 4-4m0 1.6c-1.32 0-2.4 1.08-2.4 2.4 0 1.32 1.08 2.4 2.4 2.4s2.4-1.08 2.4-2.4c0-1.32-1.08-2.4-2.4-2.4z"/></svg>';
            case 'youtube':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3z"/></svg>';
            case 'linkedin':
                return '<svg style="'.$style.'" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.56c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.66H9.33V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.36-1.85 3.6 0 4.26 2.37 4.26 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM3.55 20.45h3.57V9H3.55v11.45zM22 2H2v20h20V2z"/></svg>';
        }
        return '';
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
     * Build JSON payload for the interactive photocard modal studio
     */
    private function mjashik_get_studio_payload($post_id = 0) {
        $_post = $post_id ? get_post($post_id) : null;
        $date_format = get_option('mjashik_npc_date_format', 'd F Y');
        $post_date = $_post ? $_post->post_date : current_time('mysql');
        $categories = $_post ? get_the_category($_post->ID) : array();
        $category_name = (!empty($categories) && isset($categories[0]->name)) ? $categories[0]->name : 'News';
        $social_raw = get_option('mjashik_npc_social_links', '[]');
        $social_links = json_decode($social_raw, true);
        if (!is_array($social_links)) {
            $social_links = array();
        }
        $default_tpl = get_option('mjashik_npc_card_template', 'classic');

        return array(
            'defaultTemplate' => $default_tpl,
            'activeTemplate'  => $default_tpl,
            'postId'          => $_post ? (int) $_post->ID : 0,
            'slug'            => $_post && $_post->post_name ? $_post->post_name : ('news-' . (int) $post_id),
            'shareLink'       => $_post ? get_permalink($_post->ID) : home_url('/'),
            'title'           => $_post ? $_post->post_title : '',
            'date'            => date_i18n($date_format, strtotime($post_date)),
            'category'        => $category_name,
            'thumbUrl'        => $_post ? (string) get_the_post_thumbnail_url($_post->ID, 'full') : '',
            'logoUrl'         => (string) get_option('mjashik_npc_logo_url', ''),
            'logoShadow'      => (string) get_option('mjashik_npc_logo_shadow_color', '#000000'),
            'fontColor'       => (string) get_option('mjashik_npc_font_color', '#ffffff'),
            'titleBg'         => (string) get_option('mjashik_npc_title_area_bg_color', '#AA0001'),
            'dateBg'          => (string) get_option('mjashik_npc_date_bg_color', '#AA0001'),
            'dateColor'       => (string) get_option('mjashik_npc_date_text_color', '#ffffff'),
            'footerBg'        => (string) get_option('mjashik_npc_footer_bg_color', '#AA0001'),
            'footerColor'     => (string) get_option('mjashik_npc_footer_text_color', '#ffffff'),
            'websiteUrl'      => (string) get_option('mjashik_npc_website_url', 'www.hostbuybd.com'),
            'tagline'         => (string) get_option('mjashik_npc_tagline', ''),
            'titleFs'         => (int) get_option('mjashik_npc_title_font_size', 42),
            'dateFs'          => (int) get_option('mjashik_npc_date_font_size', 18),
            'footerFs'        => (int) get_option('mjashik_npc_footer_font_size', 22),
            'titleFont'       => (string) get_option('mjashik_npc_title_font', 'SolaimanLipi'),
            'dateFont'        => (string) get_option('mjashik_npc_date_font', 'SolaimanLipi'),
            'wmOpacity'       => (int) get_option('mjashik_npc_watermark_opacity', 8),
            'socialLinks'     => $social_links,
            'adEnabled'       => (string) get_option('mjashik_npc_ad_enabled', 'yes'),
            'adBannerUrl'     => (string) get_option('mjashik_npc_ad_banner_url', MJASHIK_NPC_PLUGIN_URL . 'assets/images/demo-ad-banner-800x85.png'),
            'adBannerHeight'  => (int) get_option('mjashik_npc_ad_banner_height', 85),
        );
    }

    /**
     * Render the interactive Popup Modal HTML (mydailyamol style)
     */
    private function mjashik_render_studio_modal() {
        $active_tpl = get_option('mjashik_npc_card_template', 'classic');
        $templates = array(
            'classic' => array(
                'name' => __('Classic Newspaper', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="2.5" width="15" height="15" rx="2"/><rect x="4" y="4" width="12" height="7" rx="1"/><line x1="4.5" y1="13.5" x2="15.5" y2="13.5"/><line x1="6" y1="15.8" x2="14" y2="15.8"/></svg>',
            ),
            'notch_red' => array(
                'name' => __('Center Logo Notch', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="2.5" width="15" height="15" rx="2"/><path d="M2.5 11H7L8 9.2H12L13 11H17.5"/><line x1="5" y1="14" x2="15" y2="14"/></svg>',
            ),
            'prothomalo' => array(
                'name' => __('Prothom Alo Style', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="2.5" width="14" height="15" rx="2"/><line x1="3" y1="10" x2="17" y2="10"/><circle cx="10" cy="10" r="2.1" fill="currentColor"/><line x1="5.5" y1="14.5" x2="14.5" y2="14.5"/></svg>',
            ),
            'jagonews' => array(
                'name' => __('JagoNews Classic', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="2.5" width="15" height="15" rx="2"/><line x1="4.5" y1="5" x2="15.5" y2="5"/><rect x="4.5" y="7" width="11" height="6" rx="1"/><line x1="5" y1="15.2" x2="15" y2="15.2"/></svg>',
            ),
            'dhaka-post' => array(
                'name' => __('Dhaka Post Classic', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="2.5" width="15" height="15" rx="2"/><line x1="4.5" y1="5.2" x2="11" y2="5.2"/><rect x="4" y="7.2" width="12" height="5.5" rx="1"/><line x1="5" y1="15.2" x2="15" y2="15.2"/></svg>',
            ),
            'jugantor' => array(
                'name' => __('Jugantor Dark Gradient', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="2.5" width="15" height="15" rx="2"/><path d="M2.5 11H17.5V15.5C17.5 16.6 16.6 17.5 15.5 17.5H4.5C3.4 17.5 2.5 16.6 2.5 15.5V11Z" fill="currentColor" fill-opacity="0.22"/><line x1="5.5" y1="13.5" x2="14.5" y2="13.5"/></svg>',
            ),
            'kaler-kantho' => array(
                'name' => __('Kaler Kantho Dark', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="2.5" width="15" height="15" rx="2"/><rect x="10.5" y="4.2" width="5" height="2.2" rx="0.8"/><line x1="4.5" y1="12.5" x2="15.5" y2="12.5"/><line x1="6" y1="15" x2="14" y2="15"/></svg>',
            ),
            'modern-split' => array(
                'name' => __('Modern Editorial Glass', 'newspaper-social-media-photo-card'),
                'svg'  => '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="2.5" width="15" height="15" rx="2"/><rect x="4.2" y="4.2" width="5" height="2.2" rx="1"/><line x1="4.5" y1="13" x2="15.5" y2="13"/><line x1="4.5" y1="15.5" x2="12" y2="15.5"/></svg>',
            ),
        );
        ?>
        <div id="npc-studio-modal" class="npc-modal-backdrop" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Photo Card Studio', 'newspaper-social-media-photo-card'); ?>">
            <div class="npc-modal-dialog">
                <div class="npc-modal-header">
                    <button type="button" class="npc-modal-close" onclick="npcCloseModal()" aria-label="<?php esc_attr_e('Close', 'newspaper-social-media-photo-card'); ?>">&times;</button>
                </div>

                <div class="pc-stage-outer pc-compact-stage">
                    <div id="npc-modal-scale-box" class="pc-scale-box">
                        <div id="npc-modal-canvas-root" class="pc-canvas-root"></div>
                    </div>
                </div>

                <div class="pc-compact-footer">
                    <div class="pc-compact-left">
                        <?php foreach ($templates as $tpl_key => $tpl_info): ?>
                            <button type="button"
                                    class="pc-tpl-icon-btn <?php echo $tpl_key === $active_tpl ? 'active' : ''; ?>"
                                    data-template="<?php echo esc_attr($tpl_key); ?>"
                                    title="<?php echo esc_attr($tpl_info['name']); ?>"
                                    aria-label="<?php echo esc_attr($tpl_info['name']); ?>"
                                    onclick="npcSelectModalTemplate('<?php echo esc_attr($tpl_key); ?>')">
                                <?php echo $tpl_info['svg']; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="pc-compact-right">
                        <button type="button" class="pc-act-icon-btn" onclick="npcDownloadModalPng(this)" title="<?php esc_attr_e('Download Photo Card PNG', 'newspaper-social-media-photo-card'); ?>" aria-label="<?php esc_attr_e('Download PNG', 'newspaper-social-media-photo-card'); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1e293b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        </button>
                        <button type="button" class="pc-act-icon-btn" onclick="npcShareSocial('facebook')" title="<?php esc_attr_e('Share on Facebook', 'newspaper-social-media-photo-card'); ?>" aria-label="Facebook">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                        </button>
                        <button type="button" class="pc-act-icon-btn" onclick="npcShareSocial('whatsapp')" title="<?php esc_attr_e('Share on WhatsApp', 'newspaper-social-media-photo-card'); ?>" aria-label="WhatsApp">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="#25D366"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.01c-.24.68-1.42 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-2.99s.75-2.12 1.01-2.41c.27-.29.58-.36.77-.36h.56c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.13.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.39-.24.65-.14.27.1 1.69.8 1.98.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z"/></svg>
                        </button>
                        <button type="button" class="pc-act-icon-btn" onclick="npcShareModalImage(this)" title="<?php esc_attr_e('Share Image', 'newspaper-social-media-photo-card'); ?>" aria-label="<?php esc_attr_e('Share Image', 'newspaper-social-media-photo-card'); ?>">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#1e293b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Render the Hidden Card in Admin or Frontend Footer
     */
    public function mjashik_render_hidden_card() {
        global $post, $pagenow;
        
        // Check if we should render
        if (is_admin()) {
            if ($pagenow !== 'post.php' && $pagenow !== 'post-new.php') {
                return;
            }
            $this->mjashik_render_studio_modal();
            $post_id = isset($_GET['post']) ? intval($_GET['post']) : (isset($post) ? $post->ID : 0);
            $_post = get_post($post_id);
            $post_date = $_post ? $_post->post_date : current_time('mysql');
            $post_title = $_post ? $_post->post_title : '';
        } else {
            if (!is_single() || get_post_type() !== 'post') return;
            $this->mjashik_render_studio_modal();
            $post_id = $post->ID;
            $post_date = $post->post_date;
            $post_title = $post->post_title;
        }
        
        // Settings
        $template       = get_option('mjashik_npc_card_template', 'classic');
        $tagline        = get_option('mjashik_npc_tagline', '');
        $logo_url       = get_option('mjashik_npc_logo_url');
        $logo_shadow    = get_option('mjashik_npc_logo_shadow_color', '#000000');
        $font_color     = get_option('mjashik_npc_font_color', '#ffffff');
        $title_area_bg  = get_option('mjashik_npc_title_area_bg_color', '#AA0001');
        $date_bg        = get_option('mjashik_npc_date_bg_color', '#AA0001');
        $date_color     = get_option('mjashik_npc_date_text_color', '#ffffff');
        $footer_bg      = get_option('mjashik_npc_footer_bg_color', '#AA0001');
        $footer_color   = get_option('mjashik_npc_footer_text_color', '#ffffff');
        $date_format    = get_option('mjashik_npc_date_format', 'd F Y');
        $website_url    = get_option('mjashik_npc_website_url', 'www.hostbuybd.com');
        $title_fs       = get_option('mjashik_npc_title_font_size', 42);
        $date_fs        = (int) get_option('mjashik_npc_date_font_size', 18);
        $footer_fs      = get_option('mjashik_npc_footer_font_size', 22);
        $title_font     = get_option('mjashik_npc_title_font', 'SolaimanLipi');
        $date_font      = get_option('mjashik_npc_date_font', 'SolaimanLipi');
        $wm_opacity     = ((int) get_option('mjashik_npc_watermark_opacity', 8)) / 100;
        
        $social_raw     = get_option('mjashik_npc_social_links', '[]');
        $social_links   = json_decode($social_raw, true);
        if (!is_array($social_links)) $social_links = array();
        
        // Footer Ad Banner settings
        $ad_enabled     = get_option('mjashik_npc_ad_enabled', 'yes');
        $ad_banner_url  = get_option('mjashik_npc_ad_banner_url', MJASHIK_NPC_PLUGIN_URL . 'assets/images/demo-ad-banner-800x85.png');
        $ad_banner_h    = (int) get_option('mjashik_npc_ad_banner_height', 85);
        if ($ad_banner_h < 40) $ad_banner_h = 85;
        if ($ad_banner_h > 200) $ad_banner_h = 200;
        $show_ad        = ($ad_enabled === 'yes' && !empty($ad_banner_url));
        $ad_html        = $show_ad
            ? "<div style='width:800px; height:{$ad_banner_h}px; flex:0 0 {$ad_banner_h}px; background-color:#ffffff; background-image:url(" . esc_url($ad_banner_url) . "); background-size:cover; background-position:center; background-repeat:no-repeat;'></div>"
            : "";

        $thumbnail_url = $post_id ? get_the_post_thumbnail_url($post_id, 'full') : '';
        $date  = date_i18n($date_format, strtotime($post_date));
        $title = $post_title;

        // Layout Config — dynamic: image flex-grows, title auto-height, footer fixed, optional ad appended below
        $card_w   = 800;
        $card_h   = 800;
        $total_h  = $show_ad ? ($card_h + $ad_banner_h) : $card_h;
        $footer_h = 80;

        if ($template === 'notch_red') {
            $img_bg = $thumbnail_url
                ? "background-image:url(" . esc_url($thumbnail_url) . "); background-size:cover; background-position:center top;"
                : "background:linear-gradient(135deg,#dde3ea,#b2bec3);";
            $halftone_left  = $this->mjashik_get_halftone_svg('left');
            $halftone_right = $this->mjashik_get_halftone_svg('right');
            $logo_html = $logo_url
                ? "<img id='npc-logo-img' data-shadow='" . esc_attr($logo_shadow) . "' src='" . esc_url($logo_url) . "' style='max-height:54px; max-width:225px; width:auto; height:auto; display:block;' crossorigin='anonymous'>"
                : "";
            $wm_html = ($logo_url && $wm_opacity > 0)
                ? "<div style='position:absolute; top:48%; left:50%; transform:translate(-50%,-50%); opacity:" . esc_attr($wm_opacity) . "; width:46%; pointer-events:none; z-index:2;'><img src='" . esc_url($logo_url) . "' style='width:100%; height:auto;' crossorigin='anonymous'></div>"
                : "";
            $footer_text_fs = max(14, min(20, $footer_fs - 3));
            $date_text_fs   = max(14, min(20, $date_fs));

            // Build optional social media badges row for footer
            $valid_social_items = '';
            if (!empty($social_links)) {
                foreach ($social_links as $link) {
                    if (empty($link['text']) && empty($link['custom_img']) && $link['type'] !== 'custom') {
                        continue;
                    }
                    $valid_social_items .= "<div style='display:flex; align-items:center; gap:6px;'>";
                    if ($link['type'] === 'custom' && !empty($link['custom_img'])) {
                        $valid_social_items .= "<img src='" . esc_url($link['custom_img']) . "' style='width:16px; height:16px; border-radius:3px; object-fit:cover;' crossorigin='anonymous'>";
                    } else {
                        $svg_icon = $this->mjashik_get_social_icon_svg($link['type'], $footer_color);
                        $svg_icon = str_replace(array('width:20px;', 'height:20px;'), array('width:16px;', 'height:16px;'), $svg_icon);
                        $valid_social_items .= "<span style='display:flex; align-items:center;'>" . $svg_icon . "</span>";
                    }
                    if (!empty($link['text'])) {
                        $valid_social_items .= "<span style='white-space:nowrap;'>" . esc_html($link['text']) . "</span>";
                    }
                    $valid_social_items .= "</div>";
                }
            }
            $social_row_html = '';
            $dots_bottom_offset = 54;
            if (!empty($valid_social_items)) {
                $social_fs = max(12, $footer_text_fs - 2);
                $social_row_html = "
                        <div style='position:relative; z-index:10; width:100%; height:40px; flex:0 0 40px; border-top:1px solid rgba(255,255,255,0.12); background-color:" . esc_attr($footer_bg) . "; background-image:linear-gradient(180deg, rgba(0,0,0,0.40) 0%, rgba(0,0,0,0.52) 100%); color:" . esc_attr($footer_color) . "; display:flex; align-items:center; justify-content:center; gap:24px; padding:0 24px; box-sizing:border-box; font-size:" . esc_attr($social_fs) . "px; font-weight:500; font-family:\"Noto Sans Bengali\",sans-serif;'>
                            {$valid_social_items}
                        </div>";
                $dots_bottom_offset = 94;
            }

            // Dynamically shrink headline font size for longer titles so the panel stays balanced
            $title_len = function_exists('mb_strlen') ? mb_strlen($title, 'UTF-8') : strlen($title);
            $effective_title_fs = (int) $title_fs;
            if ($title_len > 135) {
                $effective_title_fs = max(18, (int) round($title_fs * 0.68));
            } elseif ($title_len > 100) {
                $effective_title_fs = max(20, (int) round($title_fs * 0.76));
            } elseif ($title_len > 70) {
                $effective_title_fs = max(22, (int) round($title_fs * 0.84));
            } elseif ($title_len > 45) {
                $effective_title_fs = max(24, (int) round($title_fs * 0.92));
            }

            $html = "
            <div id='npc-hidden-container' style='position:absolute; left:-9999px; top:-9999px;'>
                <div id='npc-card-capture' style='width:{$card_w}px; height:{$total_h}px; position:relative; overflow:hidden; font-family:\"Noto Sans Bengali\",sans-serif; background:" . esc_attr($title_area_bg) . "; display:flex; flex-direction:column;'>
                    <div style='width:{$card_w}px; height:{$card_h}px; flex:0 0 {$card_h}px; position:relative; overflow:hidden; display:flex; flex-direction:column;'>

                    <!-- 1. IMAGE AREA -->
                    <div style='position:relative; width:100%; flex:1 1 auto; min-height:240px; overflow:hidden; {$img_bg}'></div>

                    <!-- 2. BOTTOM PANEL (Notch + Headline + Footer) -->
                    <div style='position:relative; width:100%; flex:0 0 auto; background-color:" . esc_attr($title_area_bg) . "; background-image:radial-gradient(ellipse at 50% 62%, rgba(255,60,60,0.14) 0%, rgba(0,0,0,0.34) 100%); display:flex; flex-direction:column; overflow:visible;'>

                        <!-- Background effects wrapper (clipped so dots/vignette never spill onto image) -->
                        <div style='position:absolute; top:0; left:0; width:100%; height:100%; overflow:hidden; pointer-events:none; z-index:0;'>
                            <div style='position:absolute; top:0; left:0; width:100%; height:100%; background:linear-gradient(180deg, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0) 28%, rgba(0,0,0,0.20) 100%);'></div>
                            <div style='position:absolute; bottom:{$dots_bottom_offset}px; left:0;'>{$halftone_left}</div>
                            <div style='position:absolute; bottom:{$dots_bottom_offset}px; right:0;'>{$halftone_right}</div>
                            {$wm_html}
                        </div>

                        <!-- Center Logo Notch Tab (seamless curve) -->
                        <div style='position:absolute; top:-61px; left:50%; transform:translateX(-50%); width:348px; height:64px; z-index:20;'>
                            <svg width='348' height='64' viewBox='0 0 348 64' xmlns='http://www.w3.org/2000/svg' style='display:block; position:absolute; top:0; left:0;'>
                                <path d='M 0,64 C 34,64 46,50 50,26 L 52,15 C 54,5 62,0 74,0 L 274,0 C 286,0 294,5 296,15 L 298,26 C 302,50 314,64 348,64 Z' fill='" . esc_attr($title_area_bg) . "'/>
                                <path d='M 0,64 C 34,64 46,50 50,26 L 52,15 C 54,5 62,0 74,0 L 274,0 C 286,0 294,5 296,15 L 298,26 C 302,50 314,64 348,64 Z' fill='#000000' fill-opacity='0.22'/>
                            </svg>
                            <div style='position:relative; z-index:2; width:100%; height:100%; display:flex; align-items:center; justify-content:center; padding:8px 58px 4px; box-sizing:border-box;'>
                                {$logo_html}
                            </div>
                        </div>

                        <!-- Headline Area (tight, balanced padding; auto-grows with text) -->
                        <div style='position:relative; z-index:10; width:100%; display:flex; align-items:center; justify-content:center; padding:34px 46px 32px; box-sizing:border-box; text-align:center;'>
                            <h1 style='margin:0; padding:0; font-size:" . esc_attr($effective_title_fs) . "px; line-height:1.4; font-weight:700; color:" . esc_attr($font_color) . "; width:100%; text-shadow:0 2px 6px rgba(0,0,0,0.22); font-family:" . esc_attr($title_font) . ",sans-serif;'>
                                " . esc_html($title) . "
                            </h1>
                        </div>

                        <!-- 3. FOOTER BAR (Date | Tagline | Website) -->
                        <div style='position:relative; z-index:10; width:100%; height:54px; flex:0 0 54px; border-top:1px solid rgba(255,255,255,0.20); background-color:" . esc_attr($footer_bg) . "; background-image:linear-gradient(180deg, rgba(0,0,0,0.28) 0%, rgba(0,0,0,0.42) 100%); color:" . esc_attr($footer_color) . "; display:flex; align-items:center; justify-content:space-between; padding:0 30px; box-sizing:border-box; font-weight:500; font-family:" . esc_attr($date_font) . ",sans-serif;'>
                            <span style='flex:1 1 0; text-align:left; white-space:nowrap; font-size:" . esc_attr($date_text_fs) . "px;'>" . esc_html($date) . "</span>
                            <span style='flex:1 1 0; text-align:center; white-space:nowrap; font-size:" . esc_attr($footer_text_fs) . "px; font-weight:600;'>" . esc_html($tagline) . "</span>
                            <span style='flex:1 1 0; text-align:right; white-space:nowrap; font-size:" . esc_attr($footer_text_fs) . "px; letter-spacing:0.2px;'>" . esc_html($website_url) . "</span>
                        </div>
                        {$social_row_html}

                    </div>
                    </div>
                    {$ad_html}
                </div>
            </div>";

            echo $html;
            return;
        }

        $html = "
        <div id='npc-hidden-container' style='position:absolute; left:-9999px; top:-9999px;'>
            <div id='npc-card-capture' style='width:{$card_w}px; height:{$total_h}px; position:relative; overflow:hidden; font-family:\"Noto Sans Bengali\",sans-serif; background:#fff; display:flex; flex-direction:column;'>
                <div style='width:{$card_w}px; height:{$card_h}px; flex:0 0 {$card_h}px; position:relative; overflow:hidden; display:flex; flex-direction:column;'>

                <!-- 1. IMAGE AREA — fills remaining space (flex:1), uses CSS background-image for html2canvas -->
                <div style='position:relative; width:100%; flex:1 1 auto; min-height:200px; overflow:hidden; "
                    . ($thumbnail_url
                        ? "background-image:url(" . esc_url($thumbnail_url) . "); background-size:cover; background-position:center top;"
                        : "background:linear-gradient(135deg,#dde3ea,#b2bec3);")
                    . "'>

                    <!-- Gradient Overlay -->
                    <div style='position:absolute; bottom:0; left:0; width:100%; height:160px; background:linear-gradient(to top,rgba(0,0,0,0.65),transparent); z-index:10;'></div>

                    <!-- Logo (Top Left) -->
                    <div style='position:absolute; top:28px; left:28px; z-index:30; filter:drop-shadow(0 2px 6px " . esc_attr($logo_shadow) . ");'>
                        " . ($logo_url ? "<img src='" . esc_url($logo_url) . "' style='height:auto; width:auto; max-width:240px; display:block;' crossorigin='anonymous'>" : "") . "
                    </div>

                    <!-- Date Badge (Top Right) -->
                    <div style='position:absolute; top:28px; right:28px; background:" . esc_attr($date_bg) . "; color:" . esc_attr($date_color) . "; padding:10px 22px; font-weight:bold; font-size:18px; border-radius:50px; box-shadow:0 4px 12px rgba(0,0,0,0.3); z-index:30; border:2px solid rgba(255,255,255,0.6); font-family:" . esc_attr($date_font) . ",sans-serif;'>
                        " . esc_html($date) . "
                    </div>
                </div>

                <!-- 2. TITLE AREA — auto height, custom bg & text color -->
                <div style='position:relative; width:100%; flex:0 0 auto; border-top:5px solid " . esc_attr($date_bg) . "; box-sizing:border-box; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:28px 50px; text-align:center; overflow:hidden; background-color:" . esc_attr($title_area_bg) . ";'>

                    <!-- Watermark logo -->
                    <div style='position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); opacity:" . esc_attr(((int) get_option('mjashik_npc_watermark_opacity', 8)) / 100) . "; width:55%; pointer-events:none; z-index:2;'>
                        " . ($logo_url ? "<img src='" . esc_url($logo_url) . "' style='width:100%; height:auto;' crossorigin='anonymous'>" : "") . "
                    </div>

                    <!-- Headline -->
                    <div style='position:relative; z-index:10; width:100%;'>
                        <h1 style='margin:0; padding:0; font-size:" . esc_attr($title_fs) . "px; line-height:1.5; font-weight:700; color:" . esc_attr($font_color) . "; width:100%; text-shadow:0 1px 2px rgba(0,0,0,0.06); font-family:" . esc_attr($title_font) . ",sans-serif;'>
                            " . esc_html($title) . "
                        </h1>
                    </div>
                </div>

                <!-- 3. FOOTER — fixed height -->
                <div style='width:100%; height:80px; background:" . esc_attr($footer_bg) . "; color:" . esc_attr($footer_color) . "; display:flex; align-items:center; justify-content:center; gap:20px; font-size:" . esc_attr($footer_fs) . "px; font-weight:600; letter-spacing:1px; flex:0 0 80px; position:relative; overflow:hidden;'>
                    <div style='position:absolute; top:0; left:0; width:100%; height:4px; background:rgba(255,255,255,0.1);'></div>
                    ";

        if (!empty($website_url)) {
            $html .= "<span style='text-shadow:0 2px 4px rgba(0,0,0,0.2); white-space:nowrap;'>" . esc_html($website_url) . "</span>";
        }

        if (!empty($social_links)) {
            if (!empty($website_url)) {
                $html .= "<span style='opacity:0.4;'>|</span>";
            }
            $html .= "<div style='display:flex; align-items:center; gap:18px;'>";
            foreach ($social_links as $link) {
                if (empty($link['text']) && empty($link['custom_img']) && $link['type'] !== 'custom') continue;
                
                $html .= "<div style='display:flex; align-items:center; gap:6px;'>";
                
                if ($link['type'] === 'custom' && !empty($link['custom_img'])) {
                    $html .= "<img src='" . esc_url($link['custom_img']) . "' style='width:22px; height:22px; border-radius:4px; object-fit:cover;' crossorigin='anonymous'>";
                } else {
                    $html .= "<span style='display:flex; align-items:center;'>";
                    $html .= $this->mjashik_get_social_icon_svg($link['type'], $footer_color);
                    $html .= "</span>";
                }

                if (!empty($link['text'])) {
                    $html .= "<span style='text-shadow:0 2px 4px rgba(0,0,0,0.2); font-size:" . esc_attr(max(10, $footer_fs - 4)) . "px;'>" . esc_html($link['text']) . "</span>";
                }
                
                $html .= "</div>";
            }
            $html .= "</div>";
        }

        $html .= "
                </div>

            </div>
            {$ad_html}
            </div>
        </div>";

        echo $html;
    }
}
