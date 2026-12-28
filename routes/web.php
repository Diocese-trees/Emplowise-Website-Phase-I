<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AiRouterController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\CspReportController;
use App\Http\Controllers\Api\VaultSyncController;
use App\Http\Controllers\AuditRequestController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/what-we-are', [SiteController::class, 'whatWeAre'])->name('what-we-are');
Route::get('/team', [SiteController::class, 'team'])->name('team');
Route::get('/what-we-do', [SiteController::class, 'whatWeDo'])->name('what-we-do');
Route::get('/why-emplowise', [SiteController::class, 'whyEmplowise'])->name('why-emplowise');
Route::get('/emplostart', [SiteController::class, 'emploStart'])->name('emplostart');
Route::get('/faq', [SiteController::class, 'faq'])->name('faq');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::get('/what-we-are-building', [SiteController::class, 'whatWeAreBuilding'])->name('what-we-are-building');
Route::get('/free-hr-audit', [SiteController::class, 'audit'])->name('free-hr-audit');
Route::get('/terms', [SiteController::class, 'terms'])->name('terms');
Route::get('/privacy', [SiteController::class, 'privacy'])->name('privacy');

// Showcase pages: Pitch deck and Docs hub.
Route::get('/pitch-deck', [SiteController::class, 'pitchDeck'])->name('pitch-deck');

// The documentation hub indexes every public document and its Office download.
Route::get('/docs', [SiteController::class, 'docs'])->name('docs');
Route::get('/documents', fn () => view('pages.documents'))->name('documents');

// Partner & client social proof routes.
Route::get('/testimonials', [SiteController::class, 'testimonials'])->name('testimonials');
Route::get('/our-partners', [SiteController::class, 'ourPartners'])->name('our-partners');
Route::get('/partners-wanted', [SiteController::class, 'partnersWanted'])->name('partners-wanted');
Route::get('/join-the-team', [SiteController::class, 'joinTheTeam'])->name('join-the-team');

// Legacy URLs stay reachable after the information architecture consolidation.
Route::redirect('/pricing', '/why-emplowise', 301);
Route::redirect('/services', '/what-we-do', 301);
Route::redirect('/our-story', '/what-we-are', 301);
Route::redirect('/partners', '/our-partners', 301);
Route::redirect('/resources', '/docs', 301);
Route::redirect('/career-hub', '/emplostart', 301);
Route::redirect('/student-hub', '/emplostart', 301);
Route::redirect('/ai-automation', '/what-we-are-building', 301);
Route::redirect('/company-profile', '/what-we-are', 301);
Route::redirect('/portfolio', '/what-we-do', 301);

Route::get('/sitemap.xml', function () {
    $pages = ['home', 'what-we-are', 'team', 'what-we-do', 'why-emplowise', 'emplostart', 'faq', 'contact', 'what-we-are-building', 'free-hr-audit', 'terms', 'privacy', 'docs', 'testimonials', 'our-partners', 'partners-wanted', 'join-the-team'];
    $urls = '';
    foreach ($pages as $name) {
        $priority = $name === 'home' ? '1.0' : '0.8';
        $urls .= '<url><loc>'.route($name).'</loc><changefreq>weekly</changefreq><priority>'.$priority.'</priority></url>';
    }
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls.'</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

Route::prefix('api')->name('api.')->group(function (): void {
    Route::post('/csp-report', CspReportController::class)
        ->middleware('throttle:120,1')
        ->name('csp.report');

    Route::post('/chat', ChatController::class)
        ->middleware('throttle:30,1')
        ->name('chat');

    Route::post('/audit', [AuditRequestController::class, 'store'])
        ->middleware('throttle:15,1')
        ->name('audit.store');

    Route::get('/health', [VaultSyncController::class, 'health'])
        ->middleware('throttle:60,1')
        ->name('health');

    Route::get('/vault/{clientId}', [VaultSyncController::class, 'show'])
        ->middleware('throttle:60,1')
        ->name('vault.show');

    Route::put('/vault/{clientId}', [VaultSyncController::class, 'upsert'])
        ->middleware('throttle:30,1')
        ->name('vault.upsert');

    Route::post('/ai-route', [AiRouterController::class, 'route'])
        ->middleware('throttle:20,1')
        ->name('ai.route');
});
