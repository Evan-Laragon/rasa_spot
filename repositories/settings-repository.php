<?php

function getSettings(): array
{
    sessionStart();
    $settings = $_SESSION['settings'] ?? [];

    return [
        'notifications' => (bool) ($settings['notifications'] ?? true),
        'theme' => in_array($settings['theme'] ?? null, ['light', 'dark'], true)
            ? $settings['theme']
            : 'light',
        'language' => in_array($settings['language'] ?? null, ['id', 'en', 'zh'], true)
            ? $settings['language']
            : 'id',
    ];
}

function updateSetting(string $name, $value): bool
{
    $allowedSettings = [
        'notifications' => ['on', 'off'],
        'theme' => ['light', 'dark'],
        'language' => ['id', 'en', 'zh'],
    ];

    if (!isset($allowedSettings[$name]) || !in_array($value, $allowedSettings[$name], true)) {
        return false;
    }

    sessionStart();
    $_SESSION['settings'] = array_merge(getSettings(), [
        $name => $name === 'notifications' ? $value === 'on' : $value,
    ]);

    return true;
}
