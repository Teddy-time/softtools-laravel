<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PlatformController extends Controller
{
    public function show(string $platform): View
    {
        $platforms = config('platforms', []);
        abort_unless(isset($platforms[$platform]), 404);

        return view('pages.platform', [
            'platformKey' => $platform,
            'platform' => $platforms[$platform],
            'otherPlatforms' => array_diff_key($platforms, [$platform => true]),
        ]);
    }
}
