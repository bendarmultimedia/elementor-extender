<?php

namespace App\MP\Elementor\Widgets\Trait;

use App\MP\Elementor\StyleResolver;

trait StyledWidgetTrait
{
    protected $additionalCSS;
    public function getContainerCSSClass(?bool $trimDot = false): string
    {
        return $trimDot
            ? 'elementor-element-' . $this->get_id()
            : '.elementor-element-' . $this->get_id();
    }

    private function renderStyles(): void
    {
        $parentClass = $this->getContainerCSSClass();
        $style =
            $parentClass . " .box-pagination-footer .page-numbers:not(.dots) {
                display: inline-block;
            }
            ". $this->additionalCSS;

        echo "<style id='".$this->getContainerCSSClass()."-widget-style'>" . $style . "</style>";
    }

    protected function additionalStyle(string $selector, string $style): void
    {
        $parentClass = $this->getContainerCSSClass();
        $style = StyleResolver::resolveCSSString($style);
        $this->additionalCSS .= " $parentClass $selector {
                $style
        }";
    }
}