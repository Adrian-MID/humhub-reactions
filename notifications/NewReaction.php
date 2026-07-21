<?php

namespace humhub\modules\humhubreactions\notifications;

use humhub\helpers\Html;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\content\components\ContentAddonActiveRecord;
use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\models\Reaction;
use humhub\modules\notification\components\BaseNotification;
use humhub\modules\notification\components\NotificationCategory;
use humhub\modules\user\models\User;
use Yii;

/**
 * Notification for new reactions on posts and comments.
 */
class NewReaction extends BaseNotification
{
    /**
     * @var Reaction
     */
    public $source;

    /**
     * @inheritdoc
     * @var string
     */
    public $moduleId = 'humhub-reactions';

    /**
     * @inheritdoc
     * @var string
     */
    public $viewName = 'newReaction';

    /**
     * @inheritdoc
     */
    protected function category(): ?NotificationCategory
    {
        return new ReactionNotificationCategory();
    }

    /**
     * @inheritdoc
     */
    public function getGroupKey(): ?string
    {
        $model = $this->getReactedRecord();

        if ($model === null)
        {
            return null;
        }

        $primaryKey = $model->getPrimaryKey();
        if ($primaryKey === null || is_array($primaryKey))
        {
            return $model::class;
        }

        return $model::class . '-' . (string) $primaryKey;
    }

    /**
     * @inheritdoc
     */
    public function getMailSubject(): string
    {
        if ($this->groupCount > 1)
        {
            return $this->getGroupTitle();
        }

        $space = $this->getSpace();
        $user = $this->record->user;
        $contentRecord = $this->getReactedRecord();
        $owner = $this->getReactedOwner();

        if ($contentRecord === null || $owner === null)
        {
            return '';
        }

        $contentInfo = $this->getContentInfo($contentRecord);
        $emoji = $this->getReactionEmoji();

        if ($user->is($owner))
        {
            if ($space)
            {
                return Yii::t('HumhubReactionsModule.notification', "{displayName} just reacted {emoji} to your {contentTitle} in space {space}", [
                    'displayName' => $this->originator->displayName,
                    'emoji' => $emoji,
                    'contentTitle' => $contentInfo,
                    'space' => $space->displayName,
                ]);
            }

            return Yii::t('HumhubReactionsModule.notification', "{displayName} just reacted {emoji} to your {contentTitle}", [
                'displayName' => $this->originator->displayName,
                'emoji' => $emoji,
                'contentTitle' => $contentInfo,
            ]);
        }

        if ($space)
        {
            return Yii::t('HumhubReactionsModule.notification', "{displayName} reacted {emoji} to {contentTitle} in space {space}", [
                'displayName' => $this->originator->displayName,
                'emoji' => $emoji,
                'contentTitle' => $contentInfo,
                'space' => $space->displayName,
            ]);
        }

        return Yii::t('HumhubReactionsModule.notification', "{displayName} reacted {emoji} to {contentTitle}", [
            'displayName' => $this->originator->displayName,
            'emoji' => $emoji,
            'contentTitle' => $contentInfo,
        ]);
    }

    private function getGroupTitle(): string
    {
        $space = $this->getSpace();
        $user = $this->record->user;
        $contentRecord = $this->getReactedRecord();
        $owner = $this->getReactedOwner();

        if ($contentRecord === null || $owner === null)
        {
            return '';
        }

        $contentInfo = $this->getContentInfo($contentRecord);

        if ($user->is($owner))
        {
            if ($space)
            {
                return Yii::t('HumhubReactionsModule.notification', "{displayNames} reacted to your {contentTitle} in space {space}", [
                    'displayNames' => $this->getGroupUserDisplayNames(false),
                    'contentTitle' => $contentInfo,
                    'space' => $space->displayName,
                ]);
            }

            return Yii::t('HumhubReactionsModule.notification', "{displayNames} reacted to your {contentTitle}", [
                'displayNames' => $this->getGroupUserDisplayNames(false),
                'contentTitle' => $contentInfo,
            ]);
        }

        if ($space)
        {
            return Yii::t('HumhubReactionsModule.notification', "{displayNames} reacted to {contentTitle} in space {space}", [
                'displayNames' => $this->getGroupUserDisplayNames(false),
                'contentTitle' => $contentInfo,
                'space' => $space->displayName,
            ]);
        }

        return Yii::t('HumhubReactionsModule.notification', "{displayNames} reacted to {contentTitle}", [
            'displayNames' => $this->getGroupUserDisplayNames(false),
            'contentTitle' => $contentInfo,
        ]);
    }

    /**
     * @inheritdoc
     */
    public function html(): string
    {
        $contentRecord = $this->getReactedRecord();
        $contentInfo = $this->getContentInfo($contentRecord, true);

        if (!$contentInfo)
        {
            $contentInfo = Yii::t('HumhubReactionsModule.notification', '[Deleted]');
        }

        $emoji = $this->getReactionEmoji();

        if ($this->groupCount > 1)
        {
            return Yii::t('HumhubReactionsModule.notification', '{displayNames} reacted to {contentTitle}.', [
                'displayNames' => $this->getGroupUserDisplayNames(),
                'contentTitle' => $contentInfo,
            ]);
        }

        return Yii::t('HumhubReactionsModule.notification', '{displayName} reacted {emoji} to {contentTitle}.', [
            'displayName' => Html::tag('strong', Html::encode($this->originator->displayName)),
            'emoji' => Html::encode($emoji),
            'contentTitle' => $contentInfo,
        ]);
    }

    /**
     * The reacted content record, e.g. a post or comment.
     */
    public function getReactedRecord(): ContentActiveRecord|ContentAddonActiveRecord|null
    {
        return $this->source->getReactedRecord();
    }

    /**
     * @inheritdoc
     */
    public function getUrl(): string
    {
        return (string) $this->source->getUrl();
    }

    private function getReactedOwner(): ?User
    {
        $record = $this->getReactedRecord();
        if ($record === null)
        {
            return null;
        }

        if ($record instanceof ContentActiveRecord)
        {
            $owner = $record->owner ?? null;

            return $owner instanceof User ? $owner : null;
        }

        $author = $record->user ?? null;

        return $author instanceof User ? $author : null;
    }

    private function getReactionEmoji(): string
    {
        $emojiKey = $this->source->emoji_key ?? '';

        if ($emojiKey === '' && is_array($this->payload))
        {
            $payloadKey = $this->payload['emoji_key'] ?? '';
            $emojiKey = is_string($payloadKey) ? $payloadKey : '';
        }

        $meta = ReactionRegistry::getReactionMeta($emojiKey);

        return $meta['emoji'] ?? '';
    }
}
