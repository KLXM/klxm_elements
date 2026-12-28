<?php

namespace KLXM\Elements\Element;

use FriendsOfREDAXO\Builder\Element\Element;
use rex_path;

use function is_array;

/**
 * Base of the klxm_elements elements (builder 2).
 *
 * Each element returns its full definition (fields, field_groups, settings_modal …) from definition(); null means
 * „not available“ (e.g. no contact profile). Templates, lang files and CSS stay in elements/<key>/.
 */
abstract class KlxmElement extends Element
{
    /**
     * @return array<string, mixed>|null
     */
    abstract protected static function definition(): ?array;

    public static function path(): string
    {
        return rex_path::addon('klxm_elements', 'elements/' . static::key());
    }

    public static function available(): bool
    {
        return null !== static::definition();
    }

    public static function fields(): array
    {
        $definition = static::definition();

        return is_array($definition['fields'] ?? null) ? $definition['fields'] : [];
    }

    public static function fieldGroups(): array
    {
        $definition = static::definition();

        return is_array($definition['field_groups'] ?? null) ? $definition['field_groups'] : [];
    }

    public static function config(): array
    {
        // labels of some elements come from their lang files
        \FriendsOfREDAXO\Builder\Element\Catalog::loadLang(static::path());
        $meta = static::meta();
        $base = [
            'label' => $meta->label,
            'icon' => $meta->icon,
            'description' => $meta->description,
            'version' => $meta->version,
            'category' => $meta->category,
            'fields' => [],
        ];

        // the definition stays the single source (labels may be translated at runtime)
        return array_replace($base, static::definition() ?? []);
    }
}
