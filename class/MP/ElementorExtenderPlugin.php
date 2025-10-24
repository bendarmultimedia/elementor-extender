<?php

namespace App\MP;

use App\MP\AdminPages\AdminSettingsPage;
use App\MP\Interface\DashboardInterface;
use App\MP\Elementor\ElementorExtender;
use App\MP\Trait\ElementorExtensionTrait;

if (!class_exists('ElementorExtenderPlugin')) {
    class ElementorExtenderPlugin extends MPBasePlugin implements DashboardInterface
    {
        use ElementorExtensionTrait;

        protected const TEXT_DOMAIN = 'mp-elementor-extender';

        const PLUGIN_NAME = 'MP Elementor Extender';
        const CUSTOM_QUERIES = ['child-pages'];
        public ElementorExtender $elementorExtender;

        private static ?ElementorExtenderPlugin $instance = null;

        /**
         * @var AdminSettingsPage[]|array
         */
        private array $adminPages;


        public function __construct()
        {
            $this->setElementorExtender();
            $this->addActions();
            $this->addFilters();
            $this->setAdminPages();

            $this->registerPluginHooks();
            global $query;
            $this->registerCustomQueries($query);


            parent::__construct();
        }

        public static function instance(): ?ElementorExtenderPlugin
        {
            if (is_null(self::$instance)) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        public function init(): void
        {
            $this->loadTextDomain();
            $this->elementorExtender->init();

            parent::init();
        }

        public function addActions(): void
        {
            add_action('init', [$this, 'init'], 1);
            add_action('plugins_loaded', [$this, 'init'], 2);
            add_action('admin_enqueue_scripts', [$this, 'enqueueAdmin']);
            add_action('wp_enqueue_scripts', [$this, 'widgetScripts']);
            add_action('elementor/editor/after_enqueue_scripts', [$this, 'enqueueAdmin']);

            parent::addActions();
        }

        private function addFilters(): void
        {
            $this->addFilter('posts_search', 'postTitleFilter', null, 2);
            $this->addFilter('elementor_pro/custom_fonts/font_display', 'updateFontDisplay', null, 2);
        }

        private function setElementorExtender(): void
        {
            $this->elementorExtender = new ElementorExtender(static::TEXT_DOMAIN);
        }

        private function registerCustomQueries(): void
        {


            $option = get_option('mp_ex_query_child_pages');
            $actionName = 'elementor/query/' . $option;
            add_action(
                $actionName, [$this, 'registerChildPostQuery'],
                1,
                2
            );
        }
        
        public function updateFontDisplay(): string
        {
            return 'swap';
        }
        public function registerChildPostQuery($query): void
        {
            if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
                if (isset($_POST['editor_post_id'])) {
                    $previewID = $_POST['editor_post_id'];
                } else {
                    $previewID = (isset($_GET['post'])) ? $_GET['post'] : '';
                }

                $elementorPreviewData = (get_post_meta($previewID, '_elementor_page_settings', true))
                    ? get_post_meta($previewID, '_elementor_page_settings', true)
                    : '';
                $currentPageId = $elementorPreviewData['preview_id'] ?? '';
            } else {
                $currentPageId = get_the_ID();
            }

            $query->set('post_type ', ['post', 'page']);
            $query->set('post_parent', $currentPageId);
        }

        public function postTitleFilter($search, $wpQuery): string
        {
            if (!is_admin() || empty($search) || (int)get_option('mp_ex_search_in_title') != 1) {
                return $search;
            }
            global $wpdb;
            $q = $wpQuery->query_vars;
            $compareSign = !empty($q['exact']) ? '' : '%';
            $search = '';
            $searchand = '';
            foreach ((array)$q['search_terms'] as $term) {
                $term = esc_sql($wpdb->esc_like($term));
                $search .= "{$searchand}($wpdb->posts.post_title LIKE '{$compareSign}{$term}{$compareSign}')";
                $searchand = ' AND ';
            }
            if (!empty($search)) {
                $search = " AND ({$search}) ";
            }
            return $search;
        }


        public function setAdminPages(): void
        {
            $this->adminPages = [
                'adminSettings' => new AdminSettingsPage(self::TEXT_DOMAIN),
            ];
        }

        public function getAdminPages(): array
        {
            return $this->adminPages;
        }

        public function enqueueAdmin(): void
        {
            wp_register_style(
                'elementorExtenderAdminStyle',
                plugins_url('assets/admin/css/mp-elementor-extender.css', __DIR__ . '/../../../')
            );
            wp_enqueue_style('elementorExtenderAdminStyle');
        }

        public function widgetScripts(): void
        {

        }
    }
}
