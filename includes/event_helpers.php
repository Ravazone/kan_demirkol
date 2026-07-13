<?php

function parse_event_date(string $date): ?DateTimeImmutable
{
    $date = trim($date);

    if ($date === '') {
        return null;
    }

    if (preg_match('/^(\d{1,2})[.\/](\d{1,2})[.\/](\d{4})$/', $date, $matches)) {
        $parsed = DateTimeImmutable::createFromFormat(
            '!d.m.Y',
            sprintf('%02d.%02d.%04d', (int) $matches[1], (int) $matches[2], (int) $matches[3])
        );

        return $parsed instanceof DateTimeImmutable ? $parsed : null;
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed instanceof DateTimeImmutable ? $parsed : null;
    }

    return null;
}

function event_day_offset(array $event): ?int
{
    $parsed = parse_event_date((string) ($event['date'] ?? ''));

    if ($parsed === null) {
        return null;
    }

    $today = new DateTimeImmutable('today');

    return (int) $today->diff($parsed)->format('%r%a');
}

function event_timing_status(array $event): string
{
    $offset = event_day_offset($event);

    if ($offset === null) {
        return 'unknown';
    }

    if ($offset < 0) {
        return 'past';
    }

    if ($offset === 0) {
        return 'today';
    }

    return 'future';
}

function event_date_timestamp(array $event): ?int
{
    $parsed = parse_event_date((string) ($event['date'] ?? ''));

    return $parsed?->getTimestamp();
}

function event_status_badge(array $event): ?array
{
    $offset = event_day_offset($event);

    if ($offset === null) {
        return null;
    }

    if ($offset < 0) {
        return [
            'type' => 'past',
            'label' => 'Süresi geçti',
        ];
    }

    if ($offset === 0) {
        return [
            'type' => 'today',
            'label' => 'Bugün',
        ];
    }

    if ($offset === 1) {
        return [
            'type' => 'countdown',
            'label' => '1 gün kaldı',
            'days' => 1,
        ];
    }

    return [
        'type' => 'countdown',
        'label' => $offset . ' gün kaldı',
        'days' => $offset,
    ];
}

function all_events(): array
{
    global $pastEvents, $upcomingEvents;

    return array_merge($upcomingEvents, $pastEvents);
}

function sort_events_recommended(array $events): array
{
    $items = array_values($events);

    usort($items, static function (array $a, array $b): int {
        $group = static function (array $event): int {
            $status = event_timing_status($event);

            return match ($status) {
                'today' => 0,
                'future' => 1,
                'unknown' => 2,
                'past' => 3,
                default => 4,
            };
        };

        $groupDiff = $group($a) <=> $group($b);

        if ($groupDiff !== 0) {
            return $groupDiff;
        }

        $offsetA = event_day_offset($a);
        $offsetB = event_day_offset($b);

        if ($offsetA !== null && $offsetB !== null && $offsetA !== $offsetB) {
            if ($group($a) === 3) {
                return $offsetB <=> $offsetA;
            }

            return $offsetA <=> $offsetB;
        }

        return ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0));
    });

    return $items;
}

function sort_events_nearest(array $events): array
{
    $items = array_values(array_filter($events, static function (array $event): bool {
        return event_timing_status($event) !== 'past';
    }));

    usort($items, static function (array $a, array $b): int {
        $offsetA = event_day_offset($a);
        $offsetB = event_day_offset($b);

        if ($offsetA !== null && $offsetB !== null && $offsetA !== $offsetB) {
            return $offsetA <=> $offsetB;
        }

        if ($offsetA === null && $offsetB !== null) {
            return 1;
        }

        if ($offsetA !== null && $offsetB === null) {
            return -1;
        }

        return ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0));
    });

    return $items;
}

function sort_events_past(array $events): array
{
    $items = array_values(array_filter($events, static function (array $event): bool {
        return event_timing_status($event) === 'past';
    }));

    usort($items, static function (array $a, array $b): int {
        $offsetA = event_day_offset($a);
        $offsetB = event_day_offset($b);

        if ($offsetA !== null && $offsetB !== null && $offsetA !== $offsetB) {
            return $offsetB <=> $offsetA;
        }

        return ((int) ($a['sort_order'] ?? 0)) <=> ((int) ($b['sort_order'] ?? 0));
    });

    return $items;
}

function event_entry_type_label(array $event): string
{
    return ($event['entry_type'] ?? '') === 'announcement' ? 'Duyuru' : 'Etkinlik';
}

function event_list_title(array $event): string
{
    $title = trim((string) ($event['title'] ?? ''));

    return event_entry_type_label($event) . ' — ' . turkishUpper($title);
}

function event_category_label(array $event): string
{
    return match (event_timing_status($event)) {
        'today' => 'Bugün',
        'future' => 'Yaklaşan Program / Duyuru',
        'past' => 'Geçmiş Program',
        default => 'Program / Duyuru',
    };
}

function parse_event_location(string $location): ?array
{
    $location = trim($location);

    if ($location === '') {
        return null;
    }

    if (preg_match('/^(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)$/', $location, $matches)) {
        $lat = (float) $matches[1];
        $lng = (float) $matches[2];

        if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
            return [
                'type' => 'coords',
                'lat' => $lat,
                'lng' => $lng,
            ];
        }
    }

    return [
        'type' => 'text',
        'label' => $location,
    ];
}

function event_has_location(array $event): bool
{
    return parse_event_location((string) ($event['location'] ?? '')) !== null;
}

function event_location_label(array $event): ?string
{
    $parsed = parse_event_location((string) ($event['location'] ?? ''));

    if ($parsed === null) {
        return null;
    }

    if ($parsed['type'] === 'text') {
        return $parsed['label'];
    }

    return null;
}

function event_map_embed_url(array $event): ?string
{
    $parsed = parse_event_location((string) ($event['location'] ?? ''));

    if ($parsed === null) {
        return null;
    }

    if ($parsed['type'] === 'coords') {
        $query = $parsed['lat'] . ',' . $parsed['lng'];
    } else {
        $query = $parsed['label'];
    }

    return 'https://maps.google.com/maps?q=' . rawurlencode($query) . '&hl=tr&z=15&output=embed';
}

function event_map_link_url(array $event): ?string
{
    $parsed = parse_event_location((string) ($event['location'] ?? ''));

    if ($parsed === null) {
        return null;
    }

    if ($parsed['type'] === 'coords') {
        $query = $parsed['lat'] . ',' . $parsed['lng'];
    } else {
        $query = $parsed['label'];
    }

    return 'https://maps.google.com/maps?q=' . rawurlencode($query) . '&hl=tr';
}
