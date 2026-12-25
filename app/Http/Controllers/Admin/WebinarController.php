<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\InteractsWithImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WebinarRequest;
use App\Models\Registration;
use App\Models\Webinar;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebinarController extends Controller
{
    use InteractsWithImages;

    public function index(): View
    {
        $webinars = Webinar::query()
            ->withCount([
                'registrations as registrations_count' => fn ($query) => $query
                    ->where('status', Registration::STATUS_TERDAFTAR),
            ])
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.webinars.index', compact('webinars'));
    }

    public function create(): View
    {
        return view('admin.webinars.create', ['webinar' => new Webinar]);
    }

    public function store(WebinarRequest $request): RedirectResponse
    {
        $data = $this->webinarData($request);
        $data['slug'] = UniqueSlug::make($data['title'], 'webinars');

        $webinar = new Webinar($data);

        if ($request->hasFile('poster')) {
            $webinar->poster = $this->storeUploadedImage($request->file('poster'), 'webinars');
        }

        $webinar->save();

        return redirect()->route('admin.webinars.index')
            ->with('status', 'Webinar berhasil dibuat.');
    }

    public function edit(Webinar $webinar): View
    {
        return view('admin.webinars.edit', compact('webinar'));
    }

    public function update(WebinarRequest $request, Webinar $webinar): RedirectResponse
    {
        $data = $this->webinarData($request);
        $data['slug'] = UniqueSlug::make($data['title'], 'webinars', $webinar->id);

        $oldPoster = null;
        if ($request->hasFile('poster')) {
            $data['poster'] = $this->storeUploadedImage($request->file('poster'), 'webinars');
            $oldPoster = $webinar->poster;
        }

        $webinar->fill($data);
        $webinar->save();

        $this->deleteStoredImage($oldPoster);

        return redirect()->route('admin.webinars.index')
            ->with('status', 'Webinar berhasil diperbarui.');
    }

    public function destroy(Webinar $webinar): RedirectResponse
    {
        $this->deleteStoredImage($webinar->poster);
        $webinar->delete();

        return redirect()->route('admin.webinars.index')
            ->with('status', 'Webinar berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function webinarData(WebinarRequest $request): array
    {
        $data = $request->validated();
        unset($data['poster']);

        $data['is_published'] = $request->boolean('is_published');
        $data['quota'] = $request->input('quota') === null || $request->input('quota') === ''
            ? null
            : (int) $request->input('quota');

        return $data;
    }
}
