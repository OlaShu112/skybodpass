<?php

namespace App\Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Support\AuditLogger;
use App\Modules\Settings\Services\AppSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppSettingsController extends Controller
{
    public function __construct(private AppSettings $settings) {}

    /** Public: everything the login page, public site and sidebar need. Contains no secrets. */
    public function publicShow(): JsonResponse
    {
        return response()->json(['data' => $this->settings->public()])
            ->header('Cache-Control', 'public, max-age=60');
    }

    public function show(): JsonResponse
    {
        return response()->json(['data' => $this->settings->public()]);
    }

    /** POST (multipart) so file uploads work reliably. */
    public function update(Request $request): JsonResponse
    {
        $image = ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'];

        $data = $request->validate([
            'app_title' => ['required', 'string', 'max:100'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'app_logo' => $image,
            'login_logo' => $image,
            'favicon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,ico', 'max:512'],
            'remove_app_logo' => ['boolean'],
            'remove_login_logo' => ['boolean'],
            'remove_favicon' => ['boolean'],
        ]);

        $userId = $request->user()->id;
        $changed = [];

        $this->settings->set('app_title', trim($data['app_title']), $userId);
        $this->settings->set('footer_text', isset($data['footer_text']) ? trim($data['footer_text']) : null, $userId);
        $changed[] = 'text';

        foreach (array_keys(AppSettings::IMAGES) as $key) {
            if ($this->settings->replaceImage($key, $request->file($key), (bool) ($data["remove_$key"] ?? false), $userId)) {
                $changed[] = $key;
            }
        }

        AuditLogger::log('settings.app_updated', null, ['changed' => $changed]);

        return response()->json(['data' => $this->settings->public()]);
    }
}
