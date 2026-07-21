<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\comment\widgets\CommentEntryLinks;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\content\components\ContentAddonActiveRecord;
use humhub\modules\content\widgets\WallEntryLinks;
use humhub\modules\humhubreactions\Events;
use humhub\modules\humhubreactions\tests\support\TestCommentObject;
use humhub\modules\humhubreactions\tests\support\TestContentObject;
use humhub\modules\humhubreactions\tests\TestCase;
use humhub\modules\humhubreactions\widgets\ReactionButton;
use humhub\modules\like\widgets\LikeLink;
use yii\base\Event;

class EventsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $settings = $this->app->humhubReactionsModule->settings;
        $settings->set('enabled', 1);
        $settings->set('reactionsConfig', json_encode([
            ['key' => 'thumbs_up', 'emoji' => '👍', 'label' => 'Like', 'sortOrder' => 10],
            ['key' => 'red_heart', 'emoji' => '❤️', 'label' => 'Love', 'sortOrder' => 20],
        ]));
        $settings->set('replaceLike', 1);
    }

    public function testRegistersReactionButtonForWallEntryLinks(): void
    {
        $object = new TestContentObject();
        $links = new WallEntryLinks();
        $links->object = $object;

        $linksEvent = new Event();
        $linksEvent->sender = $links;
        Events::onWallEntryLinksInit($linksEvent);

        self::assertCount(1, $links->widgets);
        self::assertSame(ReactionButton::class, $links->widgets[0][0]);
    }

    public function testRemovesLikeLinkWhenReplaceLikeIsEnabled(): void
    {
        $links = new WallEntryLinks();
        $links->addWidget(LikeLink::class, [], ['sortOrder' => 20]);

        $event = new Event();
        $event->sender = $links;
        Events::onWallEntryLinksRun($event);

        self::assertSame([], $links->widgets);
    }

    public function testRegistersCommentReactionButtonForContentAddonRecord(): void
    {
        $object = new TestCommentObject();
        self::assertInstanceOf(ContentAddonActiveRecord::class, $object);
        self::assertNotInstanceOf(ContentActiveRecord::class, $object);

        $links = new CommentEntryLinks();
        $links->object = $object;

        $event = new Event();
        $event->sender = $links;
        Events::onCommentEntryLinksInit($event);

        self::assertCount(1, $links->widgets);
        self::assertSame(ReactionButton::class, $links->widgets[0][0]);
        self::assertSame(110, $links->widgets[0][2]['sortOrder']);
    }

    public function testDoesNotRegisterWidgetsWhenModuleIsInactive(): void
    {
        $this->app->humhubReactionsModule->settings->set('enabled', 0);

        $links = new WallEntryLinks();
        $links->object = new TestContentObject();

        $event = new Event();
        $event->sender = $links;
        Events::onWallEntryLinksInit($event);

        self::assertSame([], $links->widgets);
    }
}
