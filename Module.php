<?php

namespace humhub\modules\humhubreactions;

use humhub\components\Module as BaseModule;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\content\components\ContentAddonActiveRecord;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use humhub\modules\humhubreactions\notifications\NewReaction;
use humhub\modules\humhubreactions\permissions\CanReact;
use Yii;
use yii\helpers\Url;

class Module extends BaseModule
{
    /**
     * @inheritdoc
     */
    public function getConfigUrl(): string
    {
        return Url::to(['/humhub-reactions/admin/index']);
    }

    /**
     * @inheritdoc
     * @return list<class-string>
     */
    public function getNotifications(): array
    {
        return [
            NewReaction::class,
        ];
    }

    /**
     * @inheritdoc
     * @param mixed $contentContainer
     * @return array<int, CanReact>|array<string, CanReact>
     */
    public function getPermissions($contentContainer = null): array
    {
        if (isset($contentContainer))
        {
            return [
                new CanReact(),
            ];
        }

        return [];
    }

    public static function isActive(): bool
    {
        return ConfigureForm::isActive();
    }

    /**
     * @param ContentActiveRecord|ContentAddonActiveRecord $object
     */
    public function canReact($object): bool
    {
        if (!self::isActive())
        {
            return false;
        }

        $content = $object->content;
        if ($content === null)
        {
            return false;
        }

        if (!$content->getStateService()->isPublished())
        {
            return false;
        }

        if (isset($content->container) && !$content->container->can(new CanReact()))
        {
            return false;
        }

        if ($content->isArchived())
        {
            return false;
        }

        return true;
    }
}
