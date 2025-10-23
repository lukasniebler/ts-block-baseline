<?php

namespace LN\Baseline;
defined( 'ABSPATH' || exit );
use Exception;

/**
 * Handles the Registration, Localization and Rendering of the Baseline Blocks
 */
class BlockRegistration {
    public function __construct() {
        add_action('init', [$this, 'baseline_block_init'], 15);
    }

    /**
     * Register the Baseline Blocks and initiate the l10n.
     *
     * It registers the Blocks and adds the required translation files for the
     * block.
     */
    public function baseline_block_init(): void
    {
        $this->baseline_register_blocks();
        //$this->baseline_regsiter_block_translation();
    }

    /**
     * Register the Block
     */
    public function baseline_register_blocks(): void
    {
        $block_path = plugin_dir_path(__DIR__ ) . 'build/block/block.json';
        register_block_type( $block_path, [
            'render_callback' => [ $this, 'render_baseline_block' ],
        ] );

    }

    /**
     * Render and Process the dynamic rrze_search Block
     * @param $attributes
     * @return string The Shortcode Output | An error message if no shortcode is present.
     */
    public static function render_baseline_block($attributes): string {
        try {
            return 'Hello World! I am rendered inside the BlockRegistration class right now. But you might replace it 
            with a call to your dedicated render class isntead!';
            //return BlockRender::render($attributes);
        } catch (Exception $e) {
            return sprintf(
                '<div class="baseline_error">%s</div>',
                esc_html($e->getMessage())
            );
        }
    }

}