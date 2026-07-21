<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\humhubreactions\components\ReactionNotificationService;
use humhub\modules\humhubreactions\tests\TestCase;
use humhub\modules\humhubreactions\tests\support\CapturingReactionNotificationService;
use humhub\modules\humhubreactions\tests\support\TestBehaviorOnlyPost;
use humhub\modules\humhubreactions\tests\support\TestCommentObject;
use humhub\modules\humhubreactions\tests\support\TestablePost;
use humhub\modules\humhubreactions\tests\support\TestableReaction;
use humhub\modules\humhubreactions\tests\support\TestFollowerQuery;
use humhub\modules\humhubreactions\tests\support\TestReactionContent;
use humhub\modules\user\models\User;

class ReactionNotificationServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        CapturingReactionNotificationService::reset();
        parent::tearDown();
    }

    public function testNotifyDispatchesFollowerQueryForNewReaction(): void
    {
        $post = new TestablePost(42);
        $originator = new User();
        $originator->id = 7;

        $reaction = new TestableReaction([
            'object_model' => TestablePost::class,
            'object_id' => 42,
            'emoji_key' => 'thumbs_up',
            'created_by' => 7,
        ]);
        $reaction->testSource = $post;
        $reaction->testContent = new TestReactionContent($post);
        $reaction->user = $originator;

        CapturingReactionNotificationService::notify($reaction);

        self::assertCount(1, CapturingReactionNotificationService::$dispatches);

        $dispatch = CapturingReactionNotificationService::$dispatches[0];
        self::assertSame($originator, $dispatch['originator']);
        self::assertSame($reaction, $dispatch['reaction']);
        self::assertInstanceOf(TestFollowerQuery::class, $dispatch['query']);
        self::assertSame(42, $dispatch['query']->postId);
    }

    public function testNotifyDispatchesWhenReactionTargetsComment(): void
    {
        $post = new TestablePost(42);
        $comment = new TestCommentObject();
        $comment->id = 99;
        $comment->testContent = new TestReactionContent($post);
        $originator = new User();
        $originator->id = 7;

        $reaction = new TestableReaction([
            'object_model' => TestCommentObject::class,
            'object_id' => 99,
            'emoji_key' => 'thumbs_up',
            'created_by' => 7,
        ]);
        $reaction->testSource = $comment;
        $reaction->testContent = new TestReactionContent($post);
        $reaction->user = $originator;

        CapturingReactionNotificationService::notify($reaction);

        self::assertCount(1, CapturingReactionNotificationService::$dispatches);
        self::assertSame(42, CapturingReactionNotificationService::$dispatches[0]['query']->postId);
        self::assertSame($comment, $reaction->getReactedRecord());
    }

    public function testNotifyUsesFollowerQueryFromReactedPost(): void
    {
        $post = new TestablePost(99);

        $reaction = new TestableReaction([
            'emoji_key' => 'red_heart',
        ]);
        $reaction->testSource = $post;
        $reaction->testContent = new TestReactionContent($post);
        $reaction->user = new User();

        CapturingReactionNotificationService::notify($reaction);

        $query = CapturingReactionNotificationService::$dispatches[0]['query'];
        self::assertInstanceOf(TestFollowerQuery::class, $query);
        self::assertSame(99, $query->postId);
    }

    public function testNotifySkipsWhenReactedRecordCannotBeResolved(): void
    {
        $reaction = new TestableReaction([
            'emoji_key' => 'thumbs_up',
        ]);
        $reaction->testContent = null;
        $reaction->testUser = new User();

        CapturingReactionNotificationService::notify($reaction);

        self::assertSame([], CapturingReactionNotificationService::$dispatches);
    }

    public function testNotifySkipsWhenOriginatorIsMissing(): void
    {
        $post = new TestablePost(1);

        $reaction = new TestableReaction([
            'emoji_key' => 'thumbs_up',
        ]);
        $reaction->testSource = $post;
        $reaction->testContent = new TestReactionContent($post);

        CapturingReactionNotificationService::notify($reaction);

        self::assertSame([], CapturingReactionNotificationService::$dispatches);
    }

    public function testNotifyWorksWhenFollowerQueryComesFromBehavior(): void
    {
        $post = new TestBehaviorOnlyPost(55);
        self::assertFalse(method_exists($post, 'getFollowersWithNotificationQuery'));

        $reaction = new TestableReaction([
            'emoji_key' => 'thumbs_up',
        ]);
        $reaction->testSource = $post;
        $reaction->testContent = new TestReactionContent($post);
        $reaction->user = new User();

        CapturingReactionNotificationService::notify($reaction);

        self::assertCount(1, CapturingReactionNotificationService::$dispatches);
        self::assertSame(55, CapturingReactionNotificationService::$dispatches[0]['query']->postId);
    }

    public function testProductionServiceExposesDispatchHook(): void
    {
        self::assertTrue(method_exists(ReactionNotificationService::class, 'dispatchNewReactionNotification'));
    }
}
