<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'in:'.implode(',', array_keys(Report::REASONS))],
        ]);

        $article->reports()->create([
            'user_id' => $request->user()->id,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return back()->with('status', 'تم إرسال بلاغك، سيراجعه فريق الإدارة.');
    }
}
