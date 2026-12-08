<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Photo;
use App\Models\Quote;
use App\Models\Speech;
use App\Models\Video;
use App\Models\SocialLink;
use App\Models\ViewStatistic;
use App\Models\AppSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $quoteOfDay = Quote::where('is_published', true)
                ->inRandomOrder()
                ->first();

            $latestNews = News::where('is_published', true)
                ->orderBy('published_at', 'desc')
                ->limit(5)
                ->get();

            $featuredSpeeches = Speech::where('is_published', true)
                ->where('is_featured', true)
                ->orderBy('speech_date', 'desc')
                ->limit(5)
                ->get();

            $featuredVideos = Video::where('is_published', true)
                ->where('is_featured', true)
                ->orderBy('published_at', 'desc')
                ->limit(4)
                ->get();

            $featuredPhotos = Photo::where('is_published', true)
                ->where('is_featured', true)
                ->orderBy('published_at', 'desc')
                ->limit(6)
                ->get();

            $socialLinks = SocialLink::orderBy('sort_order')->get();

            $totalViews = ViewStatistic::sum('views') ?? 0;

            $stats = [
                'total_speeches' => Speech::where('is_published', true)->count(),
                'total_videos'   => Video::where('is_published', true)->count(),
                'total_news'     => News::where('is_published', true)->count(),
                'total_photos'   => Photo::where('is_published', true)->count(),
                'total_quotes'   => Quote::count(),
                'total_views'    => (int) $totalViews,
            ];

            $appConfig = $this->buildAppConfig();

            return response()->json([
                'success' => true,
                'data' => [
                    'welcome_message' => 'Bienvenue sur l\'application indépendante Actualité FAT',
                    'quote_of_day'     => $quoteOfDay,
                    'latest_news'      => $latestNews,
                    'featured_speeches' => $featuredSpeeches,
                    'featured_videos'  => $featuredVideos,
                    'featured_photos'  => $featuredPhotos,
                    'social_links'     => $socialLinks,
                    'app_config'       => $appConfig,
                    'stats'            => $stats,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement de la page d\'accueil.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function config(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $this->buildAppConfig(),
        ]);
    }

    private function buildAppConfig(): array
    {
        $ticker = AppSetting::get('ticker', [
            'enabled'          => true,
            'text'             => "Bienvenue sur l'application indépendante Actualité FAT  •  République Centrafricaine",
            'speed'            => 60,
            'background_color' => '#003f7f',
            'text_color'       => '#ffffff',
        ]);

        $homeImagePath = AppSetting::get('home_image_path');

        return [
            'home_image_url' => $homeImagePath ? Storage::disk('public')->url($homeImagePath) : null,
            'app_name'             => 'Actualité FAT',
            'app_version'          => '1.0.0',
            'min_version'          => null,
            'force_update'         => false,
            'maintenance_mode'     => false,
            'maintenance_message'  => null,
            'contact_email'        => 'contact@presidence-rca.cf',
            'contact_phone'        => null,
            'privacy_policy_url'   => null,
            'terms_of_service_url' => null,
            'ticker'               => $ticker,
        ];
    }
}
