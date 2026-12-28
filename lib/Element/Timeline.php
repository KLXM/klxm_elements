<?php

namespace KLXM\Elements\Element;

use FriendsOfREDAXO\Builder\Element\AsElement;

/**
 * Timeline Element - Konfiguration
 * Vertikale Zeitlinie / Ablauf-Darstellung mit Repeater.
 */
#[AsElement('timeline', 'Timeline / Programm', icon: 'fa fa-stream', category: 'content', description: 'Zeitlinie für Meilensteine oder Programm einer Veranstaltung (Liste, Zeitstrahl, Karten, Tabelle).', version: '1.14.0', addon: 'klxm_elements')]
final class Timeline extends KlxmElement
{
    protected static function definition(): ?array
    {
        $config = \KLXM\Elements\Config::class;

        return [
            'label' => 'Timeline / Programm',
            'icon' => 'fa fa-stream',
            'description' => 'Zeitlinie für Meilensteine oder Programm einer Veranstaltung (Liste, Zeitstrahl, Karten, Tabelle).',
            'version' => '1.14.0',
            'category' => 'content',
            'field_groups' => [
                'content_tab' => [
                    'label' => 'Inhalt',
                    'icon' => 'fa-stream',
                    'fields' => ['heading', 'tag', 'intro', 'source', 'items', 'table'],
                ],
                'design_tab' => [
                    'label' => 'Design',
                    'icon' => 'fa-sliders',
                    'fields' => ['style', 'margin_top', 'program_cols', 'program_toggle', 'icon_default', 'icon_color', 'line_color'],
                ],
                'section_tab' => [
                    'label' => 'Sektion',
                    'icon' => 'fa-columns',
                    'fields' => $config::getOptionalSectionFieldNames(),
                ],
            ],

            'fields' => array_merge(
                [
                    'heading' => [
                        'type' => 'text',
                        'label' => 'Überschrift (optional)',
                    ],
                    'tag' => [
                        'type' => 'choice',
                        'label' => 'Ebene der Überschrift',
                        'choices' => [
                            'h2' => 'H2',
                            'h3' => 'H3',
                            'h4' => 'H4',
                            'p'  => 'Absatz',
                        ],
                        'default' => 'h2',
                    ],
                    'intro' => [
                        'type' => 'textarea',
                        'label' => 'Einleitung (optional)',
                    ],
                    'source' => [
                        'type' => 'choice',
                        'label' => 'Einträge',
                        'choices' => [
                            'items' => 'einzeln eingeben',
                            'table' => 'aus einer Tabelle (z. B. aus Word einfügen)',
                        ],
                        'default' => 'items',
                    ],
                    'table' => [
                        'type' => 'tinymce',
                        'profile' => 'default',
                        'label' => 'Tabelle',
                        'notice' => 'Erste Spalte: Uhrzeit. Zweite Spalte: Programmpunkt, die erste Zeile wird zum Titel. Eine Zeile ohne Uhrzeit gehört zum Eintrag davor, eine Zeile über die ganze Breite wird zur Zwischenüberschrift.',
                        'visible_if' => ['source' => 'table'],
                    ],
                    'items' => [
                        'visible_if' => ['source' => 'items'],
                        'type' => 'repeater',
                        'label' => 'Einträge',
                        'add_label' => 'Eintrag hinzufügen',
                        'view' => 'list',
                        'fields' => [
                            'date' => [
                                'type' => 'text',
                                'label' => 'Uhrzeit / Datum',
                                'notice' => 'z. B. 09:30 oder März 2024',
                                'col' => 3,
                            ],
                            'end' => [
                                'type' => 'text',
                                'label' => 'bis',
                                'notice' => 'optional',
                                'col' => 3,
                            ],
                            'title' => [
                                'type' => 'text',
                                'label' => 'Titel',
                                'required' => true,
                                'col' => 6,
                            ],
                            'kind' => [
                                'type' => 'choice',
                                'label' => 'Art',
                                'choices' => [
                                    'item' => 'Programmpunkt',
                                    'break' => 'Pause',
                                    'group' => 'Zwischenüberschrift, z. B. Tag 1',
                                ],
                                'default' => 'item',
                                'col' => 4,
                            ],
                            'speaker' => [
                                'type' => 'text',
                                'label' => 'Personen',
                                'notice' => 'z. B. Referent*in',
                                'col' => 4,
                            ],
                            'place' => [
                                'type' => 'text',
                                'label' => 'Ort / Raum',
                                'col' => 4,
                            ],
                            'text' => [
                                'type' => 'textarea',
                                'label' => 'Beschreibung (optional)',
                                'col' => 12,
                            ],
                            'content' => [
                                'type' => 'tinymce',
                                'profile' => 'default',
                                'label' => 'Text mit Formatierung (nur Programm)',
                                'col' => 12,
                            ],
                            'icon' => [
                                'type' => 'text',
                                'label' => 'UIkit-Icon (optional)',
                                'notice' => 'Name des UIkit-Icons, z.B. "star", "check", "heart", "settings"',
                                'col' => 6,
                            ],
                            'badge' => [
                                'type' => 'text',
                                'label' => 'Badge-Text (optional)',
                                'notice' => 'Kleines Label am Punkt, z.B. "Neu", "Live"',
                                'col' => 6,
                            ],
                            'highlight' => [
                                'type' => 'checkbox',
                                'label' => 'Hervorheben',
                                'notice' => 'Eintrag als besonders wichtig markieren',
                                'col' => 12,
                            ],
                        ],
                    ],
                    'style' => [
                        'type' => 'choice',
                        'label' => 'Stil',
                        'choices' => [
                            'default'    => 'Standard (Punkt + Linie)',
                            'card'       => 'Karten (uk-card-default)',
                            'alternating' => 'Alternierend (links/rechts)',
                            'program'    => 'Programm: Liste',
                            'program_line' => 'Programm: Zeitstrahl',
                            'program_cards' => 'Programm: Karten',
                            'program_table' => 'Programm: kompakte Tabelle',
                        ],
                        'default' => 'default',
                    ],
                    'margin_top' => [
                        'type' => 'choice',
                        'label' => 'Abstand davor',
                        'choices' => ['' => 'ohne', 'uk-margin-top' => 'normal', 'uk-margin-medium-top' => 'mittel', 'uk-margin-large-top' => 'groß'],
                        'default' => '',
                    ],
                    'program_cols' => [
                        'type' => 'choice',
                        'label' => 'Karten nebeneinander',
                        'choices' => ['1' => '1', '2' => '2', '3' => '3'],
                        'default' => '2',
                        'visible_if' => ['style' => 'program_cards'],
                    ],
                    'program_toggle' => [
                        'type' => 'checkbox',
                        'label' => 'Beschreibungen aufklappbar',
                        'notice' => 'Nur in den Programm-Darstellungen: zeigt zuerst Uhrzeit, Titel und Personen.',
                    ],
                    'icon_default' => [
                        'type' => 'choice',
                        'label' => 'Standard-Icon',
                        'choices' => [
                            'circle'     => 'Gefüllter Kreis',
                            'check'      => 'Häkchen',
                            'star'       => 'Stern',
                            'bolt'       => 'Blitz',
                            'none'       => 'Keins (nur Punkt)',
                        ],
                        'default' => 'circle',
                    ],
                    'icon_color' => [
                        'type' => 'choice',
                        'label' => 'Icon-/Punkt-Farbe',
                        'choices' => [
                            'primary'   => 'Primary',
                            'secondary' => 'Secondary',
                            'success'   => 'Success (grün)',
                            'warning'   => 'Warning (orange)',
                            'danger'    => 'Danger (rot)',
                            'muted'     => 'Muted',
                        ],
                        'default' => 'primary',
                    ],
                    'line_color' => [
                        'type' => 'choice',
                        'label' => 'Linien-Stil',
                        'choices' => [
                            'solid'  => 'Durchgezogen',
                            'dashed' => 'Gestrichelt',
                            'dotted' => 'Gepunktet',
                        ],
                        'default' => 'solid',
                    ],
                ],
                $config::getOptionalSectionFields()
            ),
        ];
    }
}
