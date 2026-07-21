<?php

namespace humhub\modules\humhubreactions;

use humhub\components\ActiveRecord;
use humhub\components\behaviors\PolymorphicRelation;
use humhub\helpers\ControllerHelper;
use humhub\modules\admin\permissions\ManageSettings;
use humhub\modules\admin\widgets\SettingsMenu;
use humhub\modules\comment\widgets\CommentEntryLinks;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\content\components\ContentAddonActiveRecord;
use humhub\modules\content\widgets\WallEntryLinks;
use humhub\modules\humhubreactions\assets\ReactionsAsset;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use humhub\modules\humhubreactions\models\Reaction;
use humhub\modules\humhubreactions\widgets\ReactionButton;
use humhub\modules\like\widgets\LikeLink;
use humhub\modules\ui\menu\MenuLink;
use Throwable;
use Yii;
use yii\base\BaseObject;
use yii\base\Event;
use yii\console\controllers\CacheController;
use yii\console\Controller;

/**
 * Hooks into HumHub at key moments to wire up reactions across the site.
 */
class Events extends BaseObject
{
    private static bool $consoleCacheHookRegistered = false;

    /**
     * Runs when the app starts from the command line.
     * Refreshes reaction assets after someone clears the cache.
     */
    public static function onApplicationInit(): void
    {
        if (self::$consoleCacheHookRegistered)
        {
            return;
        }

        Event::on(Controller::class, Controller::EVENT_AFTER_ACTION, static function (Event $event): void
        {
            if (!$event->sender instanceof CacheController)
            {
                return;
            }

            $actionId = $event->action->id ?? null;
            if (!in_array($actionId, ['flush', 'flush-all'], true))
            {
                return;
            }

            self::flushPublishedAssets();
        });

        self::$consoleCacheHookRegistered = true;
    }

    /**
     * Runs when someone opens the site in a browser.
     * Loads the scripts and styles reactions need.
     */
    public static function onWebApplicationInit(): void
    {
        if (!Yii::$app->hasModule('humhub-reactions') || !Module::isActive())
        {
            return;
        }

        ReactionsAsset::register(Yii::$app->view);
    }

    /**
     * Runs while the admin settings menu is built.
     * Adds a link to the reactions settings page.
     */
    public static function onSettingsMenuInit(Event $event): void
    {
        /** @var SettingsMenu $menu */
        $menu = $event->sender;

        $menu->addEntry(new MenuLink([
            'label' => Yii::t('HumhubReactionsModule.base', 'HumHub Reactions'),
            'url' => ['/humhub-reactions/admin/index'],
            'sortOrder' => 670,
            'isActive' => ControllerHelper::isActivePath('humhub-reactions', 'admin'),
            'isVisible' => Yii::$app->user->can(ManageSettings::class),
        ]));
    }

    /**
     * Runs when action links are set up on a wall post.
     * Adds the reaction button if reactions are allowed there.
     */
    public static function onWallEntryLinksInit(Event $event): void
    {
        /** @var WallEntryLinks $stack */
        $stack = $event->sender;

        if (!self::canAttachToObject($stack->object))
        {
            return;
        }

        $stack->addWidget(ReactionButton::class, ['object' => $stack->object], ['sortOrder' => 18]);
    }

    /**
     * Runs right before wall post links are shown.
     * Hides the old Like button when reactions replace it.
     */
    public static function onWallEntryLinksRun(Event $event): void
    {
        if (!ConfigureForm::shouldReplaceLike())
        {
            return;
        }

        /** @var WallEntryLinks $stack */
        $stack = $event->sender;
        $stack->removeWidget(LikeLink::class);
    }

    /**
     * Runs when action links are set up on a comment.
     * Adds the reaction button if reactions are allowed there.
     */
    public static function onCommentEntryLinksInit(Event $event): void
    {
        /** @var CommentEntryLinks $stack */
        $stack = $event->sender;

        if (!self::canAttachToObject($stack->object))
        {
            return;
        }

        $stack->addWidget(ReactionButton::class, ['object' => $stack->object], ['sortOrder' => 110]);
    }

    /**
     * Runs right before comment links are shown.
     * Hides the old Like button when reactions replace it.
     */
    public static function onCommentEntryLinksRun(Event $event): void
    {
        if (!ConfigureForm::shouldReplaceLike())
        {
            return;
        }

        /** @var CommentEntryLinks $stack */
        $stack = $event->sender;
        $stack->removeWidget(LikeLink::class);
    }

    /**
     * Runs before a user account is deleted.
     * Removes all reactions they left behind.
     *
     * @throws Throwable
     */
    public static function onUserDelete(Event $event): void
    {
        $userId = $event->sender->id ?? null;
        if ($userId === null)
        {
            return;
        }

        foreach (Reaction::findAll(['created_by' => $userId]) as $reaction)
        {
            /** @var Reaction $reaction */
            $reaction->delete();
        }
    }

    /**
     * Runs before content (posts, comments, etc.) is deleted.
     * Cleans up any reactions on that item.
     *
     * @throws Throwable
     */
    public static function onActiveRecordDelete(Event $event): void
    {
        /** @var ActiveRecord $record */
        $record = $event->sender;
        if (!$record->hasAttribute('id'))
        {
            return;
        }

        foreach (Reaction::findAll([
            'object_id' => $record->id,
            'object_model' => PolymorphicRelation::getObjectModel($record),
        ]) as $reaction)
        {
            $reaction->delete();
        }
    }

    /**
     * Runs during the integrity check command.
     * Finds broken reactions and offers to remove them.
     */
    public static function onIntegrityCheck(Event $event): void
    {
        $integrityController = $event->sender;
        if (!$integrityController instanceof \humhub\commands\IntegrityController)
        {
            return;
        }

        $integrityController->showTestHeadline('Reactions (' . Reaction::find()->count() . ' entries)');

        foreach (Reaction::find()->each() as $reaction)
        {
            if (!$reaction instanceof Reaction)
            {
                continue;
            }

            if ($reaction->source === null)
            {
                if ($integrityController->showFix('Deleting reaction id ' . $reaction->id . ' without existing target!'))
                {
                    $reaction->delete();
                }
            }

            if ($reaction->user === null)
            {
                if ($integrityController->showFix('Deleting reaction id ' . $reaction->id . ' without existing user!'))
                {
                    $reaction->delete();
                }
            }
        }
    }

    /**
     * Clears cached front-end files so updated reaction assets load.
     */
    public static function flushPublishedAssets(): void
    {
        if (!Yii::$app->has('assetManager'))
        {
            return;
        }

        Yii::$app->assetManager->clear();
    }

    /**
     * Checks whether reactions can be shown on this post or comment.
     *
     * @param ContentActiveRecord|ContentAddonActiveRecord|object|null $object
     */
    private static function canAttachToObject($object): bool
    {
        if (!Module::isActive() || $object === null)
        {
            return false;
        }

        if (!$object instanceof ContentActiveRecord && !$object instanceof ContentAddonActiveRecord)
        {
            return false;
        }

        /** @var Module $module */
        $module = Yii::$app->getModule('humhub-reactions');

        return $module->canReact($object);
    }
}
