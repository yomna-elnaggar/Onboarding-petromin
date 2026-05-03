<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ContentService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('SETTINGS_SERVICE_URL', 'https://settings.sairhub.com/api/');
    }

    protected function fetchData($endpoint)
    {
        $response = Http::get($this->baseUrl . $endpoint);
        if ($response->successful()) {
            $data = $response->json();
            
            // If the response contains a 'message' but no 'data', it's likely an error (like Unauthorized)
            if (isset($data['message']) && !isset($data['data']) && !isset($data[0])) {
                return collect([]);
            }

            // Get items from 'data.items' or 'data' or 'items' key or directly
            if (isset($data['data']['items'])) {
                $items = $data['data']['items'];
            } elseif (isset($data['data'])) {
                $items = $data['data'];
            } elseif (isset($data['items'])) {
                $items = $data['items'] ?? [];
            } else {
                $items = $data;
            }

            // Ensure we are dealing with a list of items
            if (is_array($items) && !empty($items) && !isset($items[0]) && !is_numeric(array_keys($items)[0])) {
                $items = [$items];
            }

            return collect($items)->map(function($item) {
                if (!is_array($item) && !is_object($item)) {
                    return $item;
                }

                $item = (array) $item;
                // Handle Spatie-style translatable fields in raw array
                $locale = app()->getLocale();
                foreach ($item as $key => $value) {
                    if (is_array($value)) {
                        if (isset($value['en']) || isset($value['ar'])) {
                            $item[$key] = $value[$locale] ?? $value['en'] ?? '';
                        } else {
                            $item[$key] = null;
                        }
                    }
                }
                
                // Fix image paths
                $storageUrl = 'https://settings.sairhub.com/storage/';
                if (isset($item['image']) && !empty($item['image'])) {
                    if (!str_starts_with($item['image'], 'http')) {
                        $item['image'] = $storageUrl . ltrim($item['image'], '/');
                    }
                }
                
                return (object) $item;
            });
        }
        return collect([]);
    }

    public function getSliders()
    {
        return $this->fetchData('sliders');
    }

    public function getFeatures()
    {
        return $this->fetchData('features');
    }

    public function getHowItWorks()
    {
        return $this->fetchData('how_works');
    }

    public function getFaqs()
    {
        return $this->fetchData('faqs');
    }

    public function getTestimonials()
    {
        return $this->fetchData('testimonials');
    }

    public function getPrices()
    {
        return $this->fetchData('prices');
    }
}
