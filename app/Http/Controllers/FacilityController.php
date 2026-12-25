<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()
            ->orderBy('name')
            ->paginate(9);

        return view('facilities.index', compact('facilities'));
    }
}
