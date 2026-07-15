<?php

namespace humhub\modules\humhubreactions\components;

use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\humhubreactions\models\Reaction;
use humhub\modules\humhubreactions\notifications\NewReaction;
use humhub\modules\user\components\ActiveQueryUser;
use humhub\modules\user\models\User;
use Yii;

class ReactionNotificationService
{
    public static function notify(Reaction $reaction): void
    {
        $reactedRecord = $reaction->getReactedRecord();
        if (!$reactedRecord instanceof ContentActiveRecord)
        {
            Yii::warning('Reaction notification skipped: reacted record not found.', 'humhub-reactions');

            return;
        }

        $originator = $reaction->user;
        if (!$originator instanceof User)
        {
            Yii::warning('Reaction notification skipped: originator not found.', 'humhub-reactions');

            return;
        }

        $reaction->refresh();

        static::dispatchNewReactionNotification(
            $originator,
            $reaction,
            $reactedRecord->getFollowersWithNotificationQuery(),
        );
    }

    /**
     * @param ActiveQueryUser|array<int, User> $followerQuery
     */
    protected static function dispatchNewReactionNotification(User $originator, Reaction $reaction, ActiveQueryUser|array $followerQuery): void
    {
        NewReaction::instance()
            ->from($originator)
            ->about($reaction)
            ->payload(['emoji_key' => $reaction->emoji_key])
            ->sendBulk($followerQuery);
    }
}
