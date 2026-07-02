<?php

function normalize_asset_path(string $path): string
{
    return ltrim(str_replace('\\', '/', trim($path)), '/');
}

function resolve_managed_upload_path(string $path): ?string
{
    $path = normalize_asset_path($path);

    if ($path === '') {
        return null;
    }

    if (preg_match('#(?:^|/)(assets/uploads/.+)$#i', $path, $matches) === 1) {
        $path = $matches[1];
    }

    $path = normalize_asset_path($path);

    if (!is_managed_upload($path)) {
        return null;
    }

    return $path;
}

function is_managed_upload(string $path): bool
{
    $path = normalize_asset_path($path);

    return str_starts_with($path, 'assets/uploads/') && $path !== 'assets/uploads/' && $path !== 'assets/uploads';
}

function allowed_upload_folders(): array
{
    return ['slider', 'yazilar', 'eserlerim', 'filmler', 'kitaplar', 'etkinlikler', 'defterimden', 'hakkimda', 'genel'];
}

function sanitize_upload_folder(?string $folder): string
{
    $folder = strtolower(trim((string) $folder));
    $folder = preg_replace('/[^a-z0-9_-]/', '', $folder) ?? '';

    return in_array($folder, allowed_upload_folders(), true) ? $folder : 'genel';
}

function uploads_subdir(string $folder): string
{
    return uploads_dir() . '/' . sanitize_upload_folder($folder);
}

function upload_public_path(string $folder, string $filename): string
{
    return 'assets/uploads/' . sanitize_upload_folder($folder) . '/' . ltrim($filename, '/');
}

function delete_managed_upload(?string $path): bool
{
    if ($path === null || $path === '') {
        return false;
    }

    $path = resolve_managed_upload_path($path);

    if ($path === null) {
        return false;
    }

    $root = defined('SITE_ROOT') ? SITE_ROOT : dirname(__DIR__);
    $full = $root . '/' . $path;

    if (!is_file($full)) {
        return false;
    }

    return @unlink($full);
}

function section_upload_fields(string $section): array
{
    static $map = [
        'hero' => ['list' => ['image']],
        'posts' => ['list' => ['image']],
        'works' => ['list' => ['cover']],
        'films' => ['list' => ['image']],
        'books' => ['list' => ['image']],
        'notebook' => ['list' => ['image']],
        'events_past' => ['list' => ['image']],
        'events_upcoming' => ['list' => ['image']],
        'about' => ['scalar' => ['image']],
        'home' => ['scalar' => ['home_about_image']],
    ];

    return $map[$section] ?? [];
}

function collect_upload_paths(string $section, array $data): array
{
    $config = section_upload_fields($section);

    if ($config === []) {
        return [];
    }

    $paths = [];

    foreach ($config['list'] ?? [] as $key) {
        foreach ($data as $item) {
            if (!is_array($item)) {
                continue;
            }

            $value = trim((string) ($item[$key] ?? ''));

            if ($value !== '') {
                $resolved = resolve_managed_upload_path($value);

                if ($resolved !== null) {
                    $paths[] = $resolved;
                }
            }
        }
    }

    foreach ($config['scalar'] ?? [] as $key) {
        $value = trim((string) ($data[$key] ?? ''));

        if ($value !== '') {
            $resolved = resolve_managed_upload_path($value);

            if ($resolved !== null) {
                $paths[] = $resolved;
            }
        }
    }

    return array_values(array_unique($paths));
}

function cleanup_replaced_uploads(string $section, array $oldData, array $newData): void
{
    if (section_upload_fields($section) === []) {
        return;
    }

    $oldPaths = collect_upload_paths($section, $oldData);
    $newPaths = collect_upload_paths($section, $newData);

    foreach (array_diff($oldPaths, $newPaths) as $path) {
        delete_managed_upload($path);
    }
}
