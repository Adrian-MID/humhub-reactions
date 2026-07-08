<?php

namespace humhub\modules\humhubreactions\assets;

use humhub\modules\humhubreactions\assets\ModuleAssetBundle;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use yii\web\View;

class ReactionsAsset extends ModuleAssetBundle
{
    /**
     * @inheritdoc
     */
    public $sourcePath = __DIR__ . '/../resources';

    /**
     * @inheritdoc
     * @var list<string>
     */
    public $css = [
        'css/reactions.css',
    ];

    /**
     * @inheritdoc
     * @var list<string>
     */
    public $js = [
        'js/humhub.reactions.js',
    ];

    /**
     * @inheritdoc
     */
    public $jsPosition = View::POS_END;

    /**
     * HumHub JS module config.
     *
     * @return array<string, mixed>
     */
    public static function getJsConfig(): array
    {
        return [
            'reactions' => ConfigureForm::getPublicClientConfig()['reactions'],
        ];
    }

    /**
     * @param \yii\web\View|\humhub\modules\ui\view\components\View $view
     * @return static
     */
    public static function register($view)
    {
        $view->registerJsConfig('humhub-reactions', self::getJsConfig());

        return parent::register($view);
    }
}
