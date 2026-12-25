<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(): View
    {
        $siteLinks = SiteLink::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10);

        return view('admin.site-links.index', compact('siteLinks'));
    }

    public function create(): View
    {
        return view('admin.site-links.create', ['siteLink' => new SiteLink]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        SiteLink::query()->create($request->validated());

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil dibuat.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return view('admin.site-links.edit', compact('siteLink'));
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $siteLink->update($request->validated());

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil dihapus.');
    }
}
