<?php

namespace App\MP\Elementor\Skins;

use App\MP\Elementor\ElementorExtender;
use App\MP\Elementor\Skins\Trait\BaseSkinTrait;
use App\MP\Elementor\Skins\Trait\SkinPaginationTrait;
use App\MP\Elementor\Skins\Trait\SkinTagsTrait;
use App\MP\ElementorExtenderPlugin;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Utils;
use Elementor\Widget_Base;
use ElementorPro\Modules\Posts\Skins\Skin_Base;
use ElementorPro\Modules\Posts\Skins\Skin_Cards;
use ElementorPro\Modules\ThemeBuilder\Skins\Posts_Archive_Skin_Base;
use App\MP\Interface\TranslatedInterface;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

if (!class_exists("ArchiveCardWithBadgeSkin")) {
    class ArchiveCardWithBadgeSkin extends Skin_Cards implements TranslatedInterface
    {
        use Posts_Archive_Skin_Base;
        use BaseSkinTrait;
        use SkinTagsTrait;
        use SkinPaginationTrait;

        protected string $textDomain;

        private const META_POSITIONS = [
            'default' => '',
            'after_title' => 'after_title',
        ];

        public function get_id(): string
        {
            return 'cards_with_tags';
        }

        public function get_title(): ?string
        {
            return __('Cards with tags', $this->textDomain);
        }

        public function __construct($widget, string $textDomain)
        {
            $this->setTextDomain($textDomain);
            parent::__construct($widget);
        }

        public function register_controls(Widget_Base $widget): void
        {
            parent::register_controls($widget);
            $this->registerTagsControls();
            $this->registerMetaControls();
            $this->registerCardAsLinkControls();
            $this->registerPaginationControls();
        }

        public function register_design_layout_controls(): void
        {
            $this->registerStyleSection();
            parent::register_design_layout_controls();
        }

        protected function render_thumbnail(): void
        {
            if ('none' === $this->get_instance_value('thumbnail')) {
                return;
            }

            $settings = $this->parent->get_settings();
            $setting_key = $this->get_control_id('thumbnail_size');
            $settings[$setting_key] = [
                'id' => get_post_thumbnail_id(),
            ];
            $thumbnail_html = Group_Control_Image_Size::get_attachment_image_html($settings, $setting_key);

            if (empty($thumbnail_html)) {
                return;
            }

            $optional_attributes_html = $this->get_optional_link_attributes_html();

            ?>
            <a class="elementor-post__thumbnail__link" aria-label="<?php
            the_title(); ?>" href="<?php
            echo esc_url(get_permalink()); ?>" <?php
            Utils::print_unescaped_internal_string($optional_attributes_html); ?> xmlns="http://www.w3.org/1999/html">
                <div class="elementor-post__thumbnail"><?php
                    Utils::print_unescaped_internal_string($thumbnail_html); ?></div>
            </a>
            <?php

            if ($this->get_instance_value('show_avatar')) {
                $this->render_avatar();
            }
        }

        private function registerStyleSection(): void
        {
            $this->tagStylesSection();
            $this->paginationStyleSection();
        }


        public function render_date_by_type($type = 'publish'): void
        {
            _e("Published", $this->textDomain);
            parent::render_date_by_type($type);
        }

        protected function render_badge(): void
        {
            $this->renderBadgeAsTag();
        }

        protected function render_post(): void
        {
            if ($this->parent->get_settings_for_display()) {
                $this->render_post_header();
                $this->render_thumbnail();
                $this->render_text_header();
                $this->render_title();
                if ($this->get_instance_value('meta_position') === self::META_POSITIONS['after_title']) {
                    $this->render_meta_data();
                }
                $this->render_excerpt();
                $this->render_read_more();
                $this->render_text_footer();
                if ($this->get_instance_value('meta_position') === self::META_POSITIONS['default']) {
                    $this->render_meta_data();
                }
                $this->renderTagFooter();
                $this->render_post_footer();
            }
        }

        protected function render_title(): void
        {
            if (!$this->get_instance_value('show_title')) {
                return;
            }

            $optional_attributes_html = $this->get_optional_link_attributes_html();

            $tag = $this->get_instance_value('title_tag');
            ?>
            <<?php
            Utils::print_validated_html_tag($tag); ?> class="elementor-post__title">
            <?php
            if ($this->checkToConvertCardToLink()) { ?>
                <div <?php
                echo esc_attr($optional_attributes_html); ?>>
                    <?php
                    the_title(); ?>
                </div>
                <?php
            } else { ?>
                <a href="<?php
                echo esc_attr($this->current_permalink); ?>" <?php
                echo esc_attr($optional_attributes_html); ?>>
                    <?php
                    the_title(); ?>
                </a>
                <?php
            } ?>
            </<?php
            Utils::print_validated_html_tag($tag); ?>>
            <?php
        }

        protected function render_post_header(): void
        {
            if ($this->checkToConvertCardToLink()) {
                echo "<a ";
                post_class(['elementor-post elementor-grid-item']);
                echo 'href="' . esc_attr($this->current_permalink) . '">';
            } else {
                echo "<article ";
                post_class(['elementor-post elementor-grid-item']);
                echo '>';
            }
            echo '<div class="elementor-post__card">';
        }

        protected function render_post_footer(): void
        {
            echo "</div>";
            if ($this->checkToConvertCardToLink()) {
                echo "</a>";
            } else {
                echo "</article>";
            }

            if ($this->get_instance_value('meta_position') === self::META_POSITIONS['after_title']) {
                $this->resetMetaStyles();
            }
            if ($this->get_instance_value('hover_effect') === 'special') {
                $this->specialHoverStyles();
            }
        }

        private function registerCardAsLinkControls(): void
        {
            $this->add_control(
                'card_as_link',
                [
                    'label' => esc_html__('Card as link', $this->textDomain),
                    'label_block' => false,
                    'type' => Controls_Manager::SWITCHER,
                    'separator' => 'before',
                    'default' => 'no',
                    'conditions' => [
                        'relation' => 'and',
                        'terms' => [
                            [
                                'name' => $this->get_id() . '_show_tags',
                                'operator' => '!=',
                                'value' => 'yes',
                            ],
                            [
                                'name' => $this->get_id() . '_show_read_more',
                                'operator' => '!=',
                                'value' => 'yes',
                            ]
                        ],
                    ],
                ]
            );
        }

        private function checkToConvertCardToLink(): bool
        {
            return (
                !$this->get_instance_value('show_tags')
                && !$this->get_instance_value('show_read_more')
                && $this->get_instance_value('card_as_link')
            );
        }

        private function registerMetaControls(): void
        {
            $this->add_control(
                'meta_position',
                [
                    'label' => esc_html__('Meta position', $this->textDomain),
                    'label_block' => false,
                    'type' => Controls_Manager::SELECT,
                    'separator' => 'before',
                    'default' => '',
                    'options' => [
                        self::META_POSITIONS['default'] => esc_html__('On the end', $this->textDomain),
                        self::META_POSITIONS['after_title'] => esc_html__('After title', $this->textDomain),
                    ],
                    'inherit_placeholders' => false,
                    'frontend_available' => true,
                ]
            );
        }

        private function resetMetaStyles(): void
        {
            $this->additionalStyle(
                '.elementor-posts .elementor-post__card .elementor-post__meta-data',
                "{border-top: none; padding: 0;}"
            );
        }

        private function specialHoverStyles(): void
        {

            $folderInfo = ElementorExtenderPlugin::getFolderInfo();
            $arrowUrl = plugins_url($folderInfo['name'] . '/assets/img/arrow.svg');
            $this->additionalStyle(
                '.elementor-posts .elementor-post__card:hover .elementor-post__thumbnail img',
                "{transform: scale(1.1); transition: .3s ease-in-out all;}"
            );
            $this->additionalStyle(
                '.elementor-posts .elementor-post__card .elementor-post__thumbnail img',
                "{transform: scale(1); transition: .3s ease-in-out all;}"
            );

            $this->additionalStyle(
                '.elementor-posts .elementor-post__card .elementor-post__read-more',
                "{
                    display: block;
                    width: 100%;
                    padding: 8px 16px;
                    border: 1px solid #fff;
                    border-radius: 50px;
                    transition: .3s ease-in-out all;
                    position: relative;
                    text-transform: capitalize;
                }"
            );
            $this->additionalStyle(
                '.elementor-posts .elementor-post__card .elementor-post__read-more::after',
                "{
                    content:url('$arrowUrl');
                    position: absolute;
                    z-index: 10000;
                    right: 25%;
                    top: calc(50% - 10px);
                    display: block;
                    width: 20px;
                    height: 20px;
                    transition: .3s ease-in-out all;
                }"
            );
            $this->additionalStyle(
                '.elementor-posts .elementor-post__card:hover .elementor-post__read-more::after',
                "{
                    content:url('$arrowUrl');
                    right: calc(25% - 16px);
                    top: calc(50% - 9px);
                    transform: rotate(45deg);
                    transition: .3s ease-in-out all;
                }"
            );
            $this->additionalStyle(
                '.elementor-posts .elementor-post__card:hover .elementor-post__read-more',
                "{
                    display: block;
                    width: 100%;
                    padding: 8px 16px 8px 32px;
                    border: 1px solid #000;
                    border-radius: 50px;
                    transition: .3s ease-in-out all;
                }"
            );
        }

        protected function register_design_content_controls(): void
        {
            Skin_Base::register_design_content_controls();
        }

        public function register_design_card_controls(): void
        {
            $this->start_controls_section(
                'section_design_card',
                [
                    'label' => esc_html__( 'Card', 'elementor-pro' ),
                    'tab' => Controls_Manager::TAB_STYLE,
                ]
            );

            $this->add_control(
                'card_bg_color',
                [
                    'label' => esc_html__( 'Background Color', 'elementor-pro' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .elementor-post__card' => 'background-color: {{VALUE}}',
                    ],
                ]
            );

            $this->add_control(
                'card_border_color',
                [
                    'label' => esc_html__( 'Border Color', 'elementor-pro' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .elementor-post__card' => 'border-color: {{VALUE}}',
                    ],
                ]
            );

            $this->add_control(
                'card_border_width',
                [
                    'label' => esc_html__( 'Border Width', 'elementor-pro' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                    'range' => [
                        'px' => [
                            'max' => 20,
                        ],
                        'em' => [
                            'max' => 2,
                        ],
                        'rem' => [
                            'max' => 2,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .elementor-post__card' => 'border-width: {{SIZE}}{{UNIT}}',
                    ],
                ]
            );

            $this->add_control(
                'card_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'elementor-pro' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                    'range' => [
                        'px' => [
                            'max' => 200,
                        ],
                        'em' => [
                            'max' => 20,
                        ],
                        'rem' => [
                            'max' => 20,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .elementor-post__card' => 'border-radius: {{SIZE}}{{UNIT}}',
                    ],
                ]
            );

            $this->add_control(
                'card_padding',
                [
                    'label' => esc_html__( 'Horizontal Padding', 'elementor-pro' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em', 'rem', 'custom' ],
                    'range' => [
                        'px' => [
                            'max' => 50,
                        ],
                        'em' => [
                            'max' => 5,
                        ],
                        'rem' => [
                            'max' => 5,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .elementor-post__text' => 'padding: 0 {{SIZE}}{{UNIT}}',
                        '{{WRAPPER}} .elementor-post__meta-data' => 'padding: 10px {{SIZE}}{{UNIT}}',
                        '{{WRAPPER}} .elementor-post__avatar' => 'padding-right: {{SIZE}}{{UNIT}}; padding-left: {{SIZE}}{{UNIT}}',
                    ],
                ]
            );

            $this->add_control(
                'card_vertical_padding',
                [
                    'label' => esc_html__( 'Vertical Padding', 'elementor-pro' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', 'em', 'rem', 'custom' ],
                    'range' => [
                        'px' => [
                            'max' => 50,
                        ],
                        'em' => [
                            'max' => 5,
                        ],
                        'rem' => [
                            'max' => 5,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .elementor-post__card' => 'padding-top: {{SIZE}}{{UNIT}}; padding-bottom: {{SIZE}}{{UNIT}}',
                    ],
                ]
            );

            $this->add_control(
                'box_shadow_box_shadow_type', // The name of this control is like that, for future extensibility to group_control box shadow.
                [
                    'label' => esc_html__( 'Box Shadow', 'elementor-pro' ),
                    'type' => Controls_Manager::SWITCHER,
                    'prefix_class' => 'elementor-card-shadow-',
                    'default' => 'yes',
                ]
            );

            $this->add_control(
                'hover_effect',
                [
                    'label' => esc_html__( 'Hover Effect', 'elementor-pro' ),
                    'type' => Controls_Manager::SELECT,
                    'label_block' => false,
                    'options' => [
                        'none' => esc_html__( 'None', 'elementor-pro' ),
                        'gradient' => esc_html__( 'Gradient', 'elementor-pro' ),
                        'special' => esc_html__( 'Special', $this->textDomain ),
                        //'zoom-in' => esc_html__( 'Zoom In', 'elementor-pro' ),
                        //'zoom-out' => esc_html__( 'Zoom Out', 'elementor-pro' ),
                    ],
                    'default' => 'gradient',
                    'separator' => 'before',
                    'prefix_class' => 'elementor-posts__hover-',
                ]
            );

            $this->add_control(
                'meta_border_color',
                [
                    'label' => esc_html__( 'Meta Border Color', 'elementor-pro' ),
                    'type' => Controls_Manager::COLOR,
                    'separator' => 'before',
                    'selectors' => [
                        '{{WRAPPER}} .elementor-post__card .elementor-post__meta-data' => 'border-top-color: {{VALUE}}',
                    ],
                    'condition' => [
                        $this->get_control_id( 'meta_data!' ) => [],
                    ],
                ]
            );

            $this->end_controls_section();
        }


    }
}