<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WebSettingService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('SETTINGS_SERVICE_URL', 'https://settings.sairhub.com/api/');
    }

    public function getSettings()
    {
        $response = Http::get($this->baseUrl . 'web_settings');
        if ($response->successful()) {
            $data = $response->json();

            // If the response contains a 'message' but no 'data', it's likely an error (like Unauthorized)
            if (isset($data['message']) && !isset($data['data'])) {
                return (object) [];
            }

            $rawSettings = isset($data['data']) ? $data['data'] : $data;
            $settings = isset($rawSettings['settings']) ? $rawSettings['settings'] : $rawSettings;

            // Handle translations
            $locale = app()->getLocale();
            foreach ($settings as $key => $value) {
                if (is_array($value)) {
                    if (isset($value['en']) || isset($value['ar'])) {
                        $settings[$key] = $value[$locale] ?? $value['en'] ?? null;
                    } else {
                        $settings[$key] = null;
                    }
                }
                
                // Fix logo and image paths
                $storageUrl = 'https://settings.sairhub.com/storage/';
                if (in_array($key, [
                    'logo', 'header_logo', 'footer_logo', 'image', 'about_image', 
                    'slider_image', 'app_link_image', 'how_work_image', 
                    'get_touch_image', 'faq_image', 'subscribe_image', 
                    'video_thumbnail', 'contact_image', 'favicon'
                ]) && !empty($value) && is_string($value)) {
                    if (!str_starts_with($value, 'http')) {
                        $settings[$key] = $storageUrl . ltrim($value, '/');
                    }
                }
            }
            return (object) $settings;
        }
        return (object) [];
    }
}
