<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowController extends Controller
{
    public function toggle(Request $request, User $user): RedirectResponse
    {
        $follower = $request->user();

        if ($follower->id === $user->id) {
            return back()->withErrors(['follow' => 'لا يمكنك متابعة نفسك.']);
        }

        if ($follower->isFollowing($user)) {
            $follower->following()->detach($user->id);
        } else {
            $follower->following()->attach($user->id);
        }

        return back();
    }

    public function following(Request $request): View
    {
        $authors = $request->user()->following()
            ->withCount('articles')
            ->get();

        $latestArticles = \App\Models\Article::with('user')
            ->withCount(['reactions', 'comments'])
            ->whereIn('user_id', $authors->pluck('id'))
            ->latest()
            ->paginate(9);

        return view('dashboard.following', compact('authors', 'latestArticles'));
    }
}
