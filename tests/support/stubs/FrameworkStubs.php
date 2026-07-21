<?php

namespace yii\base;

class Model
{
    /** @var array<string, list<string>> */
    private array $errors = [];

    /**
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [];
    }

    public function validate(?array $attributeNames = null): bool
    {
        $this->errors = [];

        foreach ($this->rules() as $rule)
        {
            if (!is_array($rule) || count($rule) < 2)
            {
                continue;
            }

            $attributes = (array) $rule[0];
            $validator = $rule[1];

            if (is_string($validator) && str_starts_with($validator, 'validate'))
            {
                foreach ($attributes as $attribute)
                {
                    $this->$validator($attribute);
                }
            }
        }

        return $this->errors === [];
    }

    public function addError(string $attribute, string $error): void
    {
        $this->errors[$attribute][] = $error;
    }

    /**
     * @return array<string, list<string>>|list<string>
     */
    public function getErrors(?string $attribute = null): array
    {
        if ($attribute !== null)
        {
            return $this->errors[$attribute] ?? [];
        }

        return $this->errors;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function load(array $data, ?string $formName = null): bool
    {
        foreach ($data as $key => $value)
        {
            if (property_exists($this, $key))
            {
                $this->$key = $value;
            }
        }

        return true;
    }
}

class Event
{
    /** @var object|null */
    public $sender;
}

class BaseObject
{
}

class Component extends BaseObject
{
}

class Widget extends Component
{
}

class Module extends Component
{
}

namespace humhub\components;

class Module extends \yii\base\Module
{
    /** @var SettingsManager */
    public $settings;
}

class SettingsManager
{
    /** @var array<string, mixed> */
    private array $values = [];

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
    }

    public function get(string $name, mixed $default = null): mixed
    {
        return $this->values[$name] ?? $default;
    }

    public function set(string $name, mixed $value): void
    {
        $this->values[$name] = $value;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->values;
    }
}

class ActiveRecord extends \yii\base\Component
{
    public function hasAttribute(string $name): bool
    {
        return false;
    }
}

namespace humhub\components\assets;

class AssetBundle extends \yii\base\Component
{
    /**
     * @param mixed $view
     * @return static
     */
    public static function register($view)
    {
        return new static();
    }
}

namespace humhub\widgets;

class BaseStack extends \yii\base\Widget
{
    public const EVENT_INIT = 'init';
    public const EVENT_RUN = 'run';

    /** @var object|null */
    public $object = null;

    /** @var list<array{0: class-string, 1: array<string, mixed>, 2: array<string, mixed>}> */
    public $widgets = [];

    public function addWidget(string $className, array $params = [], array $options = []): void
    {
        $this->widgets[] = [$className, $params, $options];
    }

    public function removeWidget(string $className): void
    {
        foreach ($this->widgets as $key => $widget)
        {
            if ($widget[0] === $className)
            {
                unset($this->widgets[$key]);
            }
        }
    }
}

namespace humhub\modules\content\widgets;

class WallEntryLinks extends \humhub\widgets\BaseStack
{
}

class WallEntryAddons extends \humhub\widgets\BaseStack
{
}

namespace humhub\modules\comment\widgets;

class CommentEntryLinks extends \humhub\widgets\BaseStack
{
}

namespace humhub\modules\like\widgets;

class LikeLink
{
}

namespace humhub\modules\content\components;

class ContentActiveRecord extends \humhub\components\ActiveRecord
{
    /** @var object|null */
    public $content;

    /** @var \humhub\modules\user\models\User|null */
    public $owner;

    public function getUniqueId(): string
    {
        return 'test-object';
    }

    /**
     * @param bool $asArray
     * @return int|array<int, int>|string|null
     */
    public function getPrimaryKey($asArray = false)
    {
        return 1;
    }
}

class ContentAddonActiveRecord extends \humhub\components\ActiveRecord
{
    /** @var object|null */
    public $content;

    /** @var object|null */
    public $user;

    public function getUniqueId(): string
    {
        return 'test-addon';
    }

    /**
     * @param bool $asArray
     * @return int|array<int, int>|string|null
     */
    public function getPrimaryKey($asArray = false)
    {
        return 1;
    }

    public function getContent(): object
    {
        if ($this->content === null)
        {
            throw new \Exception('Could not find content of addon!');
        }

        return $this->content;
    }

    /**
     * @return ContentActiveRecord|ContentAddonActiveRecord|null
     */
    public function getSource()
    {
        return null;
    }

    /**
     * @param array<string, mixed> $changedAttributes
     */
    public function afterSave($insert, $changedAttributes)
    {
        return true;
    }

    public function beforeDelete(): bool
    {
        return true;
    }
}

namespace humhub\modules\user\models;

class User extends \humhub\components\ActiveRecord
{
    public int $id = 0;
}

namespace humhub\modules\notification\components;

class NotificationCategory
{
    public string $id = '';
}

class BaseNotification extends \humhub\components\SocialActivity
{
    public $moduleId = '';

    public $viewName = '';

    public int $groupCount = 0;

    /** @var array<string, mixed>|null */
    public $payload = null;

    /** @var object */
    public $record;

    /** @var object */
    public $originator;

    /** @var object */
    public $source;

    /**
     * @return static
     */
    public static function instance()
    {
        return new static();
    }

    /**
     * @return $this
     */
    public function from($originator)
    {
        $this->originator = $originator;

        return $this;
    }

    /**
     * @return $this
     */
    public function about($source)
    {
        $this->source = $source;

        return $this;
    }

    /**
     * @param array<string, mixed> $payload
     * @return $this
     */
    public function payload($payload)
    {
        $this->payload = $payload;

        return $this;
    }

    public function sendBulk($query): void
    {
    }

    public function getGroupKey(): ?string
    {
        return null;
    }

    public function getMailSubject(): string
    {
        return '';
    }

    public function html(): string
    {
        return '';
    }

    public function getUrl(): string
    {
        return '';
    }

    protected function category(): ?NotificationCategory
    {
        return null;
    }

    public function getContentInfo($record, bool $link = false): string
    {
        return 'content';
    }

    public function getGroupUserDisplayNames(bool $html = true): string
    {
        return 'users';
    }

    public function getSpace(): ?object
    {
        return null;
    }
}

namespace humhub\components;

class SocialActivity
{
    public function getTitle(): string
    {
        return '';
    }

    public function getDescription(): string
    {
        return '';
    }
}

namespace humhub\modules\activity\interfaces;

interface ConfigurableActivityInterface
{
    public function getTitle();

    public function getDescription();
}

namespace humhub\modules\activity\components;

class BaseActivity extends \humhub\components\SocialActivity
{
    public $moduleId = '';

    public $viewName = '';

    /** @var object */
    public $source;

    /**
     * @return static
     */
    public static function instance()
    {
        return new static();
    }

    /**
     * @return $this
     */
    public function about(object $source)
    {
        $this->source = $source;

        return $this;
    }

    /**
     * @return $this
     */
    public function create()
    {
        return $this;
    }
}

namespace yii\helpers;

class Url
{
    /**
     * @param string|array<int, string> $url
     */
    public static function to($url): string
    {
        if (is_string($url))
        {
            return $url;
        }

        if (is_array($url) && isset($url[0]))
        {
            return (string) $url[0];
        }

        return '/';
    }
}
