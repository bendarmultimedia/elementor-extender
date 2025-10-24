<?php

namespace App\MP\Elementor\Skins\Trait;

use App\MP\Elementor\StyleResolver;

trait InfiniteScrollTrait
{
    protected function addInfiniteScroll()
    {
        $parentCSSClass = (method_exists($this, 'getParentCSSClass')) ? $this->getParentCSSClass() : '';

        $postContainerSelector = $parentCSSClass . ' .elementor-posts-container';
        $nonce = wp_create_nonce('infinite_scroll_nonce');
        wp_enqueue_script( 'infinite-scroll', plugins_url( 'mp-elementor-extender/assets/public/js/infinite-scroll.js' ), ['jquery'], false, true );
        wp_localize_script( 'infinite-scroll', 'infinite_scroll', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'infinite_scroll_nonce' ),
            'postContainerSelector' => $postContainerSelector,

        ] );

        ?>
        <?php
    }
}