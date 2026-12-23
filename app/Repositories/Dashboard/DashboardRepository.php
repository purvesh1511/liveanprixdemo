<?php

namespace App\Repositories\Dashboard;

use App\Models\BlogPost;
use App\Models\ContactInquiry;
use App\Models\HireInquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function getStats(): array
    {
        return [
            'total_inquiries' => ContactInquiry::count() + HireInquiry::count(),
            'unread_inquiries' => ContactInquiry::where('is_read', false)->count() + HireInquiry::where('is_read', false)->count(),
            'subscribers' => NewsletterSubscriber::where('is_active', true)->count(),
            'services' => Service::count(),
            'portfolios' => Portfolio::count(),
            'team_members' => TeamMember::count(),
            'blog_posts' => BlogPost::count(),
        ];
    }

    public function getRecentContactInquiries(int $limit = 5): Collection
    {
        return ContactInquiry::latest()->take($limit)->get();
    }

    public function getRecentHireInquiries(int $limit = 5): Collection
    {
        return HireInquiry::latest()->take($limit)->get();
    }
}
