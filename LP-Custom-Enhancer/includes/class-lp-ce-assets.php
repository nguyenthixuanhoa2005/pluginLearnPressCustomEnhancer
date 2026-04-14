<?php
class LP_CE_Assets {
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'load_styles'));
    }

    public function load_styles() {
        if (is_singular('lp_course')) {
            wp_enqueue_style(
                'lp-ce-style', 
                LP_CE_PLUGIN_URL . 'assets/style.css', 
                array(), 
                '1.0.0'
            );
            wp_enqueue_style(
                'lp-ce-custom-style',
                LP_CE_PLUGIN_URL . 'assets/custom.css',
                array('lp-ce-style'),
                '1.0.0'
            );
            wp_enqueue_script(
                'lp-ce-force-style',
                LP_CE_PLUGIN_URL . 'assets/force-style.js',
                array(),
                '1.0.0',
                true
            );
        }
    }
}