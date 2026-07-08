<?php

namespace humhub\modules\humhubreactions\tests\support;

class TestApplication
{
    public bool $installed = true;

    public bool $databaseInstalled = true;

    public TestModule $humhubReactionsModule;

    public function __construct()
    {
        $this->humhubReactionsModule = new TestModule();
    }

    public function isInstalled(): bool
    {
        return $this->installed;
    }

    public function isDatabaseInstalled(): bool
    {
        return $this->databaseInstalled;
    }

    public function hasModule(string $id): bool
    {
        return $id === 'humhub-reactions';
    }

    public function getModule(string $id, bool $load = true): ?TestModule
    {
        if ($id === 'humhub-reactions')
        {
            return $this->humhubReactionsModule;
        }

        return null;
    }
}
