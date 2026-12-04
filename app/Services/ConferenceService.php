<?php

namespace App\Services;

use App\Models\Conference;

class ConferenceService
{
    public static function all()
    {
        return Conference::with('users')
            ->orderBy('date')
            ->get()
            ->map(function ($conference) {
                return [
                    'id' => $conference->id,
                    'title' => $conference->title,
                    'description' => $conference->description,
                    'speaker' => $conference->speaker,
                    'date' => $conference->date,
                    'time' => $conference->time,
                    'location' => $conference->location,
                    'participants' => $conference->users
                        ->pluck('name')
                        ->all()
                ];
            })
            ->all();
    }

    public static function find($id)
    {
        return collect(self::all())
            ->firstWhere('id', (int) $id);
    }
}
