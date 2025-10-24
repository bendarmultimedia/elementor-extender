<?php
namespace App\MP\Elementor\Widgets;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use App\MP\Elementor\Skins\ArchiveCardWithBadgeSkin;
use App\MP\Elementor\Skins\SimpleListSkin;
use App\MP\ElementorExtenderPlugin;
use ElementorPro\Modules\Posts\Widgets\Posts;
use ElementorPro\Plugin;

/**
 * Elementor image box widget.
 *
 * Elementor widget that displays an image, a headline and a text.
 *
 * @since 1.0.0
 */
class MPPostArchive extends Posts
{
    private ?string $textDomain;

    public const SKINS_WITHOUT_AJAX_PAGINATION = [
        'cards_with_tags',
        'simple_post_list'
    ];

    public function __construct($data = [], $args = null)
    {
        $this->textDomain = ElementorExtenderPlugin::textDomain();
        parent::__construct($data, $args);
        $this->enqueuePostStyles();
    }

    /**
     * Get widget name.
     *
     * Retrieve image box widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name(): string
    {
        return 'mp-posts';
    }

    /**
     * Get widget title.
     *
     * Retrieve image box widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title(): string
    {
        return __('Post Archive', $this->textDomain) . '<span class="logo-mp-icon"></span>';
    }

    /**
     * Get widget icon.
     *
     * Retrieve image box widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon(): string
    {
        return 'eicon-post-list';
    }

    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords(): array
    {
        return ['post', 'list', 'posts', 'archive', 'simple', 'multiprojekt', 'mp'];
    }

    public function is_editable(): bool
    {
        return true;
    }

    public function get_categories(): array
    {
        return [ 'archive', 'basic', 'pro-elements', 'mp-elementor-extender' ];
    }

    protected function register_skins() {
        $this->add_skin( new ArchiveCardWithBadgeSkin($this, $this->textDomain) );
        $this->add_skin( new SimpleListSkin($this, $this->textDomain) );
    }

    protected function register_controls() {
        parent::register_controls();
//
//        $this->register_query_section_controls();
    }

    protected function getPaginationTypeOptions(): array
    {

        $options = parent::get_pagination_type_options();

        if ($this->get_current_skin() && (in_array($this->get_current_skin()->get_id(), self::SKINS_WITHOUT_AJAX_PAGINATION)))
        {
            unset($options[self::LOAD_MORE_ON_CLICK]);
            unset($options[self::LOAD_MORE_INFINITE_SCROLL]);
        }
        return $options;
    }

    public function register_pagination_section_controls()
    {
        parent::register_pagination_section_controls();
//        $this->get_current_skin();
//        var_dump(self::SKINS_WITHOUT_AJAX_PAGINATION);
//        if ($this->get_current_skin() && (in_array($this->get_current_skin()->get_id(), self::SKINS_WITHOUT_AJAX_PAGINATION))) {
//            $this->update_control(
//                'pagination_type',
//                [
//                    'options' => $this->getPaginationTypeOptions(),
//                ]
//            );
//        }
    }
    public function enqueuePostStyles() {
        // Always call the parent to ensure default styles are enqueued

        if (Plugin::instance()::elementor()->experiments->is_feature_active( 'e_optimized_css_loading' )) {
            $has_custom_breakpoints = $this->is_custom_breakpoints_widget();
            $file = Plugin::instance()->get_frontend_file_url( 'widget-posts', $has_custom_breakpoints );
            $file .= '.min.css';
            wp_enqueue_style('widget-posts', $file); // Assuming this is the handle Elementor Pro uses
        }
    }

    public function get_widget_css_config( $widget_name ): array
    {
        $direction = is_rtl() ? '-rtl' : '';

        $has_custom_breakpoints = $this->is_custom_breakpoints_widget();

        $file_name = 'widget-posts' . $direction . '.min.css';

        // The URL of the widget's external CSS file that is loaded in case that the CSS content is too large to be printed inline.
        $file_url = Plugin::instance()->get_frontend_file_url( $file_name, $has_custom_breakpoints );

        // The local path of the widget's CSS file that is being read and saved in the DB when the CSS content should be printed inline.
        $file_path = Plugin::instance()->get_frontend_file_path( $file_name, $has_custom_breakpoints );

        return [
            'key' => $widget_name,
            'version' => ELEMENTOR_PRO_VERSION,
            'file_path' => $file_path,
            'data' => [
                'file_url' => $file_url,
            ],
        ];
    }

}