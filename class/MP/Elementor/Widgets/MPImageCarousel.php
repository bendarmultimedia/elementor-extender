<?php
namespace App\MP\Elementor\Widgets;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use App\MP\ElementorExtenderPlugin;
use Elementor\Control_Media;
use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;
use Elementor\Plugin;
use Elementor\Utils;
use Elementor\Widget_Image_Carousel;

/**
 * Elementor image box widget.
 *
 * Elementor widget that displays an image, a headline and a text.
 *
 * @since 1.0.0
 */
class MPImageCarousel extends Widget_Image_Carousel
{
    private const URL_SEPARATOR = "|";

    private ?string $textDomain;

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
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name(): string
    {
        return 'image-carousel';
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
        return __('Image carousel with links', $this->textDomain) . '<span class="logo-mp-icon"></span>';
    }

    public function get_categories(): array
    {
        return [ 'basic', 'pro-elements', 'mp-elementor-extender' ];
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
        return 'eicon-media-carousel';
    }

    public function get_keywords(): array
    {
        return [ 'media', 'carousel', 'image', 'video', 'lightbox', 'multiprojekt', 'mp' ];
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $lazyload = 'yes' === $settings['lazyload'];

        if ( empty( $settings['carousel'] ) ) {
            return;
        }

        $slides = [];

        foreach ( $settings['carousel'] as $index => $attachment ) {
            $image_url = Group_Control_Image_Size::get_attachment_image_src( $attachment['id'], 'thumbnail', $settings );

            if ( ! $image_url && isset( $attachment['url'] ) ) {
                $image_url = $attachment['url'];
            }

            if ( $lazyload ) {
                $image_html = '<img class="swiper-slide-image swiper-lazy" data-src="' . esc_attr( $image_url ) . '" alt="' . esc_attr( Control_Media::get_image_alt( $attachment ) ) . '" />';
            } else {
                $image_html = '<img class="swiper-slide-image" src="' . esc_attr( $image_url ) . '" alt="' . esc_attr( Control_Media::get_image_alt( $attachment ) ) . '" />';
            }

            $link_tag = '';

            $link = $this->get_link_url( $attachment, $settings );

            if ( $link ) {
                $link_key = 'link_' . $index;
                $url = $this->getProperURL($link['url'], $index);
                $link['url'] = $url;
                $this->add_lightbox_data_attributes( $link_key, $attachment['id'], $settings['open_lightbox'], $this->get_id() );

                if ( Plugin::$instance->editor->is_edit_mode() ) {
                    $this->add_render_attribute( $link_key, [
                        'class' => 'elementor-clickable',
                    ] );
                }

                $this->add_link_attributes( $link_key, $link );

                $link_tag = '<a ' . $this->get_render_attribute_string( $link_key ) . ' rel="nofollow" target="_blank">';
            }

            $image_caption = $this->get_image_caption( $attachment );

            $slide_count = $index + 1;
            $slide_setting_key = 'swiper_slide_' . $index;

            $this->add_render_attribute( $slide_setting_key, [
                'class' => 'swiper-slide',
                'role' => 'group',
                'aria-roledescription' => 'slide',
                'aria-label' => sprintf(
                /* translators: 1: Slide count, 2: Total slides count. */
                    esc_html__( '%1$s of %2$s', 'elementor' ),
                    $slide_count,
                    count( $settings['carousel'] )
                ),
            ] );

            $slide_html = '<div ' . $this->get_render_attribute_string( $slide_setting_key ) . '>' . $link_tag . '<figure class="swiper-slide-inner">' . $image_html;

            if ( $lazyload ) {
                $slide_html .= '<div class="swiper-lazy-preloader"></div>';
            }

            if ( ! empty( $image_caption ) ) {
                $slide_html .= '<figcaption class="elementor-image-carousel-caption">' . wp_kses_post( $image_caption ) . '</figcaption>';
            }

            $slide_html .= '</figure>';

            if ( $link ) {
                $slide_html .= '</a>';
            }

            $slide_html .= '</div>';

            $slides[] = $slide_html;

        }

        if ( empty( $slides ) ) {
            return;
        }

        $swiper_class = Plugin::$instance->experiments->is_feature_active( 'e_swiper_latest' ) ? 'swiper' : 'swiper-container';
        $has_autoplay_enabled = 'yes' === $this->get_settings_for_display( 'autoplay' );

        $this->add_render_attribute( [
            'carousel' => [
                'class' => 'elementor-image-carousel swiper-wrapper',
                'aria-live' => $has_autoplay_enabled ? 'off' : 'polite',
            ],
            'carousel-wrapper' => [
                'class' => 'elementor-image-carousel-wrapper ' . $swiper_class,
                'dir' => $settings['direction'],
            ],
        ] );

        $show_dots = ( in_array( $settings['navigation'], [ 'dots', 'both' ] ) );
        $show_arrows = ( in_array( $settings['navigation'], [ 'arrows', 'both' ] ) );

        if ( 'yes' === $settings['image_stretch'] ) {
            $this->add_render_attribute( 'carousel', 'class', 'swiper-image-stretch' );
        }

        $slides_count = count( $settings['carousel'] );
        ?>
        <div <?php $this->print_render_attribute_string( 'carousel-wrapper' ); ?>>
            <div <?php $this->print_render_attribute_string( 'carousel' ); ?>>
                <?php // PHPCS - $slides contains the slides content, all the relevent content is escaped above. ?>
                <?php echo implode( '', $slides ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
            <?php if ( 1 < $slides_count ) : ?>
                <?php if ( $show_arrows ) : ?>
                    <div class="elementor-swiper-button elementor-swiper-button-prev" role="button" tabindex="0">
                        <?php $this->render_swiper_button( 'previous' ); ?>
                    </div>
                    <div class="elementor-swiper-button elementor-swiper-button-next" role="button" tabindex="0">
                        <?php $this->render_swiper_button( 'next' ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( $show_dots ) : ?>
                    <div class="swiper-pagination"></div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php
    }

    private function render_swiper_button( $type ) {
        $direction = 'next' === $type ? 'right' : 'left';
        $icon_settings = $this->get_settings_for_display( 'navigation_' . $type . '_icon' );

        if ( empty( $icon_settings['value'] ) ) {
            $icon_settings = [
                'library' => 'eicons',
                'value' => 'eicon-chevron-' . $direction,
            ];
        }

        Icons_Manager::render_icon( $icon_settings, [ 'aria-hidden' => 'true' ] );
    }
    private function get_link_url( $attachment, $instance )
    {
        if ('none' === $instance['link_to']) {
            return false;
        }

        if ('custom' === $instance['link_to']) {
            if (empty($instance['link']['url'])) {
                return false;
            }

            return $instance['link'];
        }

        return [
            'url' => wp_get_attachment_url($attachment['id']),
        ];
    }

    private function get_image_caption( $attachment ) {
        $caption_type = $this->get_settings_for_display( 'caption_type' );

        if ( empty( $caption_type ) ) {
            return '';
        }

        $attachment_post = get_post( $attachment['id'] );

        if ( 'caption' === $caption_type ) {
            return $attachment_post->post_excerpt;
        }

        if ( 'title' === $caption_type ) {
            return $attachment_post->post_title;
        }

        return $attachment_post->post_content;
    }

    private function getUrlsTable(int $index): array
    {
        $link_key = 'link_' . $index;
        return explode(self::URL_SEPARATOR, $this->get_render_attribute_string($link_key));
    }

    public function get_script_depends(): array
    {
        return [ 'jquery', 'swiper' ];
    }

    private function getProperURL(mixed $url, int|string $index): string
    {
        $urls = explode(self::URL_SEPARATOR, $url);
        return (isset($urls[$index])) ? $urls[$index] : '';
    }


}

