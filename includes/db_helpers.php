<?php

function db_set_last_error(string $message): void
{
    $GLOBALS['db_last_error'] = $message;
}

function db_last_error(): ?string
{
    return isset($GLOBALS['db_last_error']) ? (string) $GLOBALS['db_last_error'] : null;
}

function db_clear_last_error(): void
{
    unset($GLOBALS['db_last_error']);
}

function db_active_flag(array $item): int
{
    if (!array_key_exists('active', $item)) {
        return 1;
    }

    $active = $item['active'];

    return $active !== false && $active !== 0 && $active !== '0' && $active !== 'false' ? 1 : 0;
}
