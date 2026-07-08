<?php

namespace humhub\modules\humhubreactions\assets;

use humhub\modules\humhubreactions\assets\ModuleAssetBundle;
use Yii;
use yii\web\View;

class AdminAsset extends ModuleAssetBundle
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
        'css/reactions.admin.css',
    ];

    /**
     * @inheritdoc
     * @var list<string>
     */
    public $js = [
        'js/humhub.reactions.admin.js',
    ];

    /**
     * @inheritdoc
     */
    public $jsPosition = View::POS_END;

    /**
     * @return array<string, mixed>
     */
    public static function getJsConfig(): array
    {
        return [
            'text' => [
                'emptySelection' => Yii::t('HumhubReactionsModule.base', 'No reactions selected yet. Pick emojis below.'),
                'noResults' => Yii::t('HumhubReactionsModule.base', 'No emojis match your search.'),
                'remove' => Yii::t('HumhubReactionsModule.base', 'Remove'),
            ],
        ];
    }

    /**
     * @param \yii\web\View|\humhub\modules\ui\view\components\View $view
     * @return static
     */
    public static function register($view)
    {
        $view->registerJsConfig('humhub-reactions-admin', self::getJsConfig());

        return parent::register($view);
    }
}
