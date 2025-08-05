<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\PagePermission;
use Symfony\Component\HttpFoundation\Response;

class PagePermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */


    public function getPageNameFromArray($fullEndpoint, $pagesNames)
    {
        foreach ($pagesNames as $pageName) {
            if (strpos($fullEndpoint, $pageName) !== false) {
                return $pageName;
            }
        }
        return null;
    }

    public function handle(Request $request, Closure $next): Response
    {
        // Check if the Page has permission to view the page like Universal, TikTok, Instagram, Facebook, YouTube, Twitter
        $fullEndpoint = $request->path();
        // Remove 'downloader.' prefix if exists
        $pageName =  str_replace('downloader/', '', $fullEndpoint);



        $pagesNames = PagePermission::get('page_name')->pluck('page_name')->toArray();


        $page = $this->getPageNameFromArray($pageName, $pagesNames);

        if ($page !== null) {
            $pagePermission = PagePermission::where('page_name', $page)->first();

            if ($pagePermission && $pagePermission->view_permission == 1) {

                return $next($request);
            } else {
                return response()->view('errors.404', [], 404);
            }
        }


        return $next($request);
    }
}
