<?php

namespace humhub\modules\humhubreactions\tests\unit;

use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\components\ReactionService;
use humhub\modules\humhubreactions\models\forms\ConfigureForm;
use humhub\modules\humhubreactions\tests\TestCase;

class ConfigureFormTest extends TestCase
{
    public function testIsActiveRequiresEnabledStateAndAtLeastOneReaction(): void
    {
        $settings = $this->app->humhubReactionsModule->settings;
        $settings->set('enabled', 1);
        $settings->set('reactionsConfig', json_encode([
            ['key' => 'thumbs_up', 'emoji' => '👍', 'label' => 'Like', 'sortOrder' => 10],
            ['key' => 'red_heart', 'emoji' => '❤️', 'label' => 'Love', 'sortOrder' => 20],
        ]));

        self::assertTrue(ConfigureForm::isActive());

        $settings->set('reactionsConfig', '[]');
        self::assertFalse(ConfigureForm::isActive());
    }

    public function testIsActiveReturnsFalseWhenHumHubIsNotInstalled(): void
    {
        $this->app->installed = false;

        self::assertFalse(ConfigureForm::isActive());
    }

    public function testSavePersistsSettings(): void
    {
        $form = new ConfigureForm();
        $form->enabled = true;
        $form->replaceLike = false;
        $form->reactionsJson = json_encode([
            ['key' => 'thumbs_up', 'emoji' => '👍', 'label' => 'Like', 'sortOrder' => 10],
            ['key' => 'face_with_open_mouth', 'emoji' => '😮', 'label' => 'Wow', 'sortOrder' => 20],
            ['key' => 'crying_face', 'emoji' => '😢', 'label' => 'Sad', 'sortOrder' => 30],
        ]);

        self::assertTrue($form->save());

        $settings = $this->app->humhubReactionsModule->settings->all();
        self::assertSame(1, $settings['enabled']);
        self::assertSame(0, $settings['replaceLike']);
        $storedReactions = json_decode((string) $settings['reactionsConfig'], true);
        self::assertIsArray($storedReactions);
        self::assertCount(3, $storedReactions);
        self::assertSame('thumbs_up', $storedReactions[0]['key']);
    }

    public function testValidationRequiresAtLeastOneReactionWhenEnabled(): void
    {
        $form = new ConfigureForm();
        $form->enabled = true;
        $form->reactionsJson = '[]';

        self::assertFalse($form->validate());
        self::assertNotSame([], $form->getErrors('reactions'));
    }

    public function testGetEnabledReactionKeysFallsBackToDefaults(): void
    {
        self::assertSame(
            ReactionRegistry::getDefaultEnabledKeys(),
            ConfigureForm::getEnabledReactionKeys()
        );
    }

    public function testShouldReplaceLikeRequiresActiveModuleAndSetting(): void
    {
        $settings = $this->app->humhubReactionsModule->settings;
        $settings->set('enabled', 1);
        $settings->set('reactionsConfig', json_encode([
            ['key' => 'like', 'emoji' => '👍', 'label' => 'Like', 'sortOrder' => 10],
        ]));
        $settings->set('replaceLike', 1);

        self::assertTrue(ConfigureForm::shouldReplaceLike());

        $settings->set('replaceLike', 0);
        self::assertFalse(ConfigureForm::shouldReplaceLike());
    }
}
