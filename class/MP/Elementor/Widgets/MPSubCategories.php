<?php

namespace App\MP\Elementor\Widgets;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use App\MP\Elementor\Widgets\Trait\StyledWidgetTrait;
use App\MP\ElementorExtenderPlugin;
use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

/**
 * Elementor image box widget.
 *
 * Elementor widget that displays an image, a headline and a text.
 *
 * @since 1.0.0
 */
class MPSubCategories extends Widget_Base
{
    private ?string $textDomain;

    use StyledWidgetTrait;

    private string $defaultTaxonomy = 'category';


    public function __construct($data = [], $args = null)
    {
        $this->textDomain = ElementorExtenderPlugin::textDomain();
        parent::__construct($data, $args);
    }

    /**
     * Get widget name.
     *
     * Retrieve image box widget name.
     *
     * @return string Widget name.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_name(): string
    {
        return 'mp-sub-categories';
    }

    /**
     * Get widget title.
     *
     * Retrieve image box widget title.
     *
     * @return string Widget title.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_title(): string
    {
        return __('Subcategories', $this->textDomain) . '<span class="logo-mp-icon"></span>';
    }

    /**
     * Get widget icon.
     *
     * Retrieve image box widget icon.
     *
     * @return string Widget icon.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_icon(): string
    {
        return 'eicon-folder';
    }

    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @return array Widget keywords.
     * @since 2.1.0
     * @access public
     *
     */
    public function get_keywords(): array
    {
        return ['taxonomy', 'general', 'list', 'subcategories', 'multiprojekt', 'mp'];
    }

    public function get_categories(): array
    {
        return [ 'theme-elements', 'mp-elementor-extender' ];
    }

    protected function render(): void {
        $this->setAdditionalStyles();

        $settings = $this->get_settings_for_display();
        $taxonomy = $settings['taxonomy'] ?? $this->defaultTaxonomy;
        $selected_parents = $settings['parent_categories'] ?? [];
        $current_term_id = is_category() ? get_queried_object_id() : null;

        $parent_ids = [];

        if (!empty($selected_parents)) {
            $parent_ids = is_array($selected_parents) ? $selected_parents : [$selected_parents];
        } elseif ($current_term_id) {
            $parent_ids[] = $current_term_id;
        }

        if (empty($parent_ids)) {
            echo '<p>' . __('No valid parent category selected or detected.', $this->textDomain) . '</p>';
            return;
        }

        echo '<div class="subcategories-buttons">';
        foreach ($parent_ids as $parent_id) {
            $subcategories = get_terms([
                'taxonomy'   => $taxonomy,
                'parent'     => (int) $parent_id,
                'hide_empty' => false,
            ]);

            if (!empty($subcategories) && !is_wp_error($subcategories)) {
                foreach ($subcategories as $subcategory) {
                    $link = get_term_link($subcategory);
                    if (is_wp_error($link)) {
                        continue;
                    }

                    $is_current = $subcategory->term_id === $current_term_id;
                    $class = $is_current ? 'is-current' : '';
                    echo '<a href="' . esc_url($link) . '" class="' . esc_attr($class) . '">' . esc_html($subcategory->name) . '</a>';
                }
            }
        }
        echo '</div>';

        $this->renderStyles();
    }

    protected function setAdditionalStyles(): void {
        $this->additionalStyle('.subcategories-buttons', 'display: flex; flex-wrap: wrap;');
        $this->additionalStyle('.subcategories-buttons a', 'text-decoration: none; margin: 4px;');
    }



    protected function register_controls(): void
    {
        $this->register_content_controls();
        $this->register_display_controls();
    }

    private function register_content_controls(): void
    {
        $this->start_controls_section('content_section', [
            'label' => __('Content', 'elementor-pro'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('taxonomy', [
            'label'   => __('Taxonomy', 'elementor-pro'),
            'type'    => Controls_Manager::TEXT,
            'default' => $this->defaultTaxonomy,
        ]);

        $categories = get_terms(['taxonomy' => 'category', 'hide_empty' => false]);
        $options = [];
        foreach ($categories as $cat) {
            $options[$cat->term_id] = $cat->name;
        }

        $this->add_control('parent_categories', [
            'label'       => __('Parent Categories', $this->textDomain),
            'type'        => Controls_Manager::SELECT2,
            'options'     => $options,
            'multiple'    => true,
            'label_block' => true,
            'description' => __('Leave empty to use current archive category.', $this->textDomain),
        ]);

        $this->end_controls_section();
    }

    private function register_display_controls(): void {
        $buttonSelector        = '{{WRAPPER}} .subcategories-buttons a';
        $buttonSelectorHover   = '{{WRAPPER}} .subcategories-buttons a:hover, {{WRAPPER}} .subcategories-buttons a.is-current';
        $containerSelector     = '{{WRAPPER}} .subcategories-buttons';

        $this->start_controls_section('style_section', [
            'label' => __('Buttons Style', 'elementor-pro'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name'     => 'button_typography',
            'selector' => $buttonSelector,
            'global'   => ['default' => Global_Typography::TYPOGRAPHY_TEXT],
        ]);

        // --- Tabs: Normal and Hover ---
        $this->start_controls_tabs('button_style_tabs');

        // Normal
        $this->start_controls_tab('button_tab_normal', [
            'label' => __('Normal', 'elementor-pro'),
        ]);

        $this->add_control('button_text_color', [
            'label'     => __('Text Color', 'elementor-pro'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                $buttonSelector => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name'     => 'button_background',
            'selector' => $buttonSelector,
        ]);

        $this->end_controls_tab();

        // Hover + Current
        $this->start_controls_tab('button_tab_hover', [
            'label' => __('Hover / Current', $this->textDomain),
        ]);

        $this->add_control('button_text_color_hover', [
            'label'     => __('Text Color', 'elementor-pro'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                $buttonSelectorHover => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name'     => 'button_background_hover',
            'selector' => $buttonSelectorHover,
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();

        // Other styling
        $this->add_group_control(Group_Control_Border::get_type(), [
            'name'     => 'button_border',
            'selector' => $buttonSelector,
        ]);

        $this->add_responsive_control('button_border_radius', [
            'label'     => __('Border Radius', 'elementor-pro'),
            'type'      => Controls_Manager::DIMENSIONS,
            'selectors' => [
                $buttonSelector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name'     => 'button_shadow',
            'selector' => $buttonSelector,
        ]);

        $this->add_responsive_control('button_padding', [
            'label'     => __('Padding', $this->textDomain),
            'type'      => Controls_Manager::DIMENSIONS,
            'selectors' => [
                $buttonSelector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        // Flex layout
        $this->add_responsive_control('buttons_alignment', [
            'label'     => __('Alignment', 'elementor-pro'),
            'type'      => Controls_Manager::CHOOSE,
            'options'   => [
                'flex-start'     => ['title' => __('Left', 'elementor-pro'), 'icon' => 'eicon-flex eicon-justify-start-h'],
                'center'         => ['title' => __('Center', 'elementor-pro'), 'icon' => 'eicon-flex eicon-justify-center-h'],
                'flex-end'       => ['title' => __('Right', 'elementor-pro'), 'icon' => 'eicon-flex eicon-justify-end-h'],
                'space-between'  => ['title' => __('Justify', 'elementor-pro'), 'icon' => 'eicon-flex eicon-justify-space-between-h'],
            ],
            'default'   => 'flex-start',
            'selectors' => [
                $containerSelector => 'justify-content: {{VALUE}};',
            ],
        ]);

        $this->add_responsive_control('buttons_gap', [
            'label'     => __('Gap Between Buttons', $this->textDomain),
            'type'      => Controls_Manager::SLIDER,
            'range'     => ['px' => ['min' => 0, 'max' => 100]],
            'selectors' => [
                $containerSelector => 'gap: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();
    }
}