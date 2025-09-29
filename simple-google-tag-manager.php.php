<?php
/**
 * Plugin Name: Simple Google Tag Manager
 * Plugin URI: https://example.com
 * Description: Adds Google Tag Manager container code to your WordPress site
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: simple-gtm
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Simple_Google_Tag_Manager {
    
    private $option_name = 'simple_gtm_container_id';
    
    public function __construct() {
        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Register settings
        add_action('admin_init', array($this, 'register_settings'));
        
        // Add GTM code to head
        add_action('wp_head', array($this, 'add_gtm_head'), 1);
        
        // Add GTM noscript to body
        add_action('wp_body_open', array($this, 'add_gtm_body'), 1);
        
        // Add settings link on plugins page
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), array($this, 'add_settings_link'));
    }
    
    /**
     * Add admin menu page
     */
    public function add_admin_menu() {
        add_options_page(
            'Google Tag Manager Settings',
            'Google Tag Manager',
            'manage_options',
            'simple-gtm',
            array($this, 'settings_page')
        );
    }
    
    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting('simple_gtm_settings', $this->option_name, array(
            'sanitize_callback' => array($this, 'sanitize_container_id')
        ));
    }
    
    /**
     * Sanitize the GTM container ID
     */
    public function sanitize_container_id($input) {
        // Remove whitespace
        $input = trim($input);
        
        // Validate GTM-XXXXXXX format
        if (!empty($input) && !preg_match('/^GTM-[A-Z0-9]+$/i', $input)) {
            add_settings_error(
                $this->option_name,
                'invalid_gtm_id',
                'Please enter a valid GTM container ID (format: GTM-XXXXXXX)',
                'error'
            );
            return get_option($this->option_name);
        }
        
        return strtoupper($input);
    }
    
    /**
     * Settings page HTML
     */
    public function settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form action="options.php" method="post">
                <?php
                settings_fields('simple_gtm_settings');
                ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="<?php echo esc_attr($this->option_name); ?>">
                                GTM Container ID
                            </label>
                        </th>
                        <td>
                            <input 
                                type="text" 
                                id="<?php echo esc_attr($this->option_name); ?>" 
                                name="<?php echo esc_attr($this->option_name); ?>" 
                                value="<?php echo esc_attr(get_option($this->option_name)); ?>" 
                                class="regular-text"
                                placeholder="GTM-XXXXXXX"
                            />
                            <p class="description">
                                Enter your Google Tag Manager container ID (e.g., GTM-XXXXXXX). 
                                You can find this in your GTM account.
                            </p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button('Save Settings'); ?>
            </form>
            
            <hr>
            
            <h2>How to Use</h2>
            <ol>
                <li>Log in to your <a href="https://tagmanager.google.com/" target="_blank">Google Tag Manager account</a></li>
                <li>Find your Container ID (format: GTM-XXXXXXX)</li>
                <li>Enter the Container ID above and click "Save Settings"</li>
                <li>The GTM code will automatically be added to your site</li>
            </ol>
        </div>
        <?php
    }
    
    /**
     * Add GTM script to head
     */
    public function add_gtm_head() {
        $container_id = get_option($this->option_name);
        
        if (empty($container_id)) {
            return;
        }
        ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo esc_js($container_id); ?>');</script>
<!-- End Google Tag Manager -->
        <?php
    }
    
    /**
     * Add GTM noscript to body
     */
    public function add_gtm_body() {
        $container_id = get_option($this->option_name);
        
        if (empty($container_id)) {
            return;
        }
        ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr($container_id); ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
        <?php
    }
    
    /**
     * Add settings link on plugins page
     */
    public function add_settings_link($links) {
        $settings_link = '<a href="options-general.php?page=simple-gtm">Settings</a>';
        array_unshift($links, $settings_link);
        return $links;
    }
}

// Initialize the plugin
new Simple_Google_Tag_Manager();
