<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use App\Services\WebSettingService;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    protected $contentService;
    protected $webSettingService;

    public function __construct(ContentService $contentService, WebSettingService $webSettingService)
    {
        $this->contentService = $contentService;
        $this->webSettingService = $webSettingService;
    }

    public function index()
    {
        $settings = $this->webSettingService->getSettings();
        $features = $this->contentService->getFeatures();
        $testimonials = $this->contentService->getTestimonials();
        $howItWorks = $this->contentService->getHowItWorks();
        $prices = $this->contentService->getPrices();
        $faqs = $this->contentService->getFaqs();
        $sliders = $this->contentService->getSliders();

        return view('frontend.index', compact('settings', 'features', 'testimonials', 'howItWorks', 'prices', 'faqs', 'sliders'));
    }

    public function about()
    {
        $settings = $this->webSettingService->getSettings();
       // dd($settings);
        return view('frontend.about', compact('settings'));
    }

    public function product()
    {
        $settings = $this->webSettingService->getSettings();
        $prices = $this->contentService->getPrices();
        // dd($prices);
        return view('frontend.product', compact('settings', 'prices'));
    }

    public function verticals()
    {
        $settings = $this->webSettingService->getSettings();
        return view('frontend.verticals', compact('settings'));
    }
}
