<?php

namespace humhub\modules\humhubreactions\notifications;

use humhub\modules\notification\components\NotificationCategory;
use Yii;

class ReactionNotificationCategory extends NotificationCategory
{
    /**
     * @inheritdoc
     */
    /**
     * @inheritdoc
     * @var string
     */
    public $id = 'reactions';

    /**
     * @inheritdoc
     */
    public function getDescription(): string
    {
        return Yii::t(
            'HumhubReactionsModule.notification',
            'Receive notifications when someone reacts to your own or a following post.',
        );
    }

    /**
     * @inheritdoc
     */
    public function getTitle(): string
    {
        return Yii::t('HumhubReactionsModule.notification', 'Reactions');
    }
}
