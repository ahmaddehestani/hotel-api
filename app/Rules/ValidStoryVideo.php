<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Symfony\Component\Process\Process;

class ValidStoryVideo implements ValidationRule
{
    public const MAX_BYTES = 50 * 1024 * 1024;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid() || ! self::inspect($value)) {
            $fail('ویدیوی استوری باید با فرمت مجاز MP4 یا WebM و حجمی کمتر از ۵۰ مگابایت باشد.');
        }
    }

    public static function inspect(UploadedFile $file): bool
    {
        $path = $file->getRealPath();
        if (! $path || ! is_file($path) || ! $file->getSize() || $file->getSize() > self::MAX_BYTES) return false;
        $types = ['mp4' => ['video/mp4', 'application/mp4'], 'webm' => ['video/webm']];
        $ext = strtolower($file->getClientOriginalExtension());
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (! isset($types[$ext]) || ! in_array($mime, $types[$ext], true)) return false;
        try {
            $process = new Process([config('promo.ffprobe_binary', 'ffprobe'), '-v', 'error', '-protocol_whitelist', 'file,pipe', '-select_streams', 'v:0', '-show_entries', 'stream=codec_type:format=format_name', '-of', 'json', $path]);
            $process->setTimeout(15);
            $process->run();
            $output = json_decode($process->getOutput(), true);
            $formats = explode(',', (string) ($output['format']['format_name'] ?? ''));
            if (! $process->isSuccessful() || ($output['streams'][0]['codec_type'] ?? null) !== 'video'
                || ! in_array($ext === 'mp4' ? 'mp4' : 'webm', $formats, true)) return false;
            $decode = new Process([config('promo.ffmpeg_binary', 'ffmpeg'), '-v', 'error', '-xerror', '-protocol_whitelist', 'file,pipe', '-i', $path, '-map', '0:v:0', '-f', 'null', '-']);
            $decode->setTimeout(30);
            $decode->run();
            return $decode->isSuccessful();
        } catch (\Throwable) {
            return false;
        }
    }
}
