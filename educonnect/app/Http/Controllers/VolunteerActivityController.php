<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class VolunteerActivityController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $activities = $user->submittedOffers()
            ->with('report')
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        return view('volunteer.activity', compact('activities'));
    }
}
