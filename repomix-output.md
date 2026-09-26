This file is a merged representation of a subset of the codebase, containing specifically included files, combined into a single document by Repomix.

# File Summary

## Purpose
This file contains a packed representation of a subset of the repository's contents that is considered the most important context.
It is designed to be easily consumable by AI systems for analysis, code review,
or other automated processes.

## File Format
The content is organized as follows:
1. This summary section
2. Repository information
3. Directory structure
4. Repository files (if enabled)
5. Multiple file entries, each consisting of:
  a. A header with the file path (## File: path/to/file)
  b. The full contents of the file in a code block

## Usage Guidelines
- This file should be treated as read-only. Any changes should be made to the
  original repository files, not this packed version.
- When processing this file, use the file path to distinguish
  between different files in the repository.
- Be aware that this file may contain sensitive information. Handle it with
  the same level of security as you would the original repository.

## Notes
- Some files may have been excluded based on .gitignore rules and Repomix's configuration
- Binary files are not included in this packed representation. Please refer to the Repository Structure section for a complete list of file paths, including binary files
- Only files matching these patterns are included: app/**, database/**, resources/**, routes/**
- Files matching patterns in .gitignore are excluded
- Files matching default ignore patterns are excluded
- Files are sorted by Git change count (files with more changes are at the bottom)

# Directory Structure
```
app/
  Http/
    Controllers/
      Admin/
        AdminController.php
        ReportController.php
      Auth/
        AuthenticatedSessionController.php
        RegisteredUserController.php
      ArticleController.php
      CommentController.php
      Controller.php
      DashboardController.php
      FollowController.php
      ProfileController.php
      ReactionController.php
      ReportController.php
    Middleware/
      EnsureUserIsAdmin.php
  Models/
    Article.php
    Comment.php
    Follow.php
    Reaction.php
    Report.php
    User.php
  Providers/
    AppServiceProvider.php
database/
  factories/
    ArticleFactory.php
    CommentFactory.php
    FollowFactory.php
    ReactionFactory.php
    ReportFactory.php
    UserFactory.php
  migrations/
    0001_01_01_000000_create_users_table.php
    0001_01_01_000001_create_cache_table.php
    0001_01_01_000002_create_jobs_table.php
    2024_01_01_000001_create_articles_table.php
    2024_01_01_000002_create_comments_table.php
    2024_01_01_000003_create_reactions_table.php
    2024_01_01_000004_create_follows_table.php
    2024_01_01_000005_create_reports_table.php
  seeders/
    DatabaseSeeder.php
  .gitignore
resources/
  css/
    app.css
  js/
    app.js
    bootstrap.js
  views/
    admin/
      reports/
        index.blade.php
      dashboard.blade.php
    articles/
      create.blade.php
      edit.blade.php
      index.blade.php
      show.blade.php
    auth/
      login.blade.php
      register.blade.php
    components/
      article-card.blade.php
    dashboard/
      following.blade.php
      index.blade.php
      my-articles.blade.php
    layouts/
      app.blade.php
    profile/
      edit.blade.php
      show.blade.php
    home.blade.php
routes/
  console.php
  web.php
```

# Files

## File: app/Http/Controllers/Admin/AdminController.php
```php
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
```

## File: app/Http/Controllers/Admin/ReportController.php
```php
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
```

## File: app/Http/Controllers/Auth/AuthenticatedSessionController.php
```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'بيانات الدخول غير صحيحة.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
```

## File: app/Http/Controllers/Auth/RegisteredUserController.php
```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard'));
    }
}
```

## File: app/Http/Controllers/ArticleController.php
```php
<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    // الصفحة الرئيسية: أحدث المقالات
    public function home(): View
    {
        $articles = Article::with('user')
            ->withCount(['reactions', 'comments'])
            ->latest()
            ->paginate(6);

        return view('home', compact('articles'));
    }

    // /articles - جميع المقالات + بحث
    public function index(Request $request): View
    {
        $query = Article::with('user')->withCount(['reactions', 'comments']);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest()->paginate(9)->withQueryString();

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article): View
    {
        $article->load(['user', 'comments.user']);
        $article->loadCount('reactions');

        return view('articles.show', compact('article'));
    }

    public function create(): View
    {
        return view('articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $article = $request->user()->articles()->create($validated);

        return redirect()->route('articles.show', $article)
            ->with('status', 'تم نشر المقال بنجاح.');
    }

    public function edit(Article $article): View
    {
        $this->authorizeOwner($article);

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeOwner($article);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $article->update($validated);

        return redirect()->route('articles.show', $article)
            ->with('status', 'تم تحديث المقال.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if (! request()->user()->isAdmin()) {
            $this->authorizeOwner($article);
        }

        $article->delete();

        return redirect()->route('my-articles')
            ->with('status', 'تم حذف المقال.');
    }

    public function myArticles(Request $request): View
    {
        $articles = $request->user()->articles()
            ->withCount(['reactions', 'comments'])
            ->latest()
            ->paginate(9);

        return view('dashboard.my-articles', compact('articles'));
    }

    private function authorizeOwner(Article $article): void
    {
        if ($article->user_id !== request()->user()->id) {
            abort(403, 'لا يمكنك تعديل مقال لا تملكه.');
        }
    }
}
```

## File: app/Http/Controllers/CommentController.php
```php
<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return back()->with('status', 'تم إضافة تعليقك.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update($validated);

        return back()->with('status', 'تم تعديل التعليق.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        $comment->delete();

        return back()->with('status', 'تم حذف التعليق.');
    }
}
```

## File: app/Http/Controllers/Controller.php
```php
<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}
```

## File: app/Http/Controllers/DashboardController.php
```php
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
```

## File: app/Http/Controllers/FollowController.php
```php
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
```

## File: app/Http/Controllers/ProfileController.php
```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // صفحة الكاتب العامة
    public function show(User $user): View
    {
        $articles = $user->articles()
            ->withCount(['reactions', 'comments'])
            ->latest()
            ->paginate(9);

        return view('profile.show', compact('user', 'articles'));
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'bio' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->bio = $validated['bio'] ?? null;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('status', 'تم تحديث بيانات حسابك.');
    }
}
```

## File: app/Http/Controllers/ReactionController.php
```php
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
```

## File: app/Http/Controllers/ReportController.php
```php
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
```

## File: app/Http/Middleware/EnsureUserIsAdmin.php
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
```

## File: app/Models/Article.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @use HasFactory<\Database\Factories\ArticleFactory>
 */
class Article extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
    ];

    protected static function booted(): void{
        static::creating(function(Article $article){
            $base=Str::slug($article->title)?:'artical';
            $slug = $base;
            $i = 1;
            while (static::where('slug', $slug)->exists()) {
                $slug = $base.'-'.$i++;
            }
            $article->slug = $slug;
        });
    }
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function isReactedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->reactions()->where('user_id', $user->id)->exists();
    }

    public function excerpt(int $length = 160): string
    {
        return Str::limit(strip_tags($this->content), $length);
    }
}
```

## File: app/Models/Comment.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @use HasFactory<\Database\Factories\CommentFactory>
 */
class Comment extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'article_id',
        'content',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
```

## File: app/Models/Follow.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @use HasFactory<\Database\Factories\FollowFactory>
 */
class Follow extends Model
{
    use HasFactory;

    protected $fillable = [
        'follower_id',
        'following_id',
    ];

    public function follower()
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    public function following()
    {
        return $this->belongsTo(User::class, 'following_id');
    }
}
```

## File: app/Models/Reaction.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @use HasFactory<\Database\Factories\ReactionFactory>
 */
class Reaction extends Model
{
    use HasFactory;

     protected $fillable = [
        'user_id',
        'article_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
```

## File: app/Models/Report.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @use HasFactory<\Database\Factories\ReportFactory>
 */
class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'article_id',
        'reason',
        'status',
    ];

    const REASONS = [
        'inappropriate_content' => 'محتوى مخالف',
        'abuse' => 'إساءة',
        'misinformation' => 'معلومات مضللة',
        'illegal_content' => 'محتوى غير قانوني',
        'other' => 'أخرى',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }
}
```

## File: app/Models/User.php
```php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // المستخدمون الذين أتابعهم
    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
            ->withTimestamps();
    }

    // المستخدمون الذين يتابعونني
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->withTimestamps();
    }

    public function isFollowing(User $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }
}
```

## File: app/Providers/AppServiceProvider.php
```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
```

## File: database/factories/ArticleFactory.php
```php
<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'slug' => fake()->unique()->slug(),
            'content' => fake()->paragraphs(3, true),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'published_at' => fake()->optional()->dateTimeThisYear(),
            'user_id' => User::factory(),
        ];
    }

    /**
     * Indicate that the article is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    /**
     * Indicate that the article is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
```

## File: database/factories/CommentFactory.php
```php
<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => fake()->paragraph(),
            'user_id' => User::factory(),
            'article_id' => Article::factory(),
            'parent_id' => null,
        ];
    }

    /**
     * Indicate that the comment is a reply to another comment.
     */
    public function reply(int $parentId): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => $parentId,
        ]);
    }
}
```

## File: database/factories/FollowFactory.php
```php
<?php

namespace Database\Factories;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Follow>
 */
class FollowFactory extends Factory
{
    protected $model = Follow::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'follower_id' => User::factory(),
            'following_id' => User::factory(),
        ];
    }
}
```

## File: database/factories/ReactionFactory.php
```php
<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reaction>
 */
class ReactionFactory extends Factory
{
    protected $model = Reaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['like', 'dislike', 'love', 'angry', 'sad']),
            'user_id' => User::factory(),
            'reactable_id' => Article::factory(),
            'reactable_type' => Article::class,
        ];
    }

    /**
     * Indicate the reaction type.
     */
    public function type(string $type): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => $type,
        ]);
    }
}
```

## File: database/factories/ReportFactory.php
```php
<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reason' => fake()->randomElement(['spam', 'harassment', 'inappropriate', 'misinformation', 'other']),
            'description' => fake()->sentence(),
            'status' => 'pending',
            'user_id' => User::factory(),
            'reportable_id' => Article::factory(),
            'reportable_type' => Article::class,
        ];
    }

    /**
     * Indicate the report status.
     */
    public function status(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
```

## File: database/factories/UserFactory.php
```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
```

## File: database/migrations/0001_01_01_000000_create_users_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('bio')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
```

## File: database/migrations/0001_01_01_000001_create_cache_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
```

## File: database/migrations/0001_01_01_000002_create_jobs_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
```

## File: database/migrations/2024_01_01_000001_create_articles_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content');
            $table->timestamps();

            $table->index('title');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
```

## File: database/migrations/2024_01_01_000002_create_comments_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
```

## File: database/migrations/2024_01_01_000003_create_reactions_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // المستخدم لا يستطيع التفاعل مع نفس المقال أكثر من مرة
            $table->unique(['user_id', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reactions');
    }
};
```

## File: database/migrations/2024_01_01_000004_create_follows_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('following_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['follower_id', 'following_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
```

## File: database/migrations/2024_01_01_000005_create_reports_table.php
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // المبلّغ
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->enum('reason', [
                'inappropriate_content',
                'abuse',
                'misinformation',
                'illegal_content',
                'other',
            ]);
            $table->string('status')->default('pending'); // pending | reviewed | dismissed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
```

## File: database/seeders/DatabaseSeeder.php
```php
<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'المدير',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $writer = User::create([
            'name' => 'محمد أحمد',
            'email' => 'writer@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'bio' => 'كاتب مهتم بالتقنية والمجتمع.',
        ]);

        Article::create([
            'user_id' => $writer->id,
            'title' => 'كيف تغير الإنترنت طريقة تفكيرنا؟',
            'content' => "منذ ظهور الإنترنت تغيّرت طريقة وصولنا إلى المعلومة بشكل جذري.\n\nأصبح بإمكان أي شخص نشر أفكاره مباشرة دون المرور بوسيط، وهذا ما يفتح المجال أمام أصوات لم تكن لتصل إلينا سابقًا.\n\nفي هذا المقال نناقش أثر هذا التحول على طريقة تفكيرنا ونقاشاتنا اليومية.",
        ]);
    }
}
```

## File: database/.gitignore
```
*.sqlite*
```

## File: resources/css/app.css
```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
@source '../**/*.blade.php';
@source '../**/*.js';

@theme {
    --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji',
        'Segoe UI Symbol', 'Noto Color Emoji';
}
```

## File: resources/js/app.js
```javascript
import './bootstrap';
```

## File: resources/js/bootstrap.js
```javascript
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
```

## File: resources/views/admin/reports/index.blade.php
```php
@extends('layouts.app')

@section('title', 'البلاغات')

@section('content')
    <h1 class="text-2xl font-black mb-6">البلاغات</h1>

    <div class="space-y-4">
        @forelse ($reports as $report)
            <div class="bg-white border rounded-xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-bold">بلاغ #{{ $report->id }}</span>
                    <span @class([
                        'text-xs px-2 py-0.5 rounded-full',
                        'bg-yellow-50 text-yellow-700' => $report->status === 'pending',
                        'bg-green-50 text-green-700' => $report->status === 'reviewed',
                        'bg-gray-100 text-gray-500' => $report->status === 'dismissed',
                    ])>
                        {{ ['pending' => 'قيد الانتظار', 'reviewed' => 'تمت المراجعة', 'dismissed' => 'تم التجاهل'][$report->status] }}
                    </span>
                </div>

                @if($report->article)
                    <p class="text-sm mb-1"><span class="text-gray-500">المقال:</span> {{ $report->article->title }}</p>
                    <p class="text-sm mb-1"><span class="text-gray-500">الكاتب:</span> {{ $report->article->user->name }}</p>
                @else
                    <p class="text-sm mb-1 text-gray-400">تم حذف المقال بالفعل.</p>
                @endif
                <p class="text-sm mb-1"><span class="text-gray-500">المبلّغ:</span> {{ $report->user->name }}</p>
                <p class="text-sm mb-3"><span class="text-gray-500">السبب:</span> {{ $report->reasonLabel() }}</p>

                @if($report->status === 'pending')
                    <div class="flex items-center gap-3 text-sm">
                        @if($report->article)
                            <a href="{{ route('articles.show', $report->article) }}" class="text-indigo-600">عرض المقال</a>
                            <form action="{{ route('admin.reports.delete-article', $report) }}" method="POST" onsubmit="return confirm('حذف المقال المخالف؟')">
                                @csrf
                                <button class="text-red-600">حذف المقال</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST">
                            @csrf
                            <button class="text-gray-500">تجاهل البلاغ</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-gray-500">لا توجد بلاغات.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $reports->links() }}
    </div>
@endsection
```

## File: resources/views/admin/dashboard.blade.php
```php
@extends('layouts.app')

@section('title', 'لوحة الإدارة')

@section('content')
    <h1 class="text-2xl font-black mb-6">لوحة الإدارة</h1>

    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['users'] }}</div>
            <div class="text-xs text-gray-500 mt-1">المستخدمون</div>
        </div>
        <div class="bg-white border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['articles'] }}</div>
            <div class="text-xs text-gray-500 mt-1">المقالات</div>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="bg-white border rounded-xl p-4 text-center hover:shadow-sm">
            <div class="text-2xl font-black text-red-600">{{ $stats['pending_reports'] }}</div>
            <div class="text-xs text-gray-500 mt-1">بلاغات معلّقة</div>
        </a>
    </div>

    <h2 class="font-bold text-lg mb-4">إدارة المستخدمين</h2>
    <div class="bg-white border rounded-xl divide-y">
        @foreach ($users as $user)
            <div class="flex items-center justify-between px-4 py-3">
                <div>
                    <span class="font-bold">{{ $user->name }}</span>
                    <span class="text-xs text-gray-400">({{ $user->email }}) · {{ $user->articles_count }} مقال</span>
                    @if($user->isAdmin())
                        <span class="text-xs bg-red-50 text-red-600 px-2 py-0.5 rounded-full">مدير</span>
                    @endif
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                        @csrf
                        <button class="text-indigo-600">{{ $user->isAdmin() ? 'إزالة صلاحية المدير' : 'ترقية إلى مدير' }}</button>
                    </form>
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('حذف هذا المستخدم؟')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">حذف</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $users->links() }}
    </div>
@endsection
```

## File: resources/views/articles/create.blade.php
```php
@extends('layouts.app')

@section('title', 'كتابة مقال')

@section('content')
    <h1 class="text-2xl font-black mb-6">كتابة مقال جديد</h1>

    <form action="{{ route('articles.store') }}" method="POST" class="bg-white border rounded-xl p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-bold mb-1">العنوان</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-bold mb-1">المحتوى</label>
            <textarea name="content" rows="12" required
                      class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('content') }}</textarea>
        </div>
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-full">نشر المقال</button>
    </form>
@endsection
```

## File: resources/views/articles/edit.blade.php
```php
@extends('layouts.app')

@section('title', 'تعديل المقال')

@section('content')
    <h1 class="text-2xl font-black mb-6">تعديل المقال</h1>

    <form action="{{ route('articles.update', $article) }}" method="POST" class="bg-white border rounded-xl p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-bold mb-1">العنوان</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                   class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-bold mb-1">المحتوى</label>
            <textarea name="content" rows="12" required
                      class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('content', $article->content) }}</textarea>
        </div>
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-full">حفظ التعديلات</button>
    </form>
@endsection
```

## File: resources/views/articles/index.blade.php
```php
@extends('layouts.app')

@section('title', 'جميع المقالات')

@section('content')
    <h1 class="text-2xl font-black mb-6">
        @if(request('q'))
            نتائج البحث عن: "{{ request('q') }}"
        @else
            جميع المقالات
        @endif
    </h1>

    <div class="grid md:grid-cols-3 gap-5">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-3 text-center py-10">لا توجد نتائج.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
```

## File: resources/views/articles/show.blade.php
```php
@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <article class="bg-white border rounded-xl p-6 md:p-8">
        <h1 class="text-2xl md:text-3xl font-black mb-3">{{ $article->title }}</h1>

        <div class="flex items-center justify-between mb-6 pb-4 border-b">
            <a href="{{ route('profile.show', $article->user) }}" class="flex items-center gap-2 text-sm">
                <span class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                    {{ mb_substr($article->user->name, 0, 1) }}
                </span>
                <span>
                    <span class="font-bold block">{{ $article->user->name }}</span>
                    <span class="text-gray-400">{{ $article->created_at->format('Y/m/d') }}</span>
                </span>
            </a>

            @auth
                @if(auth()->id() !== $article->user_id)
                    <form action="{{ route('follow.toggle', $article->user) }}" method="POST">
                        @csrf
                        <button class="text-sm px-4 py-1.5 rounded-full border {{ auth()->user()->isFollowing($article->user) ? 'bg-gray-100 border-gray-300 text-gray-600' : 'bg-indigo-600 border-indigo-600 text-white' }}">
                            {{ auth()->user()->isFollowing($article->user) ? 'إلغاء المتابعة' : 'متابعة' }}
                        </button>
                    </form>
                @endif
            @endauth
        </div>

        <div class="prose max-w-none whitespace-pre-line text-gray-800 leading-relaxed mb-6">
            {{ $article->content }}
        </div>

        <div class="flex items-center justify-between pt-4 border-t">
            <div class="flex items-center gap-3">
                @auth
                    <form action="{{ route('reactions.toggle', $article) }}" method="POST">
                        @csrf
                        <button class="flex items-center gap-1 px-4 py-1.5 rounded-full border text-sm {{ $article->isReactedBy(auth()->user()) ? 'bg-red-50 border-red-300 text-red-600' : 'border-gray-300 text-gray-600' }}">
                            ❤️ {{ $article->reactions_count }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-1 px-4 py-1.5 rounded-full border border-gray-300 text-sm text-gray-600">
                        ❤️ {{ $article->reactions_count }}
                    </a>
                @endauth
                <span class="text-sm text-gray-500">💬 {{ $article->comments->count() }}</span>
            </div>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    @if(auth()->id() === $article->user_id)
                        <a href="{{ route('articles.edit', $article) }}" class="text-indigo-600">تعديل</a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المقال؟')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">حذف</button>
                        </form>
                    @else
                        <details class="relative">
                            <summary class="cursor-pointer text-gray-500 list-none">•••</summary>
                            <div class="absolute left-0 mt-2 bg-white border rounded-lg shadow-lg p-4 w-64 z-10">
                                <form action="{{ route('reports.store', $article) }}" method="POST">
                                    @csrf
                                    <p class="font-bold mb-2">سبب البلاغ:</p>
                                    @foreach(\App\Models\Report::REASONS as $key => $label)
                                        <label class="flex items-center gap-2 mb-1 text-gray-700">
                                            <input type="radio" name="reason" value="{{ $key }}" required> {{ $label }}
                                        </label>
                                    @endforeach
                                    <button class="mt-2 w-full bg-red-600 text-white rounded-lg py-1.5">إرسال البلاغ</button>
                                </form>
                            </div>
                        </details>
                    @endif
                @endauth
            </div>
        </div>
    </article>

    <section class="mt-8">
        <h2 class="font-bold text-lg mb-4">التعليقات ({{ $article->comments->count() }})</h2>

        @auth
            <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-6">
                @csrf
                <textarea name="content" rows="3" required placeholder="أضف تعليقك..."
                          class="w-full rounded-lg border-gray-300 text-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                <button class="mt-2 bg-indigo-600 text-white px-5 py-1.5 rounded-full text-sm">إرسال</button>
            </form>
        @else
            <p class="text-sm text-gray-500 mb-6"><a href="{{ route('login') }}" class="text-indigo-600">سجّل الدخول</a> لإضافة تعليق.</p>
        @endauth

        <div class="space-y-4">
            @forelse ($article->comments as $comment)
                <div class="bg-white border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-bold text-sm">{{ $comment->user->name }}</span>
                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-700">{{ $comment->content }}</p>

                    @auth
                        @if(auth()->id() === $comment->user_id || auth()->user()->isAdmin())
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="mt-2" onsubmit="return confirm('حذف التعليق؟')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600">حذف</button>
                            </form>
                        @endif
                    @endauth
                </div>
            @empty
                <p class="text-sm text-gray-400">لا توجد تعليقات بعد. كن أول من يعلّق.</p>
            @endforelse
        </div>
    </section>
@endsection
```

## File: resources/views/auth/login.blade.php
```php
@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
    <div class="max-w-md mx-auto bg-white border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6 text-center">تسجيل الدخول</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">كلمة المرور</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> تذكرني
            </label>
            <button class="w-full bg-indigo-600 text-white py-2 rounded-full">دخول</button>
        </form>

        <p class="text-sm text-center text-gray-500 mt-4">
            ليس لديك حساب؟ <a href="{{ route('register') }}" class="text-indigo-600">إنشاء حساب</a>
        </p>
    </div>
@endsection
```

## File: resources/views/auth/register.blade.php
```php
@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
    <div class="max-w-md mx-auto bg-white border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6 text-center">إنشاء حساب جديد</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold mb-1">الاسم</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">كلمة المرور</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button class="w-full bg-indigo-600 text-white py-2 rounded-full">إنشاء الحساب</button>
        </form>

        <p class="text-sm text-center text-gray-500 mt-4">
            لديك حساب بالفعل؟ <a href="{{ route('login') }}" class="text-indigo-600">تسجيل الدخول</a>
        </p>
    </div>
@endsection
```

## File: resources/views/components/article-card.blade.php
```php
@props(['article'])

<a href="{{ route('articles.show', $article) }}" class="block bg-white border rounded-xl p-5 hover:shadow-md transition">
    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $article->title }}</h3>
    <div class="text-xs text-gray-500 mb-2">
        {{ $article->user->name }} · {{ $article->created_at->format('Y/m/d') }}
    </div>
    <p class="text-sm text-gray-600 mb-3">{{ $article->excerpt() }}</p>
    <div class="flex items-center gap-4 text-sm text-gray-500">
        <span>❤️ {{ $article->reactions_count }}</span>
        <span>💬 {{ $article->comments_count }}</span>
    </div>
</a>
```

## File: resources/views/dashboard/following.blade.php
```php
@extends('layouts.app')

@section('title', 'من أتابع')

@section('content')
    <h1 class="text-2xl font-black mb-6">الكتّاب الذين أتابعهم</h1>

    <div class="flex flex-wrap gap-3 mb-8">
        @forelse ($authors as $author)
            <a href="{{ route('profile.show', $author) }}" class="bg-white border rounded-full px-4 py-2 text-sm flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">
                    {{ mb_substr($author->name, 0, 1) }}
                </span>
                {{ $author->name }} <span class="text-gray-400">({{ $author->articles_count }})</span>
            </a>
        @empty
            <p class="text-gray-500">أنت لا تتابع أي كاتب بعد.</p>
        @endforelse
    </div>

    <h2 class="font-bold text-lg mb-4">أحدث المقالات</h2>
    <div class="grid md:grid-cols-2 gap-5">
        @forelse ($latestArticles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-2">لا توجد مقالات جديدة من الكتّاب الذين تتابعهم.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $latestArticles->links() }}
    </div>
@endsection
```

## File: resources/views/dashboard/index.blade.php
```php
@extends('layouts.app')

@section('title', 'لوحتي')

@section('content')
    <h1 class="text-2xl font-black mb-6">أهلًا، {{ auth()->user()->name }}</h1>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['articles'] }}</div>
            <div class="text-xs text-gray-500 mt-1">مقالاتي</div>
        </div>
        <div class="bg-white border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['reactions_received'] }}</div>
            <div class="text-xs text-gray-500 mt-1">إعجابات</div>
        </div>
        <div class="bg-white border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['comments_received'] }}</div>
            <div class="text-xs text-gray-500 mt-1">تعليقات</div>
        </div>
        <div class="bg-white border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['followers'] }}</div>
            <div class="text-xs text-gray-500 mt-1">متابعون</div>
        </div>
        <div class="bg-white border rounded-xl p-4 text-center">
            <div class="text-2xl font-black text-indigo-600">{{ $stats['following'] }}</div>
            <div class="text-xs text-gray-500 mt-1">أتابعهم</div>
        </div>
    </div>

    <div class="flex gap-3 mb-8">
        <a href="{{ route('articles.create') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-full text-sm">كتابة مقال جديد</a>
        <a href="{{ route('my-articles') }}" class="border px-5 py-2 rounded-full text-sm">كل مقالاتي</a>
        <a href="{{ route('following') }}" class="border px-5 py-2 rounded-full text-sm">من أتابع</a>
    </div>

    <h2 class="font-bold text-lg mb-4">أحدث مقالاتي</h2>
    <div class="space-y-3">
        @forelse ($recentArticles as $article)
            <a href="{{ route('articles.show', $article) }}" class="block bg-white border rounded-lg px-4 py-3 hover:shadow-sm">
                <div class="font-bold">{{ $article->title }}</div>
                <div class="text-xs text-gray-400">{{ $article->created_at->diffForHumans() }}</div>
            </a>
        @empty
            <p class="text-gray-500">لم تنشر أي مقال بعد.</p>
        @endforelse
    </div>
@endsection
```

## File: resources/views/dashboard/my-articles.blade.php
```php
@extends('layouts.app')

@section('title', 'مقالاتي')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-black">مقالاتي</h1>
        <a href="{{ route('articles.create') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-full text-sm">مقال جديد</a>
    </div>

    <div class="space-y-3">
        @forelse ($articles as $article)
            <div class="bg-white border rounded-lg px-4 py-3 flex items-center justify-between">
                <div>
                    <a href="{{ route('articles.show', $article) }}" class="font-bold hover:text-indigo-600">{{ $article->title }}</a>
                    <div class="text-xs text-gray-400">
                        {{ $article->created_at->format('Y/m/d') }} · ❤️ {{ $article->reactions_count }} · 💬 {{ $article->comments_count }}
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('articles.edit', $article) }}" class="text-indigo-600">تعديل</a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المقال؟')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">حذف</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500">لم تنشر أي مقال بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
```

## File: resources/views/layouts/app.blade.php
```php
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'منصة المقالات والأفكار')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Tajawal', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    <nav class="bg-white border-b sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-black text-indigo-600">منصة الأفكار</a>

            <form action="{{ route('articles.index') }}" method="GET" class="flex-1 max-w-sm">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث عن مقال..."
                       class="w-full rounded-full border-gray-300 text-sm px-4 py-1.5 focus:ring-indigo-500 focus:border-indigo-500">
            </form>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('articles.index') }}" class="text-gray-600 hover:text-indigo-600">المقالات</a>
                @auth
                    <a href="{{ route('articles.create') }}" class="text-gray-600 hover:text-indigo-600">اكتب مقالًا</a>
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-indigo-600">لوحتي</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-red-600 hover:text-red-700 font-bold">الإدارة</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="text-gray-600 hover:text-indigo-600">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600">دخول</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-1.5 rounded-full hover:bg-indigo-700">إنشاء حساب</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-5xl mx-auto w-full px-4 py-8">
        @if (session('status'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-xs text-gray-400 py-6">
        منصة المقالات والأفكار &copy; {{ date('Y') }}
    </footer>
</body>
</html>
```

## File: resources/views/profile/edit.blade.php
```php
@extends('layouts.app')

@section('title', 'تعديل بيانات الحساب')

@section('content')
    <div class="max-w-md mx-auto bg-white border rounded-xl p-6">
        <h1 class="text-2xl font-black mb-6">تعديل بيانات الحساب</h1>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-bold mb-1">الاسم</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">نبذة عنك</label>
                <textarea name="bio" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">كلمة مرور جديدة (اختياري)</label>
                <input type="password" name="password"
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation"
                       class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button class="w-full bg-indigo-600 text-white py-2 rounded-full">حفظ التغييرات</button>
        </form>
    </div>
@endsection
```

## File: resources/views/profile/show.blade.php
```php
@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="bg-white border rounded-xl p-6 mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <span class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl font-bold">
                {{ mb_substr($user->name, 0, 1) }}
            </span>
            <div>
                <h1 class="text-xl font-black">{{ $user->name }}</h1>
                @if($user->bio)
                    <p class="text-sm text-gray-500">{{ $user->bio }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-1">
                    {{ $user->followers()->count() }} متابع · {{ $user->articles()->count() }} مقال
                </p>
            </div>
        </div>

        @auth
            @if(auth()->id() !== $user->id)
                <form action="{{ route('follow.toggle', $user) }}" method="POST">
                    @csrf
                    <button class="text-sm px-4 py-1.5 rounded-full border {{ auth()->user()->isFollowing($user) ? 'bg-gray-100 border-gray-300 text-gray-600' : 'bg-indigo-600 border-indigo-600 text-white' }}">
                        {{ auth()->user()->isFollowing($user) ? 'إلغاء المتابعة' : 'متابعة' }}
                    </button>
                </form>
            @endif
        @endauth
    </div>

    <h2 class="font-bold text-lg mb-4">مقالات {{ $user->name }}</h2>
    <div class="grid md:grid-cols-2 gap-5">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-2 text-center py-10">لم ينشر هذا الكاتب أي مقال بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
```

## File: resources/views/home.blade.php
```php
@extends('layouts.app')

@section('title', 'اكتشف أفكارًا جديدة')

@section('content')
    <div class="text-center mb-10">
        <h1 class="text-3xl md:text-4xl font-black mb-2">اكتشف أفكارًا جديدة</h1>
        <p class="text-gray-500">مساحة مباشرة بين الكاتب والقارئ، بدون وسيط.</p>
        @guest
            <a href="{{ route('register') }}" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700">
                انضم إلينا وابدأ الكتابة
            </a>
        @endguest
    </div>

    <div class="grid md:grid-cols-2 gap-5">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="text-gray-500 col-span-2 text-center py-10">لا توجد مقالات منشورة بعد.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endsection
```

## File: routes/console.php
```php
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
```

## File: routes/web.php
```php
ث<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية والمقالات (عامة - للزوار)
Route::get('/', [ArticleController::class, 'home'])->name('home');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');

// المصادقة
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // لوحة المستخدم
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/my-articles', [ArticleController::class, 'myArticles'])->name('my-articles');
    Route::get('/following', [FollowController::class, 'following'])->name('following');

    // الحساب
    Route::get('/account/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/account', [ProfileController::class, 'update'])->name('profile.update');

    // المقالات: إنشاء / تعديل / حذف
    Route::get('/articles-create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // التفاعل
    Route::post('/articles/{article}/reaction', [ReactionController::class, 'toggle'])->name('reactions.toggle');

    // التعليقات
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // المتابعة
    Route::post('/users/{user}/follow', [FollowController::class, 'toggle'])->name('follow.toggle');

    // البلاغات
    Route::post('/articles/{article}/report', [ReportController::class, 'store'])->name('reports.store');

    // لوحة الإدارة
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/{report}/delete-article', [AdminReportController::class, 'deleteArticle'])->name('reports.delete-article');
        Route::post('/reports/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('reports.dismiss');
    });
});
```
