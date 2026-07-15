<?php

namespace humhub\modules\humhubreactions\activities;

use humhub\modules\activity\components\BaseActivity;
use humhub\modules\activity\interfaces\ConfigurableActivityInterface;
use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\models\Reaction;
use Yii;

class Reacted extends BaseActivity implements ConfigurableActivityInterface
{
    /**
     * @inheritdoc
     * @var string
     */
    public $moduleId = 'humhub-reactions';

    /**
     * @inheritdoc
     * @var string
     */
    public $viewName = 'reacted';

    /**
     * @var Reaction
     */
    public $source;

    /**
     * @inheritdoc
     */
    public function getTitle(): string
    {
        return Yii::t('HumhubReactionsModule.activities', 'Reactions');
    }

    /**
     * @inheritdoc
     */
    public function getDescription(): string
    {
        return Yii::t('HumhubReactionsModule.activities', 'Whenever someone reacts to a post or comment.');
    }

    /**
     * @inheritdoc
     */
    public function getUrl(): string
    {
        return (string) $this->source->getUrl();
    }

    /**
     * @inheritdoc
     */
    public function getViewParams($params = [])
    {
        $reactedRecord = $this->source->getReactedRecord();
        if ($reactedRecord !== null)
        {
            $params['preview'] = $this->getContentInfo($reactedRecord);
        }

        $params['emoji'] = $this->getReactionEmoji();

        return parent::getViewParams($params);
    }

    private function getReactionEmoji(): string
    {
        $meta = ReactionRegistry::getReactionMeta($this->source->emoji_key);

        return $meta['emoji'] ?? '';
    }
}
