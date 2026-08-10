<?php

namespace App\Http\Controllers;

use App\Models\Frontend;
use App\Models\Page;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-generated XML sitemap.
 *
 * Layout:
 *   /sitemap.xml          — index, lists child sitemaps
 *   /sitemap-pages.xml    — home, contact, cookie policy, solutions/*, marketing/*, CMS pages
 *   /sitemap-blogs.xml    — Frontend blog posts (data_keys = 'blog.element')
 *   /sitemap-policies.xml — Frontend policy pages (data_keys = 'policy_pages.element')
 *
 * Each sub-sitemap is cached for 6 hours to keep crawler hits cheap.
 */
class SitemapController extends Controller
{
    private const CACHE_TTL = 21600; // 6 hours

    public function index()
    {
        $xml = Cache::remember('sitemap:index', self::CACHE_TTL, function () {
            $maps = [
                ['loc' => URL::to('/sitemap-pages.xml'),    'lastmod' => $this->pagesLastmod()],
                ['loc' => URL::to('/sitemap-blogs.xml'),    'lastmod' => $this->frontendLastmod('blog.element')],
                ['loc' => URL::to('/sitemap-policies.xml'), 'lastmod' => $this->frontendLastmod('policy_pages.element')],
            ];

            $out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($maps as $m) {
                $out .= "  <sitemap>\n";
                $out .= '    <loc>' . htmlspecialchars($m['loc'], ENT_XML1) . "</loc>\n";
                $out .= '    <lastmod>' . $m['lastmod'] . "</lastmod>\n";
                $out .= "  </sitemap>\n";
            }
            $out .= '</sitemapindex>' . "\n";
            return $out;
        });

        return $this->xml($xml);
    }

    public function pages()
    {
        $xml = Cache::remember('sitemap:pages', self::CACHE_TTL, function () {
            $now = Carbon::now()->toAtomString();
            $urls = [];

            // Static pages — each row: [path, changefreq, priority, lastmod]
            $static = [
                ['/',                          'daily',   '1.0', $now],
                ['/contact',                   'monthly', '0.6', $now],
                ['/cookie-policy',             'yearly',  '0.3', $now],
                ['/register-your-business',    'monthly', '0.7', $now],
                ['/solutions/hotels',          'monthly', '0.8', $now],
                ['/solutions/restaurant',      'monthly', '0.8', $now],
                ['/solutions/bar',             'monthly', '0.8', $now],
                ['/solutions/banquet-hall-lawn', 'monthly', '0.8', $now],
                ['/solutions/resort',          'monthly', '0.8', $now],
            ];

            // Marketing pages — keys match the whitelist in routes/web.php
            // (Route::get('/{key}')->whereIn('key', [...]).
            $marketingKeys = [
                'hotel-management', 'restaurant-pos', 'bar-system',
                'banquet-events', 'resort-management', 'mobile-app',
                'analytics-dashboard', 'about', 'mission', 'careers',
                'partner-program', 'support-center',
            ];
            foreach ($marketingKeys as $k) {
                $static[] = ['/' . $k, 'monthly', '0.7', $now];
            }

            foreach ($static as [$path, $freq, $priority, $lastmod]) {
                $urls[] = $this->urlNode(URL::to($path), $lastmod, $freq, $priority);
            }

            // CMS pages from the `pages` table (slug + tempname + seo).
            // Skip the home slug "/" — already covered. Filter to the active template
            // when possible so we don't expose draft templates.
            if (Schema::hasTable('pages')) {
                try {
                    $tempname = function_exists('activeTemplate') ? activeTemplate() : null;
                    $q = Page::query()->whereNotNull('slug')->where('slug', '!=', '/');
                    if ($tempname) {
                        $q->where('tempname', $tempname);
                    }
                    $rows = $q->select(['slug', 'updated_at'])->orderBy('slug')->get();
                    foreach ($rows as $p) {
                        if (!$p->slug) continue;
                        $urls[] = $this->urlNode(
                            URL::to('/' . ltrim($p->slug, '/')),
                            optional($p->updated_at)->toAtomString() ?: $now,
                            'weekly',
                            '0.6'
                        );
                    }
                } catch (\Throwable $e) {
                    // DB unavailable / table missing — fall back to static list silently.
                }
            }

            return $this->wrapUrlset($urls);
        });

        return $this->xml($xml);
    }

    public function blogs()
    {
        $xml = Cache::remember('sitemap:blogs', self::CACHE_TTL, function () {
            return $this->wrapUrlset($this->frontendUrls('blog.element', 'blog', 'weekly', '0.6'));
        });

        return $this->xml($xml);
    }

    public function policies()
    {
        $xml = Cache::remember('sitemap:policies', self::CACHE_TTL, function () {
            return $this->wrapUrlset($this->frontendUrls('policy_pages.element', 'policy', 'yearly', '0.4'));
        });

        return $this->xml($xml);
    }

    private function frontendUrls(string $dataKey, string $routePrefix, string $changefreq, string $priority): array
    {
        $urls = [];
        try {
            $rows = Frontend::where('data_keys', $dataKey)
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->select(['slug', 'updated_at'])
                ->orderBy('updated_at', 'desc')
                ->get();

            foreach ($rows as $row) {
                if (!$row->slug) continue;
                $urls[] = $this->urlNode(
                    URL::to('/' . $routePrefix . '/' . ltrim($row->slug, '/')),
                    optional($row->updated_at)->toAtomString() ?: Carbon::now()->toAtomString(),
                    $changefreq,
                    $priority
                );
            }
        } catch (\Throwable $e) {
            // Swallow — empty urlset is still valid XML.
        }
        return $urls;
    }

    private function frontendLastmod(string $dataKey): string
    {
        try {
            $latest = Frontend::where('data_keys', $dataKey)->max('updated_at');
            if ($latest) {
                return Carbon::parse($latest)->toAtomString();
            }
        } catch (\Throwable $e) {
            // ignore
        }
        return Carbon::now()->toAtomString();
    }

    private function pagesLastmod(): string
    {
        try {
            if (Schema::hasTable('pages')) {
                $latest = Page::max('updated_at');
                if ($latest) {
                    return Carbon::parse($latest)->toAtomString();
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
        return Carbon::now()->toAtomString();
    }

    private function urlNode(string $loc, string $lastmod, string $changefreq, string $priority): string
    {
        return "  <url>\n"
            . '    <loc>' . htmlspecialchars($loc, ENT_XML1) . "</loc>\n"
            . '    <lastmod>' . $lastmod . "</lastmod>\n"
            . '    <changefreq>' . $changefreq . "</changefreq>\n"
            . '    <priority>' . $priority . "</priority>\n"
            . "  </url>\n";
    }

    private function wrapUrlset(array $urlNodes): string
    {
        $out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $out .= implode('', $urlNodes);
        $out .= '</urlset>' . "\n";
        return $out;
    }

    private function xml(string $body): Response
    {
        return response($body, 200, [
            'Content-Type'  => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * robots.txt — always declares the sitemap index.
     */
    public function robots()
    {
        $body = "User-agent: *\n"
            . "Disallow: /admin\n"
            . "Disallow: /vendor\n"
            . "Disallow: /reseller\n"
            . "Disallow: /user\n"
            . "Disallow: /api\n"
            . "Disallow: /debug\n"
            . "Disallow: /test-pricing\n"
            . "Disallow: /test-bookings\n"
            . "Disallow: /ipn\n"
            . "Allow: /\n\n"
            . 'Sitemap: ' . URL::to('/sitemap.xml') . "\n";

        return response($body, 200, [
            'Content-Type'  => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
