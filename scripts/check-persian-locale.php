<?php

// Verify app-owned strings against the trusted English catalog.
if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__).'/lang/';

function localeFiles(string $root): array
{
    $files = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $files[] = substr($file->getPathname(), strlen($root) + 1);
        }
    }
    sort($files);

    return $files;
}

function placeholders(string $value): array
{
    preg_match_all('/(?<![A-Za-z0-9]):[A-Za-z_][A-Za-z0-9_]*/', $value, $matches);
    $tokens = $matches[0];
    sort($tokens);

    return $tokens;
}

function verifyLocale(array $en, array $fa, string $path): int
{
    if (array_keys($en) !== array_keys($fa)) {
        throw new RuntimeException("Key mismatch: $path");
    }
    $count = 0;
    foreach ($en as $key => $value) {
        $current = "$path.$key";
        if (is_array($value)) {
            if (! is_array($fa[$key])) {
                throw new RuntimeException("Type mismatch: $current");
            }
            $count += verifyLocale($value, $fa[$key], $current);
        } else {
            if (! is_string($fa[$key]) || trim($fa[$key]) === '' || placeholders($value) !== placeholders($fa[$key])) {
                throw new RuntimeException("Value or placeholder mismatch: $current");
            }
            $count++;
        }
    }

    return $count;
}

try {
    $files = localeFiles($root.'en');
    if ($files !== localeFiles($root.'fa')) {
        throw new RuntimeException('Locale file list mismatch');
    }
    $count = 0;
    foreach ($files as $file) {
        $count += verifyLocale(require $root.'en/'.$file, require $root.'fa/'.$file, $file);
    }
    echo "Verified $count Persian locale values.\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage()."\n");
    exit(1);
}
