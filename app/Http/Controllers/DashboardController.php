<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'articles' => $user->articles()->count(),
            'reactions_received' => \App\Models\Reaction::whereIn(
                'article_id',
                $user->articles()->pluck('id')
            )->count(),
            'comments_received' => \App\Models\Comment::whereIn(
                'article_id',
                $user->articles()->pluck('id')
            )->count(),
            'followers' => $user->followers()->count(),
            'following' => $user->following()->count(),
        ];

        $recentArticles = $user->articles()->latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recentArticles'));
    }
}
