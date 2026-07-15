<?php

namespace humhub\modules\humhubreactions\assets;

use humhub\components\assets\AssetBundle;
use Yii;

/**
 * Keeps published module assets in sync with their sources.
 */
abstract class ModuleAssetBundle extends AssetBundle
{
    /**
     * @inheritdoc
     */
    public $forceCopy = true;

    /**
     * @inheritdoc
     */
    public $appendTimestamp = true;

    /**
     * @inheritdoc
     * @var array<string, mixed>
     */
    public $publishOptions = [];

    /**
     * @inheritdoc
     */
    public function init(): void
    {
        $this->syncPublishedAssets();

        parent::init();
    }

    protected function syncPublishedAssets(): void
    {
        if ($this->sourcePath === null || !is_dir($this->sourcePath))
        {
            return;
        }

        $assetManager = Yii::$app->assetManager;
        $publishedPath = $assetManager->getPublishedPath($this->sourcePath);

        if ($publishedPath === false)
        {
            $this->publishOptions['forceCopy'] = true;

            return;
        }

        if (!$this->hasNewerSourceAssets($publishedPath))
        {
            return;
        }

        $this->removePublishedAssets($publishedPath);
        $this->publishOptions['forceCopy'] = true;
    }

    /**
     * @return list<string>
     */
    protected function getAssetFiles(): array
    {
        return array_merge($this->css, $this->js);
    }

    /**
     * @param string $publishedPath
     */
    protected function hasNewerSourceAssets(string $publishedPath): bool
    {
        foreach ($this->getAssetFiles() as $asset)
        {
            $sourceFile = $this->sourcePath . DIRECTORY_SEPARATOR . $asset;
            $publishedFile = $publishedPath . DIRECTORY_SEPARATOR . $asset;

            if (!is_file($sourceFile))
            {
                continue;
            }

            if (!is_file($publishedFile) || filemtime($sourceFile) > filemtime($publishedFile))
            {
                return true;
            }
        }

        return false;
    }

    /**
     * @param string $publishedPath
     */
    protected function removePublishedAssets(string $publishedPath): void
    {
        foreach ($this->getAssetFiles() as $asset)
        {
            $publishedFile = $publishedPath . DIRECTORY_SEPARATOR . $asset;

            if (is_file($publishedFile))
            {
                @unlink($publishedFile);
            }
        }
    }
}
