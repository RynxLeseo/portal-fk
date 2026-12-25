<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    use InteractsWithImages;

    public function editSambutan(): View
    {
        return $this->editBySlug('sambutan', 'Sambutan Dekan');
    }

    public function updateSambutan(PageRequest $request): RedirectResponse
    {
        return $this->updateBySlug($request, 'sambutan', 'Sambutan Dekan berhasil diperbarui.', 'admin.pages.sambutan.edit');
    }

    public function editVisiMisi(): View
    {
        return $this->editBySlug('visi-misi', 'Visi & Misi');
    }

    public function updateVisiMisi(PageRequest $request): RedirectResponse
    {
        return $this->updateBySlug($request, 'visi-misi', 'Visi & misi berhasil diperbarui.', 'admin.pages.visi-misi.edit');
    }

    private function editBySlug(string $slug, string $heading): View
    {
        $page = Page::query()->where('slug', $slug)->first()
            ?? new Page(['slug' => $slug, 'title' => $heading]);

        return view('admin.pages.edit', compact('page', 'heading'));
    }

    private function updateBySlug(PageRequest $request, string $slug, string $message, string $routeName): RedirectResponse
    {
        $page = Page::query()->where('slug', $slug)->first() ?? new Page(['slug' => $slug]);

        $data = [
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
        ];

        $oldImage = null;
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'pages');
            $oldImage = $page->image;
        }

        $page->fill($data);
        $page->save();

        $this->deleteStoredImage($oldImage);

        return redirect()->route($routeName)
            ->with('status', $message);
    }
}
