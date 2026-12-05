<?php

/**
 * Pure-PHP polyfills for environments where ext-fileinfo or ext-exif
 * is unavailable on the target PHP runtime.
 */

if (! defined('FILEINFO_NONE')) {
    define('FILEINFO_NONE', 0);
}
if (! defined('FILEINFO_SYMLINK')) {
    define('FILEINFO_SYMLINK', 2);
}
if (! defined('FILEINFO_MIME_TYPE')) {
    define('FILEINFO_MIME_TYPE', 16);
}
if (! defined('FILEINFO_MIME_ENCODING')) {
    define('FILEINFO_MIME_ENCODING', 1024);
}
if (! defined('FILEINFO_MIME')) {
    define('FILEINFO_MIME', 1040);
}
if (! defined('FILEINFO_DEVICES')) {
    define('FILEINFO_DEVICES', 8);
}
if (! defined('FILEINFO_CONTINUE')) {
    define('FILEINFO_CONTINUE', 32);
}
if (! defined('FILEINFO_PRESERVE_ATIME')) {
    define('FILEINFO_PRESERVE_ATIME', 128);
}
if (! defined('FILEINFO_RAW')) {
    define('FILEINFO_RAW', 256);
}

if (! function_exists('_polyfill_detect_mime')) {
    function _polyfill_detect_mime(string $bytes, ?string $filename = null): string
    {
        $len = strlen($bytes);

        if ($len >= 8 && substr($bytes, 0, 8) === "\x89PNG\r\n\x1a\n") {
            return 'image/png';
        }
        if ($len >= 3 && substr($bytes, 0, 3) === "\xff\xd8\xff") {
            return 'image/jpeg';
        }
        if ($len >= 6 && (substr($bytes, 0, 6) === 'GIF87a' || substr($bytes, 0, 6) === 'GIF89a')) {
            return 'image/gif';
        }
        if ($len >= 12 && substr($bytes, 0, 4) === 'RIFF' && substr($bytes, 8, 4) === 'WEBP') {
            return 'image/webp';
        }
        if ($len >= 12 && substr($bytes, 4, 8) === 'ftypavif') {
            return 'image/avif';
        }
        if ($len >= 2 && substr($bytes, 0, 2) === 'BM') {
            return 'image/bmp';
        }
        if ($len >= 4 && substr($bytes, 0, 4) === "\x00\x00\x01\x00") {
            return 'image/x-icon';
        }
        if ($len >= 4 && substr($bytes, 0, 4) === '%PDF') {
            return 'application/pdf';
        }
        if ($len >= 4 && substr($bytes, 0, 4) === "PK\x03\x04") {
            $ext = $filename ? strtolower(pathinfo($filename, PATHINFO_EXTENSION)) : '';
            return match ($ext) {
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                default => 'application/zip',
            };
        }
        if ($len >= 12 && substr($bytes, 0, 4) === 'RIFF' && substr($bytes, 8, 4) === 'WAVE') {
            return 'audio/wav';
        }
        if ($len >= 12 && substr($bytes, 4, 4) === 'ftyp') {
            return 'video/mp4';
        }
        if ($len >= 3 && (substr($bytes, 0, 3) === 'ID3' || (ord($bytes[0]) === 0xFF && (ord($bytes[1]) & 0xE0) === 0xE0))) {
            return 'audio/mpeg';
        }
        if ($len >= 4 && substr($bytes, 0, 4) === 'wOF2') {
            return 'font/woff2';
        }
        if ($len >= 4 && substr($bytes, 0, 4) === 'wOFF') {
            return 'font/woff';
        }

        if ($filename) {
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $map = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'jfif' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'avif' => 'image/avif',
                'bmp' => 'image/bmp',
                'ico' => 'image/x-icon',
                'svg' => 'image/svg+xml',
                'css' => 'text/css',
                'js' => 'application/javascript',
                'mjs' => 'application/javascript',
                'json' => 'application/json',
                'xml' => 'application/xml',
                'html' => 'text/html',
                'htm' => 'text/html',
                'txt' => 'text/plain',
                'csv' => 'text/csv',
                'pdf' => 'application/pdf',
                'zip' => 'application/zip',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls' => 'application/vnd.ms-excel',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'ppt' => 'application/vnd.ms-powerpoint',
                'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'mp3' => 'audio/mpeg',
                'wav' => 'audio/wav',
                'mp4' => 'video/mp4',
                'm4v' => 'video/mp4',
                'mov' => 'video/quicktime',
                'webm' => 'video/webm',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf' => 'font/ttf',
                'otf' => 'font/otf',
            ];
            if (isset($map[$ext])) {
                return $map[$ext];
            }
        }

        $trimmed = ltrim($bytes);
        if (str_starts_with($trimmed, '<svg') || (str_starts_with($trimmed, '<?xml') && str_contains($trimmed, '<svg'))) {
            return 'image/svg+xml';
        }
        if (str_starts_with($trimmed, '<?xml')) {
            return 'application/xml';
        }
        if ($trimmed !== '' && ($trimmed[0] === '{' || $trimmed[0] === '[')) {
            return 'application/json';
        }

        return str_contains($bytes, "\0") ? 'application/octet-stream' : 'text/plain';
    }
}

if (! class_exists('finfo', false)) {
    class finfo
    {
        private int $flags;

        public function __construct(int $flags = FILEINFO_NONE, ?string $magic_database = null)
        {
            $this->flags = $flags;
        }

        public function set_flags(int $flags): bool
        {
            $this->flags = $flags;

            return true;
        }

        public function file(string $filename, int $flags = FILEINFO_NONE, $context = null): string|false
        {
            if (! is_file($filename) || ! is_readable($filename)) {
                return false;
            }

            $bytes = @file_get_contents($filename, false, $context, 0, 8192);
            if ($bytes === false) {
                return false;
            }

            return $this->formatResult(_polyfill_detect_mime($bytes, $filename), $flags ?: $this->flags);
        }

        public function buffer(string $string, int $flags = FILEINFO_NONE, $context = null): string|false
        {
            return $this->formatResult(_polyfill_detect_mime($string), $flags ?: $this->flags);
        }

        private function formatResult(string $mime, int $flags): string
        {
            if (($flags & FILEINFO_MIME_ENCODING) === FILEINFO_MIME_ENCODING && ($flags & FILEINFO_MIME_TYPE) === 0) {
                return str_starts_with($mime, 'text/') || $mime === 'application/json' ? 'utf-8' : 'binary';
            }
            if (($flags & FILEINFO_MIME) === FILEINFO_MIME) {
                $charset = str_starts_with($mime, 'text/') || $mime === 'application/json' ? 'utf-8' : 'binary';
                return $mime . '; charset=' . $charset;
            }

            return $mime;
        }
    }
}

if (! function_exists('finfo_open')) {
    function finfo_open(int $flags = FILEINFO_NONE, ?string $magic_database = null): finfo|false
    {
        return new finfo($flags, $magic_database);
    }
}

if (! function_exists('finfo_file')) {
    function finfo_file(finfo $finfo, string $filename, int $flags = FILEINFO_NONE, $context = null): string|false
    {
        return $finfo->file($filename, $flags, $context);
    }
}

if (! function_exists('finfo_buffer')) {
    function finfo_buffer(finfo $finfo, string $string, int $flags = FILEINFO_NONE, $context = null): string|false
    {
        return $finfo->buffer($string, $flags, $context);
    }
}

if (! function_exists('finfo_close')) {
    function finfo_close(finfo $finfo): bool
    {
        return true;
    }
}

if (! function_exists('mime_content_type')) {
    function mime_content_type(mixed $filename): string|false
    {
        if (! is_string($filename) || ! is_file($filename) || ! is_readable($filename)) {
            return false;
        }

        return (new finfo(FILEINFO_MIME_TYPE))->file($filename);
    }
}

if (! function_exists('exif_read_data')) {
    function exif_read_data(
        mixed $file,
        ?string $required_sections = null,
        bool $as_arrays = false,
        bool $read_thumbnail = false
    ): array|false {
        return false;
    }
}
