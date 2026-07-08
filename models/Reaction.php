<?php

namespace humhub\modules\humhubreactions\models;

use humhub\components\behaviors\PolymorphicRelation;
use humhub\modules\content\components\ContentAddonActiveRecord;
use humhub\modules\humhubreactions\components\ReactionService;
use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $object_model
 * @property int $object_id
 * @property string $emoji_key
 * @property string|null $created_at
 * @property int|null $created_by
 * @property string|null $updated_at
 * @property int|null $updated_by
 *
 * @method static \yii\db\ActiveQuery find()
 */
class Reaction extends ContentAddonActiveRecord
{
    /**
     * @inheritdoc
     */
    protected $updateContentStreamSort = false;

    /**
     * @inheritdoc
     */
    protected $automaticContentFollowing = false;

    /**
     * @inheritdoc
     * @return string
     */
    public static function tableName(): string
    {
        return 'reaction';
    }

    /**
     * @inheritdoc
     * @return array<int, mixed>
     */
    public function behaviors()
    {
        return [
            [
                'class' => PolymorphicRelation::class,
                'mustBeInstanceOf' => [
                    ActiveRecord::class,
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [
            [['object_model', 'object_id', 'emoji_key'], 'required'],
            [['object_id'], 'integer'],
            [['emoji_key'], 'string', 'max' => 32],
            [['object_model'], 'string', 'max' => 100],
        ];
    }

    /**
     * @param bool $insert
     * @param array<string, mixed> $changedAttributes
     */
    public function afterSave($insert, $changedAttributes)
    {
        $this->flushCache();

        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @inheritdoc
     */
    public function beforeDelete(): bool
    {
        $this->flushCache();

        return parent::beforeDelete();
    }

    public function flushCache(): void
    {
        ReactionService::flushCache($this->object_model, (int) $this->object_id);
    }
}
