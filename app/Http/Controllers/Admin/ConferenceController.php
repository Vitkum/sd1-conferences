<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConferenceRequest;
use App\Http\Requests\UpdateConferenceRequest;
use App\Models\Conference;
use App\Services\ConferenceService;

class ConferenceController extends Controller
{
    public function index()
    {
        $conferences = ConferenceService::all();

        return view('admin.conferences.index', compact('conferences'));
    }

    public function create()
    {
        return view('admin.conferences.create');
    }

    public function store(StoreConferenceRequest $request)
    {
        Conference::create($request->validated());

        return redirect()
            ->route('admin.conferences.index')
            ->with('success', __('ui.conference_created'));
    }

    public function edit($id)
    {
        $conference = Conference::findOrFail($id)->toArray();

        return view('admin.conferences.edit', compact('conference'));
    }

    public function update(UpdateConferenceRequest $request, $id)
    {
        $conference = Conference::findOrFail($id);

        $conference->update($request->validated());

        return redirect()
            ->route('admin.conferences.index')
            ->with('success', __('ui.conference_updated'));
    }

    public function destroy($id)
    {
        $conference = Conference::findOrFail($id);

        if ($conference->date < date('Y-m-d')) {
            return redirect()
                ->route('admin.conferences.index')
                ->with('error', __('ui.conference_delete_error'));
        }

        $conference->delete();

        return redirect()
            ->route('admin.conferences.index')
            ->with('success', __('ui.conference_deleted'));
    }
}
