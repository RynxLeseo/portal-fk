<?php

use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $webinar = null;
    $registeredCount = null;

    if (Schema::hasTable('webinars')) {
        $webinar = Webinar::query()
            ->where('is_published', true)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->first();

        if ($webinar !== null && Schema::hasTable('registrations')) {
            $registeredCount = Registration::query()
                ->where('webinar_id', $webinar->id)
                ->where('status', Registration::STATUS_TERDAFTAR)
                ->count();
        }
    }

    return view('preview', compact('webinar', 'registeredCount'));
});
