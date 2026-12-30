<?php
function clean_date(string $date): string
{
    $date = trim($date);
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    return ($dt && $dt->format('Y-m-d') === $date) ? $date : '';
}

function normalize_date_range(string $from, string $to): array
{
    $from = clean_date($from);
    $to   = clean_date($to);

    if ($from !== '' && $to !== '' && $from > $to) {
        [$from, $to] = [$to, $from];
    }

    return [$from, $to];
}
