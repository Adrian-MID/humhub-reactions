<?php

/**
 * Minimal Yii facade for unit tests.
 */
class Yii
{
    /** @var object|null */
    public static $app;

    public static function t(string $category, string $message, array $params = [], ?string $language = null): string
    {
        return $message;
    }

    public static function warning(string $message, string $category = 'application'): void
    {
    }

    public static function error(string $message, string $category = 'application'): void
    {
    }

    /**
     * @param class-string|array<string, mixed> $type
     */
    public static function createObject($type, array $params = []): object
    {
        throw new RuntimeException('Yii::createObject() is not configured for this test.');
    }
}
