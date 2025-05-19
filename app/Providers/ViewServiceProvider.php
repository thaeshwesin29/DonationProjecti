<?php

namespace App\Providers;

use App\Services\campaigns;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
       $campaignService = app(\App\Services\Campaigns::class);

        $featuredPersonal = $campaignService->getFeaturedCampaignsByType('8', 10);
        $featuredCharity = $campaignService->getFeaturedCampaignsByType('9', 10);

        view()->composer('welcome', function ($view) use ($featuredPersonal, $featuredCharity) {
            $view->with([
                'featuredPersonalCampaigns' => $featuredPersonal,
                'featuredCharityCampaigns' => $featuredCharity,
            ]);
        });
    }
}
