<?php

namespace KLXM\Elements\Element;

use FriendsOfREDAXO\Builder\Element\AsElement;

/**
 * Starter Galerie - Grid oder Masonry
 */
#[AsElement('starter_gallery', 'Galerie', icon: 'fa fa-th', category: 'standards', description: 'Einfache Bildergalerie mit Grid oder Masonry.', version: '1.14.0', addon: 'klxm_elements')]
final class StarterGallery extends KlxmElement
{
    protected static function definition(): ?array
    {
        $config = \KLXM\Elements\Config::class;

        return [
            'label' => 'Galerie',
            'icon' => 'fa fa-th',
            'description' => 'Einfache Bildergalerie mit Grid oder Masonry.',
            'version' => '1.14.0',
            'category' => 'standards',
            'field_groups' => [
                'content_tab' => [
                    'label' => 'Inhalt',
                    'icon' => 'fa-image',
                    'fields' => [...['headline', 'layout'], ...$config::getMediaSourceFieldNames(), 'items'],
                ],
                'layout_tab' => [
                    'label' => 'Layout',
                    'icon' => 'fa-th-large',
                    'fields' => $config::getGridFieldNames(),
                ],
                'section_tab' => [
                    'label' => 'Sektion',
                    'icon' => 'fa-columns',
                    'fields' => $config::getOptionalSectionFieldNames(),
                ],
            ],
            'fields' => array_merge([
                'headline' => [
                    'type' => 'text',
                    'label' => 'Ueberschrift',
                ],
                'layout' => [
                    'type' => 'choice',
                    'label' => 'Darstellung',
                    'choices' => [
                        'grid' => 'Grid',
                        'masonry' => 'Masonry',
                    ],
                    'default' => 'grid',
                ],
                ...$config::getMediaSourceFields(),
                'items' => [
                    'type' => 'repeater',
                    'label' => 'Bilder',
                    'visible_if' => in_array('source', $config::getMediaSourceFieldNames(), true) ? ['source' => 'items'] : [],
                    'min' => 1,
                    'add_label' => 'Bild hinzufuegen',
                    'fields' => [
                        'image' => [
                            'type' => 'be_media',
                            'label' => 'Bild',
                        ],
                        'caption' => [
                            'type' => 'text',
                            'label' => 'Bildunterschrift',
                        ],
                    ],
                ],
            ], $config::getStandardFields()),
        ];
    }
}
