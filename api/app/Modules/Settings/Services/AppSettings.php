<?php

namespace App\Modules\Settings\Services;

use App\Modules\Settings\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Key/value platform settings (appearance and branding).
 * Logos are public assets stored on the `public` disk under branding/ and served from /storage.
 */
class AppSettings
{
    public const CACHE_KEY = 'skybod.app_settings';

    /** setting key => public output name */
    public const IMAGES = ['app_logo' => 'app_logo_url', 'favicon' => 'favicon_url', 'login_logo' => 'login_logo_url'];

    public const DEFAULTS = [
        'app_title' => 'Skybod Care Pass',
        'footer_text' => '© Skybod Healthcare Ltd. All rights reserved.',
    ];

    /** @return array<string,?string> raw stored values merged over defaults */
    public function raw(): array
    {
        $stored = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::pluck('value', 'key')->all());

        return array_merge(self::DEFAULTS, array_filter($stored, fn ($v) => $v !== null && $v !== ''));
    }

    /** Safe-to-publish representation (used by the login page, public site and sidebar). */
    public function public(): array
    {
        $raw = $this->raw();
        $out = ['app_title' => $raw['app_title'], 'footer_text' => $raw['footer_text']];

        foreach (self::IMAGES as $key => $outName) {
            $out[$outName] = isset($raw[$key]) ? '/storage/'.$raw[$key] : null;
        }

        return $out;
    }

    public function set(string $key, ?string $value, ?int $userId = null): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value, 'updated_by' => $userId]);
        Cache::forget(self::CACHE_KEY);
    }

    /** Replace (or clear) a stored image, deleting the previous file. */
    public function replaceImage(string $key, ?UploadedFile $file, bool $remove, ?int $userId): bool
    {
        $current = Setting::where('key', $key)->value('value');

        if ($file) {
            $path = $file->storeAs('branding', $key.'-'.bin2hex(random_bytes(8)).'.'.($file->guessExtension() ?: 'png'), 'public');
            $this->set($key, $path, $userId);
        } elseif ($remove) {
            $this->set($key, null, $userId);
        } else {
            return false;
        }

        if ($current) {
            Storage::disk('public')->delete($current);
        }

        return true;
    }
}
