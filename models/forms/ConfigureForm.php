<?php

namespace humhub\modules\humhubreactions\models\forms;

use humhub\components\SettingsManager;
use humhub\modules\humhubreactions\components\ReactionRegistry;
use humhub\modules\humhubreactions\Module;
use Yii;
use yii\base\Model;

class ConfigureForm extends Model
{
    public bool $enabled = false;

    public bool $replaceLike = true;

    /** @var list<array{key: string, emoji: string, label: string, sortOrder: int}> */
    public array $reactions = [];

    public string $reactionsJson = '';

    /**
     * @inheritdoc
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [
            [['enabled', 'replaceLike'], 'boolean'],
            [['reactionsJson'], 'string'],
            [['reactions'], 'validateReactions'],
        ];
    }

    /**
     * @inheritdoc
     * @return array<string, string>
     */
    public function attributeLabels(): array
    {
        return [
            'enabled' => Yii::t('HumhubReactionsModule.base', 'Enable emoji reactions'),
            'replaceLike' => Yii::t('HumhubReactionsModule.base', 'Replace the default Like button'),
            'reactions' => Yii::t('HumhubReactionsModule.base', 'Available reactions'),
        ];
    }

    /**
     * @inheritdoc
     * @return array<string, string>
     */
    public function attributeHints(): array
    {
        return [
            'replaceLike' => Yii::t(
                'HumhubReactionsModule.base',
                'When enabled, the standard HumHub Like button is hidden and replaced by emoji reactions.'
            ),
            'reactions' => Yii::t(
                'HumhubReactionsModule.base',
                'Choose any emojis users can pick from. At least one reaction must stay enabled.'
            ),
        ];
    }

    public function validateReactions(string $attribute): void
    {
        $this->parseReactionsJson();

        if (!$this->enabled)
        {
            return;
        }

        if ($this->reactions === [])
        {
            $this->addError(
                $attribute,
                Yii::t('HumhubReactionsModule.base', 'Select at least one reaction.')
            );
        }
    }

    public function loadSettings(): void
    {
        $settings = self::getSettings();

        $this->enabled = (bool) $settings['enabled'];
        $this->replaceLike = (bool) $settings['replaceLike'];
        $this->reactions = $settings['reactions'];
        $encoded = json_encode($this->reactions);
        $this->reactionsJson = $encoded === false ? '[]' : $encoded;
    }

    public function save(): bool
    {
        $this->parseReactionsJson();

        if (!$this->validate())
        {
            return false;
        }

        $reactions = $this->reactions !== []
            ? ReactionRegistry::normaliseReactions($this->reactions)
            : ReactionRegistry::getDefaultReactions();

        $settings = self::getSettingsManager();
        $settings->set('enabled', (int) $this->enabled);
        $settings->set('replaceLike', (int) $this->replaceLike);
        $settings->set('reactionsConfig', json_encode($reactions));

        return true;
    }

    public static function isActive(): bool
    {
        if (!Yii::$app->isInstalled() || !Yii::$app->isDatabaseInstalled())
        {
            return false;
        }

        $settings = self::getSettings();

        return (bool) $settings['enabled'] && $settings['reactions'] !== [];
    }

    public static function shouldReplaceLike(): bool
    {
        return self::isActive() && (bool) self::getSettings()['replaceLike'];
    }

    /**
     * @return list<string>
     */
    public static function getEnabledReactionKeys(): array
    {
        return array_column(self::getStoredReactions(), 'key');
    }

    /**
     * @return list<array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    public static function getEnabledReactions(): array
    {
        return self::getStoredReactions();
    }

    /**
     * @return list<array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    public static function getStoredReactions(): array
    {
        return self::getSettings()['reactions'];
    }

    /**
     * @return array{
     *     enabled: bool|int|string,
     *     replaceLike: bool|int|string,
     *     reactions: list<array{key: string, emoji: string, label: string, sortOrder: int}>
     * }
     */
    public static function getSettings(): array
    {
        $settings = self::getSettingsManager();

        return [
            'enabled' => self::getStoredEnabledValue($settings, 'enabled'),
            'replaceLike' => self::getStoredEnabledValue($settings, 'replaceLike', true),
            'reactions' => self::parseStoredReactions($settings),
        ];
    }

    /**
     * Client-safe settings for browser JavaScript.
     *
     * @return array{
     *     reactions: list<array{key: string, emoji: string, label: string, sortOrder: int}>,
     *     replaceLike: bool
     * }
     */
    public static function getPublicClientConfig(): array
    {
        return [
            'reactions' => self::getEnabledReactions(),
            'replaceLike' => self::shouldReplaceLike(),
        ];
    }

    /**
     * @return list<array{key: string, emoji: string, label: string, sortOrder: int}>
     */
    private static function parseStoredReactions(SettingsManager $settings): array
    {
        $storedConfig = $settings->get('reactionsConfig');
        if ($storedConfig === null)
        {
            return ReactionRegistry::getDefaultReactions();
        }

        $config = is_string($storedConfig) ? $storedConfig : (is_scalar($storedConfig) ? (string) $storedConfig : '[]');
        if ($config === '' || $config === '[]')
        {
            return [];
        }

        $decoded = json_decode($config, true);
        if (!is_array($decoded))
        {
            return [];
        }

        return ReactionRegistry::normaliseReactions(self::decodeReactionList($decoded));
    }

    /**
     * @return bool|int|string
     */
    private static function getStoredEnabledValue(SettingsManager $settings, string $key, bool $default = false): bool|int|string
    {
        $value = $settings->get($key, $default);

        if (is_bool($value) || is_int($value) || is_string($value))
        {
            return $value;
        }

        return $default;
    }

    private static function getSettingsManager(): SettingsManager
    {
        $module = Yii::$app->getModule('humhub-reactions', false);
        if ($module instanceof Module)
        {
            return $module->settings;
        }

        return new SettingsManager(['moduleId' => 'humhub-reactions']);
    }

    private function parseReactionsJson(): void
    {
        if ($this->reactionsJson === '')
        {
            return;
        }

        $decoded = json_decode($this->reactionsJson, true);
        if (is_array($decoded))
        {
            $this->reactions = ReactionRegistry::normaliseReactions(self::decodeReactionList($decoded));
        }
    }

    /**
     * @param array<mixed, mixed> $decoded
     * @return list<array{key?: string, emoji?: string, label?: string, sortOrder?: int}>
     */
    private static function decodeReactionList(array $decoded): array
    {
        $reactions = [];

        foreach ($decoded as $reaction)
        {
            if (!is_array($reaction))
            {
                continue;
            }

            $entry = [];
            if (isset($reaction['key']) && is_string($reaction['key']))
            {
                $entry['key'] = $reaction['key'];
            }
            if (isset($reaction['emoji']) && is_string($reaction['emoji']))
            {
                $entry['emoji'] = $reaction['emoji'];
            }
            if (isset($reaction['label']) && is_string($reaction['label']))
            {
                $entry['label'] = $reaction['label'];
            }
            if (isset($reaction['sortOrder']) && is_int($reaction['sortOrder']))
            {
                $entry['sortOrder'] = $reaction['sortOrder'];
            }

            $reactions[] = $entry;
        }

        return $reactions;
    }
}
