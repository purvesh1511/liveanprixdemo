<?php

namespace App\Providers;

use App\Repositories\Blog\BlogRepository;
use App\Repositories\Blog\BlogRepositoryInterface;
use App\Repositories\BlogCategory\BlogCategoryRepository;
use App\Repositories\BlogCategory\BlogCategoryRepositoryInterface;
use App\Repositories\ContactInquiry\ContactInquiryRepository;
use App\Repositories\ContactInquiry\ContactInquiryRepositoryInterface;
use App\Repositories\Dashboard\DashboardRepository;
use App\Repositories\Dashboard\DashboardRepositoryInterface;
use App\Repositories\Faq\FaqRepository;
use App\Repositories\Faq\FaqRepositoryInterface;
use App\Repositories\HireInquiry\HireInquiryRepository;
use App\Repositories\HireInquiry\HireInquiryRepositoryInterface;
use App\Repositories\Portfolio\PortfolioRepository;
use App\Repositories\Portfolio\PortfolioRepositoryInterface;
use App\Repositories\Service\ServiceRepository;
use App\Repositories\Service\ServiceRepositoryInterface;
use App\Repositories\Setting\SettingRepository;
use App\Repositories\Setting\SettingRepositoryInterface;
use App\Repositories\Subscriber\SubscriberRepository;
use App\Repositories\Subscriber\SubscriberRepositoryInterface;
use App\Repositories\Team\TeamRepository;
use App\Repositories\Team\TeamRepositoryInterface;
use App\Repositories\Testimonial\TestimonialRepository;
use App\Repositories\Testimonial\TestimonialRepositoryInterface;
use App\Repositories\User\UserRepository;
use App\Repositories\User\UserRepositoryInterface;
use App\Services\Auth\PasswordService;
use App\Services\Auth\PasswordServiceInterface;
use App\Services\Blog\BlogService;
use App\Services\Blog\BlogServiceInterface;
use App\Services\BlogCategory\BlogCategoryService;
use App\Services\BlogCategory\BlogCategoryServiceInterface;
use App\Services\ContactInquiry\ContactInquiryService;
use App\Services\ContactInquiry\ContactInquiryServiceInterface;
use App\Services\Dashboard\DashboardService;
use App\Services\Dashboard\DashboardServiceInterface;
use App\Services\Faq\FaqService;
use App\Services\Faq\FaqServiceInterface;
use App\Services\HireInquiry\HireInquiryService;
use App\Services\HireInquiry\HireInquiryServiceInterface;
use App\Services\Portfolio\PortfolioService;
use App\Services\Portfolio\PortfolioServiceInterface;
use App\Services\Service\ServiceService;
use App\Services\Service\ServiceServiceInterface;
use App\Services\Setting\SettingService;
use App\Services\Setting\SettingServiceInterface;
use App\Services\Subscriber\SubscriberService;
use App\Services\Subscriber\SubscriberServiceInterface;
use App\Services\Team\TeamService;
use App\Services\Team\TeamServiceInterface;
use App\Services\Testimonial\TestimonialService;
use App\Services\Testimonial\TestimonialServiceInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    protected array $repositories = [
        ServiceRepositoryInterface::class => ServiceRepository::class,
        PortfolioRepositoryInterface::class => PortfolioRepository::class,
        TeamRepositoryInterface::class => TeamRepository::class,
        TestimonialRepositoryInterface::class => TestimonialRepository::class,
        FaqRepositoryInterface::class => FaqRepository::class,
        BlogRepositoryInterface::class => BlogRepository::class,
        BlogCategoryRepositoryInterface::class => BlogCategoryRepository::class,
        ContactInquiryRepositoryInterface::class => ContactInquiryRepository::class,
        HireInquiryRepositoryInterface::class => HireInquiryRepository::class,
        SubscriberRepositoryInterface::class => SubscriberRepository::class,
        SettingRepositoryInterface::class => SettingRepository::class,
        UserRepositoryInterface::class => UserRepository::class,
        DashboardRepositoryInterface::class => DashboardRepository::class,
    ];

    protected array $services = [
        ServiceServiceInterface::class => ServiceService::class,
        PortfolioServiceInterface::class => PortfolioService::class,
        TeamServiceInterface::class => TeamService::class,
        TestimonialServiceInterface::class => TestimonialService::class,
        FaqServiceInterface::class => FaqService::class,
        BlogServiceInterface::class => BlogService::class,
        BlogCategoryServiceInterface::class => BlogCategoryService::class,
        ContactInquiryServiceInterface::class => ContactInquiryService::class,
        HireInquiryServiceInterface::class => HireInquiryService::class,
        SubscriberServiceInterface::class => SubscriberService::class,
        SettingServiceInterface::class => SettingService::class,
        PasswordServiceInterface::class => PasswordService::class,
        DashboardServiceInterface::class => DashboardService::class,
    ];

    public function register(): void
    {
        foreach (array_merge($this->repositories, $this->services) as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }

    public function boot(): void
    {
        //
    }
}
