<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $reports = Report::with(['article.user', 'user'])
            ->orderByRaw("status = 'pending' desc")
            ->latest()
            ->paginate(15);

        return view('admin.reports.index', compact('reports'));
    }

    public function deleteArticle(Report $report): RedirectResponse
    {
        $report->article?->delete();
        $report->update(['status' => 'reviewed']);

        return back()->with('status', 'تم حذف المقال المخالف.');
    }

    public function dismiss(Report $report): RedirectResponse
    {
        $report->update(['status' => 'dismissed']);

        return back()->with('status', 'تم تجاهل البلاغ.');
    }
}
