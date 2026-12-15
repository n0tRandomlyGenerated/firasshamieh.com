<?php

namespace App\Support;

use Illuminate\Support\Str;

class MarkdownContent
{
    /**
     * Load a Markdown file with simple front matter, render it, and return the metadata.
     *
     * @return array{meta: array<string, string>, html: string}
     */
    public static function fromSlug(string $folder, string $slug): array
    {
        abort_unless(preg_match('/^[a-z0-9-]+$/', $slug) === 1, 404);

        $path = resource_path("content/{$folder}/{$slug}.md");
        abort_unless(is_file($path), 404);

        [$meta, $body] = self::parse(file_get_contents($path));

        return [
            'meta' => $meta,
            'html' => Str::markdown($body, [
                'html_input' => 'allow',
                'allow_unsafe_links' => false,
            ]),
        ];
    }

    /**
     * Split a simple "---" front matter block from the Markdown body.
     *
     * @return array{0: array<string, string>, 1: string}
     */
    private static function parse(string $raw): array
    {
        $meta = [];

        if (str_starts_with($raw, "---\n")) {
            $end = strpos($raw, "\n---\n", 4);

            if ($end !== false) {
                $front = substr($raw, 4, $end - 4);

                foreach (explode("\n", $front) as $line) {
                    if (! str_contains($line, ':')) {
                        continue;
                    }

                    [$key, $value] = explode(':', $line, 2);
                    $meta[trim($key)] = trim($value);
                }

                $raw = substr($raw, $end + 5);
            }
        }

        return [$meta, $raw];
    }
}
