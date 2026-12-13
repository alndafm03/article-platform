<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class MihbarDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local') || User::exists() || Article::exists()) {
            throw new \RuntimeException('هذه المعاينة مخصصة لقاعدة محلية فارغة فقط.');
        }
        $this->call(DatabaseSeeder::class);
        $writer = User::where('email', 'writer@example.com')->firstOrFail();
        $writer->articles()->update(['section'=>'تقنية','cover'=>'orbit']);
        $items = [
            ['ما الذي يبقى من المدن في ذاكرتنا؟','مجتمع','city','عندما عدت إلى الحيّ بحثت عن الدرج الحجري أمام بيتنا. تغيّر لون الأبواب واختفت شجرة التوت، لكنني تذكّرت عدد الدرجات.'],
            ['صوت البحر في عُزلة الصباح','حياة','sea','قبل أن تمتلئ الشرفة بأصوات المارّة، يصل إليّ صوت الموج واضحًا. أترك فنجان القهوة وأعدّ الثواني بين موجتين.'],
            ['كيف تعرف الطيور طريق العودة؟','علوم','flight','تستعين الطيور المهاجرة بإشارات متعدّدة في أسفارها الطويلة، منها مواقع الشمس والنجوم والمجال المغناطيسي للأرض.'],
            ['لماذا نكتب على هوامش الكتب؟','ثقافة','book',"لا أذكر اسم الكتاب، لكنني أذكر ذلك الخطّ الطينيّ القصير الذي تركه قارئٌ على حافّة الصفحة. كان يجاور سطرًا عاديًّا عن العودة إلى البيت.\n\n> أحيانًا نفتح كتابًا لنقرأ ما تركه فيه قارئ آخر.\n\n## حوار على الورق\n\nفي الصفحة التالية وجدتُ ردًّا بخطّ آخر. كان قلمًا أزرق هذه المرة، وكانت الكتابة أحدث من سابقتها."],
        ];
        foreach ($items as [$title,$section,$cover,$content]) {
            $article = $writer->articles()->create(compact('title','section','cover','content'));
            if ($cover === 'book') {
                $article->intro = 'في نسخة مستعملة من رواية قديمة، وجدتُ سؤالًا كتبه قارئ قبلي بعشرين عامًا. ومنذ ذلك اليوم صرت أقرأ الهوامش أولًا.';
                $article->featured_at = now();
                $article->save();
            }
        }
    }
}
