<?php

use humhub\helpers\Html;
use humhub\modules\humhubreactions\assets\ReactionsAsset;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var string $uniqueId
 * @var string $objectModel
 * @var int $objectId
 * @var list<array{key: string, emoji: string, label: string, sortOrder: int}> $reactions
 * @var string|null $currentReaction
 * @var bool $canReact
 * @var string $reactUrl
 * @var array{
 *     currentReaction: string|null,
 *     counts: array<string, int>
 * } $summary
 */

ReactionsAsset::register($this);
?>

<span class="hh-reactions-button<?= $currentReaction !== null ? ' is-reacted' : '' ?>"
      id="hhReactionsButton_<?= Html::encode($uniqueId) ?>"
      data-object-model="<?= Html::encode($objectModel) ?>"
      data-object-id="<?= (int) $objectId ?>"
      data-react-url="<?= Html::encode($reactUrl) ?>"
      data-current-reaction="<?= Html::encode((string) $currentReaction) ?>">

    <?php if (!$canReact): ?>
        <?= Html::a(
            Yii::t('HumhubReactionsModule.base', 'React'),
            Yii::$app->user->loginUrl,
            ['data-bs-target' => '#globalModal']
        ) ?>
    <?php else: ?>
        <span class="hh-reactions-row">
            <span class="hh-reactions-picker-wrap">
                <button type="button"
                        class="hh-reactions-trigger"
                        aria-expanded="false"
                        aria-haspopup="true">
                    <?= Yii::t('HumhubReactionsModule.base', 'React') ?>
                </button>

                <div class="hh-reactions-picker" role="menu" aria-hidden="true">
                    <?php foreach ($reactions as $reaction): ?>
                        <button type="button"
                                class="hh-reactions-picker-item<?= $currentReaction === $reaction['key'] ? ' is-selected' : '' ?>"
                                data-emoji-key="<?= Html::encode($reaction['key']) ?>"
                                role="menuitem"
                                title="<?= Html::encode($reaction['label']) ?>">
                            <span class="hh-reactions-picker-emoji"><?= $reaction['emoji'] ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </span>

            <span class="hh-reactions-counts">
                <?php foreach ($reactions as $reaction): ?>
                    <?php $count = (int) ($summary['counts'][$reaction['key']] ?? 0) ?>
                    <?= Html::a(
                        Html::tag('span', $reaction['emoji'], ['class' => 'hh-reactions-count-emoji'])
                        . Html::tag('span', (string) $count, ['class' => 'hh-reactions-count-value']),
                        Url::to([
                            '/humhub-reactions/reaction/user-list',
                            'contentModel' => $objectModel,
                            'contentId' => $objectId,
                            'emojiKey' => $reaction['key'],
                        ]),
                        [
                            'class' => 'hh-reactions-count-item' . ($count === 0 ? ' hh-reactions-count-item-hidden' : ''),
                            'data-emoji-key' => $reaction['key'],
                            'data-bs-target' => '#globalModal',
                            'title' => $reaction['label'],
                        ]
                    ) ?>
                <?php endforeach; ?>
            </span>
        </span>
    <?php endif; ?>
</span>
