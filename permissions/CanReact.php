<?php

namespace humhub\modules\humhubreactions\permissions;

use humhub\libs\BasePermission;
use humhub\modules\space\models\Space;
use humhub\modules\user\models\User;
use Yii;

class CanReact extends BasePermission
{
    /**
     * @inheritdoc
     */
    public $defaultAllowedGroups = [
        Space::USERGROUP_OWNER,
        Space::USERGROUP_ADMIN,
        Space::USERGROUP_MODERATOR,
        Space::USERGROUP_MEMBER,
        Space::USERGROUP_USER,
        User::USERGROUP_SELF,
        User::USERGROUP_FRIEND,
        User::USERGROUP_USER,
    ];

    /**
     * @inheritdoc
     */
    protected $fixedGroups = [
        Space::USERGROUP_GUEST,
        User::USERGROUP_GUEST,
    ];

    /**
     * @inheritdoc
     * @var string
     */
    protected $title = '';

    /**
     * @inheritdoc
     * @var string
     */
    protected $description = '';

    /**
     * @inheritdoc
     * @var string
     */
    protected $moduleId = 'humhub-reactions';

    public function __construct($config = [])
    {
        parent::__construct($config);

        $this->title = Yii::t('HumhubReactionsModule.permissions', 'Can react');
        $this->description = Yii::t('HumhubReactionsModule.permissions', 'Allows users to react to content with emoji.');
    }
}
