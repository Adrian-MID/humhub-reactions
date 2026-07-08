<?php

namespace humhub\modules\humhubreactions\tests\support;

use humhub\components\SettingsManager;
use humhub\modules\humhubreactions\Module;

class TestModule extends Module
{
    public function __construct()
    {
        $this->settings = new SettingsManager(['moduleId' => 'humhub-reactions']);
    }

    /**
     * @param mixed $object
     */
    public function canReact($object): bool
    {
        return self::isActive();
    }
}
