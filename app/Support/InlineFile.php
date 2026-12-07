<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Number;
use Illuminate\Support\Str;

/**
 * A file LegiTrack sends inline as a data URI (downloads, publications, news photos).
 *
 * LegiTrack labels many files application/octet-stream, so the type is read from the
 * file's own opening bytes first and the declared type second.
 */
final class InlineFile
{
    private const SIGNATURES = [
        'JVBERi0' => 'pdf',     // %PDF-
        '/9j/' => 'jpg',
        'iVBORw0KGgo' => 'png',
        'R0lGOD' => 'gif',
        'UklGR' => 'webp',      // RIFF (WebP)
    ];

    private const MIME_TYPES = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
    ];

    private function __construct(
        public readonly string $mime,
        public readonly string $extension,
        public readonly string $base64,
    ) {}

    /** Null when there is no file (LegiTrack sends nothing when the file is missing on its side). */
    public static function fromDataUri(?string $dataUri): ?self
    {
        if (! preg_match('/^data:([\w.+\/-]+);base64,(.+)$/s', (string) $dataUri, $parts)) {
            return null;
        }

        [, $declared, $base64] = $parts;
        $extension = collect(self::SIGNATURES)->first(fn ($ext, $signature) => str_starts_with($base64, $signature))
            ?? (array_search($declared, self::MIME_TYPES, true) ?: 'file');

        return new self(self::MIME_TYPES[$extension] ?? $declared, $extension, $base64);
    }

    public function isPdf(): bool
    {
        return $this->extension === 'pdf';
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    public function bytes(): int
    {
        return (int) (strlen($this->base64) * 3 / 4) - substr_count(substr($this->base64, -2), '=');
    }

    public function format(): string
    {
        return $this->extension === 'file' ? 'Document' : Str::upper($this->extension);
    }

    public function size(): string
    {
        return Number::fileSize($this->bytes(), precision: 1);
    }

    /** A readable file name for downloads, e.g. "senate-standing-orders.pdf". */
    public function fileName(string $title): string
    {
        return (Str::slug($title) ?: 'document').'.'.($this->extension === 'file' ? 'bin' : $this->extension);
    }

    /**
     * What the document pages and their script need.
     *
     * @return array{mime: string, format: string, extension: string, base64: string, size: string, file_name: string}
     */
    public function toArray(string $title): array
    {
        return [
            'mime' => $this->mime,
            'format' => $this->format(),
            'extension' => $this->extension,
            'base64' => $this->base64,
            'size' => $this->size(),
            'file_name' => $this->fileName($title),
        ];
    }
}
