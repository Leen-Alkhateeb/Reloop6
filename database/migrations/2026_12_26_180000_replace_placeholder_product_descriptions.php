<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $conditions = [
            'new' => 'جديد',
            'excellent' => 'ممتاز',
            'good' => 'جيد',
            'fair' => 'مقبول',
            'poor' => 'ضعيف',
        ];

        DB::table('products')
            ->where('description_ar', 'like', '%إعلان تجريبي%')
            ->orderBy('id')
            ->chunkById(100, function ($products) use ($conditions): void {
                foreach ($products as $product) {
                    $name = trim((string) ($product->name_ar ?: $product->name_en));
                    $condition = $conditions[$product->condition] ?? 'مستخدم';

                    DB::table('products')
                        ->where('id', $product->id)
                        ->update(['description_ar' => $name.' بحالة '.$condition.'.']);
                }
            });
    }

    public function down(): void
    {
        // The previous placeholder descriptions are intentionally not restored.
    }
};
