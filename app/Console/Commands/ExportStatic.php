<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\ThemeBootstrap;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

/**
 * Renders the public pages to plain HTML so they can be served by a static
 * host such as GitHub Pages. The EmploStart tools live in their own standalone
 * app, so this export only links out to them; the audit form can be pointed at
 * Web3Forms when an access key is configured.
 */
final class ExportStatic extends Command
{
    protected $signature = 'emplowise:export-static
        {path=build/static : Directory to write the static site into}
        {--base= : Public base URL, for example https://example.github.io/repo}
        {--audit-key= : Web3Forms access key for the audit form}';

    protected $description = 'Render the public site to static HTML for a free static host';

    /** @var array<string, string> */
    private array $pages = [
        '/' => 'index.html',
        '/what-we-are' => 'what-we-are/index.html',
        '/team' => 'team/index.html',
        '/what-we-do' => 'what-we-do/index.html',
        '/what-we-are-building' => 'what-we-are-building/index.html',
        '/why-emplowise' => 'why-emplowise/index.html',
        '/emplostart' => 'emplostart/index.html',
        '/faq' => 'faq/index.html',
        '/contact' => 'contact/index.html',
        '/free-hr-audit' => 'free-hr-audit/index.html',
        '/terms' => 'terms/index.html',
        '/privacy' => 'privacy/index.html',
        '/pitch-deck' => 'pitch-deck/index.html',
        '/docs' => 'docs/index.html',
        '/documents' => 'documents/index.html',
        '/testimonials' => 'testimonials/index.html',
        '/our-partners' => 'our-partners/index.html',
        '/partners-wanted' => 'partners-wanted/index.html',
        '/join-the-team' => 'join-the-team/index.html',
    ];

    /**
     * Pages that ship with a noindex meta and stay out of the sitemap.
     *
     * @var array<int, string>
     */
    private const NOINDEX = ['/pitch-deck'];

    /**
     * Old URLs that remain linked or bookmarked. A static host cannot issue a
     * 301, so each one becomes a small redirect document.
     *
     * @var array<string, string>
     */
    private array $redirects = [
        '/pricing' => '/why-emplowise',
        '/services' => '/what-we-do',
        '/our-story' => '/what-we-are',
        '/partners' => '/our-partners',
        '/resources' => '/docs',
        '/career-hub' => '/emplostart',
        '/student-hub' => '/emplostart',
        '/ai-automation' => '/what-we-are-building',
        '/company-profile' => '/what-we-are',
        '/portfolio' => '/what-we-do',
    ];

    public function handle(): int
    {
        $base = rtrim((string) ($this->option('base') ?: config('static.base_url')), '/');
        $key = trim((string) ($this->option('audit-key') ?: config('static.web3forms_key')));

        if (! preg_match('#^https?://[^/]+#', $base)) {
            $this->error('Set a valid --base URL, for example https://user.github.io/repo');

            return self::FAILURE;
        }

        $target = $this->argument('path');
        $target = str_starts_with($target, '/') ? $target : base_path($target);

        if (in_array(rtrim($target, '/'), [base_path(), public_path(), '/'], true)) {
            $this->error('Refusing to write into '.$target);

            return self::FAILURE;
        }

        // Rendering runs the web middleware, which starts a session. A static
        // export has no session or cache to persist, and a fresh checkout has
        // no migrated database, so keep both in memory.
        config([
            'app.url' => $base,
            'app.asset_url' => $base,
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);
        URL::forceRootUrl($base);
        URL::forceScheme((string) (parse_url($base, PHP_URL_SCHEME) ?: 'https'));

        File::deleteDirectory($target);
        File::ensureDirectoryExists($target);

        $kernel = app(Kernel::class);
        $written = 0;

        $basePath = trim((string) (parse_url($base, PHP_URL_PATH) ?: ''), '/');
        $urlPrefix = $basePath === '' ? '' : $base;

        foreach ($this->pages as $uri => $file) {
            $request = Request::create($uri, 'GET');
            $response = $kernel->handle($request);
            $html = (string) $response->getContent();
            $kernel->terminate($request, $response);

            if ($response->getStatusCode() !== 200) {
                $this->error('Route '.$uri.' returned HTTP '.$response->getStatusCode());

                return self::FAILURE;
            }

            $html = $this->decorate($html, $base, $urlPrefix, $key, $uri);
            $this->write($target.'/'.$file, $html);
            $written++;
        }

        foreach ($this->redirects as $uri => $destination) {
            $this->write(
                $target.'/'.ltrim($uri, '/').'/index.html',
                $this->redirectPage($base, $urlPrefix, $destination),
            );
        }

        foreach (['css', 'js', 'build', 'img', 'fonts', 'downloads'] as $directory) {
            if (File::isDirectory(public_path($directory))) {
                File::copyDirectory(public_path($directory), $target.'/'.$directory);
            }
        }

        foreach (File::files($target.'/css') as $stylesheet) {
            if ($stylesheet->getExtension() !== 'css') {
                continue;
            }

            $css = (string) File::get($stylesheet->getPathname());
            if ($urlPrefix !== '') {
                $css = preg_replace('#url\(/(?!/)#', 'url('.$urlPrefix.'/', $css) ?? $css;
            }
            File::put($stylesheet->getPathname(), $css);
        }

        foreach (['favicon.png', 'favicon.ico', 'llms.txt', '_headers', '_redirects'] as $asset) {
            if (File::exists(public_path($asset))) {
                File::copy(public_path($asset), $target.'/'.$asset);
            }
        }

        if ($urlPrefix === '') {
            $this->write($target.'/Caddyfile', $this->caddyfile());
            $this->write($target.'/railway.json', $this->railwayConfig());
        }

        $this->write($target.'/.nojekyll', '');
        $this->write($target.'/robots.txt', $this->robots($base));
        $this->write($target.'/sitemap.xml', $this->sitemap($base));
        $this->write($target.'/404.html', $this->notFound($urlPrefix));

        $this->info(sprintf('Exported %d pages to %s', $written, $target));
        $this->line('Base URL: '.$base);

        if ($key === '') {
            $this->warn('No audit key set. The booking form will not send until WEB3FORMS_ACCESS_KEY is configured.');
        } else {
            $this->line('Audit form: Web3Forms is configured.');
        }

        return self::SUCCESS;
    }

    private function decorate(string $html, string $base, string $urlPrefix, string $key, string $uri): string
    {
        $html = preg_replace('/\s*<meta name="csrf-token"[^>]*>/', '', $html, 1) ?? $html;

        // On a static host every page is a directory index, so /faq is really
        // /faq/. Point the canonical and og:url at the URL that is actually
        // served to avoid a redirect conflicting with the canonical.
        $canonical = $uri === '/' ? $base.'/' : $base.$uri.'/';
        $html = preg_replace(
            '/(<link rel="canonical" href=")[^"]*(")/',
            '$1'.$canonical.'$2',
            $html,
            1,
        ) ?? $html;
        $html = preg_replace(
            '/(<meta property="og:url" content=")[^"]*(")/',
            '$1'.$canonical.'$2',
            $html,
            1,
        ) ?? $html;

        $csp = $this->cspMeta();

        $html = preg_replace('/(<head>)/i', '$1'."\n    ".$csp, $html, 1) ?? $html;

        // Root-domain exports keep root-relative URLs (/css/..., /js/..., /img/...)
        // so the same artifact serves cleanly on Vercel, Railway, Cloudflare Workers,
        // and custom domains without CSP cross-origin blocks. Subpath exports (like
        // GitHub Pages project sites) prefix every path with $urlPrefix.
        if ($urlPrefix !== '') {
            $html = preg_replace('#\b(href|src)="/(?!/)#', '$1="'.$urlPrefix.'/', $html) ?? $html;

            $html = preg_replace_callback(
                '#(\bsrcset=")([^"]*)(")#',
                static function (array $match) use ($urlPrefix): string {
                    $list = preg_replace('#(^|,)(\s*)/(?!/)#', '$1$2'.$urlPrefix.'/', $match[2]) ?? $match[2];

                    return $match[1].$list.$match[3];
                },
                $html,
            ) ?? $html;
        } else {
            // Laravel route() emits full $base URLs because URL::forceRootUrl($base)
            // is set for canonical/OG/sitemap generation. Strip the origin on internal
            // anchor hrefs (never <link rel="canonical"> or og:url) so root-domain
            // exports stay same-origin on Railway, Cloudflare Workers, and custom domains.
            $quotedBase = preg_quote($base, '~');
            $html = preg_replace('~(<a\b[^>]*\bhref=")'.$quotedBase.'(/[^"]*)(")~i', '$1$2$3', $html) ?? $html;
            $html = preg_replace('~(<a\b[^>]*\bhref=")'.$quotedBase.'(")~i', '$1/$2', $html) ?? $html;
        }

        // Directory indexes are served at /page/, so link to that form directly.
        // Keep any #fragment or ?query attached to the link.
        foreach (array_keys($this->pages) as $page) {
            if ($page === '/') {
                continue;
            }
            $html = preg_replace(
                '~href="'.preg_quote($urlPrefix.$page, '~').'(?=["#?])~',
                'href="'.$urlPrefix.$page.'/',
                $html,
            ) ?? $html;
        }

        // No chat endpoint on a static host. Dropping the attribute makes the
        // widget answer from its bundled knowledge base without a request.
        $html = preg_replace('/\s+data-endpoint="[^"]*\/api\/chat"/', '', $html) ?? $html;

        $html = str_replace(
            ['data-endpoint="'.$base.'/api/audit"', 'data-endpoint="/api/audit"'],
            'data-endpoint="https://api.web3forms.com/submit" data-audit-mode="web3forms"'
                .($key === '' ? ' data-audit-nokey="1"' : ''),
            $html,
        );

        $hidden = ($key === '' ? '' : '<input type="hidden" name="access_key" value="'.e($key).'">')
            .'<input type="hidden" name="subject" value="New Free HR Audit request from the Emplowise site">'
            .'<input type="hidden" name="from_name" value="Emplowise website">'
            .'<input type="checkbox" name="botcheck" hidden>';

        return preg_replace('/(<form[^>]*id="(?:audit|contact|join)-form"[^>]*>)/', '$1'.$hidden, $html, 1) ?? $html;
    }

    private function redirectPage(string $base, string $urlPrefix, string $destination): string
    {
        $target = $urlPrefix.$destination;
        $canonical = strtok($base.$destination, '#');

        return '<!doctype html><html lang="en"><head><meta charset="utf-8">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1">'
            .'<meta name="robots" content="noindex, follow">'
            .'<title>Redirecting | Emplowise</title>'
            .'<link rel="canonical" href="'.e($canonical).'">'
            .'<meta http-equiv="refresh" content="0; url='.e($target).'">'
            .'<link rel="stylesheet" href="'.$urlPrefix.'/css/site.css">'
            .'</head><body>'
            .'<main id="main" class="shell not-found">'
            .'<h1>This page has moved</h1>'
            .'<p><a href="'.e($target).'">Continue to the new page</a>.</p>'
            .'</main>'
            .'</body></html>'."\n";
    }

    private function robots(string $base): string
    {
        return "User-agent: *\nAllow: /\nDisallow: /api/\n\nSitemap: ".$base."/sitemap.xml\n";
    }

    private function sitemap(string $base): string
    {
        $urls = '';
        foreach ($this->pages as $uri => $file) {
            if (in_array($uri, self::NOINDEX, true)) {
                continue;
            }
            $loc = $uri === '/' ? $base.'/' : $base.$uri.'/';
            $priority = $uri === '/' ? '1.0' : '0.8';
            $urls .= '<url><loc>'.e($loc).'</loc><changefreq>weekly</changefreq><priority>'.$priority.'</priority></url>';
        }

        return '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls.'</urlset>'."\n";
    }

    private function railwayConfig(): string
    {
        return json_encode([
            'deploy' => [
                'startCommand' => 'caddy run --config Caddyfile --adapter caddyfile',
                'restartPolicyType' => 'ON_FAILURE',
            ],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
    }

    private function cspHeaderValue(): string
    {
        return "default-src 'self'; "
            ."script-src 'self' ".ThemeBootstrap::hash()."; style-src 'self'; img-src 'self' data:; font-src 'self'; "
            ."connect-src 'self' https://api.web3forms.com https://api.groq.com; "
            ."form-action 'self' https://api.web3forms.com; frame-ancestors 'none'; base-uri 'self'; object-src 'none'";
    }

    private function caddyfile(): string
    {
        $csp = $this->cspHeaderValue();

        return "{\n\tauto_https off\n\tadmin off\n}\n\n"
            .":{\$PORT:3000} {\n"
            ."\troot * .\n"
            ."\tencode gzip\n\n"
            ."\theader {\n"
            ."\t\tContent-Security-Policy \"{$csp}\"\n"
            ."\t\tX-Content-Type-Options \"nosniff\"\n"
            ."\t\tX-Frame-Options \"DENY\"\n"
            ."\t\tReferrer-Policy \"strict-origin-when-cross-origin\"\n"
            ."\t\tPermissions-Policy \"geolocation=(), microphone=(), camera=(), payment=(), usb=()\"\n"
            ."\t\tStrict-Transport-Security \"max-age=63072000; includeSubDomains; preload\"\n"
            ."\t}\n\n"
            ."\t@assets path /css/* /js/* /fonts/* /img/* /downloads/*\n"
            ."\theader @assets Cache-Control \"public, max-age=86400, stale-while-revalidate=604800\"\n\n"
            ."\t@immutable path /build/*\n"
            ."\theader @immutable Cache-Control \"public, max-age=31536000, immutable\"\n\n"
            ."\tfile_server\n\n"
            ."\thandle_errors {\n"
            ."\t\t@404 expression `{err.status_code} == 404`\n"
            ."\t\thandle @404 {\n"
            ."\t\t\trewrite * /404.html\n"
            ."\t\t\tfile_server\n"
            ."\t\t}\n"
            ."\t}\n"
            ."}\n";
    }

    private function cspMeta(): string
    {
        return '<meta http-equiv="Content-Security-Policy" content="default-src \'self\'; '
            .'script-src \'self\' '.ThemeBootstrap::hash().'; style-src \'self\'; img-src \'self\' data:; font-src \'self\'; '
            .'connect-src \'self\' https://api.web3forms.com https://api.groq.com; '
            .'form-action \'self\' https://api.web3forms.com; base-uri \'self\'; object-src \'none\'">';
    }

    private function notFound(string $urlPrefix): string
    {
        return '<!doctype html><html lang="en"><head><meta charset="utf-8">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1">'
            .$this->cspMeta()
            .'<meta name="robots" content="noindex">'
            .'<title>Page not found | Emplowise</title>'
            .ThemeBootstrap::tag()
            .'<link rel="stylesheet" href="'.$urlPrefix.'/css/site.css">'
            .'</head><body>'
            .'<a class="skip-link" href="#main">Skip to content</a>'
            .'<header class="site-header"><div class="shell">'
            .'<a class="brand" href="'.$urlPrefix.'/">Emplowise</a>'
            .'</div></header>'
            .'<main id="main" tabindex="-1" class="shell not-found">'
            .'<p class="kicker">404</p>'
            .'<h1>Page not found</h1><p>That page does not exist, or it has moved. '
            .'<a href="'.$urlPrefix.'/">Back to home</a> &middot; '
            .'<a href="'.$urlPrefix.'/free-hr-audit/">Book a free HR audit</a> &middot; '
            .'<a href="'.$urlPrefix.'/contact/">Contact us</a>.</p>'
            .'</main>'
            .'<footer class="site-footer"><div class="shell">'
            .'<p class="footer-note">Emplowise HR Services</p>'
            .'</div></footer>'
            .'</body></html>'."\n";
    }

    private function write(string $path, string $contents): void
    {
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $contents);
    }
}
