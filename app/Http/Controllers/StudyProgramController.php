<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->paginate(9);

        return view('study-programs.index', compact('studyPrograms'));
    }

    public function show(string $slug): View
    {
        $studyProgram = StudyProgram::query()
            ->where('slug', Str::lower($slug))
            ->firstOrFail();

        return view('study-programs.show', compact('studyProgram'));
    }
}
