<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $page = Page::query()->where('slug', 'visi-misi')->first();

        return view('profile', compact('page'));
    }
}
