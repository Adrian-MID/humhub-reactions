<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\content\components\ContentAddonActiveRecord;
use humhub\modules\humhubreactions\tests\TestCase;
use humhub\modules\humhubreactions\tests\support\TestCommentObject;
use humhub\modules\humhubreactions\tests\support\TestContentObject;
use humhub\modules\humhubreactions\tests\support\TestablePost;
use humhub\modules\humhubreactions\tests\support\TestableReaction;
use humhub\modules\humhubreactions\tests\support\TestReactionContent;

class ReactionTest extends TestCase
{
    public function testGetReactedRecordReturnsPostWhenReactionTargetsPost(): void
    {
        $post = new TestContentObject();
        $post->id = 42;

        $reaction = new TestableReaction();
        $reaction->testSource = $post;

        self::assertSame($post, $reaction->getReactedRecord());
    }

    public function testGetReactedRecordReturnsNullWhenSourceIsUnavailable(): void
    {
        $reaction = new TestableReaction();
        $reaction->testSource = null;

        self::assertNull($reaction->getReactedRecord());
    }

    public function testGetReactedRecordReturnsCommentWhenReactionTargetsComment(): void
    {
        $post = new TestablePost(42);
        $comment = new TestCommentObject();
        $comment->id = 99;
        $comment->testContent = new TestReactionContent($post);

        $reaction = new TestableReaction([
            'object_model' => TestCommentObject::class,
            'object_id' => 99,
            'emoji_key' => 'thumbs_up',
        ]);
        $reaction->testSource = $comment;

        $reactedRecord = $reaction->getReactedRecord();
        self::assertSame($comment, $reactedRecord);
        self::assertInstanceOf(ContentAddonActiveRecord::class, $reactedRecord);
        self::assertNotInstanceOf(ContentActiveRecord::class, $reactedRecord);
    }
}
