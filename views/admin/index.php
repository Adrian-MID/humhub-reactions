<?php

use humhub\helpers\Html;
use humhub\modules\humhubreactions\assets\AdminAsset;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use humhub\modules\ui\form\widgets\ActiveForm;
use yii\web\View;

/**
 * @var View $this
 * @var ConfigureForm $model
 * @var bool $isActive
 * @var list<array{group: string, emojis: list<array{emoji: string, name: string, slug: string}>}> $emojiGroups
 */

AdminAsset::register($this);
?>

<div class="panel panel-default">
    <div class="panel-heading">
        <?= Yii::t('HumhubReactionsModule.base', '<strong>HumHub Reactions</strong> Configuration'); ?>
    </div>
    <div class="panel-body">
        <div class="help-block">
            <?= Yii::t(
                'HumhubReactionsModule.base',
                'Configure emoji reactions for posts and comments.'
            ); ?>
        </div>

        <?php if ($isActive): ?>
            <div class="alert alert-success">
                <?= Yii::t('HumhubReactionsModule.base', 'Status: Emoji reactions are active.'); ?>
            </div>
        <?php elseif ($model->enabled): ?>
            <div class="alert alert-warning">
                <?= Yii::t('HumhubReactionsModule.base', 'Status: Reactions are enabled but not fully configured yet.'); ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <?= Yii::t('HumhubReactionsModule.base', 'Status: Emoji reactions are disabled.'); ?>
            </div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin(['id' => 'humhub-reactions-settings-form']); ?>

        <?= $form->field($model, 'enabled')->checkbox(); ?>
        <?= $form->field($model, 'replaceLike')->checkbox(); ?>

        <hr>

        <div class="form-group field-configureform-reactions">
            <label class="control-label">
                <?= Html::encode($model->getAttributeLabel('reactions')) ?>
            </label>
            <p class="help-block">
                <?= Html::encode($model->getAttributeHint('reactions')) ?>
            </p>

            <div class="hh-reactions-admin-picker"
                 id="hh-reactions-admin-picker"
                 data-selected="<?= Html::encode($model->reactionsJson) ?>">

                <div class="hh-reactions-admin-selected-wrap">
                    <div class="hh-reactions-admin-selected-label">
                        <?= Yii::t('HumhubReactionsModule.base', 'Selected reactions'); ?>
                    </div>
                    <div class="hh-reactions-admin-selected-list" id="hh-reactions-admin-selected"></div>
                </div>

                <div class="hh-reactions-admin-toolbar">
                    <input type="search"
                           class="form-control hh-reactions-admin-search"
                           id="hh-reactions-admin-search"
                           placeholder="<?= Html::encode(Yii::t('HumhubReactionsModule.base', 'Search emojis...')) ?>">
                    <select class="form-control hh-reactions-admin-group-filter" id="hh-reactions-admin-group-filter">
                        <option value="">
                            <?= Html::encode(Yii::t('HumhubReactionsModule.base', 'All groups')) ?>
                        </option>
                        <?php foreach ($emojiGroups as $group): ?>
                            <option value="<?= Html::encode($group['group']) ?>">
                                <?= Html::encode($group['group']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="hh-reactions-admin-grid" id="hh-reactions-admin-grid"></div>
            </div>

            <?= $form->field($model, 'reactionsJson', ['template' => '{input}{error}'])
                ->hiddenInput(['id' => 'configureform-reactionsjson'])
                ->label(false) ?>
        </div>

        <div class="form-group">
            <?= Html::submitButton(Yii::t('HumhubReactionsModule.base', 'Save'), [
                'class' => 'btn btn-primary',
            ]); ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<script <?= Html::nonce() ?>>
    window.humhubReactionsAdminCatalog = <?= json_encode($emojiGroups, JSON_UNESCAPED_UNICODE) ?>;
</script>
