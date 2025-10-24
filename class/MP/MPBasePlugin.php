<?php

namespace App\MP;

if (!class_exists('MPPlugin')) {
    class MPBasePlugin
    {
        protected const TEXT_DOMAIN = 'MP';
        protected const LANGUAGES_DIRECTORY = '/../../languages';
        protected string $pluginFolderPath;
        protected string $pluginFolderName;

        public function __construct()
        {
            $this->setFolderInfo();
        }

        public static function activate(): callable
        {
            return function() {
                flush_rewrite_rules();
            };
        }

        public static function deactivate(): callable
        {
            return function() {
                flush_rewrite_rules();
            };
        }

        public static function uninstall(): void
        {
            flush_rewrite_rules();
        }

        public function init(): void
        {
        }

        public function setFolderInfo(): void
        {
            $this->pluginFolderPath = plugin_dir_path(dirname(__FILE__, 2));
            $this->pluginFolderName = basename($this->pluginFolderPath) . '/';
        }
        public static function getFolderInfo(): array
        {
            $folderPath = plugin_dir_path(dirname(__FILE__, 2));
            $folderName = basename($folderPath . '/');
            return [
                'path' =>   $folderPath,
                'name' =>   $folderName,
            ];
        }

        public function enqueueAdmin(): void
        {
            wp_register_style(
                'MPPluginAdminStyle',
                plugins_url('assets/admin/css/MPAdmin.css', __DIR__ . '/../../../')
            );
//            wp_enqueue_script(
//                'MPPluginAdminScript',
//                plugins_url('assets/admin/js/MPAdmin.js', __DIR__ . '/../../../'),
//                null,
//                true
//            );
            wp_enqueue_style( 'MPPluginAdminStyle' );
        }

        public function enqueueStyle($name, $path): void
        {
            $this->setFolderInfo();
            wp_enqueue_style(
                $name,
                plugins_url($this->pluginFolderName . $path)
            );
        }

        public function enqueueScript($name, $path, $deps = null, $version = null, $inFooter = null): void
        {
            wp_enqueue_script(
                $name,
                plugins_url($this->pluginFolderName . $path),
                $deps,
                $version,
                $inFooter
            );
        }

        public function enqueuePublic(): void
        {
        }

        public function addActions(): void
        {
            add_action('admin_enqueue_scripts', array($this, 'enqueueAdmin'));
            add_action('wp_enqueue_scripts', array($this, 'enqueuePublic'));
            add_action('init', array($this, 'init'), 0, 1);
            add_action('plugins_loaded', array($this, 'loadTextDomain'), 1);
        }


        public function addAction($actionName, $methodName, $priority = 14): void
        {
            add_action($actionName, array($this, $methodName), $priority);
        }

        public function addFilter($filterName, $methodName, $priority = 14, $acceptArgs = 1): void
        {
            add_filter($filterName, array($this, $methodName), $priority, $acceptArgs);
        }

        public static function removeFilter($filterName, $methodName): void
        {
            if (method_exists(__CLASS__, $methodName)) {
                remove_filter($filterName, self::$$methodName);
            }
        }

        public function addShortcode(string $shortcode, string $functionName): void
        {
            add_shortcode($shortcode, array($this, $functionName));
        }

        public function loadTextDomain(): void
        {
            load_plugin_textdomain(static::TEXT_DOMAIN, false, plugin_basename( __DIR__ )  . static::LANGUAGES_DIRECTORY);
        }

        protected function addJquery(): void
        {
            if (!wp_script_is('jquery')) {
                wp_enqueue_script('jquery');
            }
        }

        protected function addBootstrap(): void
        {
            if (!wp_script_is('jquery')) {
                wp_enqueue_script('jquery');
            }
        }

        public function checkPluginIsActive($pluginPath): bool
        {
            include_once(ABSPATH . 'wp-admin/includes/plugin.php');
            return (is_plugin_active($pluginPath));
        }

        public static function getOption($optionName, $default = false)
        {
            return get_option($optionName, $default);
        }

        public static function textDomain(): string
        {
            return static::TEXT_DOMAIN;
        }

        protected static function translate(string $text): string
        {
            return __($text, static::TEXT_DOMAIN);
        }

        public static function registerPluginHooks(): void
        {
            // activation
            register_activation_hook(__FILE__,  self::activate());
            // deactivation
            register_deactivation_hook(__FILE__, self::deactivate());
            //uninstall
            register_uninstall_hook(__FILE__, MPBasePlugin::uninstall());
        }

        public function showActions(string $hookNeedle = ''): void
        {
            $needleMinLength = 4;
            add_action( 'all', function( $hook_name ) use ($hookNeedle, $needleMinLength) {
                if (strlen($hookNeedle) < $needleMinLength || str_contains($hook_name, $hookNeedle)) {
                    echo '<div class="alert alert-info">' . $hook_name . '</div><br>';
                }
            } );
        }
    }
}
