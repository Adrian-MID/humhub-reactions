<?php

namespace humhub\modules\humhubreactions\tests\support;

use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\humhubreactions\models\Reaction;
use humhub\modules\user\models\User;

/**
 * In-memory Reaction stand-in for notification integration tests.
 */
class TestableReaction extends Reaction
{
    /** @var array<string, self> */
    private static array $records = [];

    public bool $isNewRecord = true;

    public int $id = 0;

    public string $object_model = '';

    public int $object_id = 0;

    public string $emoji_key = '';

    public int $created_by = 0;

    public ?TestReactionContent $testContent = null;

    public ?object $testSource = null;

    /** @var User|null */
    public $testUser = null;

    public static function reset(): void
    {
        self::$records = [];
    }

    /**
     * @param array<string, mixed> $condition
     */
    public static function findOne($condition): ?self
    {
        $key = self::keyFromCondition($condition);

        return self::$records[$key] ?? null;
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        foreach ($config as $name => $value)
        {
            if (property_exists($this, $name))
            {
                $this->$name = $value;
            }
        }
    }

    public function save($runValidation = true, $attributeNames = null): bool
    {
        if ($this->isNewRecord)
        {
            $this->id = count(self::$records) + 1;
            self::$records[self::keyFromReaction($this)] = $this;
            $this->isNewRecord = false;
        }

        return true;
    }

    public function delete(): bool
    {
        unset(self::$records[self::keyFromReaction($this)]);

        return true;
    }

    public function refresh(): void
    {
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
     * @return object|null
     */
    public function getSource()
    {
        return $this->testSource;
    }

    /**
     * @param array<string, mixed> $condition
     */
    private static function keyFromCondition(array $condition): string
    {
        return implode('|', [
            (string) ($condition['object_model'] ?? ''),
            (string) ($condition['object_id'] ?? ''),
            (string) ($condition['created_by'] ?? ''),
        ]);
    }

    private static function keyFromReaction(self $reaction): string
    {
        return self::keyFromCondition([
            'object_model' => $reaction->object_model,
            'object_id' => $reaction->object_id,
            'created_by' => $reaction->created_by,
        ]);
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

class TestFollowerQuery
{
    public function __construct(
        public readonly int $postId,
    ) {
    }
}

class TestablePost extends ContentActiveRecord
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function getPrimaryKey($asArray = false)
    {
        return $this->id;
    }

    public function getFollowersWithNotificationQuery(): TestFollowerQuery
    {
        return new TestFollowerQuery($this->id);
    }
}

/**
 * Simulates HumHub posts where follower queries come from the Followable behavior via __call.
 */
class TestBehaviorOnlyPost extends ContentActiveRecord
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function getPrimaryKey($asArray = false)
    {
        return $this->id;
    }

    /**
     * @param array<int, mixed> $params
     */
    public function __call($name, $params)
    {
        if ($name === 'getFollowersWithNotificationQuery')
        {
            return new TestFollowerQuery($this->id);
        }

        throw new \BadMethodCallException('Unknown method: ' . $name);
    }
}

class CapturingReactionNotificationService extends \humhub\modules\humhubreactions\components\ReactionNotificationService
{
    /** @var list<array{originator: User, reaction: TestableReaction, query: TestFollowerQuery}> */
    public static array $dispatches = [];

    public static function reset(): void
    {
        self::$dispatches = [];
    }

    /**
     * @param object $followerQuery
     */
    protected static function dispatchNewReactionNotification(User $originator, Reaction $reaction, $followerQuery): void
    {
        self::$dispatches[] = [
            'originator' => $originator,
            'reaction' => $reaction,
            'query' => $followerQuery,
        ];
    }
}

class TestableReactionService extends \humhub\modules\humhubreactions\components\ReactionService
{
    public static int $notifyCount = 0;

    public static int $activityCount = 0;

    public static int $actingUserId = 0;

    public static function reset(): void
    {
        self::$notifyCount = 0;
        self::$activityCount = 0;
        self::$actingUserId = 0;
        TestableReaction::reset();
    }

    protected static function findUserReaction(string $objectModel, int $objectId, int $userId): ?Reaction
    {
        return TestableReaction::findOne([
            'object_model' => $objectModel,
            'object_id' => $objectId,
            'created_by' => $userId,
        ]);
    }

    protected static function createReaction(string $objectModel, int $objectId): Reaction
    {
        return new TestableReaction([
            'object_model' => $objectModel,
            'object_id' => $objectId,
        ]);
    }

    protected static function saveReaction(Reaction $reaction): bool
    {
        if ($reaction instanceof TestableReaction)
        {
            $reaction->created_by = self::$actingUserId;
        }

        return parent::saveReaction($reaction);
    }

    protected static function notifyReactionCreated(Reaction $reaction): void
    {
        self::$notifyCount++;
    }

    protected static function recordReactionActivity(Reaction $reaction): void
    {
        self::$activityCount++;
    }
}
