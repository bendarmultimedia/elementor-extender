<?php

namespace App\MP\Trait;


trait ElementorExtensionTrait {

    public function notifyAdminElementorVersion(): void
    {
            if (isset($_GET['activate'])) {
                unset($_GET['activate']);
            }

            $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
                esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', static::TEXT_DOMAIN),
                '<strong>' . esc_html__(static::PLUGIN_NAME, static::TEXT_DOMAIN) . '</strong>',
                '<strong>' . esc_html__('Elementor', static::TEXT_DOMAIN) . '</strong>',
                static::MINIMUM_ELEMENTOR_VERSION
            );

            printf('<div class="notice notice-error is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function adminNoticeMissingMainPlugin(): void
    {
            if (isset($_GET['activate'])) {
                unset($_GET['activate']);
            }

            $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor */
                esc_html__('"%1$s" requires "%2$s" to be installed and activated.', static::TEXT_DOMAIN),
                '<strong>' . esc_html__(static::PLUGIN_NAME, static::TEXT_DOMAIN) . '</strong>',
                '<strong>' . esc_html__('Elementor', static::TEXT_DOMAIN) . '</strong>'
            );

            printf('<div class="notice notice-error is-dismissible"><p>%1$s</p></div>', $message);
    }
    public function adminNoticeMissingProPlugin(): void
    {
            if (isset($_GET['activate'])) {
                unset($_GET['activate']);
            }

            $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor */
                esc_html__('"%1$s" requires "%2$s" to be installed and activated.', static::TEXT_DOMAIN),
                '<strong>' . esc_html__(static::PLUGIN_NAME, static::TEXT_DOMAIN) . '</strong>',
                '<strong>' . esc_html__('Elementor Pro', static::TEXT_DOMAIN) . '</strong>'
            );

            printf('<div class="notice notice-error is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function adminNoticeMinimumPhpVersion(): void
    {

        if (isset($_GET['activate'])) {
            unset($_GET['activate']);
        }

        $message = sprintf(
        /* translators: 1: Plugin name 2: PHP 3: Required PHP version */
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', static::TEXT_DOMAIN),
            '<strong>' . esc_html__(static::PLUGIN_NAME, static::TEXT_DOMAIN) . '</strong>',
            '<strong>' . esc_html__('PHP', static::TEXT_DOMAIN) . '</strong>',
            self::MINIMUM_PHP_VERSION
        );

        printf('<div class="notice notice-error is-dismissible"><p>%1$s</p></div>', $message);

    }

    protected function addChildPagesQuery(): void
    {
        $current_page_id = get_the_ID();
        $queryId = 'child-pages';
        $parameters = [
            'post_type ' => ['post', 'page'],
            'post_parent ' => $current_page_id,
        ];
        $this->elementorExtender->addCustomQuery($queryId, $parameters);
    }

}
