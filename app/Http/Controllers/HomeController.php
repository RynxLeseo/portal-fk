<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Registration;
use App\Models\StudyProgram;
use App\Models\Webinar;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $heroSlides = HeroSlide::query()->active()->get();

        $sambutan = Page::query()->where('slug', 'sambutan')->first();

        $webinars = Webinar::query()
            ->where('is_published', true)
            ->where('starts_at', '>', now())
            ->withCount([
                'registrations as registrations_count' => fn ($query) => $query
                    ->where('status', Registration::STATUS_TERDAFTAR),
            ])
            ->orderBy('starts_at')
            ->take(3)
            ->get();

        $posts = Post::query()
            ->published()
            ->where('type', Post::TYPE_BERITA)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(2)
            ->get();

        $announcements = Post::query()
            ->published()
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $studyPrograms = StudyProgram::query()->orderBy('name')->get();

        $facilities = Facility::query()->orderBy('name')->take(4)->get();

        return view('home', compact(
            'heroSlides',
            'sambutan',
            'webinars',
            'posts',
            'announcements',
            'studyPrograms',
            'facilities',
        ));
    }
}
