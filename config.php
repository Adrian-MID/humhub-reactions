<?php

/** @noinspection MissedFieldInspection */
return [
    'id' => 'humhub-reactions',
    'class' => 'humhub\modules\humhubreactions\Module',
    'namespace' => 'humhub\modules\humhubreactions',
    'events' => [
        ['class' => 'humhub\components\Application', 'event' => 'onInit', 'callback' => ['humhub\modules\humhubreactions\Events', 'onWebApplicationInit']],
        ['class' => 'humhub\components\console\Application', 'event' => 'onInit', 'callback' => ['humhub\modules\humhubreactions\Events', 'onApplicationInit']],
        ['class' => 'humhub\modules\admin\widgets\SettingsMenu', 'event' => 'init', 'callback' => ['humhub\modules\humhubreactions\Events', 'onSettingsMenuInit']],
        ['class' => 'humhub\modules\content\widgets\WallEntryLinks', 'event' => 'init', 'callback' => ['humhub\modules\humhubreactions\Events', 'onWallEntryLinksInit']],
        ['class' => 'humhub\modules\content\widgets\WallEntryLinks', 'event' => 'run', 'callback' => ['humhub\modules\humhubreactions\Events', 'onWallEntryLinksRun']],
        ['class' => 'humhub\modules\comment\widgets\CommentEntryLinks', 'event' => 'init', 'callback' => ['humhub\modules\humhubreactions\Events', 'onCommentEntryLinksInit']],
        ['class' => 'humhub\modules\comment\widgets\CommentEntryLinks', 'event' => 'run', 'callback' => ['humhub\modules\humhubreactions\Events', 'onCommentEntryLinksRun']],
        ['class' => 'humhub\modules\user\models\User', 'event' => 'beforeDelete', 'callback' => ['humhub\modules\humhubreactions\Events', 'onUserDelete']],
        ['class' => 'humhub\components\ActiveRecord', 'event' => 'beforeDelete', 'callback' => ['humhub\modules\humhubreactions\Events', 'onActiveRecordDelete']],
        ['class' => 'humhub\commands\IntegrityController', 'event' => 'onRun', 'callback' => ['humhub\modules\humhubreactions\Events', 'onIntegrityCheck']],
    ],
];
