<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use InteractsWithImages;

    public function index(): View
    {
        $facilities = Facility::query()->orderBy('name')->paginate(10);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create', ['facility' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $facility = new Facility($request->validated());

        if ($request->hasFile('image')) {
            $facility->image = $this->storeUploadedImage($request->file('image'), 'facilities');
        }

        $facility->save();

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dibuat.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        $oldImage = null;
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'facilities');
            $oldImage = $facility->image;
        }

        $facility->fill($data);
        $facility->save();

        $this->deleteStoredImage($oldImage);

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteStoredImage($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
