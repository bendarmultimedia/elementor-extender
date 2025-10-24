<?php

namespace App\MP\Elementor;

class StyleResolver
{
    public static function resolveMarginCSS(?array $options): string
    {
        return self::resolveMultiDimensions('margin', $options);
    }
    public static function resolvePaddingCSS(?array $options): string
    {
        return self::resolveMultiDimensions('padding', $options);
    }
    public static function resolveBorderRadiusCSS(?array $options): string
    {
        return self::resolveMultiDimensions('border-radius', $options);
    }
    public static function resolveBorderWidthCSS(?array $options): string
    {
        return self::resolveMultiDimensions('border-width', $options);
    }
    public static function resolveMultiDimensions(string $style, ?array $options = null): string
    {
        return (
        (isset($options['top']) && isset($options['right']) && isset($options['bottom']) && isset($options['left']))
        && ($options['top'] > 0 && $options['right'] > 0 && $options['bottom'] > 0 && $options['left'] > 0)
        )
            ? $style . ": "
                . $options['top'] . $options['unit'] . ' '
                . $options['right'] . $options['unit'] . ' '
                . $options['bottom'] . $options['unit'] . ' '
                . $options['left'] . $options['unit'] . ';'
            : $style . ": 0;";
    }

    public static function resolveColor(string $style, ?string $color = ''): string
    {
        return strlen($color) > 0 ? "$style: $color;" : "rgba(0,0,0,0);";
    }

    public static function resolveBorderStyle(string $borderThickness): string
    {
        return strlen($borderThickness) > 2 ? 'border-style: solid;': 'border-style:none';
    }

    public static function resolveCSSString(string $style): string
    {
        $style = ($style[0] == '{') ? ltrim($style, '{') : $style;
        $style = ($style[strlen($style)-1] == '}') ? rtrim($style, '}') : $style;

        return $style;
    }
}
