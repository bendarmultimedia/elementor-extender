<?php

namespace App\MP\Elementor\Skins;

use App\MP\Elementor\Skins\Trait\BaseSkinTrait;
use App\MP\Elementor\Skins\Trait\SkinPaginationTrait;
use App\MP\Elementor\Skins\Trait\SkinTagsTrait;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;use Elementor\Utils;
use Elementor\Widget_Base;
use ElementorPro\Modules\Posts\Skins\Skin_Cards;
use ElementorPro\Modules\ThemeBuilder\Skins\Posts_Archive_Skin_Base;
use App\MP\Interface\TranslatedInterface;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class SimpleListSkin extends Skin_Cards implements TranslatedInterface
{

    use BaseSkinTrait;
    use Posts_Archive_Skin_Base;
    use SkinTagsTrait;
    use SkinPaginationTrait;
//    use InfiniteScrollTrait;

    protected string $textDomain;

    public function get_id(): string
    {
        return 'simple_post_list';
    }

    public function get_title(): ?string
    {
        return __('Simple List', 'mp-elementor-extender');
    }

    public function __construct($widget, string $textDomain)
    {
        $this->setTextDomain($textDomain);
        parent::__construct($widget);
    }

    public function register_controls(Widget_Base $widget)
    {
        $this->parent = $widget;

//        $this->register_columns_controls();
        $this->register_post_count_control();
//        $this->register_thumbnail_controls();
        $this->register_title_controls();
        $this->register_excerpt_controls();
        $this->register_meta_data_controls();
        $this->register_read_more_controls();
        $this->register_link_controls();
        $this->register_badge_controls();
        $this->register_avatar_controls();

        $this->registerTagsControls();
        $this->registerPaginationControls();
        $this->registerIconControls();
    }

    public function register_design_layout_controls()
    {
        $this->registerStyleSection();
        $this->simpleDesignLayoutOptions();
//        parent::register_design_layout_controls();
    }

    protected function render_thumbnail(): void
    {
//        empty override
    }

    private function registerStyleSection()
    {
        $this->tagStylesSection();
        $this->iconStyleSection();
        $this->paginationStyleSection();
    }


    public function render_date_by_type($type = 'publish')
    {
        _e("Published", $this->textDomain);
        parent::render_date_by_type($type);
    }

    protected function render_badge()
    {
        $this->renderBadgeAsTag();
    }


    protected function render_loop_footer(): void
    {
        if ($this->checkBoxFooter()) {
            echo '</div><div class="box-pagination-footer"><div>';
        }

        parent::render_loop_footer();

        if ($this->checkBoxFooter()) {
            echo '</div>';
        }

        $this->additionalStyle('.elementor-post__title', "{float:left;}");
        $this->additionalStyle(
                '.elementor-card-shadow-yes .elementor-post__card',
                "{box-shadow: 0 0 10px 0 rgba(0,0,0,.15);}",
                true
        );
        $this->additionalStyle('.elementor-posts .elementor-post__card .elementor-post__text', "{margin-top:0;}");
        $this->setIconBoxStyle();
        $this->setPostWrapperStyle();
        $this->renderStyles();

//        $this->addInfiniteScroll();
    }

    protected function render_post()
    {
        if ($this->parent->get_settings_for_display()) {
            $this->render_post_header();
            $this->renderIconBox();
            $this->renderPostWrapper();
//            $this->render_text_header();
            $this->render_title();
            $this->render_excerpt();
//            $this->render_text_footer();
            $this->render_meta_data();
            $this->render_read_more();
            $this->renderPostWrapperClosing();
            $this->render_post_footer();
        }
    }

    protected function render_post_header()
    {
        $cardClass = 'elementor-post__card';
        if ( $this->get_instance_value('post_hover_animation') ) {
            $cardClass .= ' elementor-animation-' . $this->get_instance_value('post_hover_animation');
        }
		?>

		<article <?php post_class( [ 'elementor-post elementor-grid-item' ] ); ?>>
			<div class="<?php echo $cardClass; ?>">
		<?php
	}

    protected function render_title()
    {
        if (!$this->get_instance_value('show_title')) {
            return;
        }

        $optional_attributes_html = $this->get_optional_link_attributes_html();

        $tag = $this->get_instance_value('title_tag');
        ?>
        <<?php
        Utils::print_validated_html_tag($tag); ?> class="elementor-post__title">
        <a href="<?php
        echo esc_attr($this->current_permalink); ?>" <?php
        echo esc_attr($optional_attributes_html); ?>>
            <?php
            the_title(); ?>
        </a>
        </<?php
        Utils::print_validated_html_tag($tag); ?>>
        <?php
        $this->renderTagFooter();
    }

    protected function simpleDesignLayoutOptions()
    {
        $this->start_controls_section(
            'section_design_layout',
            [
                'label' => esc_html__('Layout', 'elementor-pro'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );


        $this->add_responsive_control(
            'row_gap',
            [
                'label' => esc_html__('Rows Gap', 'elementor-pro'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem', 'custom'],
                'default' => [
                    'size' => 20,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'frontend_available' => true,
                'selectors' => [
                    '{{WRAPPER}}' => '--grid-row-gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label' => esc_html__('Alignment', 'elementor-pro'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'elementor-pro'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'elementor-pro'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'elementor-pro'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'prefix_class' => 'elementor-posts--align-',
            ]
        );
        $this->add_control(
            'post_hover_animation',
            [
                'label' => esc_html__( 'Post Hover Animation', $this->textDomain ),
                'type' => Controls_Manager::HOVER_ANIMATION,
            ]
        );


        $this->end_controls_section();
    }

    private function registerIconControls()
    {
        $this->add_control(
            'show_icon',
            [
                'label' => esc_html__('Show Icon', $this->textDomain),
                'label_block' => false,
                'type' => Controls_Manager::SWITCHER,
                'separator' => 'before',
                'default' => 'yes',
            ]
        );
    }

    private function iconStyleSection()
    {
        $this->start_controls_section(
            'icon_style_section',
            [
                'label' => __('Post icon style', $this->textDomain),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    $this->get_id() . '_show_icon' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'post_icon',
            [
                'label' => esc_html__('Icon', $this->textDomain),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-right',
                    'library' => 'fa-solid',
                ],
                'recommended' => [
                    'fa-solid' => [
                        'arrow-right',
                        'caret-right',
                        'chevron-right',
                    ],
                ],
                'condition' => [
                    $this->get_id() . '_show_icon' => 'yes'
                ]
            ]
        );

        $this->add_responsive_control(
            'post_icon_box_width',
            [
                'label' => esc_html__('Icon Box Width', $this->textDomain),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'default' => [
                    'size' => 40,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'frontend_available' => true,
                'selectors' => [
                    '{{WRAPPER}} .mp-icon-box' => 'width: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'post_icon_color',
            [
                'label' => __('Icon Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mp-icon-box' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'post_icon_box_background',
            [
                'label' => __('Background Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mp-icon-box' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }


    protected function register_design_content_controls() {
        parent::register_design_content_controls();
        $this->remove_control( 'meta_spacing' );

        $this->update_control(
            'read_more_spacing',
            [
                'label' => esc_html__( 'Read More Margin', $this->textDomain ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'max' => 250,
                    ],
                ],
                'default' => [
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-post__read-more' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    $this->get_control_id( 'show_read_more' ) => 'yes',
                ],
            ]
        );
    }
    public function register_design_card_controls()
    {
        parent::register_design_card_controls();

        $this->remove_control('card_vertical_padding');
        $this->update_control(
            'card_padding',
            [
                'label' => esc_html__( 'Padding', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .mp-post-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->update_control(
            'hover_effect',
            [
                'label' => esc_html__( 'Hover Effect', $this->textDomain ),
                'options' => [
                    'none' => esc_html__( 'None', 'elementor-pro' ),
                    'gradient' => esc_html__( 'Gradient', 'elementor-pro' ),
                    'zoom-in' => esc_html__( 'Zoom In', 'elementor-pro' ),
                    'zoom-out' => esc_html__( 'Zoom Out', 'elementor-pro' ),
                ],
                'default' => 'gradient',
            ]
        );
    }

    protected function renderIconBox()
    {
        if (!$this->get_instance_value('show_icon')) {
            return;
        }

        ?>
        <div class="mp-icon-box">
            <div class="mp-icon-wrapper">
                <?php
                Icons_Manager::render_icon($this->get_instance_value('post_icon'), ['aria-hidden' => 'true']
                ); ?>
            </div>
        </div>
        <?php
    }

    protected function setIconBoxStyle()
    {
        $iconBoxStyle = "{
        display: flex;
        width: 20px;
        text-align: center;
        justify-content: space-around;
        align-items: center;
        background: gray;
        }";
        $this->additionalStyle('.elementor-post__card', "{
        display:flex;
        flex-direction:row !important;
        overflow: hidden;
        
        }");
        $this->additionalStyle('.mp-icon-box', $iconBoxStyle);
    }

    protected function setPostWrapperStyle()
    {
        $postWrapperStyle = "{
        display: flex;
        flex-direction: row;
        width: 100%;
        }";
        $this->additionalStyle('.mp-post-wrapper', $postWrapperStyle);
    }

    private function renderPostWrapper()
    {
        echo '<div class="mp-post-wrapper">';
    }
    private function renderPostWrapperClosing()
    {
        echo '</div>';
    }

}
