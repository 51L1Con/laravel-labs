<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRequest;

class LandingController extends Controller
{
    public function index()
    {
        $storeName = 'AutoParts Store';
        $supportPhone = '+38 (044) 123-45-67';

        return view('landing', compact('storeName', 'supportPhone'));
    }

    public function submit(FeedbackRequest $request)
    {
        $validated = $request->validated();

        return view('landing-success', compact('validated'));
    }
}
