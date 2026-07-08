<?php

namespace humhub\modules\humhubreactions\controllers;

use humhub\components\behaviors\AccessControl;
use humhub\modules\content\components\ContentAddonController;
use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\components\ReactionService;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use humhub\modules\humhubreactions\Module;
use humhub\modules\user\models\User;
use humhub\modules\user\widgets\UserListBox;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\HttpException;

/**
 * @property Module $module
 */
class ReactionController extends ContentAddonController
{
    /**
     * @inheritdoc
     * @return array<string, mixed>
     */
    public function behaviors()
    {
        return [
            'acl' => [
                'class' => AccessControl::class,
                'guestAllowedActions' => ['show', 'user-list'],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function beforeAction($action): bool
    {
        if (!ConfigureForm::isActive())
        {
            throw new HttpException(404, 'The reactions module is not enabled.');
        }

        return parent::beforeAction($action);
    }

    /**
     * Toggle or set a reaction for the current user.
     *
     * @return array<string, mixed>
     */
    public function actionReact()
    {
        if (!$this->module->canReact($this->parentContent))
        {
            throw new ForbiddenHttpException();
        }

        $this->forcePostRequest();

        if (Yii::$app->user->isGuest)
        {
            throw new ForbiddenHttpException();
        }

        $emojiKeyParam = Yii::$app->request->post('emojiKey', '');
        $emojiKey = is_string($emojiKeyParam) ? $emojiKeyParam : '';
        if ($emojiKey === '' || !ReactionRegistry::isValidKey($emojiKey, ConfigureForm::getEnabledReactionKeys()))
        {
            throw new HttpException(400, 'Invalid reaction.');
        }

        ReactionService::toggleReaction(
            $this->contentModel,
            $this->contentId,
            (int) Yii::$app->user->id,
            $emojiKey,
        );

        return $this->actionShow();
    }

    /**
     * @return array<string, mixed>
     */
    public function actionShow()
    {
        Yii::$app->response->format = 'json';

        $userId = Yii::$app->user->isGuest ? null : (int) Yii::$app->user->id;
        $summary = ReactionService::buildSummary($this->contentModel, $this->contentId, $userId);
        $summary['canReact'] = !$this->module->canReact($this->parentContent) ? false : !Yii::$app->user->isGuest;

        return $summary;
    }

    /**
     * Returns a user list grouped by reaction type.
     *
     * @return string|\yii\web\Response
     */
    public function actionUserList()
    {
        $emojiKeyParam = Yii::$app->request->get('emojiKey', '');
        $emojiKey = is_string($emojiKeyParam) ? $emojiKeyParam : '';

        $query = User::find()
            ->innerJoin('reaction', 'reaction.created_by = user.id')
            ->where([
                'reaction.object_id' => $this->contentId,
                'reaction.object_model' => $this->contentModel,
            ]);

        if ($emojiKey !== '')
        {
            if (!ReactionRegistry::isValidKey($emojiKey, ConfigureForm::getEnabledReactionKeys()))
            {
                throw new HttpException(400, 'Invalid reaction.');
            }

            $query->andWhere(['reaction.emoji_key' => $emojiKey]);
            $meta = ReactionRegistry::getReactionMeta($emojiKey);
            $title = Yii::t('HumhubReactionsModule.base', '<strong>People</strong> who reacted with {emoji}', [
                'emoji' => $meta['emoji'] ?? '',
            ]);
        }
        else
        {
            $title = Yii::t('HumhubReactionsModule.base', '<strong>People</strong> who reacted');
        }

        $query->orderBy(['reaction.created_at' => SORT_DESC]);

        return $this->renderAjaxContent((string) UserListBox::widget(['query' => $query, 'title' => $title]));
    }
}
