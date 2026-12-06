<?php

namespace App\Http\Controllers;

use App\Services\SitemapCoordinator;
use App\Services\SitemapFrontendOrigin;
use Symfony\Component\HttpFoundation\Response;

class SitemapController extends Controller
{
    public function root(SitemapCoordinator $sitemaps, SitemapFrontendOrigin $frontend): Response
    {
        abort_if($frontend->resolve() === null, 503);
        try { $xml = $sitemaps->root(); }
        catch (\InvalidArgumentException | \RuntimeException $error) { report($error); abort(503); }
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(SitemapFrontendOrigin $frontend): Response
    {
        $origin = $frontend->resolve();
        abort_if($origin === null, 503);
        return response("User-agent: *\nDisallow:\nSitemap: ".$origin."/sitemap.xml\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
