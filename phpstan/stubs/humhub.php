<?php

namespace humhub\components;

class ModuleEvent extends \yii\base\Event
{
    public string $moduleId = '';

    /** @var Module|null */
    public $module;
}

namespace humhub\components;

class Settings extends \yii\base\Component
{
    public function get(string $name, mixed $default = null): mixed
    {
    }
}

class Module extends \yii\base\Module
{
    /** @var SettingsManager */
    public $settings;

    public function disable(): void
    {
    }
}

class SettingsManager
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
    }

    public function get(string $name, mixed $default = null): mixed
    {
    }

    public function set(string $name, mixed $value): void
    {
    }

    public function deleteAll(?string $prefix = null): void
    {
    }
}

class Application extends \yii\web\Application
{
    public InstallationState $installationState;

    /** @var \yii\web\Response */
    public $response;

    /** @var \yii\web\View|\humhub\modules\ui\view\components\View */
    public $view;

    /** @var \yii\web\AssetManager */
    public $assetManager;

    /** @var \yii\caching\CacheInterface */
    public $cache;

    /** @var \humhub\components\Settings */
    public $settings;

    public function isInstalled(): bool
    {
    }

    public function isDatabaseInstalled(): bool
    {
    }

    public function hasModule(string $id): bool
    {
    }

    public function has(string $id): bool
    {
    }
}

class InstallationState
{
    public function hasState(int $state): bool
    {
    }
}

namespace humhub\components\console;

class Application extends \yii\console\Application
{
}

namespace humhub\components\bootstrap;

interface BootstrapInterface
{
    public function bootstrap($app): void;
}

class ModuleAutoLoader implements BootstrapInterface
{
    public function bootstrap($app): void
    {
    }
}

namespace humhub\helpers;

class ControllerHelper
{
    public static function isActivePath(string $moduleId, string $controllerId): bool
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
    public static function a(string $text, $url = null, array $options = []): string
    {
    }

    /**
     * @param array<string, mixed> $options
     */
    public static function tag(string $name, string $content = '', array $options = []): string
    {
    }

    /**
     * @param array<string, mixed> $options
     */
    public static function checkbox(string $name, bool $checked = false, array $options = []): string
    {
    }

    public static function error(\yii\base\Model $model, string $attribute, array $options = []): string
    {
    }
}

namespace humhub\modules\file;

class Module extends \humhub\components\Module
{
    /** @var class-string */
    public $storageManagerClass;
}

namespace humhub\modules\file\components;

class StorageManager extends \yii\base\Component
{
    public string $originalFileName = 'file';

    public int $fileMode = 0744;

    /** @var \humhub\modules\file\models\File */
    protected $file;

    public function has($variant = null): bool
    {
    }

    public function get($variant = null): string
    {
    }

    /**
     * @param string[] $except
     * @return string[]
     */
    public function getVariants($except = []): array
    {
    }

    public function set(\yii\web\UploadedFile $file, $variant = null): void
    {
    }

    public function setContent($content, $variant = null): void
    {
    }

    public function setByPath(string $path, $variant = null): void
    {
    }

    /**
     * @param string[] $except
     */
    public function delete($variant = null, $except = []): void
    {
    }

    public function setFile(\humhub\modules\file\models\File $file): void
    {
    }
}

namespace humhub\modules\file\libs;

class FileHelper extends \yii\helpers\FileHelper
{
    public static function getMimeType(string $path): ?string
    {
    }

    /**
     * @return array<string, mixed>
     */
    public static function getFileInfos(\humhub\modules\file\models\File $file): array
    {
    }
}

namespace humhub\modules\file\libs;

class ImageHelper
{
    public static function downscaleImage(\humhub\modules\file\models\File $file): void
    {
    }
}

namespace humhub\modules\file\handler;

class BaseFileHandler extends \yii\base\Component
{
    public const POSITION_TOP = '1';
    public const POSITION_STANDARD = '5';

    /** @var string|int */
    public $position = self::POSITION_STANDARD;

    /**
     * @return array<string, mixed>
     */
    public function getLinkAttributes()
    {
        return [];
    }
}

class FileHandlerCollection extends \yii\base\Component
{
    public const TYPE_VIEW = 'view';
    public const TYPE_IMPORT = 'import';
    public const TYPE_EXPORT = 'export';
    public const TYPE_CREATE = 'create';
    public const TYPE_EDIT = 'edit';

    /** @var string */
    public $type;

    /** @var list<BaseFileHandler> */
    public $handlers = [];

    public function register(BaseFileHandler $handler): void
    {
    }
}

namespace humhub\modules\file\assets;

class FileAsset extends \humhub\components\assets\AssetBundle
{
}

namespace humhub\modules\file\models;

class File extends \yii\db\ActiveRecord
{
    public string $guid = '';

    public function save($runValidation = true, $attributeNames = null): bool
    {
    }
}

class FileUpload extends File
{
    public string $file_name = '';
    public string $mime_type = '';
    public int $size = 0;
    public int $show_in_stream = 1;

    public function setUploadedFile(\yii\web\UploadedFile $uploadedFile): void
    {
    }

    public function setStoredFile(string $path): void
    {
    }

    /**
     * @return array<string, string>
     */
    public function getFirstErrors(): array
    {
    }
}

namespace humhub\modules\admin\components;

class Controller extends \humhub\components\Controller
{
    public ?string $subLayout = null;

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function getAccessRules(): array
    {
    }

    public function render(string $view, array $params = []): string
    {
    }

    public function redirect($url, $statusCode = 302): \yii\web\Response
    {
    }
}

namespace humhub\components;

class Controller extends \yii\web\Controller
{
    /** @var \humhub\modules\ui\view\components\View|\yii\web\View */
    public $view;

    protected function forcePostRequest(): void
    {
    }

    /**
     * @return string|\yii\web\Response
     */
    protected function renderAjaxContent(string $content)
    {
    }
}

namespace humhub\components\access;

class ControllerAccess
{
    public const RULE_LOGGED_IN_ONLY = 'loggedInOnly';
}

namespace humhub\components\assets;

class AssetBundle extends \yii\web\AssetBundle
{
    /** @var bool */
    public $forceCopy;

    /** @var bool */
    public $appendTimestamp;

    public function init(): void
    {
    }

    /**
     * @param \yii\web\View|\humhub\modules\ui\view\components\View $view
     * @return static
     */
    public static function register($view)
    {
    }
}

namespace humhub\modules\admin\permissions;

class ManageSettings
{
}

namespace humhub\modules\admin\widgets;

class SettingsMenu extends \yii\base\Widget
{
    public function addEntry(\humhub\modules\ui\menu\MenuLink $entry): void
    {
    }
}

namespace humhub\modules\ui\menu;

class MenuLink
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
    }
}

namespace humhub\modules\ui\form\widgets;

class ActiveForm extends \yii\widgets\ActiveForm
{
}

namespace humhub\modules\ui\view\components;

class View extends \yii\web\View
{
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

namespace humhub\modules\ui\icon\widgets;

class Icon
{
    public static function get(string $name): string
    {
    }
}

namespace humhub\components;

class ActiveRecord extends \yii\base\Model
{
    /** @var int|string|null */
    public $id;

    public bool $isNewRecord = true;

    /** @var mixed */
    public $source;

    /** @var mixed */
    public $user;

    public function hasAttribute(string $name): bool
    {
    }

    public function refresh(): void
    {
    }

    /**
     * @return static|\yii\db\ActiveQuery
     */
    public static function find()
    {
    }

    /**
     * @param array<string, mixed> $condition
     * @return static|null
     */
    public static function findOne($condition)
    {
    }

    /**
     * @param array<string, mixed> $condition
     * @return list<static>
     */
    public static function findAll($condition)
    {
    }

    public static function tableName(): string
    {
    }

    public function save($runValidation = true, $attributeNames = null): bool
    {
    }

    public function delete(): int|false
    {
    }
}

namespace humhub\components\behaviors;

class AccessControl extends \yii\base\Component
{
}

namespace humhub\components\behaviors;

class PolymorphicRelation extends \yii\base\Component
{
    /**
     * @param mixed $object
     */
    public static function getObjectModel($object): string
    {
    }
}

namespace humhub\libs;

class EmojiMap
{
    /**
     * @return array<string, string>
     */
    public static function getData(): array
    {
    }
}

class BasePermission extends \yii\base\BaseObject
{
    /** @var list<string> */
    public $defaultAllowedGroups;

    /** @var list<string> */
    protected $fixedGroups;

    /** @var string */
    protected $title;

    /** @var string */
    protected $description;

    /** @var string */
    protected $moduleId;
}

namespace humhub\modules\content\components;

class ContentStateService
{
    public function isPublished(): bool
    {
    }
}

class ContentContainerActiveRecord extends \humhub\components\ActiveRecord
{
    public function can(object $permission): bool
    {
    }
}

class ContentActiveRecord extends \humhub\components\ActiveRecord
{
    /** @var \humhub\modules\content\models\Content|null */
    public $content;

    /** @var \humhub\modules\user\models\User|null */
    public $owner;

    public function getUniqueId(): string
    {
    }

    /**
     * @param bool $asArray
     * @return int|array<int, int>|string|null
     */
    public function getPrimaryKey($asArray = false)
    {
    }

    public function getFollowersWithNotificationQuery(): \humhub\modules\user\components\ActiveQueryUser
    {
    }
}

class ContentAddonActiveRecord extends \humhub\components\ActiveRecord
{
    /** @var \humhub\modules\user\models\User|null */
    public $user = null;

    /** @var \humhub\modules\content\models\Content|null */
    public $content;

    /** @var bool */
    protected $updateContentStreamSort = true;

    /** @var bool */
    protected $automaticContentFollowing = true;

    public function getContent(): \humhub\modules\content\models\Content
    {
    }

    public function getUniqueId(): string
    {
    }

    /**
     * @param bool $asArray
     * @return int|array<int, int>|string|null
     */
    public function getPrimaryKey($asArray = false)
    {
    }

    /**
     * @return ContentActiveRecord|ContentAddonActiveRecord|null
     */
    public function getSource()
    {
    }

    /**
     * @param array<string, mixed> $changedAttributes
     */
    public function afterSave($insert, $changedAttributes)
    {
    }

    public function beforeDelete(): bool
    {
    }
}

namespace humhub\modules\content\models;

class Content
{
    /** @var \humhub\modules\content\components\ContentContainerActiveRecord|null */
    public $container;

    public function getStateService(): \humhub\modules\content\components\ContentStateService
    {
    }

    public function isArchived(): bool
    {
    }

    public function getUrl($scheme = true): string
    {
    }

    public function getPolymorphicRelation(): \humhub\modules\content\components\ContentActiveRecord
    {
    }
}

namespace humhub\modules\content\components;

class ContentAddonController extends \humhub\components\Controller
{
    /** @var ContentActiveRecord|ContentAddonActiveRecord */
    public $parentContent;

    public string $contentModel;

    public int $contentId;

    /**
     * @param mixed $action
     */
    public function beforeAction($action): bool
    {
    }
}

namespace humhub\modules\content\widgets;

class WallEntryLinks extends \humhub\widgets\BaseStack
{
    /** @var \humhub\modules\content\components\ContentActiveRecord|null */
    public $object;
}

class WallEntryAddons extends \humhub\widgets\BaseStack
{
    /** @var \humhub\modules\content\components\ContentActiveRecord|null */
    public $object;
}

namespace humhub\modules\comment\widgets;

class CommentEntryLinks extends \humhub\widgets\BaseStack
{
    /** @var object|null */
    public $object;
}

namespace humhub\modules\like\widgets;

class LikeLink
{
}

namespace humhub\modules\user\models;

class User extends \humhub\components\ActiveRecord
{
    public const USERGROUP_SELF = 'self';
    public const USERGROUP_FRIEND = 'friend';
    public const USERGROUP_USER = 'user';
    public const USERGROUP_GUEST = 'guest';

    public string $displayName = '';

    public function is(self $user): bool
    {
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public static function find()
    {
    }
}

namespace humhub\modules\user\components;

class ActiveQueryUser extends \yii\db\ActiveQuery
{
}

namespace humhub\modules\notification\components;

class NotificationCategory
{
    public $id = '';

    public function getDescription(): string
    {
    }

    public function getTitle(): string
    {
    }
}

class BaseNotification extends \humhub\components\SocialActivity
{
    public $moduleId = '';

    public $viewName = '';

    public int $groupCount = 0;

    /** @var array<string, mixed>|null */
    public $payload = null;

    /** @var \humhub\modules\notification\models\Notification */
    public $record;

    /** @var \humhub\modules\user\models\User */
    public $originator;

    /** @var object */
    public $source;

    /**
     * @return static
     */
    public static function instance()
    {
    }

    /**
     * @return $this
     */
    public function from(\humhub\modules\user\models\User $originator)
    {
    }

    /**
     * @return $this
     */
    public function about(object $source)
    {
    }

    /**
     * @param array<string, mixed> $payload
     * @return $this
     */
    public function payload($payload)
    {
    }

    /**
     * @param \humhub\modules\user\components\ActiveQueryUser|array<int, \humhub\modules\user\models\User> $query
     */
    public function sendBulk($query): void
    {
    }

    public function getGroupKey(): ?string
    {
    }

    public function getMailSubject(): string
    {
    }

    public function html(): string
    {
    }

    public function getUrl(): string
    {
    }

    protected function category(): ?NotificationCategory
    {
    }

    /**
     * @param object|null $record
     */
    public function getContentInfo($record, bool $link = false): string
    {
    }

    public function getGroupUserDisplayNames(bool $html = true): string
    {
    }

    public function getSpace(): ?\humhub\modules\space\models\Space
    {
    }
}

namespace humhub\modules\notification\models;

class Notification extends \humhub\components\ActiveRecord
{
    /** @var \humhub\modules\user\models\User */
    public $user;
}

namespace humhub\components;

class SocialActivity
{
    public $moduleId;

    public $viewName = 'default.php';
    /**
     * @return $this
     */
    public function about(object $source)
    {
    }

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function getViewParams($params = [])
    {
    }

    /**
     * @param mixed $record
     */
    public function getContentInfo($record, bool $link = false): string
    {
    }

    public function getUrl(): string
    {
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
    }

    /**
     * @return $this
     */
    public function create()
    {
    }
}

namespace humhub\modules\user\widgets;

class UserListBox extends \yii\base\Widget
{
    /**
     * @param array<string, mixed> $config
     */
    public static function widget($config = []): string
    {
    }
}

namespace humhub\modules\space\models;

class Space
{
    public const USERGROUP_OWNER = 'owner';
    public const USERGROUP_ADMIN = 'admin';
    public const USERGROUP_MODERATOR = 'moderator';
    public const USERGROUP_MEMBER = 'member';
    public const USERGROUP_USER = 'user';
    public const USERGROUP_GUEST = 'guest';

    public string $displayName = '';
}

namespace humhub\widgets;

class BaseStack extends \yii\base\Widget
{
    public const EVENT_INIT = 'init';
    public const EVENT_RUN = 'run';

    /** @var list<array{0: class-string, 1: array<string, mixed>, 2: array<string, mixed>}> */
    public $widgets = [];

    public function addWidget(string $className, array $params = [], array $options = []): void
    {
    }

    public function removeWidget(string $className): void
    {
    }
}

namespace humhub\commands;

class IntegrityController extends \yii\console\Controller
{
    public const EVENT_ON_RUN = 'onRun';

    public function showTestHeadline(string $headline): void
    {
    }

    public function showFix(string $message): bool
    {
    }
}

namespace yii\web;

class ForbiddenHttpException extends HttpException
{
    /**
     * @param string|null $message
     * @param int $code
     */
    public function __construct($message = null, $code = 0, ?\Throwable $previous = null)
    {
    }
}

namespace yii\db;

class ActiveQuery extends \yii\base\Component
{
    /**
     * @return $this
     */
    public function where($condition)
    {
    }

    /**
     * @return $this
     */
    public function andWhere($condition)
    {
    }

    /**
     * @return $this
     */
    public function with($with)
    {
    }

    /**
     * @return list<object>
     */
    public function all()
    {
    }

    /**
     * @return \Generator<int, object>
     */
    public function each($batchSize = 100)
    {
    }

    public function count(): int
    {
    }

    /**
     * @return $this
     */
    public function innerJoin($table, $on = '', $params = [])
    {
    }

    /**
     * @return $this
     */
    public function orderBy($columns)
    {
    }
}

class StaleObjectException extends \Exception
{
}

namespace yii\caching;

interface CacheInterface
{
    public function getOrSet($key, callable $callable, $duration = null, $dependency = null): mixed;

    public function delete($key): bool;
}
