<?php

namespace humhub\modules\humhubreactions\tests\support;

use humhub\modules\content\components\ContentAddonActiveRecord;

/**
 * Stand-in for HumHub comments, which are ContentAddonActiveRecord but not ContentActiveRecord.
 */
class TestCommentObject extends ContentAddonActiveRecord
{
    public int $id = 42;

    public string $message = 'A test comment';

    /** @var \humhub\modules\user\models\User|null */
    public $user = null;

    public ?TestReactionContent $testContent = null;

    /**
     * @param bool $asArray
     * @return int|array<int, int>|string|null
     */
    public function getPrimaryKey($asArray = false)
    {
        return $this->id;
    }

    public function getUniqueId(): string
    {
        return 'test-comment-' . $this->id;
    }

    public function getContent(): object
    {
        if ($this->testContent === null)
        {
            throw new \Exception('Missing content');
        }

        return $this->testContent;
    }

    /**
     * @param bool|string $scheme
     */
    public function getUrl($scheme = true): string
    {
        return '/comment/perma?id=' . $this->id;
    }

    public function getContentName(): string
    {
        return 'comment';
    }

    public function getContentDescription(): string
    {
        return $this->message;
    }
}
