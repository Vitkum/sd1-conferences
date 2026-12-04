<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use App\Services\ConferenceService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct(
        private ConferenceService $conferenceService
    ) {
    }

    public function index()
    {
        $conferences = collect($this->conferenceService->all())
            ->filter(function ($conference) {
                return $conference['date'] >= date('Y-m-d');
            })
            ->values()
            ->all();

        return view('client.index', compact('conferences'));
    }

    public function show($id)
    {
        $conference = $this->conferenceService->find($id);

        if (!$conference) {
            abort(404);
        }

        return view('client.show', compact('conference'));
    }

    public function register(Request $request, $id)
    {
        $conference = Conference::findOrFail($id);

        if ($conference->date < date('Y-m-d')) {
            return back()->with('error', __('ui.conference_finished'));
        }

        $user = $request->user();

        if ($user->conferences()->where('conferences.id', $id)->exists()) {
            return back()->with('error', __('ui.already_registered'));
        }

        $user->conferences()->attach($conference->id);

        return back()->with('success', __('ui.registration_success'));
    }
}
