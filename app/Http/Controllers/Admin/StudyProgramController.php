<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use InteractsWithImages;

    public function index(): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('name')->paginate(10);

        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create', ['studyProgram' => new StudyProgram]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = UniqueSlug::make($data['name'], 'study_programs');

        $studyProgram = new StudyProgram($data);

        if ($request->hasFile('image')) {
            $studyProgram->image = $this->storeUploadedImage($request->file('image'), 'study-programs');
        }

        $studyProgram->save();

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dibuat.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = UniqueSlug::make($data['name'], 'study_programs', $studyProgram->id);

        $oldImage = null;
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'study-programs');
            $oldImage = $studyProgram->image;
        }

        $studyProgram->fill($data);
        $studyProgram->save();

        $this->deleteStoredImage($oldImage);

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->deleteStoredImage($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
