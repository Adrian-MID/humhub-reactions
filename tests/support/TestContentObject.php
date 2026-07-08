<?php

namespace humhub\modules\humhubreactions\tests\support;

use humhub\components\SettingsManager;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\humhubreactions\Module;

class TestContentObject extends ContentActiveRecord
{
    public int $id = 1;

    public function getPrimaryKey($asArray = false)
    {
        return $this->id;
    }
}
