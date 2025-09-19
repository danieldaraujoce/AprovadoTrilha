<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

class ChangelogController extends Controller
{
    /**
     * Mark the latest changelog as seen by the current user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsSeen(Request $request)
    {
        $user = Auth::user();
        $latestVersion = Config::get('changelog.latest_version');

        if ($user && $latestVersion) {
            $user->last_seen_changelog = $latestVersion;
            $user->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }
}