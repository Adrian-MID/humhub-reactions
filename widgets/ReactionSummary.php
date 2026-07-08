<?php

namespace humhub\modules\humhubreactions\widgets;

use humhub\components\behaviors\PolymorphicRelation;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\components\ReactionService;
use humhub\modules\humhubreactions\Module;
use Yii;
use yii\base\Widget;
use yii\helpers\Html;
use yii\helpers\Url;

class ReactionSummary extends Widget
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
        $summary = ReactionService::buildSummary($objectModel, $objectId);

        if ($summary['totalCount'] === 0)
        {
            return '';
        }

        return $this->render('reactionSummary', [
            'uniqueId' => $this->object->getUniqueId(),
            'objectModel' => $objectModel,
            'objectId' => $objectId,
            'summary' => $summary,
            'topReactions' => $summary['topReactions'],
            'totalCount' => $summary['totalCount'],
            'title' => self::buildTooltip($summary),
            'userListUrl' => Url::to([
                '/humhub-reactions/reaction/user-list',
                'contentModel' => $objectModel,
                'contentId' => $objectId,
            ]),
        ]);
    }

    /**
     * @param array{
     *     reactions: list<array{key: string, emoji: string, label: string, count: int}>,
     *     totalCount: int
     * } $summary
     */
    private static function buildTooltip(array $summary): string
    {
        $parts = [];
        foreach ($summary['reactions'] as $reaction)
        {
            $parts[] = $reaction['emoji'] . ' ' . $reaction['count'] . ' ' . Html::encode((string) $reaction['label']);
        }

        return implode("\n", $parts);
    }
}
