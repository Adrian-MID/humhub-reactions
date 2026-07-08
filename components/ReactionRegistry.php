<?php

namespace humhub\modules\humhubreactions\components;

use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use Yii;

class ReactionRegistry
{
    /**
     * Default reaction emojis and their unicode-emoji-json slugs.
     *
     * @return list<array{emoji: string, slug: string, label: string}>
     */
    public static function getDefaultEmojiSpecs(): array
    {
        return [
            ['emoji' => '👍', 'slug' => 'thumbs_up', 'label' => Yii::t('HumhubReactionsModule.base', 'Like')],
            ['emoji' => '❤️', 'slug' => 'red_heart', 'label' => Yii::t('HumhubReactionsModule.base', 'Love')],
            ['emoji' => '😂', 'slug' => 'face_with_tears_of_joy', 'label' => Yii::t('HumhubReactionsModule.base', 'Haha')],
            ['emoji' => '😮', 'slug' => 'face_with_open_mouth', 'label' => Yii::t('HumhubReactionsModule.base', 'Wow')],
            ['emoji' => '😢', 'slug' => 'crying_face', 'label' => Yii::t('HumhubReactionsModule.base', 'Sad')],
            ['emoji' => '😡', 'slug' => 'enraged_face', 'label' => Yii::t('HumhubReactionsModule.base', 'Angry')],
        ];
    }

    /**
     * @return array<string, array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    public static function getDefaultDefinitions(): array
    {
        $definitions = [];
        $sortOrder = 10;

        foreach (self::getDefaultEmojiSpecs() as $spec)
        {
            if (!EmojiCatalog::isKnownEmoji($spec['emoji']))
            {
                continue;
            }

            $key = EmojiCatalog::keyFromEmoji($spec['emoji']);
            $definitions[$key] = [
                'key' => $key,
                'emoji' => $spec['emoji'],
                'label' => $spec['label'],
                'sortOrder' => $sortOrder,
            ];
            $sortOrder += 10;
        }

        return $definitions;
    }

    /**
     * @return list<array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    public static function getDefaultReactions(): array
    {
        return array_values(self::getDefaultDefinitions());
    }

    /**
     * @return list<string>
     */
    public static function getDefaultEnabledKeys(): array
    {
        return array_keys(self::getDefaultDefinitions());
    }

    /**
     * @return array<string, array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    public static function getConfiguredDefinitions(): array
    {
        $definitions = [];
        $sortOrder = 10;

        foreach (ConfigureForm::getStoredReactions() as $reaction)
        {
            $definitions[$reaction['key']] = [
                'key' => $reaction['key'],
                'emoji' => $reaction['emoji'],
                'label' => $reaction['label'],
                'sortOrder' => $reaction['sortOrder'] ?? $sortOrder,
            ];
            $sortOrder += 10;
        }

        return $definitions;
    }

    /**
     * @param list<string> $enabledKeys
     * @return list<array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    public static function getEnabledReactions(array $enabledKeys): array
    {
        $definitions = self::getConfiguredDefinitions();
        $reactions = [];

        foreach ($enabledKeys as $key)
        {
            if (!isset($definitions[$key]))
            {
                continue;
            }

            $reactions[] = $definitions[$key];
        }

        usort($reactions, static fn(array $a, array $b): int => $a['sortOrder'] <=> $b['sortOrder']);

        return $reactions;
    }

    /**
     * @param list<string> $enabledKeys
     */
    public static function isValidKey(string $key, array $enabledKeys): bool
    {
        return in_array($key, $enabledKeys, true) && isset(self::getConfiguredDefinitions()[$key]);
    }

    /**
     * @return array{emoji: string, label: string}|null
     */
    public static function getReactionMeta(string $key): ?array
    {
        $definitions = self::getConfiguredDefinitions();

        if (!isset($definitions[$key]))
        {
            return null;
        }

        return [
            'emoji' => $definitions[$key]['emoji'],
            'label' => $definitions[$key]['label'],
        ];
    }

    /**
     * @param list<array{key?: string, emoji?: string, label?: string, sortOrder?: int}> $reactions
     * @return list<array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    public static function normaliseReactions(array $reactions): array
    {
        $normalised = [];
        $sortOrder = 10;
        $usedKeys = [];

        foreach ($reactions as $reaction)
        {
            $emoji = is_string($reaction['emoji'] ?? null) ? trim($reaction['emoji']) : '';
            if ($emoji === '' || !EmojiCatalog::isKnownEmoji($emoji))
            {
                continue;
            }

            $key = is_string($reaction['key'] ?? null) && $reaction['key'] !== ''
                ? $reaction['key']
                : EmojiCatalog::keyFromEmoji($emoji);

            if (isset($usedKeys[$key]))
            {
                continue;
            }

            $label = is_string($reaction['label'] ?? null) && trim($reaction['label']) !== ''
                ? trim($reaction['label'])
                : EmojiCatalog::getLabel($emoji);

            $normalised[] = [
                'key' => $key,
                'emoji' => $emoji,
                'label' => $label,
                'sortOrder' => is_int($reaction['sortOrder'] ?? null) ? $reaction['sortOrder'] : $sortOrder,
            ];

            $usedKeys[$key] = true;
            $sortOrder += 10;
        }

        return $normalised;
    }

}
