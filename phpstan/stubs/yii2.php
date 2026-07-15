<?php

namespace yii\base;

class Event extends BaseObject
{
    /** @var object|null */
    public $sender;

    /** @var \yii\base\Action|null */
    public $action;

    /**
     * @param class-string $class
     */
    public static function on(string $class, string $name, callable $handler, $data = null, bool $append = true): void
    {
    }
}

class BaseObject
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
    }
}

class Component extends BaseObject
{
}

class Module extends Component
{
    public string $id = '';

    public function init(): void
    {
    }

    /**
     * @param string|bool $id
     */
    public function getModule($id, $throwException = true): ?\yii\base\Module
    {
    }

    /**
     * @param array<string, mixed> $config
     */
    public function set(string $id, array $config): void
    {
    }
}

class Model extends Component
{
    /**
     * @return array<int, mixed>
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * @return array<string, string>
     */
    public function attributeLabels(): array
    {
        return [];
    }

    /**
     * @return array<string, string>
     */
    public function attributeHints(): array
    {
        return [];
    }

    public function validate(?array $attributeNames = null): bool
    {
    }

    /**
     * @param array<string, mixed> $data
     * @param string|null $formName
     */
    public function load(array $data, ?string $formName = null): bool
    {
    }

    public function addError(string $attribute, string $error): void
    {
    }

    /**
     * @return array<string, string>
     */
    public function getFirstErrors(): array
    {
    }
}

class Widget extends Component
{
    /**
     * @param array<string, mixed> $config
     * @return static
     */
    public static function widget($config = [])
    {
    }

    public function beforeRun(): bool
    {
    }

    /**
     * @param array<string, mixed> $params
     */
    public function render(string $view, array $params = []): string
    {
    }

    /**
     * @param array<string, mixed> $config
     * @return static
     */
    public static function begin(array $config = []): static
    {
    }

    public static function end(): void
    {
    }

    /**
     * @param array<string, mixed> $options
     */
    public function field(Model $model, string $attribute, array $options = []): widgets\ActiveField
    {
    }
}

class InvalidConfigException extends \Exception
{
}

class Exception extends \Exception
{
}

namespace yii\web;

class Application extends \yii\base\Module
{
    public Request $request;

    public User $user;

    /** @var array<string, mixed> */
    public array $params = [];

    public function isInstalled(): bool
    {
    }

    public function isDatabaseInstalled(): bool
    {
    }
}

class Controller extends \yii\base\Component
{
    /** @var View */
    public $view;

    public function init(): void
    {
    }

    public function render(string $view, array $params = []): string
    {
    }

    /**
     * @param string|array<int, string> $url
     */
    public function redirect($url, int $statusCode = 302): Response
    {
    }
}

class Response
{
    public string $format = '';

    public int $statusCode = 200;
}

class HttpException extends \Exception
{
    /**
     * @param int $status
     * @param string|null $message
     */
    public function __construct($status, $message = null, $code = 0, $previous = null)
    {
    }
}

class Request
{
    /**
     * @param string|null $name
     * @param mixed $defaultValue
     * @return ($name is null ? array<string, mixed> : mixed)
     */
    public function post(?string $name = null, mixed $defaultValue = null)
    {
    }

    /**
     * @param string|null $name
     * @param mixed $defaultValue
     * @return ($name is null ? array<string, mixed> : mixed)
     */
    public function get(?string $name = null, mixed $defaultValue = null)
    {
    }
}

class User extends \yii\base\Component
{
    /** @var int|string|null */
    public $id;

    public bool $isGuest = false;

    public function can(string $permission): bool
    {
    }

    public function isGuest(): bool
    {
    }

    /** @var string|array<int, string> */
    public $loginUrl;
}

class UploadedFile extends \yii\base\BaseObject
{
    public string $tempName = '';
}

class View extends \yii\base\Component
{
    public const POS_END = 4;

    public function success(string $message): void
    {
    }

    public function error(string $message): void
    {
    }

    public function saved(): void
    {
    }

    /**
     * @param string|array<string, mixed> $module
     * @param array<string, mixed>|null $params
     */
    public function registerJsConfig($module, $params = null): void
    {
    }
}

class AssetBundle extends \yii\base\Component
{
    /** @var string|null */
    public $sourcePath;

    /** @var list<string> */
    public $css = [];

    /** @var list<string> */
    public $js = [];

    /** @var list<class-string> */
    public $depends = [];

    /** @var int */
    public $jsPosition;
}

namespace yii\web;

class AssetManager extends \yii\base\Component
{
    /**
     * @return string|false
     */
    public function getPublishedPath(string $path)
    {
    }

    public function clear(): void
    {
    }
}

namespace yii\console;

class Application extends \yii\base\Module
{
}

class Controller extends \yii\base\Controller
{
    public const EVENT_AFTER_ACTION = 'afterAction';
}

namespace yii\console\controllers;

class CacheController extends \yii\console\Controller
{
}

namespace yii\base;

class Action extends BaseObject
{
    public ?string $id = null;
}

class Controller extends Component
{
    public const EVENT_AFTER_ACTION = 'afterAction';
}

namespace yii\db;

class ActiveRecord extends \yii\base\BaseObject
{
    public bool $isNewRecord = true;

    public function refresh(): void
    {
    }
}

namespace yii\helpers;

class Url
{
    /**
     * @param string|array<int|string, mixed> $url
     */
    public static function to($url): string
    {
    }
}

class ArrayHelper
{
    /**
     * @param array<int|string, mixed> $array
     * @param array<int|string, mixed> $merge
     * @return array<int|string, mixed>
     */
    public static function merge(array $array, array $merge): array
    {
    }
}

class Html
{
    public static function encode(?string $value): string
    {
    }

    /**
     * @param array<string, mixed> $options
     */
    public static function submitButton(string $content, array $options = []): string
    {
    }
}

class FileHelper
{
    public static function createDirectory(string $path, int $mode = 0775, bool $recursive = true): bool
    {
    }
}

namespace yii\widgets;

class ActiveForm extends \yii\base\Widget
{
}

class ActiveField
{
    /**
     * @param array<string, mixed> $options
     */
    public function textInput(array $options = []): self
    {
    }

    /**
     * @param array<string, mixed> $options
     */
    public function passwordInput(array $options = []): self
    {
    }

    public function checkbox(): self
    {
    }
}
