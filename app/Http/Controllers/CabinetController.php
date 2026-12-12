<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;

class CabinetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $roles = $user->getRoleNames();
        $permissions = $user->getAllPermissions()->pluck('name');

        $myParts = Part::where('user_id', $user->id)->latest()->get();
        $stats = null;

        if ($user->hasRole('admin')) {
            $stats = [
                'users_count' => User::count(),
                'parts_count' => Part::count(),
                'visits_count' => Visit::count(),
            ];
        }

        return view('cabinet.index', compact('user', 'roles', 'permissions', 'myParts', 'stats'));
    }
}
