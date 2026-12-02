<?php

namespace KLXM\Elements;

use rex_addon;

/**
 * YForm Content Builder - Zentrale Konfiguration
 * 
 * Stellt gemeinsame Felder und Optionen für alle Elemente bereit.
 * Ermöglicht konsistente Section-Einstellungen über alle Elemente hinweg.
 */
class Config
{
    private static ?bool $hasUikitThemeBuilder = null;
    private static ?array $themeChoices = null;
    private static ?array $backgroundOptions = null;
    private static ?array $backgroundColors = null;
    private static ?array $paddingOptions = null;
    private static ?array $containerOptions = null;
    private static ?array $shadowOptions = null;
    private static ?array $shadowIcons = null;

    /**
     * Schlanker Demo-Satz, der im Addon selbst mitgeliefert wird.
     * Alle weiteren produktiven Elemente sollen über externe Addons/Pfade kommen.
     *
     * @return array<int, string>
     */
    public static function getBundledDemoElementKeys(): array
    {
        return [
            'section',
            'starter_headline',
            'starter_text',
            'starter_media_split',
            'starter_cards',
            'divider',
        ];
    }
    
    /**
     * Prüft ob UIkit Theme Builder verfügbar ist
     */
    public static function hasThemeBuilder(): bool
    {
        if (self::$hasUikitThemeBuilder === null) {
            self::$hasUikitThemeBuilder = \FriendsOfREDAXO\Builder\Config\ThemeProviderBridge::isProviderAvailable()
                || \FriendsOfREDAXO\Builder\Config\ThemeProviderBridge::getThemeChoices() !== [];
        }
        return self::$hasUikitThemeBuilder;
    }
    
    /**
     * Liefert die Theme-Auswahl Optionen
     */
    public static function getThemeChoices(): array
    {
        if (self::$themeChoices === null) {
            self::$themeChoices = ['' => '-- Automatisch (Domain) --'];
            if (self::hasThemeBuilder()) {
                self::$themeChoices = array_merge(self::$themeChoices, \FriendsOfREDAXO\Builder\Config\ThemeProviderBridge::getThemeChoices());
            }
        }
        return self::$themeChoices;
    }
    
    /**
     * Zusätzliche Optionen des Projekts, derselbe Extension Point wie im Builder.
     *
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    private static function projectOptions(string $type, array $options): array
    {
        $result = \rex_extension::registerPoint(new \rex_extension_point('BUILDER_FRAMEWORK_OPTIONS', $options, ['framework' => 'uikit', 'option_type' => $type]));

        return is_array($result) ? $result : $options;
    }

    /**
     * Liefert die Hintergrund-Optionen (für choice)
     */
    public static function getBackgroundChoices(): array
    {
        if (self::$backgroundOptions === null) {
            self::$backgroundOptions = [
                '' => 'Keine',
                'uk-background-default' => 'Default (Weiß)',
                'uk-background-muted' => 'Muted (Grau)',
                'uk-background-primary' => 'Primary',
                'uk-background-secondary' => 'Secondary'
            ];
            
            if (self::hasThemeBuilder()) {
                $themeBackgrounds = \FriendsOfREDAXO\Builder\Config\ThemeProviderBridge::getBackgroundOptions('uikit');
                if (!empty($themeBackgrounds)) {
                    self::$backgroundOptions = ['' => 'Keine'];
                    foreach ($themeBackgrounds as $class => $data) {
                        self::$backgroundOptions[$class] = $data['label'] ?? ucfirst(str_replace('uk-background-', '', $class));
                    }
                }
            }
            self::$backgroundOptions = self::projectOptions('backgrounds', self::$backgroundOptions);
        }
        return self::$backgroundOptions;
    }
    
    /**
     * Liefert die Hintergrund-Farben (für color_swatches)
     */
    public static function getBackgroundColors(): array
    {
        if (self::$backgroundColors === null) {
            self::$backgroundColors = [
                '' => ['color' => 'transparent', 'label' => 'Keine'],
                'uk-background-default' => ['color' => '#ffffff', 'label' => 'Default (Weiß)'],
                'uk-background-muted' => ['color' => '#f8f8f8', 'label' => 'Muted (Grau)'],
                'uk-background-primary' => ['color' => '#1e87f0', 'label' => 'Primary'],
                'uk-background-secondary' => ['color' => '#222222', 'label' => 'Secondary']
            ];
            
            if (self::hasThemeBuilder()) {
                $themeBackgrounds = \FriendsOfREDAXO\Builder\Config\ThemeProviderBridge::getBackgroundOptions('uikit');
                if (!empty($themeBackgrounds)) {
                    self::$backgroundColors = ['' => ['color' => 'transparent', 'label' => 'Keine']];
                    foreach ($themeBackgrounds as $class => $data) {
                        self::$backgroundColors[$class] = $data;
                    }
                }
            }
            self::$backgroundColors = self::projectOptions('background_colors', self::$backgroundColors);
        }
        return self::$backgroundColors;
    }
    
    /** Sammlungen und Sortierung kommen aus MediaPlace (ab 3.4.0) */
    public static function hasMediaCollections(): bool
    {
        return \rex_addon::get('mediaplace')->isAvailable() && class_exists(\FriendsOfRedaxo\Mediaplace\MediaCollection::class);
    }

    /**
     * Felder einer Galerie: Quelle (einzeln oder Sammlung) und Sortierung. Ohne MediaPlace leer.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getMediaSourceFields(string $label = 'Bilder', string $notice = 'Alle Bilder und Videos der Sammlung. Kommt in MediaPlace etwas dazu oder weg, ändert sich die Galerie sofort mit. ALT-Texte und Titel stammen aus MediaPlace.'): array
    {
        if (!self::hasMediaCollections()) {
            return [];
        }
        $fields = [];
        if (\FriendsOfRedaxo\Mediaplace\MediaCollection::isAvailable()) {
            $fields['source'] = [
                'type' => 'choice',
                'label' => $label,
                'choices' => ['items' => 'einzeln auswählen', 'collection' => 'Sammlung aus MediaPlace'],
                'default' => 'items',
                'col' => 6,
            ];
        }
        $fields['sort'] = [
            'type' => 'choice',
            'label' => 'Sortierung',
            'choices' => \FriendsOfRedaxo\Mediaplace\MediaCollection::sortChoices('wie ausgewählt (Sammlung: nach Titel)'),
            'default' => '',
            'col' => 6,
        ];
        if (isset($fields['source'])) {
            $fields['collection'] = [
                'type' => 'choice',
                'label' => 'Sammlung',
                'choices' => \FriendsOfRedaxo\Mediaplace\MediaCollection::choices(),
                'default' => '',
                'notice' => $notice,
                'visible_if' => ['source' => 'collection'],
            ];
        }

        return $fields;
    }

    /** @return list<string> */
    public static function getMediaSourceFieldNames(): array
    {
        return array_keys(self::getMediaSourceFields());
    }

    /**
     * Felder für Downloads eines Eintrags aus einer Sammlung (z. B. im Akkordeon), zusätzlich zur Einzelauswahl.
     * Ohne MediaPlace-Sammlungen leer.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getCollectionAttachmentFields(string $prefix = 'downloads'): array
    {
        if (!self::hasMediaCollections() || !\FriendsOfRedaxo\Mediaplace\MediaCollection::isAvailable()) {
            return [];
        }

        return [
            $prefix . '_collection' => [
                'type' => 'choice',
                'label' => 'Downloads aus einer Sammlung (optional)',
                'choices' => \FriendsOfRedaxo\Mediaplace\MediaCollection::choices('keine'),
                'default' => '',
                'notice' => 'Alle Dateien der Sammlung, nach den einzeln gewählten. Kommt in MediaPlace etwas dazu oder weg, ändert sich die Liste sofort mit.',
            ],
            $prefix . '_sort' => [
                'type' => 'choice',
                'label' => 'Sortierung der Sammlung',
                'choices' => \FriendsOfRedaxo\Mediaplace\MediaCollection::sortChoices('nach Titel'),
                'default' => '',
            ],
        ];
    }

    /**
     * Dateien einer Sammlung für einen Eintrag (Felder aus getCollectionAttachmentFields()), leer ohne Sammlung.
     *
     * @return list<string>
     */
    public static function collectionFiles(array $item, string $prefix = 'downloads', array $types = []): array
    {
        $id = (int) ($item[$prefix . '_collection'] ?? 0);
        if ($id < 1 || !self::hasMediaCollections()) {
            return [];
        }

        return \FriendsOfRedaxo\Mediaplace\MediaCollection::files($id, (string) ($item[$prefix . '_sort'] ?? ''), $types);
    }

    /**
     * Einträge einer Galerie aus der Sammlung holen bzw. sortieren.
     *
     * @param list<mixed> $items
     * @return list<mixed>
     */
    public static function resolveMediaItems(array $elementData, array $items, string $mediaField, array $types = ['image', 'video']): array
    {
        $sort = (string) ($elementData['sort'] ?? '');
        $fromCollection = 'collection' === ($elementData['source'] ?? '');
        if (!self::hasMediaCollections()) {
            return $fromCollection ? [] : $items;
        }
        if ($fromCollection) {
            return array_map(
                static fn (string $file): array => [$mediaField => $file],
                \FriendsOfRedaxo\Mediaplace\MediaCollection::files((int) ($elementData['collection'] ?? 0), $sort, $types),
            );
        }
        if ('' === $sort) {
            return $items;
        }

        // Jede Datei kann mehrfach vorkommen: Einträge je Datei in ihrer Reihenfolge behalten
        $byFile = [];
        $rest = [];
        foreach ($items as $item) {
            $file = is_array($item) ? ($item[$mediaField] ?? '') : '';
            $file = is_array($file) ? ($file['value'] ?? reset($file)) : $file;
            if (is_string($file) && '' !== $file) {
                $byFile[$file][] = $item;
            } else {
                $rest[] = $item;
            }
        }
        $sorted = [];
        foreach (\FriendsOfRedaxo\Mediaplace\MediaCollection::sort(array_map('strval', array_keys($byFile)), $sort) as $file) {
            array_push($sorted, ...$byFile[$file]);
        }

        return array_merge($sorted, $rest);
    }

    /**
     * Liefert die Padding-Optionen
     */
    public static function getPaddingOptions(): array
    {
        if (self::$paddingOptions === null) {
            self::$paddingOptions = [
                '' => 'Standard',
                'uk-padding-remove' => 'Keine Füllung',
                'uk-padding-small' => 'Klein',
                'uk-padding' => 'Mittel',
                'uk-padding-large' => 'Groß'
            ];
        }
        return self::$paddingOptions;
    }
    
    /**
     * Liefert die Container-Breiten Optionen
     */
    public static function getContainerOptions(): array
    {
        if (self::$containerOptions === null) {
            self::$containerOptions = [
                'uk-container' => 'Standard',
                'uk-container uk-container-xsmall' => 'Extra schmal',
                'uk-container uk-container-small' => 'Schmal',
                'uk-container uk-container-large' => 'Weit',
                'uk-container uk-container-xlarge' => 'Extra weit',
                'uk-container uk-container-expand' => 'Maximale Breite',
                '' => 'Volle Breite (kein Container)'
            ];
        }
        return self::$containerOptions;
    }
    
    /**
     * Liefert die Schatten-Optionen
     */
    public static function getShadowOptions(): array
    {
        if (self::$shadowOptions === null) {
            self::$shadowOptions = [
                '' => 'Kein Schatten',
                'uk-box-shadow-small' => 'Klein',
                'uk-box-shadow-medium' => 'Mittel',
                'uk-box-shadow-large' => 'Groß',
                'uk-box-shadow-xlarge' => 'Extra Groß',
                'uk-card-hover' => 'Nur bei Hover'
            ];
        }
        return self::$shadowOptions;
    }
    
    /**
     * Liefert die Schatten-Icons für Selectpicker
     */
    public static function getShadowIcons(): array
    {
        if (self::$shadowIcons === null) {
            self::$shadowIcons = [
                '' => '<svg width="24" height="18" viewBox="0 0 24 18" style="vertical-align:middle;margin-right:6px;"><rect x="2" y="2" width="20" height="14" fill="#fff" stroke="#ccc" rx="2"/></svg>',
                'uk-box-shadow-small' => '<svg width="24" height="18" viewBox="0 0 24 18" style="vertical-align:middle;margin-right:6px;"><rect x="3" y="3" width="20" height="14" fill="#e0e0e0" rx="2"/><rect x="1" y="1" width="20" height="14" fill="#fff" stroke="#ccc" rx="2"/></svg>',
                'uk-box-shadow-medium' => '<svg width="24" height="18" viewBox="0 0 24 18" style="vertical-align:middle;margin-right:6px;"><rect x="4" y="4" width="20" height="14" fill="#ccc" rx="2"/><rect x="1" y="1" width="20" height="14" fill="#fff" stroke="#bbb" rx="2"/></svg>',
                'uk-box-shadow-large' => '<svg width="24" height="18" viewBox="0 0 24 18" style="vertical-align:middle;margin-right:6px;"><rect x="5" y="5" width="20" height="14" fill="#aaa" rx="2"/><rect x="1" y="1" width="20" height="14" fill="#fff" stroke="#999" rx="2"/></svg>',
                'uk-box-shadow-xlarge' => '<svg width="24" height="18" viewBox="0 0 24 18" style="vertical-align:middle;margin-right:6px;"><rect x="6" y="6" width="20" height="14" fill="#888" rx="2"/><rect x="1" y="1" width="20" height="14" fill="#fff" stroke="#777" rx="2"/></svg>',
                'uk-card-hover' => '<svg width="24" height="18" viewBox="0 0 24 18" style="vertical-align:middle;margin-right:6px;"><rect x="2" y="2" width="20" height="14" fill="#fff" stroke="#ccc" rx="2" stroke-dasharray="2,2"/><text x="12" y="12" font-size="8" text-anchor="middle" fill="#999">↑</text></svg>'
            ];
        }
        return self::$shadowIcons;
    }
    
    /**
     * Liefert die Standard Section-Felder
     * Können in jedem Element verwendet werden
     */
    public static function getSectionFields(): array
    {
        return [
            'section_bg' => [
                'type' => 'choice',
                'label' => 'Sektions-Hintergrund',
                'choices' => self::getBackgroundChoices(),
                'choice_colors' => self::getBackgroundColors(),
                'selectpicker' => true,
                'default' => '',
                'visible_if' => [
                    'enable_section' => [true, 1, '1'],
                ],
            ],
            'section_bg_image' => [
                'type' => 'be_media',
                'label' => 'Sektions-Hintergrund (Bild/Video)',
                'notice' => 'Hintergrundbild oder -video (MP4, WebM). Video wird automatisch mit Autoplay und Loop abgespielt.',
                'visible_if' => [
                    'enable_section' => [true, 1, '1'],
                ],
            ],
            'section_padding' => [
                'type' => 'choice',
                'label' => 'Sektions-Padding',
                'choices' => self::getPaddingOptions(),
                'default' => '',
                'visible_if' => [
                    'enable_section' => [true, 1, '1'],
                ],
            ],
            'container_width' => [
                'type' => 'choice',
                'label' => 'Container-Breite',
                'choices' => self::getContainerOptions(),
                'default' => 'uk-container',
                'visible_if' => [
                    'enable_container' => [true, 1, '1'],
                ],
            ],
            'section_light' => [
                'type' => 'checkbox',
                'label' => 'Heller Text (uk-light)',
                'notice' => 'Aktiviert uk-light Klasse für Text auf dunklem Hintergrund',
                'visible_if' => [
                    'enable_section' => [true, 1, '1'],
                ],
            ]
        ];
    }
    
    /**
     * Liefert die Section-Feldnamen für settings_modal
     */
    public static function getSectionFieldNames(): array
    {
        return ['section_bg', 'section_bg_image', 'section_padding', 'container_width', 'section_light'];
    }

    /**
     * Liefert optionale Wrapper-Control-Felder (Section/Container)
     */
    public static function getWrapperControlFields(array $overrides = []): array
    {
        $fields = [
            'enable_section' => [
                'type' => 'checkbox',
                'label' => 'Sektion aktivieren',
                'default' => true,
                'notice' => 'Steuert, ob dieses Element eine eigene Section-Ausgabe rendert.',
            ],
            'enable_container' => [
                'type' => 'checkbox',
                'label' => 'Container aktivieren',
                'default' => true,
                'notice' => 'Steuert, ob dieses Element einen eigenen Container rendert.',
            ],
        ];

        foreach ($overrides as $fieldName => $fieldOverrides) {
            if (isset($fields[$fieldName]) && is_array($fieldOverrides)) {
                $fields[$fieldName] = array_merge($fields[$fieldName], $fieldOverrides);
            }
        }

        return $fields;
    }

    /**
     * Liefert die Feldnamen der Wrapper-Control-Felder
     */
    public static function getWrapperControlFieldNames(): array
    {
        return array_keys(self::getWrapperControlFields());
    }

    /**
     * Liefert die kombinierten Feldnamen aus Wrapper + Section
     */
    public static function getOptionalSectionFieldNames(): array
    {
        return array_merge(self::getWrapperControlFieldNames(), self::getSectionFieldNames());
    }

    /**
     * Liefert kombinierte Felder aus Wrapper + Section
     */
    public static function getOptionalSectionFields(array $wrapperOverrides = []): array
    {
        return array_merge(self::getWrapperControlFields($wrapperOverrides), self::getSectionFields());
    }

    /**
     * Liefert Standard Grid-Spalten Optionen
     */
    public static function getColumnOptions(string $device = 'desktop'): array
    {
        switch ($device) {
            case 'mobile':
                return [
                    '1' => '1 Spalte',
                    '2' => '2 Spalten'
                ];
            case 'tablet':
                return [
                    '1' => '1 Spalte',
                    '2' => '2 Spalten',
                    '3' => '3 Spalten',
                    '4' => '4 Spalten'
                ];
            default: // desktop
                return [
                    '1' => '1 Spalte (100%)',
                    '2' => '2 Spalten',
                    '3' => '3 Spalten',
                    '4' => '4 Spalten',
                    '5' => '5 Spalten',
                    '6' => '6 Spalten'
                ];
        }
    }
    
    /**
     * Liefert Grid-Gap Optionen
     */
    public static function getGapOptions(): array
    {
        return [
            'collapse' => 'Kein Abstand',
            'small' => 'Klein (15px)',
            'medium' => 'Mittel (30px)',
            'large' => 'Groß (40px)'
        ];
    }
    
    /**
     * Liefert die Standard Grid-Felder für Repeater-Elemente
     */
    public static function getGridFields(): array
    {
        return [
            'columns' => [
                'type' => 'choice',
                'label' => 'Spalten (Desktop)',
                'choices' => self::getColumnOptions('desktop'),
                'default' => '3'
            ],
            'columns_tablet' => [
                'type' => 'choice',
                'label' => 'Spalten (Tablet)',
                'choices' => self::getColumnOptions('tablet'),
                'default' => '2'
            ],
            'columns_mobile' => [
                'type' => 'choice',
                'label' => 'Spalten (Mobile)',
                'choices' => self::getColumnOptions('mobile'),
                'default' => '1'
            ],
            'gap' => [
                'type' => 'choice',
                'label' => 'Abstand zwischen Elementen',
                'choices' => self::getGapOptions(),
                'default' => 'medium'
            ]
        ];
    }
    
    /**
     * Liefert die Grid-Feldnamen für settings_modal
     */
    public static function getGridFieldNames(): array
    {
        return ['columns', 'columns_tablet', 'columns_mobile', 'gap'];
    }
    
    /**
     * Kombiniert Section- und Grid-Felder
     * Praktisch für settings_modal arrays
     */
    public static function getSettingsModalFields(array $additionalFields = []): array
    {
        $fields = [];
        
        // Grid-Felder
        $fields = array_merge($fields, self::getGridFieldNames());

        // Wrapper-Steuerung früh einblenden, damit Layout-Optionen und
        // deren visible_if-Abhängigkeiten im Modal direkt verfügbar sind.
        $fields = array_merge($fields, self::getWrapperControlFieldNames());
        
        // Zusätzliche Element-spezifische Felder
        $fields = array_merge($fields, $additionalFields);
        
        // Section-Felder am Ende
        $fields = array_merge($fields, self::getSectionFieldNames());
        
        return $fields;
    }
    
    /**
     * Liefert alle Standard-Konfigurationsfelder
     * Kombiniert Grid und Section Felder
     * Theme wird auf YForm-Feldebene definiert
     */
    public static function getStandardFields(array $additionalFields = []): array
    {
        $fields = [];
        
        // Grid-Felder
        $fields = array_merge($fields, self::getGridFields());
        
        // Zusätzliche Felder
        $fields = array_merge($fields, $additionalFields);
        
        // Section-Felder
        $fields = array_merge($fields, self::getSectionFields());
        
        return $fields;
    }
    
    /**
     * Liefert Link-Felder für Cards, Downloads etc.
     */
    public static function getLinkFields(): array
    {
        return [
            'link_type' => [
                'type' => 'choice',
                'label' => 'Link',
                'choices' => [
                    '' => 'Kein Link',
                    'external' => 'Externe URL',
                    'internal' => 'Interne Seite',
                    'download' => 'Download'
                ],
                'default' => ''
            ],
            'link_url' => [
                'type' => 'text',
                'label' => 'Externe URL'
            ],
            'link_internal' => [
                'type' => 'be_link',
                'label' => 'Interne Seite'
            ],
            'link_text' => [
                'type' => 'text',
                'label' => 'Link Text',
                'default' => 'Mehr erfahren'
            ],
            'link_target' => [
                'type' => 'choice',
                'label' => 'Link öffnen in',
                'choices' => [
                    '' => 'Gleiches Fenster',
                    '_blank' => 'Neues Fenster/Tab'
                ],
                'default' => ''
            ]
        ];
    }
    
    /**
     * Liefert die Link-Feldnamen
     */
    public static function getLinkFieldNames(): array
    {
        return ['link_type', 'link_url', 'link_internal', 'link_text', 'link_target'];
    }
}
