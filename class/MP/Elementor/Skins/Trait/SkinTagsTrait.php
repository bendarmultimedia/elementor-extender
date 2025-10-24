<?php

namespace App\MP\Elementor\Skins\Trait;

use App\MP\Elementor\StyleResolver;
use Elementor\Controls_Manager;

trait SkinTagsTrait
{
    public function registerTagsControls(): void
    {
        $this->add_control(
            'show_tags',
            [
                'label' => esc_html__('Show tags', $this->textDomain),
                'label_block' => false,
                'type' => Controls_Manager::SWITCHER,
                'separator' => 'before',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'show_tag_hash',
            [
                'label' => esc_html__('Show tag hash', $this->textDomain),
                'label_block' => false,
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => [
                    $this->get_id() . '_show_tags' => 'yes'
                ]
            ]
        );
    }

    private function tagStylesSection(): void
    {

        $this->start_controls_section(
            'tag_style_section',
            [
                'label' => __('Post tag section styles', $this->textDomain),
                'tab' => Controls_Manager::TAB_STYLE,
                'conditions' => [
                    'relation' => 'or',
                    'terms' => [
                        [
                            'name' => $this->get_id() . '_show_tags',
                            'operator' => '==',
                            'value' => 'yes',
                        ],
                        [
                            'name' => $this->get_id() . '_show_badge',
                            'operator' => '==',
                            'value' => 'yes',
                        ]
                    ],
                ],
            ]
        );

        $this->add_responsive_control(
            'tag_container_padding',
            [
                'label' => esc_html__('Tag Container Padding', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tag_container_border_width',
            [
                'label' => esc_html__('Tag Container Border Thickness', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'max' => 10,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag-container' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'tag_container_border_color',
            [
                'label' => esc_html__('Tag Container Border Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag-container' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tag_border_radius',
            [
                'label' => esc_html__('Border Radius', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag-container .mp-post-tag' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tag_margin',
            [
                'label' => esc_html__('Tag Margin', $this->textDomain),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag-container .mp-post-tag' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tags_style');

        $this->start_controls_tab(
            'tab_tag_normal',
            [
                'label' => esc_html__('Normal', $this->textDomain),
            ]
        );

        $this->add_control(
            'tag_text_color',
            [
                'label' => esc_html__('Text Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag, {{WRAPPER}} .mp-post-tag a' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'tag_hash_color',
            [
                'label' => esc_html__('Hash Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag .tag-hash' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tag_bg_color',
            [
                'label' => __('Background Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag-container .mp-post-tag' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
//        ------------end tab-------------
//        --------------------------------
        $this->start_controls_tab(
            'tab_tag_hover',
            [
                'label' => esc_html__('Hover', $this->textDomain),
            ]
        );

        $this->add_control(
            'tag_hover_color',
            [
                'label' => esc_html__('Text Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag:hover, {{WRAPPER}} .mp-post-tag:focus' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .mp-post-tag:hover a, {{WRAPPER}} .mp-post-tag:focus a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .mp-post-tag:hover svg, {{WRAPPER}} .mp-post-tag:focus svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tag_hash_hover_color',
            [
                'label' => esc_html__('Hash Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag:hover .tag-hash' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tag_bg_hover_color',
            [
                'label' => __('Background Color', $this->textDomain),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .mp-post-tag-container .mp-post-tag:hover' => 'background-color: {{VALUE}}!important;',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    private function renderBadgeAsTag(): void
    {
        $taxonomy = $this->get_instance_value('badge_taxonomy');
        if (empty($taxonomy) || !taxonomy_exists($taxonomy)) {
            return;
        }

        $terms = get_the_terms(get_the_ID(), $taxonomy);
        if (empty($terms[0])) {
            return;
        }
        $openTag = '<div class="badge bg-secondary mp-post-tag">';
        echo $openTag;
        the_category('</div>' . $openTag);
        echo '</div>';
    }

    private function renderTagFooter(): void
    {
        ?>
        <div class="mp-post-tag-container">
            <?php
            if ($this->get_instance_value('show_badge')) {
                $this->render_badge();
            }
            if ($this->get_instance_value('show_tags')) {
                $this->renderTags();
            }
            ?>
        </div>
        <?php
    }

    private function renderTags(): void
    {
        if (!$this->get_instance_value('show_tags')) {
            return;
        }
        $hash = $this->get_instance_value('show_tag_hash') == 'yes' ? '#' : '';
        the_tags(
            '<div class="badge bg-secondary mp-post-tag" ><span class="tag-hash">' . $hash . '</span>',
            '</div><div class="badge bg-secondary mp-post-tag" ><span class="tag-hash">' . $hash . '</span>',
            '</div>'
        );
    }

    private function setTagStyle(): string
    {
        $tagBgColor = 'background-color: ' . $this->get_instance_value('tag_bg_color') . ';';
        $borderRadius = ' ' . StyleResolver::resolveBorderRadiusCSS($this->get_instance_value('tag_border_radius'));
        $margin = ' ' . StyleResolver::resolveMarginCSS($this->get_instance_value('tag_margin'));

        return ' '
            . $borderRadius
            . $tagBgColor
            . $margin
            ;
    }

    private function setTagContainerStyle(): string
    {
        $padding = StyleResolver::resolvePaddingCSS($this->get_instance_value('tag_container_padding'));
        $borderThickness = StyleResolver::resolveBorderWidthCSS($this->get_instance_value('tag_container_border_width'));
        $borderColor = StyleResolver::resolveColor('border-color', $this->get_instance_value('tag_container_border_color'));
        $borderStyle = 'border-style: solid;';
        return ' '
            . $padding
            . $borderStyle
            . $borderColor
            . $borderThickness;
    }
}