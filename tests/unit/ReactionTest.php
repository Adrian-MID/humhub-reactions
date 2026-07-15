<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\humhubreactions\models\Reaction;
use humhub\modules\humhubreactions\tests\TestCase;
use humhub\modules\humhubreactions\tests\support\TestContentObject;

class ReactionTest extends TestCase
{
    public function testGetReactedRecordReturnsPostFromContent(): void
    {
        $post = new TestContentObject();
        $post->id = 42;

        $reaction = new TestableReaction();
        $reaction->testContent = new TestReactionContent($post);

        self::assertSame($post, $reaction->getReactedRecord());
    }

    public function testGetReactedRecordReturnsNullWhenContentIsUnavailable(): void
    {
        $reaction = new TestableReaction();
        $reaction->testContent = null;

        self::assertNull($reaction->getReactedRecord());
    }
}

class TestableReaction extends Reaction
{
    public ?TestReactionContent $testContent = null;

    public function getContent()
    {
        if ($this->testContent === null)
        {
            throw new \Exception('Missing content');
        }

        return $this->testContent;
    }
}

class TestReactionContent
{
    public function __construct(
        private readonly ContentActiveRecord $record,
    ) {
    }

    public function getPolymorphicRelation(): ContentActiveRecord
    {
        return $this->record;
    }
}
