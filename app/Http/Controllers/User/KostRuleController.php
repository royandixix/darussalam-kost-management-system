<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\KostRule;
use Illuminate\View\View;

class KostRuleController extends Controller
{
    public function index(): View
    {
        $rules = KostRule::query()
            ->active()
            ->ordered()
            ->get();

        return view('user.rules.index', compact('rules'));
    }
}
