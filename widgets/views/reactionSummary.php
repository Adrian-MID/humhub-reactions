<?php

use humhub\helpers\Html;
use humhub\modules\humhubreactions\components\ReactionRegistry;

/**
 * @var yii\web\View $this
 * @var string $uniqueId
 * @var string $objectModel
 * @var int $objectId
 * @var array{
 *     topReactions: list<string>,
 *     totalCount: int
 * } $summary
 * @var list<string> $topReactions
 * @var int $totalCount
 * @var string $title
 * @var string $userListUrl
 */
?>

<div class="hh-reactions-summary"
     id="hhReactionsSummary_<?= Html::encode($uniqueId) ?>"
     data-object-model="<?= Html::encode($objectModel) ?>"
     data-object-id="<?= (int) $objectId ?>">

    <a href="<?= Html::encode($userListUrl) ?>"
       class="hh-reactions-summary-link"
       data-bs-target="#globalModal"
       title="<?= Html::encode($title) ?>"
       data-bs-toggle="tooltip"
       data-placement="top">

        <span class="hh-reactions-summary-icons">
            <?php foreach ($topReactions as $index => $reactionKey): ?>
                <?php $meta = ReactionRegistry::getReactionMeta($reactionKey); ?>
                <?php if ($meta === null)
                {
                    continue;
                } ?>
                <span class="hh-reactions-summary-icon" style="z-index: <?= 10 - $index ?>">
                    <?= $meta['emoji'] ?>
                </span>
            <?php endforeach; ?>
        </span>

        <span class="hh-reactions-summary-count"><?= (int) $totalCount ?></span>
    </a>
</div>
