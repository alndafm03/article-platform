<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReactionController extends Controller
{
    // الضغط مرة يضيف التفاعل، والضغط مرة أخرى يلغيه
    public function toggle(Request $request, Article $article): RedirectResponse
    {
        $user = $request->user();

        $reaction = $article->reactions()->where('user_id', $user->id)->first();

        if ($reaction) {
            $reaction->delete();
        } else {
            $article->reactions()->create(['user_id' => $user->id]);
        }

        return back();
    }
}
