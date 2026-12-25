<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use InteractsWithImages;

    public function index(): View
    {
        $heroSlides = HeroSlide::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.hero-slides.index', compact('heroSlides'));
    }

    public function create(): View
    {
        return view('admin.hero-slides.create', ['heroSlide' => new HeroSlide]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $heroSlide = new HeroSlide($data);

        if ($request->hasFile('image')) {
            $heroSlide->image = $this->storeUploadedImage($request->file('image'), 'hero-slides');
        }

        $heroSlide->save();

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slider berhasil dibuat.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $oldImage = null;
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'hero-slides');
            $oldImage = $heroSlide->image;
        }

        $heroSlide->fill($data);
        $heroSlide->save();

        $this->deleteStoredImage($oldImage);

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slider berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->deleteStoredImage($heroSlide->image);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slider berhasil dihapus.');
    }
}
