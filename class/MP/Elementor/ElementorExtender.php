<?php

namespace App\MP\Elementor;

use App\MP\Elementor\Skins\ArchiveCardWithBadgeSkin;
use App\MP\Elementor\Widgets\MPAdvancedSearch;
use App\MP\Elementor\Widgets\MPImageCarousel;
use App\MP\Elementor\Widgets\MPPostArchive;
use App\MP\Elementor\Widgets\MPSubCategories;
use App\MP\Interface\TranslatedInterface;
use App\MP\Trait\ElementorExtensionTrait;
use Elementor\Plugin;

class ElementorExtender implements TranslatedInterface
{
    use ElementorExtensionTrait;
    private string $textDomain;

    public const VERSION = '1.0.0';

    public const MINIMUM_ELEMENTOR_VERSION = '3.12.2';

    public const MINIMUM_PHP_VERSION = '8.1';
    private const ACTION_PRIORITIES = [
        'widgets' => 80,
        'skins' => 50
    ];
    private CustomQueryBuilder $customQueryBuilder;

    public function __construct($textDomain)
    {
        $this->setTextDomain($textDomain);
        $this->customQueryBuilder = new CustomQueryBuilder();
    }

    public function setTextDomain(string $textDomain): void
    {
        $this->textDomain = $textDomain;
    }

    public function registerWidgets(): void
    {
        Plugin::instance()->widgets_manager->register(new MPAdvancedSearch());
        Plugin::instance()->widgets_manager->register(new MPPostArchive());
        Plugin::instance()->widgets_manager->register(new MPImageCarousel());
        Plugin::instance()->widgets_manager->register(new MPSubCategories());
    }

    public function init(): void
    {
        $this->checkTechnicalRequirements();
        $this->initWidgets();
        $this->initWidgetsCategories();
        $this->addArchiveSkins();

    }

    public function addArchiveSkins(): void
    {
        $textDomain = $this->textDomain;
        add_action(
            'elementor/widget/posts/skins_init',
            function($widget) use ($textDomain) {
                if (null !== $widget) {
                    $this->addWidgetSkin($widget,  new ArchiveCardWithBadgeSkin( $widget, $textDomain ));
                }
            },
            self::ACTION_PRIORITIES['skins']
        );
    }

    public function addWidgetSkin($widget, $skinObject): void
    {
        $widget->add_skin( $skinObject );
    }

    public function initWidgets(): void
    {
        add_action(
            'elementor/widgets/register',
            [$this, 'registerWidgets'],
            self::ACTION_PRIORITIES['widgets']
        );
    }

    public function initWidgetsCategories(): void
    {
        add_action( 'elementor/elements/categories_registered', [$this, 'registerWidgetCategories'] );
    }
    public function registerWidgetCategories($elements_manager)
    {
        $elements_manager->add_category(
            'mp-elementor-extender',
            [
                'title' => esc_html__( 'MultiProjekt Extender', $this->textDomain ),
                'icon' => 'fa fa-plug',
            ]
        );
    }

    private function checkTechnicalRequirements(): void
    {
        // Check if Elementor installed and activated
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'adminNoticeMissingMainPlugin']);
            return;
        }

        if (function_exists('is_plugin_active') && !is_plugin_active('elementor-pro/elementor-pro.php')) {
            add_action('admin_notices', [$this, 'adminNoticeMissingProPlugin']);
            return;
        }

        /*// Check for required Elementor version
        if (!version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
            add_action(
                'admin_notices',
                [$this, 'notifyAdminElementorVersion']
            );
            return;
        }*/

        // Check for required PHP version
        if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
            add_action('admin_notices', [$this, 'adminNoticeMinimumPhpVersion']);
        }
    }

    public function addCustomQuery(string $queryId, array $parameters)
    {
        $this->customQueryBuilder->addQuery($queryId, $parameters);
    }
}
