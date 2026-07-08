<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\humhubreactions\components\EmojiCatalog;
use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\tests\TestCase;

class ReactionRegistryTest extends TestCase
{
    public function testDefaultDefinitionsUseCatalogKeys(): void
    {
        $definitions = ReactionRegistry::getDefaultDefinitions();

        self::assertArrayHasKey('thumbs_up', $definitions);
        self::assertSame('👍', $definitions['thumbs_up']['emoji']);
        self::assertSame('❤️', $definitions['red_heart']['emoji']);
        self::assertSame('😂', $definitions['face_with_tears_of_joy']['emoji']);
    }

    public function testDefaultEmojiSpecsMatchCatalogSlugs(): void
    {
        foreach (ReactionRegistry::getDefaultEmojiSpecs() as $spec)
        {
            self::assertTrue(EmojiCatalog::isKnownEmoji($spec['emoji']));
            self::assertSame($spec['slug'], EmojiCatalog::keyFromEmoji($spec['emoji']));
        }
    }

    public function testGetEnabledReactionsFiltersAndSorts(): void
    {
        $reactions = ReactionRegistry::getEnabledReactions(['enraged_face', 'thumbs_up', 'red_heart']);

        self::assertCount(3, $reactions);
        self::assertSame('thumbs_up', $reactions[0]['key']);
        self::assertSame('red_heart', $reactions[1]['key']);
        self::assertSame('enraged_face', $reactions[2]['key']);
    }

    public function testIsValidKeyChecksEnabledList(): void
    {
        self::assertTrue(ReactionRegistry::isValidKey('red_heart', ['thumbs_up', 'red_heart']));
        self::assertFalse(ReactionRegistry::isValidKey('face_with_open_mouth', ['thumbs_up', 'red_heart']));
        self::assertFalse(ReactionRegistry::isValidKey('unknown', ['thumbs_up', 'red_heart']));
    }

    public function testNormaliseReactionsDedupesByKeyAndEmoji(): void
    {
        $reactions = ReactionRegistry::normaliseReactions([
            ['emoji' => '👍', 'label' => 'Like'],
            ['emoji' => '👍', 'label' => 'Duplicate'],
            ['emoji' => '❤️', 'label' => 'Love'],
        ]);

        self::assertCount(2, $reactions);
        self::assertSame('👍', $reactions[0]['emoji']);
        self::assertSame('thumbs_up', $reactions[0]['key']);
        self::assertSame('❤️', $reactions[1]['emoji']);
        self::assertSame('red_heart', $reactions[1]['key']);
    }
}
