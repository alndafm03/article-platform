<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'users' => User::count(),
            'articles' => Article::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
        ];

        $users = User::withCount('articles')->latest()->paginate(10);

        return view('admin.dashboard', compact('stats', 'users'));
    }

    public function toggleAdmin(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['role' => 'لا يمكنك تغيير صلاحيتك الخاصة.']);
        }

        $user->role = $user->isAdmin() ? 'user' : 'admin';
        $user->save();

        return back()->with('status', 'تم تحديث صلاحية المستخدم.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'لا يمكنك حذف حسابك من لوحة الإدارة.']);
        }

        $user->delete();

        return back()->with('status', 'تم حذف المستخدم.');
    }
}
