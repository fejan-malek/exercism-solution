<?php

function language_list(string ...$languages): array
{
    return $languages;
}

function add_to_language_list(array $languages, string $item): array
{
    $languages[] = $item;
    return $languages;
}

function prune_language_list(array $languages): array
{
    array_shift($languages);
    return $languages;
}

function current_language(array $languages): string
{
    return reset($languages);
}

function language_list_length(...$languages) :int
{
    return count($languages);
}

