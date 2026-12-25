<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $descriptions = [
            'Renewed Smartphone' => 'هاتف ذكي مجدد خضع للفحص، وبطاريته بصحة ممتازة.',
            'Refurbished Laptop' => 'حاسوب محمول مجدد وصغير الحجم للدراسة والعمل.',
            'Second-Life Tablet' => 'جهاز لوحي خفيف يأتي مع غطاء حماية.',
            'Managed Wi-Fi Router' => 'راوتر مفحوص بإعدادات اتصال مرتبة.',
            'Small Smart TV' => 'تلفاز ذكي بدقة Full HD مع جهاز تحكم.',
            'Office Monitor' => 'شاشة مكتب مجددة بقياس 24 بوصة.',
            'Mirrorless Camera' => 'هيكل كاميرا نظيف خضع لفحص الوظائف.',
            'Gaming Controller' => 'وحدة تحكم ألعاب سريعة الاستجابة مع كابلها الأصلي.',
            'Compact Game Console' => 'جهاز ألعاب مفحوص مع وحدة تحكم لاسلكية.',
            'Wireless Headphones' => 'سماعات لاسلكية تساعد على عزل الضوضاء.',
            'USB-C Cable Set' => 'مجموعة من كابلين USB-C مفحوصين وقابلين لإعادة الاستخدام.',
            'Tech Accessory Kit' => 'حزمة ملحقات تضم شاحنًا وحاملًا وجرابًا للسفر.',
            'Portable Power Bank' => 'بطارية متنقلة خضعت لاختبار السعة بالكامل.',
            'Phone 12 Mini' => 'هاتف آيفون 12 ميني صغير الحجم ومناسب للاستخدام اليومي.',
            'iPhone 12 Mini' => 'آيفون 12 ميني بسعة 64 جيجابايت، مجدد ومفحوص.',
            'Unlocked Daily Phone' => 'هاتف يومي مفتوح الشبكة بحالة نظيفة.',
            'Slim Travel Laptop' => 'حاسوب محمول خفيف مناسب للسفر والعمل عن بعد.',
            'Performance Work Laptop' => 'حاسوب محمول للأعمال مزود بوحدة تخزين SSD.',
            'Portable Creative Tablet' => 'جهاز لوحي مناسب لتدوين الملاحظات واستخدام تطبيقات التصميم.',
            'Home Mesh Router' => 'راوتر شبكي مفحوص لتغطية اتصال منزلية مستقرة.',
            'Living Room Smart TV' => 'تلفاز ذكي لغرفة المعيشة، تم تنظيفه وفحصه.',
            'Gaming Monitor' => 'شاشة ألعاب بزمن استجابة سريع وقاعدة قابلة للتعديل.',
            'Digital Travel Camera' => 'كاميرا رقمية للسفر والتصوير اليومي خضعت للفحص.',
            'Family Game Console' => 'حزمة جهاز ألعاب عائلية مع وحدة تحكم مفحوصة.',
            'Studio Headphones' => 'سماعات رأس مناسبة للاستماع للموسيقى وإجراء المكالمات.',
            'Compact Travel Battery' => 'بطارية متنقلة USB-C لشحن الهواتف والأجهزة اللوحية.',
            'Minimal Tech Desk Kit' => 'حزمة مكتب تضم حاملًا وموزع منافذ وكابلًا.',
            'Pro Gaming Controller' => 'وحدة تحكم ألعاب بزمن تأخير منخفض.',
            'iPhone 15 Pro' => 'آيفون 15 برو بسعة 128 جيجابايت، بلون التيتانيوم وبطارية وشاشة بحالة ممتازة.',
            'iPhone 14 Pro' => 'آيفون 14 برو بسعة 256 جيجابايت بلون بنفسجي داكن، خضع للفحص.',
            'iPhone 13' => 'آيفون 13 بسعة 128 جيجابايت، بلون منتصف الليل ومفتوح الشبكة.',
            'iPhone Pro Max' => 'آيفون برو ماكس بسعة 512 جيجابايت، مجدد من الفئة الرائدة.',
            'MacBook Pro 14' => 'ماك بوك برو 14 بمعالج M2 Pro وذاكرة 16 جيجابايت وقرص SSD بسعة 512 جيجابايت.',
            'MacBook Air' => 'ماك بوك إير بمعالج M1 وذاكرة 8 جيجابايت وقرص SSD بسعة 256 جيجابايت.',
            'Dell XPS 13' => 'ديل XPS 13 بمعالج Core i7 وذاكرة 16 جيجابايت وقرص SSD بسعة 512 جيجابايت.',
            'HP Pavilion 15' => 'إتش بي بافيليون 15 بمعالج Core i5 وذاكرة 16 جيجابايت وقرص SSD بسعة 512 جيجابايت.',
            'ASUS ROG Gaming Laptop' => 'حاسوب ألعاب ASUS ROG بمعالج Ryzen 7 ورسوميات RTX وقرص SSD بسعة 1 تيرابايت.',
            'Lenovo ThinkPad X1' => 'لينوفو ThinkPad X1 بمعالج Core i7 وذاكرة 16 جيجابايت وقرص SSD بسعة 1 تيرابايت.',
            'Microsoft Surface Laptop' => 'مايكروسوفت Surface Laptop بشاشة لمس وذاكرة 16 جيجابايت وقرص SSD بسعة 512 جيجابايت.',
        ];

        foreach ($descriptions as $name => $description) {
            DB::table('products')
                ->where('name_en', $name)
                ->update(['description_ar' => $description]);
        }
    }

    public function down(): void
    {
        // Keep the corrected descriptions when rolling back unrelated migrations.
    }
};
