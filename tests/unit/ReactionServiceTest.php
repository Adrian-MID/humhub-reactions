<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\humhubreactions\components\ReactionService;
use humhub\modules\humhubreactions\tests\TestCase;

class ReactionServiceTest extends TestCase
{
    public function testGetTopReactionKeysReturnsHighestCountsFirst(): void
    {
        $top = ReactionService::getTopReactionKeys([
            'like' => 2,
            'love' => 10,
            'haha' => 5,
            'wow' => 0,
        ]);

        self::assertSame(['love', 'haha', 'like'], $top);
    }

    public function testGetTopReactionKeysIgnoresZeroCounts(): void
    {
        $top = ReactionService::getTopReactionKeys([
            'like' => 0,
            'love' => 0,
        ]);

        self::assertSame([], $top);
    }
}
