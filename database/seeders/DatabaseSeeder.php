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
