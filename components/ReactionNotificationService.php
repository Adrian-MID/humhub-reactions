<?php

namespace humhub\modules\humhubreactions\components;

use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\content\components\ContentAddonActiveRecord;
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
        if ($reactedRecord === null)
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

        $followerQuery = static::resolveFollowerQuery($reactedRecord);
        if ($followerQuery === null)
        {
            Yii::warning('Reaction notification skipped: follower query not found.', 'humhub-reactions');

            return;
        }

        $reaction->refresh();

        static::dispatchNewReactionNotification(
            $originator,
            $reaction,
            $followerQuery,
        );
    }

    /**
     * Post reactions notify post followers. Comment reactions notify parent post followers,
     * matching how HumHub handles other comment-related activity notifications.
     *
     * @return ActiveQueryUser|array<int, User>|null
     */
    protected static function resolveFollowerQuery(ContentActiveRecord|ContentAddonActiveRecord $reactedRecord)
    {
        if ($reactedRecord instanceof ContentActiveRecord)
        {
            return $reactedRecord->getFollowersWithNotificationQuery();
        }

        try
        {
            return $reactedRecord->getContent()->getPolymorphicRelation()->getFollowersWithNotificationQuery();
        }
        catch (\Throwable)
        {
        }

        return null;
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
