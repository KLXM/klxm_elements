<?php

use KLXM\Elements\AddonSettings;

if (!rex_addon::get('builder')->isAvailable() || !class_exists(\FriendsOfREDAXO\Builder\Element\Catalog::class)) {
    return;
}

require_once rex_path::addon('builder', 'lib/config/ThemeProviderBridge.php');

// Elements as classes (builder 2); templates, lang files and CSS stay in elements/<key>/
\FriendsOfREDAXO\Builder\Element\Catalog::register(
    \KLXM\Elements\Element\Accordion::class,
    \KLXM\Elements\Element\Cards::class,
    \KLXM\Elements\Element\ContactPicker::class,
    \KLXM\Elements\Element\Countdown::class,
    \KLXM\Elements\Element\Doform2026::class,
    \KLXM\Elements\Element\Downloads::class,
    \KLXM\Elements\Element\FeatureGrid::class,
    \KLXM\Elements\Element\Gallery::class,
    \KLXM\Elements\Element\Headline::class,
    \KLXM\Elements\Element\HeroBanner::class,
    \KLXM\Elements\Element\MediaText::class,
    \KLXM\Elements\Element\MovingTiles::class,
    \KLXM\Elements\Element\Slideshow::class,
    \KLXM\Elements\Element\StarterCallout::class,
    \KLXM\Elements\Element\StarterGallery::class,
    \KLXM\Elements\Element\Testimonial::class,
    \KLXM\Elements\Element\Timeline::class,
);

$registerForNames = static function (string $name, callable $callable): void {
    rex_extension::register($name, $callable, rex_extension::EARLY);
};

 $registerForNames(
    'BUILDER_ELEMENT_MODE',
    static function (rex_extension_point $ep): string {
        return AddonSettings::getElementMode();
    }
);

 $registerForNames(
    'BUILDER_MEDIA_TYPE_PRESETS',
    static function (rex_extension_point $ep): array {
        $presets = (array) $ep->getSubject();

        $klxmPresets = [
            'klxm_card_16_9' => [
                'ratio' => '16_9',
                'mode' => 'focuspoint',
                'widths' => [400, 800, 1200, 1600, 2000, 2400, 3200],
                'default_width' => 1200,
            ],
            'klxm_card_21_9' => [
                'ratio' => '21_9',
                'mode' => 'focuspoint',
                'widths' => [400, 800, 1200, 1600, 2000, 2400, 3200],
                'default_width' => 1200,
            ],
            'klxm_card_4_3' => [
                'ratio' => '4_3',
                'mode' => 'focuspoint',
                'widths' => [400, 800, 1200, 1600, 2000, 2400, 3200],
                'default_width' => 1200,
            ],
            'klxm_card_1_1' => [
                'ratio' => '1_1',
                'mode' => 'focuspoint',
                'widths' => [200, 400, 600, 800, 1200, 1600, 2000, 2400, 3200],
                'default_width' => 400,
            ],
            'klxm_card_3_2' => [
                'ratio' => '3_2',
                'mode' => 'focuspoint',
                'widths' => [400, 800, 1200, 1600, 2000, 2400, 3200],
                'default_width' => 1200,
            ],
            'klxm_card_3_4' => [
                'ratio' => '3_4',
                'mode' => 'focuspoint',
                'widths' => [400, 800, 1200, 1600, 2000, 2400, 3200],
                'default_width' => 1200,
            ],
            'klxm_card_original' => [
                'ratio' => 'original',
                'mode' => 'resize',
                'widths' => [400, 800, 1200, 1600, 2000, 2400, 3200],
                'default_width' => 1200,
            ],
            'klxm_content_full' => [
                'ratio' => 'original',
                'mode' => 'resize',
                'widths' => [768, 1200, 1600, 1920],
                'default_width' => 1920,
            ],
        ];

        return array_merge($presets, $klxmPresets);
    }
);
