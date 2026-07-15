<?php

namespace humhub\modules\humhubreactions\notifications;

use humhub\helpers\Html;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\models\Reaction;
use humhub\modules\notification\components\BaseNotification;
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
     */
    public $moduleId = 'humhub-reactions';

    /**
     * @inheritdoc
     */
    public $viewName = 'newReaction';

    /**
     * @inheritdoc
     */
    public function category()
    {
        return new ReactionNotificationCategory();
    }

    /**
     * @inheritdoc
     */
    public function getGroupKey()
    {
        $model = $this->getReactedRecord();

        if ($model === null)
        {
            return null;
        }

        return $model::class . '-' . $model->getPrimaryKey();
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
        $owner = $contentRecord?->owner;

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
        $owner = $contentRecord?->owner;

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
     * The reacted content record, e.g. a post.
     */
    public function getReactedRecord(): ?ContentActiveRecord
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
