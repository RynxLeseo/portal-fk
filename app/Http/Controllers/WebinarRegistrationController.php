<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WebinarRegistrationController extends Controller
{
    public function store(RegistrationRequest $request, string $slug): RedirectResponse
    {
        $slug = Str::lower($slug);

        try {
            DB::transaction(function () use ($request, $slug): void {
                $webinar = Webinar::query()
                    ->where('slug', $slug)
                    ->where('is_published', true)
                    ->lockForUpdate()
                    ->first();

                abort_if($webinar === null, 404);

                if ($webinar->isFinished()) {
                    throw ValidationException::withMessages([
                        'pendaftaran' => 'Webinar ini sudah berlangsung. Pendaftaran ditutup.',
                    ]);
                }

                if ($webinar->registration_deadline !== null && $webinar->registration_deadline->lessThan(now())) {
                    throw ValidationException::withMessages([
                        'pendaftaran' => 'Batas waktu pendaftaran webinar ini telah lewat.',
                    ]);
                }

                $email = $request->validated('email');

                $alreadyRegistered = Registration::query()
                    ->where('webinar_id', $webinar->id)
                    ->where('email', $email)
                    ->exists();

                if ($alreadyRegistered) {
                    throw ValidationException::withMessages([
                        'email' => 'Email ini sudah terdaftar pada webinar yang sama.',
                    ]);
                }

                if ($webinar->quota !== null) {
                    $registeredCount = Registration::query()
                        ->where('webinar_id', $webinar->id)
                        ->where('status', Registration::STATUS_TERDAFTAR)
                        ->count();

                    if ($registeredCount >= $webinar->quota) {
                        throw ValidationException::withMessages([
                            'pendaftaran' => 'Kuota webinar ini telah penuh. Pendaftaran ditutup.',
                        ]);
                    }
                }

                Registration::query()->create([
                    ...$request->validated(),
                    'webinar_id' => $webinar->id,
                    'status' => Registration::STATUS_TERDAFTAR,
                ]);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar pada webinar yang sama.',
            ]);
        }

        return redirect()->route('webinar.show', $slug)
            ->with('status', 'Pendaftaran berhasil tercatat. Terima kasih telah mendaftar.');
    }
}
