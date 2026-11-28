<?php
namespace App\Http\Controllers;

use App\Models\BlogPost;
use Carbon\Carbon;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $url = config('anprix.url', 'https://www.anprix.com');
        $pages = [
            ['loc' => '/', 'priority' => '1.0'],
            ['loc' => '/about', 'priority' => '0.9'],
            ['loc' => '/services', 'priority' => '0.9'],
            ['loc' => '/website-development-company', 'priority' => '0.8'],
            ['loc' => '/wordpress-development-company', 'priority' => '0.8'],
            ['loc' => '/ecommerce-development-company', 'priority' => '0.8'],
            ['loc' => '/website-redesign-services', 'priority' => '0.7'],
            ['loc' => '/cms-development-company', 'priority' => '0.7'],
            ['loc' => '/seo-company', 'priority' => '0.9'],
            ['loc' => '/digital-marketing-agency', 'priority' => '0.9'],
            ['loc' => '/social-media-marketing-agency', 'priority' => '0.8'],
            ['loc' => '/advertising-agency', 'priority' => '0.8'],
            ['loc' => '/branding-agency', 'priority' => '0.8'],
            ['loc' => '/portfolio', 'priority' => '0.8'],
            ['loc' => '/team', 'priority' => '0.7'],
            ['loc' => '/contact', 'priority' => '0.9'],
            ['loc' => '/hire', 'priority' => '0.8'],
            ['loc' => '/blog', 'priority' => '0.8'],
        ];

        $posts = BlogPost::where('is_published', true)->select('slug', 'updated_at')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $latestPost = $posts->max('updated_at');

        foreach ($pages as $page) {
            $lastmod = $this->pageLastModified($page['loc'], $latestPost);

            $xml .= '<url>';
            $xml .= '<loc>' . $url . $page['loc'] . '</loc>';
            if ($lastmod) {
                $xml .= '<lastmod>' . $lastmod->toIso8601String() . '</lastmod>';
            }
            $xml .= '<priority>' . $page['priority'] . '</priority>';
            $xml .= '</url>';
        }

        foreach ($posts as $post) {
            $xml .= '<url>';
            $xml .= '<loc>' . $url . '/blog/' . $post->slug . '</loc>';
            $xml .= '<lastmod>' . $post->updated_at->toIso8601String() . '</lastmod>';
            $xml .= '<priority>0.7</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Real last-modified date for a static page (its view file's mtime), so Google
     * can trust lastmod instead of seeing every page "change" on every fetch.
     */
    private function pageLastModified(string $loc, ?Carbon $latestPost): ?Carbon
    {
        if ($loc === '/blog') {
            return $latestPost;
        }

        $view = resource_path('views/pages/' . ($loc === '/' ? 'home' : ltrim($loc, '/')) . '.blade.php');

        return is_file($view) ? Carbon::createFromTimestamp(filemtime($view)) : null;
    }
}
