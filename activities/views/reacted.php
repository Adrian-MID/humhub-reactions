<?php

use humhub\helpers\Html;
use humhub\modules\user\models\User;

/* @var $originator User */
/* @var $preview string */
/* @var $emoji string */

echo Yii::t('HumhubReactionsModule.activities', '{userDisplayName} reacted {emoji} to {contentTitle}', [
    '{userDisplayName}' => '<strong>' . Html::encode($originator->displayName) . '</strong>',
    '{emoji}' => Html::encode($emoji),
    '{contentTitle}' => $preview,
]);
