<?php

namespace humhub\modules\humhubreactions\tests\support;

class YiiBootstrap
{
    public static function boot(): TestApplication
    {
        $app = new TestApplication();
        \Yii::$app = $app;

        return $app;
    }

    public static function reset(): void
    {
        \Yii::$app = new TestApplication();
    }
}
