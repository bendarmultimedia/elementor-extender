<?php

namespace App\MP\Elementor\Skins\Trait;

use App\MP\Elementor\StyleResolver;
use Elementor\Controls_Manager;

trait SkinPaginationTrait
{

    protected function render_loop_footer(): void
    {
        if ($this->checkBoxFooter()) {
            echo '</div><div class="box-pagination-footer"><div>';
        }

        parent::render_loop_footer();

        if ($this->checkBoxFooter()) {
            echo '</div>';
        }
        $this->renderStyles();
    }
    private function registerPaginationControls(): void
    {
        $this->add_control(
            'pagination_buttons',
            [
                'label' => esc_html__('Pagination buttons', $this->textDomain),
                'label_block' => false,
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => [
                    'pagination_type' => 'numbers_and_prev_next'
                ]
            ]
        );
    }

    private function checkBoxFooter(): bool
    {
        return (
            $this->parent->get_settings_for_display( 'pagination_type' ) == 'numbers_and_prev_next'
            && $this->get_instance_value('pagination_buttons')
        );
    }

    private function setPaginationStyle(?string $suffix = ''): string
    {
        $suffix = (strlen($suffix) > 0) ? "_" . $suffix : $suffix;
        $padding = StyleResolver::resolvePaddingCSS($this->get_instance_value('pagination_box_padding'.$suffix));
        $borderThickness = StyleResolver::resolveBorderWidthCSS($this->get_instance_value('pagination_box_border_width'.$suffix));
        $borderColor = StyleResolver::resolveColor('border-color', $this->get_instance_value('pagination_box_border_color'.$suffix));
        $background = StyleResolver::resolveColor('background-color', $this->get_instance_value('pagination_box_background_color'.$suffix));
        $borderStyle = 'border-style: solid;';
        $minWidth = 'min-width: 20px;';

        return ' '
            . $padding
            . $borderStyle
            . $borderColor
            . $background
            . $minWidth
            . $borderThickness;
    }
    private function wrapPaginationStyle(): string
    {

        $parentCSSClass = $this->getParentCSSClass();
        $buttonSelector = "$parentCSSClass .box-pagination-footer .page-numbers:not(.dots)";
        $buttonHoverSelector = "
        $parentCSSClass .box-pagination-footer a.page-numbers:not(.dots):hover, .box-pagination-footer a.page-numbers:focus,
        $parentCSSClass .box-pagination-footer span.page,
        $parentCSSClass .box-pagination-footer .page-numbers.current
        ";

        $notActiveButtonsSelector = "$parentCSSClass .box-pagination-footer span.page-numbers.prev, .box-pagination-footer span.page-numbers.next";
        $notActiveButtonsStyle = "display: none;";
        $standardStyle = $this->setPaginationStyle();
        $hoverStyle = $this->setPaginationStyle('hover');

        return "
            $buttonSelector {
               $standardStyle
            }
            $buttonHoverSelector {
                $hoverStyle
            }
            $notActiveButtonsSelector {
                $notActiveButtonsStyle
            }
        ";
    }

    private function paginationStyleSection(): void
    {
        $this->start_controls_section(
            'pagination_box_style_section',
            [
                'label' => __('Pagination Box Style', $this->textDomain),
                'tab' => Controls_Manager::TAB_STYLE,
                'conditions' => [
                    'relation' => 'and',
                    'terms' => [
                        [
                            'name' => 'pagination_type',
                            'operator' => '==',
                            'value' => 'numbers_and_prev_next',
                        ],
                        [
                            'name' => 'cards_with_tags_pagination_buttons',
                            'operator' => '==',
                            'value' => 'yes',
                        ]
                    ],
                ],
            ]
        );

        $this->start_controls_tabs('pagination_style');

        $this->start_controls_tab(
            'tab_pagination_normal',
            [
                'label' => esc_html__('Normal', $this->textDomain),
            ]
        );

        $this->add_responsive_control(
            'pagination_box_padding',
            [
                'label' => esc_html__('Pagination Padding', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots)' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_box_border_radius',
            [
                'label' => esc_html__('Border Radius', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots)' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_box_border_width',
            [
                'label' => esc_html__('Border Size', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'max' => 30,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots)' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_box_background_color',
            [
                'label' => esc_html__('Background Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots)' => 'background-color: {{VALUE}};',
                ],
            ]
        );


        $this->add_responsive_control(
            'pagination_box_border_color',
            [
                'label' => esc_html__('Border Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots)' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
//        ------------end tab-------------
//        --------------------------------
        $this->start_controls_tab(
            'tab_pagination_hover',
            [
                'label' => esc_html__('Hover', $this->textDomain),
            ]
        );

        $this->add_responsive_control(
            'pagination_box_padding_hover',
            [
                'label' => esc_html__('Pagination Padding', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots):hover' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_box_border_radius_hover',
            [
                'label' => esc_html__('Border Radius', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots):hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_box_border_width_hover',
            [
                'label' => esc_html__('Border Size', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'max' => 30,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots):hover' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

                ],
            ]
        );
        $this->add_control(
            'pagination_box_background_color_hover',
            [
                'label' => esc_html__('Background Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer a.page-numbers:hover, {{WRAPPER}} .box-pagination-footer a.page-numbers:focus' => 'background-color: {{VALUE}}!important;',
                    '{{WRAPPER}} .box-pagination-footer .page-numbers.current' => 'background-color: {{VALUE}}!important;',
                    '{{WRAPPER}} .box-pagination-footer span.page' => 'background-color: {{VALUE}}!important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_box_border_color_hover',
            [
                'label' => esc_html__('Border Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .box-pagination-footer .page-numbers:not(.dots):hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );



        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }
}