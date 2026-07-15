<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\activity\interfaces\ConfigurableActivityInterface;
use humhub\modules\humhubreactions\activities\Reacted;
use humhub\modules\humhubreactions\tests\TestCase;

class ReactedActivityTest extends TestCase
{
    public function testReactedIsConfigurableActivity(): void
    {
        $activity = new Reacted();

        self::assertInstanceOf(ConfigurableActivityInterface::class, $activity);
        self::assertSame('humhub-reactions', $activity->moduleId);
        self::assertSame('reacted', $activity->viewName);
        self::assertSame('Reactions', $activity->getTitle());
        self::assertSame('Whenever someone reacts to a post or comment.', $activity->getDescription());
    }
}
