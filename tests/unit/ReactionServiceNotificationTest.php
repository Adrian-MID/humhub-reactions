<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\humhubreactions\tests\TestCase;
use humhub\modules\humhubreactions\tests\support\TestCommentObject;
use humhub\modules\humhubreactions\tests\support\TestablePost;
use humhub\modules\humhubreactions\tests\support\TestableReactionService;

class ReactionServiceNotificationTest extends TestCase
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

        TestableReactionService::reset();
        TestableReactionService::$actingUserId = 5;
    }

    protected function tearDown(): void
    {
        TestableReactionService::reset();
        parent::tearDown();
    }

    public function testToggleReactionNotifiesOnlyForNewReaction(): void
    {
        $objectModel = TestablePost::class;
        $objectId = 42;

        TestableReactionService::toggleReaction($objectModel, $objectId, 5, 'thumbs_up');

        self::assertSame(1, TestableReactionService::$notifyCount);
        self::assertSame(1, TestableReactionService::$activityCount);
    }

    public function testToggleReactionDoesNotNotifyWhenChangingEmoji(): void
    {
        $objectModel = TestablePost::class;
        $objectId = 42;

        TestableReactionService::toggleReaction($objectModel, $objectId, 5, 'thumbs_up');
        TestableReactionService::toggleReaction($objectModel, $objectId, 5, 'red_heart');

        self::assertSame(1, TestableReactionService::$notifyCount);
        self::assertSame(1, TestableReactionService::$activityCount);
    }

    public function testToggleReactionDoesNotNotifyWhenRemovingReaction(): void
    {
        $objectModel = TestablePost::class;
        $objectId = 42;

        TestableReactionService::toggleReaction($objectModel, $objectId, 5, 'thumbs_up');
        TestableReactionService::toggleReaction($objectModel, $objectId, 5, 'thumbs_up');

        self::assertSame(1, TestableReactionService::$notifyCount);
        self::assertSame(1, TestableReactionService::$activityCount);
    }

    public function testToggleReactionNotifiesAgainForNewReactionOnDifferentPost(): void
    {
        $objectModel = TestablePost::class;

        TestableReactionService::toggleReaction($objectModel, 1, 5, 'thumbs_up');
        TestableReactionService::toggleReaction($objectModel, 2, 5, 'thumbs_up');

        self::assertSame(2, TestableReactionService::$notifyCount);
        self::assertSame(2, TestableReactionService::$activityCount);
    }

    public function testToggleReactionNotifiesForCommentReaction(): void
    {
        TestableReactionService::toggleReaction(TestCommentObject::class, 99, 5, 'thumbs_up');

        self::assertSame(1, TestableReactionService::$notifyCount);
        self::assertSame(1, TestableReactionService::$activityCount);
    }
}
