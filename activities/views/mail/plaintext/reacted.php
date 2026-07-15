<?php

use humhub\modules\user\models\User;

/* @var $originator User */
/* @var $preview string */
/* @var $emoji string */

echo Yii::t('HumhubReactionsModule.activities', '{userDisplayName} reacted {emoji} to {contentTitle}', [
    '{userDisplayName}' => $originator->displayName,
    '{emoji}' => $emoji,
    '{contentTitle}' => $preview,
]);
