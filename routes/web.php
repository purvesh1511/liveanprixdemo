<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\ContactInquiryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\HireInquiryController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/website-development-company', [PageController::class, 'websiteDevelopment'])->name('website-development');
Route::get('/wordpress-development-company', [PageController::class, 'wordpressDevelopment'])->name('wordpress-development');
Route::get('/ecommerce-development-company', [PageController::class, 'ecommerceDevelopment'])->name('ecommerce-development');
Route::get('/website-redesign-services', [PageController::class, 'websiteRedesign'])->name('website-redesign');
Route::get('/cms-development-company', [PageController::class, 'cmsDevelopment'])->name('cms-development');
Route::get('/seo-company', [PageController::class, 'seo'])->name('seo');
Route::get('/digital-marketing-agency', [PageController::class, 'digitalMarketing'])->name('digital-marketing');
Route::get('/social-media-marketing-agency', [PageController::class, 'socialMediaMarketing'])->name('social-media-marketing');
Route::get('/advertising-agency', [PageController::class, 'advertising'])->name('advertising');
Route::get('/branding-agency', [PageController::class, 'brandingCreative'])->name('branding-creative');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/team', [PageController::class, 'team'])->name('team');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/hire', [PageController::class, 'hire'])->name('hire');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Blog routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// AJAX form submissions
Route::post('/contact/submit', [FormController::class, 'contactSubmit'])->name('contact.submit');
Route::post('/hire/submit', [FormController::class, 'hireSubmit'])->name('hire.submit');
Route::post('/newsletter/subscribe', [FormController::class, 'newsletterSubscribe'])->name('newsletter.subscribe');

// URL redirects for SEO changes
Route::permanentRedirect('/website-development', '/website-development-company');
Route::permanentRedirect('/wordpress-development', '/wordpress-development-company');
Route::permanentRedirect('/ecommerce-development', '/ecommerce-development-company');
Route::permanentRedirect('/website-redesign', '/website-redesign-services');
Route::permanentRedirect('/cms-development', '/cms-development-company');
Route::permanentRedirect('/seo', '/seo-company');
Route::permanentRedirect('/digital-marketing', '/digital-marketing-agency');
Route::permanentRedirect('/social-media-marketing', '/social-media-marketing-agency');
Route::permanentRedirect('/advertising', '/advertising-agency');
Route::permanentRedirect('/branding-creative', '/branding-agency');

// Leftovers from the old WordPress site
Route::permanentRedirect('/feed', config('anprix.url').'/blog');
Route::get('/hello-world', fn () => abort(410));

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Admin Auth routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout')->middleware('auth');

// Admin Change Password routes
Route::get('/admin/password', [AuthController::class, 'showChangePassword'])->name('admin.password.edit')->middleware(['auth', 'admin']);
Route::patch('/admin/password', [AuthController::class, 'updatePassword'])->name('admin.password.update')->middleware(['auth', 'admin']);

// Admin routes (protected)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Services
    Route::get('services/data', [ServiceController::class, 'data'])->name('services.data');
    Route::resource('services', ServiceController::class);

    // Portfolios
    Route::get('portfolios/data', [PortfolioController::class, 'data'])->name('portfolios.data');
    Route::resource('portfolios', PortfolioController::class);

    // Team Members
    Route::get('team/data', [TeamController::class, 'data'])->name('team.data');
    Route::resource('team', TeamController::class);

    // Testimonials
    Route::get('testimonials/data', [TestimonialController::class, 'data'])->name('testimonials.data');
    Route::resource('testimonials', TestimonialController::class);

    // FAQs
    Route::get('faqs/data', [FaqController::class, 'data'])->name('faqs.data');
    Route::resource('faqs', FaqController::class);

    // Blog Categories
    Route::get('blog/categories/data', [BlogCategoryController::class, 'data'])->name('blog-categories.data');
    Route::resource('blog/categories', BlogCategoryController::class)->except(['show'])->names(['index' => 'blog-categories.index', 'create' => 'blog-categories.create', 'store' => 'blog-categories.store', 'edit' => 'blog-categories.edit', 'update' => 'blog-categories.update', 'destroy' => 'blog-categories.destroy']);

    // Blog Posts
    Route::get('blog/data', [App\Http\Controllers\Admin\BlogController::class, 'data'])->name('blog.data');
    Route::resource('blog', App\Http\Controllers\Admin\BlogController::class);

    // Contact Inquiries
    Route::get('contact-inquiries/data', [ContactInquiryController::class, 'data'])->name('contact-inquiries.data');
    Route::get('contact-inquiries', [ContactInquiryController::class, 'index'])->name('contact-inquiries.index');
    Route::get('contact-inquiries/{id}', [ContactInquiryController::class, 'show'])->name('contact-inquiries.show');
    Route::patch('contact-inquiries/{id}/read', [ContactInquiryController::class, 'markRead'])->name('contact-inquiries.read');
    Route::delete('contact-inquiries/{id}', [ContactInquiryController::class, 'destroy'])->name('contact-inquiries.destroy');

    // Hire Inquiries
    Route::get('hire-inquiries/data', [HireInquiryController::class, 'data'])->name('hire-inquiries.data');
    Route::get('hire-inquiries', [HireInquiryController::class, 'index'])->name('hire-inquiries.index');
    Route::get('hire-inquiries/{id}', [HireInquiryController::class, 'show'])->name('hire-inquiries.show');
    Route::patch('hire-inquiries/{id}/read', [HireInquiryController::class, 'markRead'])->name('hire-inquiries.read');
    Route::delete('hire-inquiries/{id}', [HireInquiryController::class, 'destroy'])->name('hire-inquiries.destroy');

    // Subscribers
    Route::get('subscribers/data', [SubscriberController::class, 'data'])->name('subscribers.data');
    Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
    Route::delete('subscribers/{id}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::patch('settings', [SettingController::class, 'update'])->name('settings.update');

    // Cache commands for hosting without SSH, e.g. /admin/artisan/view-clear
    Route::get('artisan/{command}', function (string $command) {
        $commands = [
            'optimize-clear' => 'optimize:clear', // clear everything below
            'cache-clear' => 'cache:clear',
            'config-clear' => 'config:clear',
            'route-clear' => 'route:clear',
            'view-clear' => 'view:clear',
            'event-clear' => 'event:clear',
            'optimize' => 'optimize',       // build config, route, view & event caches
            'config-cache' => 'config:cache',
            'route-cache' => 'route:cache',
            'view-cache' => 'view:cache',
            'event-cache' => 'event:cache',
        ];

        Artisan::call($commands[$command]);
        $output = trim(Artisan::output()) ?: 'Done.';

        return response('<pre>php artisan '.$commands[$command]."\n\n".e($output).'</pre>');
    })->whereIn('command', ['optimize-clear', 'cache-clear', 'config-clear', 'route-clear', 'view-clear', 'event-clear', 'optimize', 'config-cache', 'route-cache', 'view-cache', 'event-cache'])
        ->name('artisan');
});

require __DIR__.'/auth.php';
