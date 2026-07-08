<?php

namespace humhub\modules\humhubreactions\widgets;

use humhub\components\behaviors\PolymorphicRelation;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\humhubreactions\components\ReactionService;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use humhub\modules\humhubreactions\Module;
use Yii;
use yii\base\Widget;
use yii\helpers\Url;

class ReactionButton extends Widget
{
    /**
     * @var ContentActiveRecord|\humhub\modules\content\components\ContentAddonActiveRecord
     */
    public $object;

    /**
     * @inheritdoc
     */
    public function beforeRun(): bool
    {
        /** @var Module $module */
        $module = Yii::$app->getModule('humhub-reactions');

        if (!$module->canReact($this->object))
        {
            return false;
        }

        return parent::beforeRun();
    }

    /**
     * @inheritdoc
     */
    public function run(): string
    {
        $objectModel = PolymorphicRelation::getObjectModel($this->object);
        $objectId = (int) $this->object->getPrimaryKey();
        $userId = Yii::$app->user->isGuest ? null : (int) Yii::$app->user->id;
        $summary = ReactionService::buildSummary($objectModel, $objectId, $userId);
        return $this->render('reactionButton', [
            'object' => $this->object,
            'objectModel' => $objectModel,
            'objectId' => $objectId,
            'uniqueId' => $this->object->getUniqueId(),
            'reactions' => ConfigureForm::getEnabledReactions(),
            'currentReaction' => $summary['currentReaction'],
            'canReact' => !Yii::$app->user->isGuest,
            'summary' => $summary,
            'reactUrl' => Url::to(['/humhub-reactions/reaction/react', 'contentModel' => $objectModel, 'contentId' => $objectId]),
        ]);
    }
}
