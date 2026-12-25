<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Registration;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $isAdmin = $request->user()?->isAdmin() ?? false;

        $latestPosts = Post::query()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $data = [
            'isAdmin' => $isAdmin,
            'latestPosts' => $latestPosts,
            'newsPublishedCount' => Post::query()->published()->where('type', Post::TYPE_BERITA)->count(),
            'newsDraftCount' => Post::query()->where('type', Post::TYPE_BERITA)->where('is_published', false)->count(),
            'announcementPublishedCount' => Post::query()->published()->where('type', Post::TYPE_PENGUMUMAN)->count(),
            'announcementDraftCount' => Post::query()->where('type', Post::TYPE_PENGUMUMAN)->where('is_published', false)->count(),
            'latestWebinars' => collect(),
        ];

        if ($isAdmin) {
            $data += [
                'usersCount' => User::query()->count(),
                'upcomingWebinarsCount' => Webinar::query()
                    ->where('is_published', true)
                    ->where('starts_at', '>', now())
                    ->count(),
                'registrationsCount' => Registration::query()
                    ->where('status', Registration::STATUS_TERDAFTAR)
                    ->count(),
                'studyProgramsCount' => StudyProgram::query()->count(),
                'facilitiesCount' => Facility::query()->count(),
                'activeHeroSlidesCount' => HeroSlide::query()->active()->count(),
                'siteLinksCount' => SiteLink::query()->count(),
                'latestWebinars' => Webinar::query()
                    ->where('is_published', true)
                    ->where('starts_at', '>', now())
                    ->withCount([
                        'registrations as registrations_count' => fn ($query) => $query
                            ->where('status', Registration::STATUS_TERDAFTAR),
                    ])
                    ->orderBy('starts_at')
                    ->take(5)
                    ->get(),
            ];
        }

        return view('admin.dashboard', $data);
    }
}
