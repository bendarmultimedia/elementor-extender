<?php

namespace App\MP\Elementor\Widgets;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use App\MP\Elementor\Widgets\Trait\StyledWidgetTrait;
use App\MP\ElementorExtenderPlugin;
use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use ElementorPro\Modules\ThemeElements\Widgets\Search_Form;
use ElementorPro\Plugin;

/**
 * Elementor image box widget.
 *
 * Elementor widget that displays an image, a headline and a text.
 *
 * @since 1.0.0
 */
class MPAdvancedSearch extends Search_Form
{
    private ?string $textDomain;

    use StyledWidgetTrait;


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
        return 'mp-search-select';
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
        return __('Advanced Search', $this->textDomain) . '<span class="logo-mp-icon"></span>';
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
        return ['post', 'search', 'form', 'select', 'multiprojekt', 'mp'];
    }

    public function get_categories(): array
    {
        return [ 'theme-elements', 'mp-elementor-extender' ];
    }

    public function show_in_panel(): bool {
        return true;
    }

    protected function render(): void
    {
        $this->renderJS();
        $settings = $this->get_settings_for_display();

        $this->add_render_attribute(
            'form',
            [
                'class' => 'elementor-search-form',
                // 'action' => "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]",
                'action' => $this->clearActionUrl(),
                'method' => 'get',
                'role' => 'search',
                'id' => $this->getFormId()
            ]
        );


        $this->add_render_attribute(
            'container',
            [
                'class' => 'elementor-search-form__container',
            ]
        );

        $this->add_render_attribute(
            'label',
            [
                'class' => 'elementor-screen-only',
                'for' => 'elementor-search-form-' . $this->get_id(),
            ]
        );

        $this->add_render_attribute(
            'input',
            [
                'id' => 'elementor-search-form-' . $this->get_id(),
                'placeholder' => $settings['placeholder'],
                'class' => 'elementor-search-form__input',
                'type' => 'search',
                'name' => 's',
                'value' => get_search_query(),
            ]
        );

        // Set the selected icon.
        $icon_class = 'search';

        if ('icon' === $settings['button_type'] && 'arrow' === $settings['icon']) {
            $icon_class = is_rtl() ? 'arrow-left' : 'arrow-right';
        }

        $this->add_render_attribute('icon', 'class', 'fa fa-' . $icon_class);

        $icon = [
            'value' => 'fas fa-' . $icon_class,
            'library' => 'fa-solid',
        ];
        ?>
        <div class="mp-searchbox__container">
            <div class="mp-searchbox__input">
                <form <?php
                $this->print_render_attribute_string('form'); ?>>
                    <?php
                    /**
                     * Before Elementor search form inputs.
                     *
                     * Fires before Elementor search form input fields.
                     *
                     * @param Search_Form $this An instance of Elementor search form.
                     */
                    do_action('elementor_pro/search_form/before_input', $this);
                    ?>
                    <?php
                    if ('full_screen' === $settings['skin']) : ?>
                        <div class="elementor-search-form__toggle" tabindex="0" role="button">
                            <?php
                            $this->render_search_icon($icon, ['aria-hidden' => 'true']); ?>
                            <span class="elementor-screen-only"><?php
                                esc_html_e('Search', 'elementor-pro'); ?></span>
                        </div>
                    <?php
                    endif; ?>
                    <div <?php
                    $this->print_render_attribute_string('container'); ?>>
                        <label <?php
                        $this->print_render_attribute_string('label'); ?>><?php
                            esc_html_e('Search', 'elementor-pro'); ?></label>

                        <?php
                        if ('minimal' === $settings['skin']) : ?>
                            <div class="elementor-search-form__icon">
                                <?php
                                $this->render_search_icon($icon, ['aria-hidden' => 'true']); ?>
                                <span class="elementor-screen-only"><?php
                                    esc_html_e('Search', 'elementor-pro'); ?></span>
                            </div>
                        <?php
                        endif; ?>

                        <input <?php
                        $this->print_render_attribute_string('input'); ?>>
                        <?php
                        /**
                         * After Elementor search form inputs.
                         *
                         * Fires after Elementor search form input fields, before the search
                         * button.
                         *
                         * @param Search_Form $this An instance of Elementor search form.
                         */
                        do_action('elementor_pro/search_form/after_input', $this);
                        ?>

                        <?php
                        if ('classic' === $settings['skin']) : ?>
                            <button class="elementor-search-form__submit" type="submit" aria-label="<?php
                            esc_attr_e('Search', 'elementor-pro'); ?>">
                                <?php
                                if ('icon' === $settings['button_type']) : ?>
                                    <?php
                                    $this->render_search_icon($icon, $this->get_render_attributes('icon')); ?>
                                    <span class="elementor-screen-only"><?php
                                        esc_html_e('Search', 'elementor-pro'); ?></span>
                                <?php
                                elseif (!empty($settings['button_text'])) : ?>
                                    <?php
                                    $this->print_unescaped_setting('button_text'); ?>
                                <?php
                                endif; ?>
                            </button>
                        <?php
                        endif; ?>

                        <?php
                        if ('full_screen' === $settings['skin']) : ?>
                            <div class="dialog-lightbox-close-button dialog-close-button" role="button" tabindex="0">
                                <?php
                                Icons_Manager::render_icon([
                                    'library' => 'eicons',
                                    'value' => 'eicon-close',
                                ], ['aria-hidden' => 'true']);
                                ?>
                                <span class="elementor-screen-only"><?php
                                    esc_html_e('Close this search box.', 'elementor-pro'); ?></span>
                            </div>
                        <?php
                        endif ?>
                </form>
            </div>
        </div>

        <?php if (isset($settings['enable_category_select']) && $settings['enable_category_select'] === 'yes') { ?>

        <div class="mp-searchbox__select">
            <?php
            $this->renderSelect(); ?>
        </div>

        <?php } ?>
        </div>

        <?php
        $this->setAdditionalStyles();
        $this->renderStyles();
    }

    /**
     * Render Search Form widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template() {

    }

    private function render_search_icon($icon, $attributes = [])
    {
        // When the experiment is active and the search icon renders as SVG, it needs additional container for the icon box border.
        if (Plugin::elementor()->experiments->is_feature_active('e_font_icon_svg')) {
            $icon_html = Icons_Manager::render_font_icon($icon, $attributes);

            Utils::print_unescaped_internal_string(
                sprintf('<div class="e-font-icon-svg-container">%s</div>', $icon_html)
            );
        } else {
            $migration_allowed = Icons_Manager::is_migration_allowed();

            if (!$migration_allowed || !Icons_Manager::render_icon($icon, ['aria-hidden' => 'true'])) {
                Utils::print_unescaped_internal_string(
                    sprintf('<i %s aria-hidden="true"></i>', esc_attr($this->get_render_attribute_string('icon')))
                );
            }
        }
    }

    private function renderSelect()
    {
        $categories = get_terms(array(
            'taxonomy' => 'category',
            'slug' => $this->getCategorySlugs(),
            'hide_empty' => false,
        ));
        ?>
        <label for="mp-category-elect"><?php
            esc_html__('Category', $this->textDomain) ?></label>
        <select class="mp-category-select" name="current_category"
                onchange="updateFormAction('<?php
                echo $this->getFormId() ?>', this.value)"
                onload="updateFormAction('<?php
                echo $this->getFormId() ?>', this.value)">
            <?php
            foreach ($categories as $category) {
                $selected = ((int)get_query_var('cat') === $category->term_id) ? 'selected="selected"' : '';
                echo '<option '
                    . $selected
                    . ' style="-webkit-appearance: none;-moz-appearance: none;appearance: none;" value="'
                    . get_category_link($category->term_id)
                    . '">'
                    . $category->name
                    . '</option>';
            }
            ?>
        </select>
        <?php
    }

    private function renderJS(): void
    {
        ?>
        <script>
            if (typeof removeEmptySearchParam != 'function') {
                function removeEmptySearchParam(url) {
                    const parsedUrl = new URL(url);
                    const params = parsedUrl.searchParams;
                    if (params.has('search') && params.get('search') === '') {
                        params.delete('search');
                    }
                    parsedUrl.search = params;
                    return parsedUrl.toString();
                }
            }
            if (typeof removeEmptySearchParamFromCurrentUrl != 'function') {
                function removeEmptySearchParamFromCurrentUrl() {
                    const parsedUrl = new URL(window.location.href);
                    const params = parsedUrl.searchParams;

                    if (params.has('search') && params.get('search') === '') {
                        params.delete('search');
                        parsedUrl.search = params;
                        window.history.replaceState(null, document.title, parsedUrl.toString());
                    }
                }

            }

            if (typeof updateFormAction != 'function') {
                function updateFormAction(formId, categoryName) {
                    let form = document.getElementById(formId);
                    form.action = removeEmptySearchParam(categoryName);
                    if (form.querySelectorAll('.elementor-search-form__input')[0]?.value === '') {
                        window.location.href = categoryName;
                    } else {
                    form.submit();
                    }

                }
            }
        </script>
        <?php
    }

    private function getCategorySlugs(): ?array
    {
        $settings = $this->get_settings_for_display();
        return (null == $settings['category_select']) ? [$settings['category_select']] : $settings['category_select'];
    }

    private function setAdditionalStyles()
    {
        $additionalStyles = [
            '.mp-searchbox__container' => '{display: flex; flex-wrap: wrap; align-items: stretch;}',
            '.mp-searchbox__input' => '{display: flex; flex: 4;}',
            '.mp-searchbox__input .elementor-search-form__container' => '{width:100%;}',
            '.mp-searchbox__select' => '{width: 100%; min-width:200px; flex: 1; display: flex; align-items: stretch;}',
            '.mp-searchbox__select .mp-category-select' => '{width: 100%;}',
            '#' . $this->getFormId() => '{width: 100%;}',
        ];
        foreach ($additionalStyles as $selector => $style) {
            $this->additionalStyle($selector, $style);
        }
    }

    private function get_categories_list()
    {
        $categories = get_categories();

        foreach ($categories as $category) {
            $options[$category->slug] = $category->name;
        }

        return $options;
    }

//    ================= controls ====================
    protected function registerCategoryControl()
    {
        $this->start_controls_section(
            'section_category',
            [
                'label' => esc_html__('Categories', $this->textDomain),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'enable_category_select',
            [
                'label' => __('Searching in categories', $this->textDomain),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no'
            ]
        );

        $this->add_control(
            'category_select',
            [
                'label' => __('Select available categories', $this->textDomain),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_categories_list(),
                'default' => '',
                'multiple' => true,
                'condition' => [
                    'enable_category_select' => 'yes'
                ]
            ]
        );


        $this->end_controls_section();
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'search_content',
            [
                'label' => esc_html__('Search Form', 'elementor-pro'),
            ]
        );

        $this->add_control(
            'skin',
            [
                'label' => esc_html__('Skin', 'elementor-pro'),
                'type' => Controls_Manager::SELECT,
                'default' => 'classic',
                'options' => [
                    'classic' => esc_html__('Classic', 'elementor-pro'),
//                    'minimal' => esc_html__( 'Minimal', 'elementor-pro' ),
//                    'full_screen' => esc_html__( 'Full Screen', 'elementor-pro' ),
                ],
                'prefix_class' => 'elementor-search-form--skin-',
                'render_type' => 'template',
                'frontend_available' => true,
            ]
        );
        $this->add_control(
            'placeholder',
            [
                'label' => esc_html__('Placeholder', 'elementor-pro'),
                'type' => Controls_Manager::TEXT,
                'separator' => 'before',
                'default' => esc_html__('Search', 'elementor-pro') . '...',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'heading_button_content',
            [
                'label' => esc_html__('Button', 'elementor-pro'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'skin' => 'classic',
                ],
            ]
        );

        $this->add_control(
            'button_type',
            [
                'label' => esc_html__('Type', 'elementor-pro'),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'icon' => esc_html__('Icon', 'elementor-pro'),
                    'text' => esc_html__('Text', 'elementor-pro'),
                ],
                'prefix_class' => 'elementor-search-form--button-type-',
                'render_type' => 'template',
                'condition' => [
                    'skin' => 'classic',
                ],
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => esc_html__('Text', 'elementor-pro'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Search', 'elementor-pro'),
                'condition' => [
                    'button_type' => 'text',
                    'skin' => 'classic',
                ],
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'elementor-pro'),
                'type' => Controls_Manager::CHOOSE,
                'default' => 'search',
                'options' => [
                    'search' => [
                        'title' => esc_html__('Search', 'elementor-pro'),
                        'icon' => 'eicon-search',
                    ],
                    'arrow' => [
                        'title' => esc_html__('Arrow', 'elementor-pro'),
                        'icon' => 'eicon-arrow-right',
                    ],
                ],
                'render_type' => 'template',
                'prefix_class' => 'elementor-search-form--icon-',
                'condition' => [
                    'button_type' => 'icon',
                    'skin' => 'classic',
                ],
            ]
        );

        $this->add_control(
            'size',
            [
                'label' => esc_html__('Size', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem', 'custom'],
                'default' => [
                    'size' => 50,
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__container' => 'min-height: {{SIZE}}{{UNIT}}',
                    '{{WRAPPER}} .elementor-search-form__submit' => 'min-width: {{SIZE}}{{UNIT}}',
                    'body:not(.rtl) {{WRAPPER}} .elementor-search-form__icon' => 'padding-left: calc({{SIZE}}{{UNIT}} / 3)',
                    'body.rtl {{WRAPPER}} .elementor-search-form__icon' => 'padding-right: calc({{SIZE}}{{UNIT}} / 3)',
                    '{{WRAPPER}} .elementor-search-form__input, {{WRAPPER}}.elementor-search-form--button-type-text .elementor-search-form__submit' => 'padding-left: calc({{SIZE}}{{UNIT}} / 3); padding-right: calc({{SIZE}}{{UNIT}} / 3)',
                ],
                'condition' => [
                    'skin!' => 'full_screen',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'toggle_button_content',
            [
                'label' => esc_html__('Toggle', 'elementor-pro'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'skin' => 'full_screen',
                ],
            ]
        );

        $this->add_control(
            'toggle_align',
            [
                'label' => esc_html__('Alignment', 'elementor-pro'),
                'type' => Controls_Manager::CHOOSE,
                'default' => 'center',
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'elementor-pro'),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'elementor-pro'),
                        'icon' => 'eicon-h-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'elementor-pro'),
                        'icon' => 'eicon-h-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form' => 'text-align: {{VALUE}}',
                ],
                'condition' => [
                    'skin' => 'full_screen',
                ],
            ]
        );

        $this->add_control(
            'toggle_size',
            [
                'label' => esc_html__('Size', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 33,
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle' => '--e-search-form-toggle-size: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'skin' => 'full_screen',
                ],
            ]
        );

        $this->end_controls_section();

        $this->registerCategoryControl();

        $this->start_controls_section(
            'section_input_style',
            [
                'label' => esc_html__('Input', 'elementor-pro'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'icon_size_minimal',
            [
                'label' => esc_html__('Icon Size', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__icon' => '--e-search-form-icon-size-minimal: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'skin' => 'minimal',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'overlay_background_color',
            [
                'label' => esc_html__('Overlay Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}.elementor-search-form--skin-full_screen .elementor-search-form__container' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'skin' => 'full_screen',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'input_typography',
                'selector' => '{{WRAPPER}} input[type="search"].elementor-search-form__input',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
            ]
        );

        $this->start_controls_tabs('tabs_input_colors');

        $this->start_controls_tab(
            'tab_input_normal',
            [
                'label' => esc_html__('Normal', 'elementor-pro'),
            ]
        );

        $this->add_control(
            'input_text_color',
            [
                'label' => esc_html__('Text Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'global' => [
                    'default' => Global_Colors::COLOR_TEXT,
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__input,
					{{WRAPPER}} .elementor-search-form__icon,
					{{WRAPPER}} .elementor-lightbox .dialog-lightbox-close-button,
					{{WRAPPER}} .elementor-lightbox .dialog-lightbox-close-button:hover,
					{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input' => 'color: {{VALUE}}; fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'input_background_color',
            [
                'label' => esc_html__('Background Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:not(.elementor-search-form--skin-full_screen) .elementor-search-form__container' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'skin!' => 'full_screen',
                ],
            ]
        );

        $this->add_control(
            'input_border_color',
            [
                'label' => esc_html__('Border Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:not(.elementor-search-form--skin-full_screen) .elementor-search-form__container' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'input_box_shadow',
                'selector' => '{{WRAPPER}} .elementor-search-form__container',
                'fields_options' => [
                    'box_shadow_type' => [
                        'separator' => 'default',
                    ],
                ],
                'condition' => [
                    'skin!' => 'full_screen',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_input_focus',
            [
                'label' => esc_html__('Focus', 'elementor-pro'),
            ]
        );

        $this->add_control(
            'input_text_color_focus',
            [
                'label' => esc_html__('Text Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:not(.elementor-search-form--skin-full_screen) .elementor-search-form--focus .elementor-search-form__input,
					{{WRAPPER}} .elementor-search-form--focus .elementor-search-form__icon,
					{{WRAPPER}} .elementor-lightbox .dialog-lightbox-close-button:hover,
					{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input:focus' => 'color: {{VALUE}}; fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'input_background_color_focus',
            [
                'label' => esc_html__('Background Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:not(.elementor-search-form--skin-full_screen) .elementor-search-form--focus .elementor-search-form__container' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input:focus' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'skin!' => 'full_screen',
                ],
            ]
        );

        $this->add_control(
            'input_border_color_focus',
            [
                'label' => esc_html__('Border Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}}:not(.elementor-search-form--skin-full_screen) .elementor-search-form--focus .elementor-search-form__container' => 'border-color: {{VALUE}}',
                    '{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input:focus' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'input_box_shadow_focus',
                'selector' => '{{WRAPPER}} .elementor-search-form--focus .elementor-search-form__container',
                'fields_options' => [
                    'box_shadow_type' => [
                        'separator' => 'default',
                    ],
                ],
                'condition' => [
                    'skin!' => 'full_screen',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'button_border_width',
            [
                'label' => esc_html__('Border Width', 'elementor-pro'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}}:not(.elementor-search-form--skin-full_screen) .elementor-search-form__container' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'border_radius',
            [
                'label' => esc_html__('Border Radius', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'default' => [
                    'size' => 3,
                ],
                'selectors' => [
                    '{{WRAPPER}}:not(.elementor-search-form--skin-full_screen) .elementor-search-form__container' => 'border-radius: {{SIZE}}{{UNIT}}',
                    '{{WRAPPER}}.elementor-search-form--skin-full_screen input[type="search"].elementor-search-form__input' => 'border-radius: {{SIZE}}{{UNIT}}',
                    '{{WRAPPER}} .mp-category-select' => 'border-radius: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'input_container_padding',
            [
                'label' => esc_html__('Search container padding', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'vw',],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .mp-searchbox__input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'after',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_button_style',
            [
                'label' => esc_html__('Button', 'elementor-pro'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'skin' => 'classic',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .elementor-search-form__submit',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
                'condition' => [
                    'button_type' => 'text',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_button_colors');

        $this->start_controls_tab(
            'tab_button_normal',
            [
                'label' => esc_html__('Normal', 'elementor-pro'),
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__('Text Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__submit' => '--e-search-form-submit-text-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => esc_html__('Background Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'global' => [
                    'default' => Global_Colors::COLOR_SECONDARY,
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__submit' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover',
            [
                'label' => esc_html__('Hover', 'elementor-pro'),
            ]
        );

        $this->add_control(
            'button_text_color_hover',
            [
                'label' => esc_html__('Text Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__submit:hover' => '--e-search-form-submit-text-color: {{VALUE}}',
                    '{{WRAPPER}} .elementor-search-form__submit:focus' => '--e-search-form-submit-text-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'button_background_color_hover',
            [
                'label' => esc_html__('Background Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__submit:hover' => 'background-color: {{VALUE}}',
                    '{{WRAPPER}} .elementor-search-form__submit:focus' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__submit' => '--e-search-form-submit-icon-size: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'button_type' => 'icon',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'button_width',
            [
                'label' => esc_html__('Width', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 10,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__submit' => 'min-width: calc( {{SIZE}} * {{size.SIZE}}{{size.UNIT}} )',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_toggle_style',
            [
                'label' => esc_html__('Toggle', 'elementor-pro'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'skin' => 'full_screen',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_toggle_color');

        $this->start_controls_tab(
            'tab_toggle_normal',
            [
                'label' => esc_html__('Normal', 'elementor-pro'),
            ]
        );

        $this->add_control(
            'toggle_color',
            [
                'label' => esc_html__('Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle' => '--e-search-form-toggle-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'toggle_background_color',
            [
                'label' => esc_html__('Background Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle' => '--e-search-form-toggle-background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_toggle_hover',
            [
                'label' => esc_html__('Hover', 'elementor-pro'),
            ]
        );

        $this->add_control(
            'toggle_color_hover',
            [
                'label' => esc_html__('Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle:hover' => '--e-search-form-toggle-color: {{VALUE}}',
                    '{{WRAPPER}} .elementor-search-form__toggle:focus' => '--e-search-form-toggle-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'toggle_background_color_hover',
            [
                'label' => esc_html__('Background Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle:hover' => '--e-search-form-toggle-background-color: {{VALUE}}',
                    '{{WRAPPER}} .elementor-search-form__toggle:focus' => '--e-search-form-toggle-background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'toggle_icon_size',
            [
                'label' => esc_html__('Icon Size', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle' => '--e-search-form-toggle-icon-size: calc({{SIZE}}em / 100)',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'toggle_border_width',
            [
                'label' => esc_html__('Border Width', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem', 'vw', 'custom'],
                'range' => [
                    'px' => [
                        'max' => 20,
                    ],
                    'em' => [
                        'max' => 2,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle' => '--e-search-form-toggle-border-width: {{SIZE}}{{UNIT}}',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'toggle_border_radius',
            [
                'label' => esc_html__('Border Radius', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .elementor-search-form__toggle' => '--e-search-form-toggle-border-radius: {{SIZE}}{{UNIT}}',
                ],
            ]
        );


        $this->end_controls_section();
        $this->start_controls_section(
            'section_select_style',
            [
                'label' => esc_html__('Select', $this->textDomain),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'enable_category_select' => 'yes'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'select_typography',
                'selector' => '{{WRAPPER}} select.mp-category-select',
                'global' => [
                    'default' => Global_Typography::TYPOGRAPHY_TEXT,
                ],
            ]
        );


        $this->add_control(
            'select_text_color',
            [
                'label' => esc_html__('Text Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'global' => [
                    'default' => Global_Colors::COLOR_TEXT,
                ],
                'selectors' => [
                    '{{WRAPPER}} select.mp-category-select' => 'color: {{VALUE}}; fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'select_background_color',
            [
                'label' => esc_html__('Background Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} select.mp-category-select' => 'background-color: {{VALUE}}',
                ]
            ]
        );

        $this->add_responsive_control(
            'select_padding',
            [
                'label' => esc_html__('Padding', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'vw',],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} select.mp-category-select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'after',
            ]
        );


        $this->add_control(
            'select_border_color',
            [
                'label' => esc_html__('Border Color', 'elementor-pro'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} select.mp-category-select' => 'border-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'select_border_width',
            [
                'label' => esc_html__('Border Width', 'elementor-pro'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'vw',],
                'range' => [
                    'px' => [
                        'max' => 20,
                    ],
                    'em' => [
                        'max' => 2,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} select.mp-category-select' => 'border-width: {{SIZE}}{{UNIT}}',
                ],
                'separator' => 'after',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'select_box_shadow',
                'selector' => '{{WRAPPER}} select.mp-category-select',
                'fields_options' => [
                    'box_shadow_type' => [
                        'separator' => 'default',
                    ],
                ],
            ]
        );

        $this->add_control(
            'select_container_padding',
            [
                'label' => esc_html__('Select container padding', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'vw',],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .mp-searchbox__select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'after',
            ]
        );



        $this->add_control(
            'select_option_text_color',
            [
                'label' => esc_html__('Option Text Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'global' => [
                    'default' => Global_Colors::COLOR_TEXT,
                ],
                'selectors' => [
                    '{{WRAPPER}} select.mp-category-select option' => 'color: {{VALUE}}; fill: {{VALUE}}',
                ],
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'select_option_background_color',
            [
                'label' => esc_html__('Option Background Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} select.mp-category-select option' => 'background-color: {{VALUE}}',
                ]
            ]
        );



        $this->end_controls_section();
    }

    /**
     * @return string
     */
    protected function getFormId(): string
    {
        return $this->get_name() . '_' . $this->getContainerCSSClass(true);
    }

    protected function clearActionUrl(): string
    {
        $url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        $pattern = '/page\/.*$/';
        return preg_replace($pattern, '', $url);
    }

}