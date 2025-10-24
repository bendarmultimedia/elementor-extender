<?php

namespace App\MP\Elementor\Skins\Trait;

use App\MP\Elementor\StyleResolver;

trait BaseSkinTrait
{
    protected string $additionalCSS = '';
    protected function _register_controls_actions(): void
    {
        $widget_name = $this->parent->get_name();
//        Disabled because of hard-coded widget name
//        parent::_register_controls_actions();

        add_action( 'elementor/element/' . $widget_name . '/section_layout/before_section_end', [ $this, 'register_controls' ] );
        add_action( 'elementor/element/' . $widget_name . '/section_query/after_section_end', [ $this, 'register_style_sections' ] );
        add_action( 'elementor/element/' . $widget_name . '/cards_section_design_image/before_section_end', [ $this, 'register_additional_design_image_controls' ] );
    }

    public function setTextDomain(string $textDomain): void
    {
        $this->textDomain = $textDomain;
    }
    public function getParentCSSClass(?bool $trimDot = false): string
    {
        return $trimDot
            ? 'elementor-element-' . $this->parent->get_id()
            : '.elementor-element-' . $this->parent->get_id();
    }

    private function renderStyles(): void
    {
        $parentClass = $this->getParentCSSClass();
        $style =
            $parentClass . " .box-pagination-footer .page-numbers:not(.dots) {
                display: inline-block;
            }
            "
            . $parentClass . " a.elementor-post {
            display: block;
            }
            "
            . $parentClass . " .elementor-post__card .mp-post-tag-container {
            ". $this->setTagContainerStyle() ."
            }
            "
            . $parentClass ." .elementor-post__card .mp-post-tag-container .mp-post-tag {
            ". $this->setTagStyle() ."
            }
            "
            . $parentClass ." .elementor-post__thumbnail {
            ". $this->setThumbnailStyle() ."
            }
            "
            . $parentClass ." .elementor-post__thumbnail__link {
            ". $this->setThumbnailLinkStyle() ."
            }
        " . $this->additionalCSS;
        if ($this->checkBoxFooter()) {
            $style .= $this->wrapPaginationStyle();
        }

        echo "<style id='".$this->getParentNameWithId()."-style'>" . $style . "</style>";
    }

    private function setThumbnailStyle(): string
    {
//        $transform = '--webkit-transform: scale(1.2); transform: scale(1.2);';
        $position = '    top: 0px; left: 0; position: absolute;';

        return ' '
//            . $position
            ;
    }
    private function setThumbnailLinkStyle(): string
    {
        $overflow = 'overflow:hidden;';
        $position = 'position: relative;';
        $dimension = 'height: 51vh;';

        return ' '
//            . $overflow
//            . $position
//            . $dimension
            ;
    }

    protected function additionalStyle(string $selector, string $style, ?bool $forParent = false): void
    {
        $parentClass = $this->getParentCSSClass();
        $parentClass = ($forParent) ? $parentClass : $parentClass . ' ';
        $style = StyleResolver::resolveCSSString($style);
        $this->additionalCSS .= " $parentClass$selector {
                $style
        }";
    }

    public function getParentNameWithId():string
    {
        return $this->parent->get_name() . '-' . $this->parent->get_id();
    }
}