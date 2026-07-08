<?php

namespace humhub\modules\humhubreactions\controllers;

use humhub\components\behaviors\AccessControl;
use humhub\modules\admin\components\Controller;
use humhub\modules\admin\permissions\ManageSettings;
use humhub\modules\humhubreactions\components\EmojiCatalog;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use Yii;

class AdminController extends Controller
{
    /**
     * @inheritdoc
     * @return array<int, array<string, mixed>>
     */
    protected function getAccessRules(): array
    {
        return [
            ['permission' => ManageSettings::class],
        ];
    }

    /**
     * @inheritdoc
     */
    public function init(): void
    {
        $this->subLayout = '@admin/views/layouts/setting';
        parent::init();
    }

    /**
     * @return string|\yii\web\Response
     */
    public function actionIndex()
    {
        $model = new ConfigureForm();
        $model->loadSettings();

        $post = self::normalizePostData(Yii::$app->request->post());
        if ($model->load($post) && $model->save())
        {
            $this->view->saved();

            return $this->redirect(['/humhub-reactions/admin/index']);
        }

        return $this->render('index', [
            'model' => $model,
            'isActive' => ConfigureForm::isActive(),
            'emojiGroups' => EmojiCatalog::getGroupedForPicker(),
        ]);
    }

    /**
     * @param array<mixed, mixed> $post
     * @return array<string, mixed>
     */
    private static function normalizePostData(array $post): array
    {
        $normalized = [];
        foreach ($post as $key => $value)
        {
            if (is_string($key))
            {
                $normalized[$key] = $value;
            }
        }

        return $normalized;
    }
}
