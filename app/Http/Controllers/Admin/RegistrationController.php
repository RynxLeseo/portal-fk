<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RegistrationStatusRequest;
use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request, ?Webinar $webinar = null): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $rawWebinarId = $request->query('webinar_id');
        $webinarId = $webinar?->id ?? (is_numeric($rawWebinarId) ? (int) $rawWebinarId : null);

        $registrations = Registration::query()
            ->with('webinar')
            ->when($webinar !== null, fn ($query) => $query->where('webinar_id', $webinar->id))
            ->when($webinar === null && $webinarId, fn ($query) => $query->where('webinar_id', $webinarId))
            ->when(
                in_array($status, array_keys(Registration::STATUSES), true),
                fn ($query) => $query->where('status', $status)
            )
            ->when($search !== '', fn ($query) => $query->where(function ($inner) use ($search): void {
                $inner->whereLike('name', "%{$search}%")
                    ->orWhereLike('institution', "%{$search}%");
            }))
            ->latest('created_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'webinars' => Webinar::query()->orderByDesc('starts_at')->get(['id', 'title', 'starts_at']),
            'selectedWebinar' => $webinar,
            'selectedWebinarId' => $webinarId,
            'selectedStatus' => $status,
            'search' => $search,
        ]);
    }

    public function updateStatus(RegistrationStatusRequest $request, Registration $registration): RedirectResponse
    {
        $registration->update($request->validated());

        return redirect()->back(fallback: route('admin.registrations.index'))
            ->with('status', 'Status pendaftaran berhasil diperbarui.');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        return redirect()->back(fallback: route('admin.registrations.index'))
            ->with('status', 'Pendaftar berhasil dihapus.');
    }
}
