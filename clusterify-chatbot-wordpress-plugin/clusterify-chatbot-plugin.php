<?php
/**
 * Plugin Name: Clusterify ChatBot
 * Description: Easily integrate the Clusterify.AI ChatBot into your WordPress website.
 * Version: 1.0.0
 * Author: Clusterify.AI
 * Text Domain: clusterify-chatbot
 */

// Prevent direct access to the file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Clusterify_ChatBot_Plugin {

    public function __construct() {
        // Register the settings menu
        add_action( 'admin_menu', array( $this, 'add_plugin_page' ) );
        // Register the settings
        add_action( 'admin_init', array( $this, 'page_init' ) );
        // Inject the snippet into the footer
        add_action( 'wp_footer', array( $this, 'inject_chatbot_script' ) );
    }

    /**
     * Add options page under "Settings"
     */
    public function add_plugin_page() {
        add_options_page(
            'Clusterify ChatBot Settings', 
            'Clusterify ChatBot', 
            'manage_options', 
            'clusterify-chatbot', 
            array( $this, 'create_admin_page' )
        );
    }

    /**
     * Generate the admin page content
     */
    public function create_admin_page() {
        ?>
        <div class="wrap">
            <h1>Clusterify ChatBot Settings</h1>
            <form method="post" action="options.php">
                <?php
                    // This prints out all hidden setting fields
                    settings_fields( 'clusterify_option_group' );
                    // This prints out all settings sections
                    do_settings_sections( 'clusterify-chatbot' );
                    submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Register and add settings
     */
    public function page_init() {
        // Register Status
        register_setting(
            'clusterify_option_group', 
            'clusterify_chatbot_status', 
            array( 'sanitize_callback' => 'sanitize_text_field' )
        );

        // Register UUID
        register_setting(
            'clusterify_option_group', 
            'clusterify_chatbot_uuid', 
            array( 'sanitize_callback' => 'sanitize_text_field' )
        );

        // Create Section
        add_settings_section(
            'clusterify_setting_section', 
            'Configuration', 
            null, 
            'clusterify-chatbot'
        );

        // Field 1: Status
        add_settings_field(
            'clusterify_chatbot_status', 
            'Status of the ChatBot', 
            array( $this, 'status_callback' ), 
            'clusterify-chatbot', 
            'clusterify_setting_section'
        );

        // Field 2: Instructions (Not a saved field, just display)
        add_settings_field(
            'clusterify_chatbot_instructions', 
            'How to start', 
            array( $this, 'instructions_callback' ), 
            'clusterify-chatbot', 
            'clusterify_setting_section'
        );

        // Field 3: UUID
        add_settings_field(
            'clusterify_chatbot_uuid', 
            'Public UUID Key of your ChatBot', 
            array( $this, 'uuid_callback' ), 
            'clusterify-chatbot', 
            'clusterify_setting_section'
        );
    }

    /**
     * Callback: Status Dropdown
     */
    public function status_callback() {
        $status = get_option( 'clusterify_chatbot_status' );
        ?>
        <select name="clusterify_chatbot_status">
            <option value="disabled" <?php selected( $status, 'disabled' ); ?>>Disabled</option>
            <option value="enabled" <?php selected( $status, 'enabled' ); ?>>Enabled</option>
        </select>
        <p class="description">
            <strong>Note:</strong> If you change the status, you may need to clear your website caches for the changes to appear immediately.<br>
            Please test your website after enabling.
        </p>
        <?php
    }

    /**
     * Callback: Instructions (Static Text)
     */
    public function instructions_callback() {
        ?>
        <div style="background: #fff; padding: 15px; border-left: 4px solid #2271b1; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
            <p style="margin-top: 0;"><strong>How to start:</strong></p>
            <p>In case the user logged in on the Clusterify.AI dashboard then just click on this link: <a href="https://dashboard.clusterify.ai/chatbot" target="_blank">https://dashboard.clusterify.ai/chatbot</a></p>
        </div>
        <?php
    }

    /**
     * Callback: UUID Text Field
     */
    public function uuid_callback() {
        $uuid = get_option( 'clusterify_chatbot_uuid' );
        ?>
        <input type="text" name="clusterify_chatbot_uuid" value="<?php echo esc_attr( $uuid ); ?>" class="regular-text" placeholder="e.g. 1234-5678-90ab-cdef" />
        <p class="description">
            You can get your Public UUID on the <a href="https://dashboard.clusterify.ai" target="_blank">https://Dashboard.Clusterify.AI</a> and "ChatBot" menu on the left hand side.
        </p>
        <?php
    }

    /**
     * Logic: Inject the Script in Footer
     */
    public function inject_chatbot_script() {
        $status = get_option( 'clusterify_chatbot_status' );
        $uuid   = get_option( 'clusterify_chatbot_uuid' );

        // Only run if Enabled and UUID is not empty
        if ( 'enabled' === $status && ! empty( $uuid ) ) {
            
            // Escape the UUID to be safe for JS output
            $safe_uuid = esc_js( $uuid );
            ?>
<!-- Clusterify.AI ChatBot Loader - START -->
<script id="clusterify-chatbot-script">
(function () {
window.__clusterify = window.__clusterify || {};
window.__clusterify.public_uuid = "<?php echo $safe_uuid; ?>";
var script = document.createElement("script");
script.src = "https://api.clusterify.ai/static/clusterify-chatbot.bundle.min.js";
document.head.appendChild(script);
})();
</script>
<noscript>Please enable JavaScript to use the Clusterify.AI ChatBot.</noscript>
<!-- Clusterify.AI ChatBot Loader - END -->
<?php
        }
    }
}

// Initialize the plugin
new Clusterify_ChatBot_Plugin();

