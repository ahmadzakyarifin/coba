<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ShareSiteSettings
{
    /**
     * Share pengaturan situs ke seluruh view (layout publik & admin).
     */
    public function handle(Request $request, Closure $next): Response
    {
        view()->share('siteSettings', \App\Services\SettingService::get());

        return $next($request);
    }
}
