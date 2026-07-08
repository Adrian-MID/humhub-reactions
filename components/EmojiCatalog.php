<?php

namespace humhub\modules\humhubreactions\components;

use humhub\libs\EmojiMap;
use Yii;

class EmojiCatalog
{
    private const DATA_PATH = '@npm/unicode-emoji-json/data-by-emoji.json';

    /** @var array<string, array{name: string, slug: string, group: string}>|null */
    private static ?array $catalog = null;

    /**
     * @return array<string, array{name: string, slug: string, group: string}>
     */
    public static function getAllByEmoji(): array
    {
        if (self::$catalog === null)
        {
            self::$catalog = self::loadCatalog();
        }

        return self::$catalog;
    }

    /**
     * @return array<string, array{name: string, slug: string, group: string}>
     */
    private static function loadCatalog(): array
    {
        try
        {
            if (!class_exists(Yii::class))
            {
                return self::fallbackCatalog();
            }

            $path = Yii::getAlias(self::DATA_PATH);
            if (is_file($path))
            {
                $raw = json_decode((string) file_get_contents($path), true);
                if (is_array($raw))
                {
                    $catalog = [];
                    foreach ($raw as $emoji => $meta)
                    {
                        if (!is_string($emoji) || !is_array($meta))
                        {
                            continue;
                        }

                        $catalog[$emoji] = [
                            'name' => is_string($meta['name'] ?? null) ? $meta['name'] : $emoji,
                            'slug' => is_string($meta['slug'] ?? null) ? $meta['slug'] : self::unicodeKeyFromEmoji($emoji),
                            'group' => is_string($meta['group'] ?? null) ? $meta['group'] : 'Other',
                        ];
                    }

                    if ($catalog !== [])
                    {
                        return $catalog;
                    }
                }
            }
        }
        catch (\Throwable)
        {
        }

        return self::fallbackCatalog();
    }

    /**
     * @return list<array{group: string, emojis: list<array{emoji: string, name: string, slug: string}>}>
     */
    public static function getGroupedForPicker(): array
    {
        $groups = [];

        foreach (self::getAllByEmoji() as $emoji => $meta)
        {
            $group = $meta['group'];
            if (!isset($groups[$group]))
            {
                $groups[$group] = [];
            }

            $groups[$group][] = [
                'emoji' => $emoji,
                'name' => $meta['name'],
                'slug' => $meta['slug'],
            ];
        }

        ksort($groups);

        $result = [];
        foreach ($groups as $group => $emojis)
        {
            $result[] = [
                'group' => $group,
                'emojis' => $emojis,
            ];
        }

        return $result;
    }

    public static function getLabel(string $emoji): string
    {
        $meta = self::getAllByEmoji()[$emoji] ?? null;
        if ($meta !== null)
        {
            return ucwords($meta['name']);
        }

        return $emoji;
    }

    public static function keyFromEmoji(string $emoji): string
    {
        $meta = self::getAllByEmoji()[$emoji] ?? null;
        if ($meta !== null && $meta['slug'] !== '')
        {
            return $meta['slug'];
        }

        return self::unicodeKeyFromEmoji($emoji);
    }

    public static function unicodeKeyFromEmoji(string $emoji): string
    {
        $codepoints = [];
        $length = mb_strlen($emoji);
        for ($i = 0; $i < $length; $i++)
        {
            $codepoints[] = dechex((int) mb_ord(mb_substr($emoji, $i, 1)));
        }

        return 'u' . implode('_', $codepoints);
    }

    public static function isKnownEmoji(string $emoji): bool
    {
        return isset(self::getAllByEmoji()[$emoji]);
    }

    /**
     * @return array<string, array{name: string, slug: string, group: string}>
     */
    private static function fallbackCatalog(): array
    {
        $catalog = [];
        foreach (ReactionRegistry::getDefaultEmojiSpecs() as $spec)
        {
            $catalog[$spec['emoji']] = [
                'name' => strtolower($spec['label']),
                'slug' => $spec['slug'],
                'group' => 'Default',
            ];
        }

        try
        {
            foreach (EmojiMap::getData() as $name => $emoji)
            {
                if (!is_string($emoji) || isset($catalog[$emoji]))
                {
                    continue;
                }

                $catalog[$emoji] = [
                    'name' => ucwords(str_replace('_', ' ', $name)),
                    'slug' => $name,
                    'group' => 'Default',
                ];
            }
        }
        catch (\Throwable)
        {
        }

        return $catalog;
    }
}
