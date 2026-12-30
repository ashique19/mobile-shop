<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\Storefront\PublicMenuDesignController;
use App\Http\Controllers\Storefront\RobotsTxtController;
use App\Http\Controllers\Storefront\SitemapController;
use App\Http\Controllers\Storefront\WebManifestController;
use App\Http\Middleware\LoadBusinessSettings;
use App\Livewire\Cafe\MenuPage;
use App\Models\BusinessSetting;
use App\Support\TenantLandingRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/healthz', HealthCheckController::class)
    ->middleware('throttle:60,1')
    ->name('healthz');

require __DIR__.'/admin.php';

Route::middleware([LoadBusinessSettings::class])->group(function (): void {
    Route::get('/robots.txt', RobotsTxtController::class)->name('storefront.robots');
    Route::get('/sitemap.xml', SitemapController::class)->name('storefront.sitemap');
    Route::get('/site.webmanifest', WebManifestController::class)->name('storefront.manifest');
    Route::get('/', function () {
        $user = auth('tenant')->user();
        if ($user !== null) {
            $business = BusinessSetting::query()->find(1) ?? BusinessSetting::query()->first();
            if ($business !== null) {
                return redirect()->to(TenantLandingRoute::forUser($business, $user));
            }
        }

        return redirect()->route('admin.login');
    })->name('cafe.home');
    Route::get('/menu', MenuPage::class)->name('cafe.menu');
    Route::get('/menu/design', PublicMenuDesignController::class)->name('cafe.menu.design');
    Route::redirect('/contact', '/#contact')->name('cafe.contact');
});

Route::post('/telemetry/livewire-client-failure', function (Request $request) {
    Log::warning('livewire.client_failure', [
        'status' => $request->integer('status'),
        'snippet' => Str::limit((string) $request->input('snippet'), 500),
        'url' => (string) $request->input('url'),
        'staff_user_id' => auth('tenant')->id(),
    ]);

    return response()->noContent();
})->middleware('web');
