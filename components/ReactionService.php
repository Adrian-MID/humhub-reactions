<?php

namespace humhub\modules\humhubreactions\components;

use humhub\modules\humhubreactions\models\Reaction;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use Yii;

class ReactionService
{
    /**
     * @return list<Reaction>
     */
    public static function getReactions(string $objectModel, int $objectId): array
    {
        /** @var list<Reaction> $reactions */
        $reactions = Yii::$app->cache->getOrSet(
            self::cacheKey($objectModel, $objectId),
            static function () use ($objectModel, $objectId): array
            {
                /** @var list<Reaction> $reactions */
                $reactions = Reaction::find()
                    ->where([
                        'object_model' => $objectModel,
                        'object_id' => $objectId,
                    ])
                    ->with('user')
                    ->all();

                return $reactions;
            },
            self::resolveCacheDuration(),
        );

        return $reactions;
    }

    private static function resolveCacheDuration(): int
    {
        $cacheExpire = Yii::$app->settings->get('cacheExpireTime', 0);
        if (is_int($cacheExpire))
        {
            return $cacheExpire;
        }

        if (is_numeric($cacheExpire))
        {
            return (int) $cacheExpire;
        }

        return 0;
    }

    public static function flushCache(string $objectModel, int $objectId): void
    {
        Yii::$app->cache->delete(self::cacheKey($objectModel, $objectId));
    }

    /**
     * @return array{
     *     currentReaction: string|null,
     *     totalCount: int,
     *     counts: array<string, int>,
     *     topReactions: list<string>,
     *     reactions: list<array{key: string, emoji: string, label: string, count: int}>
     * }
     */
    public static function buildSummary(string $objectModel, int $objectId, ?int $userId = null): array
    {
        $enabledKeys = ConfigureForm::getEnabledReactionKeys();
        $reactions = self::getReactions($objectModel, $objectId);
        $counts = array_fill_keys($enabledKeys, 0);
        $currentReaction = null;

        foreach ($reactions as $reaction)
        {
            if (!isset($counts[$reaction->emoji_key]))
            {
                continue;
            }

            $counts[$reaction->emoji_key]++;

            if ($userId !== null && (int) $reaction->created_by === $userId)
            {
                $currentReaction = $reaction->emoji_key;
            }
        }

        $totalCount = array_sum($counts);
        $topReactions = self::getTopReactionKeys($counts);
        $reactionRows = [];

        foreach (ReactionRegistry::getEnabledReactions($enabledKeys) as $definition)
        {
            $count = $counts[$definition['key']] ?? 0;
            if ($count === 0)
            {
                continue;
            }

            $reactionRows[] = [
                'key' => $definition['key'],
                'emoji' => $definition['emoji'],
                'label' => $definition['label'],
                'count' => $count,
            ];
        }

        return [
            'currentReaction' => $currentReaction,
            'totalCount' => $totalCount,
            'counts' => $counts,
            'topReactions' => $topReactions,
            'reactions' => $reactionRows,
        ];
    }

    /**
     * @param array<string, int> $counts
     * @return list<string>
     */
    public static function getTopReactionKeys(array $counts): array
    {
        $sorted = $counts;
        arsort($sorted);

        $top = [];
        foreach ($sorted as $key => $count)
        {
            if ($count === 0)
            {
                continue;
            }

            $top[] = $key;
            if (count($top) === 3)
            {
                break;
            }
        }

        return $top;
    }

    public static function toggleReaction(string $objectModel, int $objectId, int $userId, string $emojiKey): ?string
    {
        if (!ReactionRegistry::isValidKey($emojiKey, ConfigureForm::getEnabledReactionKeys()))
        {
            return null;
        }

        $existing = Reaction::findOne([
            'object_model' => $objectModel,
            'object_id' => $objectId,
            'created_by' => $userId,
        ]);

        if ($existing !== null && $existing->emoji_key === $emojiKey)
        {
            $existing->delete();

            return null;
        }

        if ($existing === null)
        {
            $existing = new Reaction([
                'object_model' => $objectModel,
                'object_id' => $objectId,
            ]);
        }

        $existing->emoji_key = $emojiKey;
        $existing->save();

        return $emojiKey;
    }

    private static function cacheKey(string $objectModel, int $objectId): string
    {
        return 'reactions_' . $objectModel . '_' . $objectId;
    }
}
