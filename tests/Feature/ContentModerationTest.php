<?php
namespace Tests\Feature;

use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ContentModerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContentModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.moderation.enabled', true);
        config()->set('services.moderation.providers', 'local');
        config()->set('services.gemini.key', 'test-key');
        config()->set('services.openai.key', 'test-key');
    }

    public function test_local_filter_flags_arabic_and_english_profanity_but_not_normal_text(): void
    {
        $svc = app(ContentModerationService::class);
        foreach (['يا ابن الكلب', 'وكسمك', 'كـــسمك', 'you are a f*ck1ng idiot', 'what the fuuuuck', 'يلعن ابوك'] as $bad) {
            $this->assertTrue($svc->check($bad)['flagged'], $bad);
        }
        foreach (['الجهاز ممتاز والتوصيل سريع', 'كسر في الشاشة وسيء جداً', 'Great phone, battery is bad', 'Scunthorpe classic', 'سمك وزبدة', 'السعر 300 دينار'] as $ok) {
            $this->assertFalse($svc->check($ok)['flagged'], $ok);
        }
    }

    public function test_local_filter_catches_jordanian_arabizi_and_obfuscated_profanity(): void
    {
        $svc = app(ContentModerationService::class);
        foreach ([
            'كس امك', 'يلعن دينك', 'يا حمار', 'انت وسخ وقذر', 'نيك امك', 'يا ابن المتناكة', 'ابن كلب',
            'ks omak', 'sharmouta', 'ya ibn el kalb', 'yla3n abook', '3ars', 'ya 7mar',
            'sh!t', 'f.u.c.k', 'f u c k', 'fuckyou', 'SHIIIT', 'you stupid idiot', 'يا حمااااار', 'كُـــس امك',
        ] as $bad) {
            $this->assertTrue($svc->check($bad)['flagged'], $bad);
        }
        foreach ([
            'الجهاز ممتاز', 'أنا كسبت جهاز جديد', 'زبون دائم وراضي', 'الكلب ما كان في الصورة', 'you are great, thanks',
            'Thank you, ya habibi', 'shitake mushrooms', 'Dickens novel', 'يا جماعة الجهاز ممتاز', 'iPhone 15 Pro Max 256GB',
        ] as $ok) {
            $this->assertFalse($svc->check($ok)['flagged'], $ok);
        }
    }

    public function test_gemini_safety_refusal_counts_as_flagged(): void
    {
        config()->set('services.moderation.providers', 'gemini');
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['promptFeedback' => ['blockReason' => 'SAFETY']])
            ->push(['candidates' => [['finishReason' => 'SAFETY']]])]);
        $svc = app(ContentModerationService::class);
        $this->assertTrue($svc->check('abusive text')['flagged']);
        $this->assertTrue($svc->check('abusive text 2')['flagged']);
    }

    public function test_abusive_profile_bio_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $this->actingAs($user)->from('/profile')
            ->put(route('user.profile.update'), ['name' => $user->name, 'bio' => 'يا ابن الكلب'])
            ->assertSessionHasErrors('bio');
    }

    public function test_gemini_layer_flags_and_fails_open(): void
    {
        config()->set('services.moderation.providers', 'gemini');
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['candidates' => [['content' => ['parts' => [['text' => '{"flagged":true,"category":"insult"}']]]]]])
            ->push(['candidates' => [['content' => ['parts' => [['text' => '{"flagged":false,"category":"none"}']]]]]])
            ->push('boom', 500)]);
        $svc = app(ContentModerationService::class);
        $this->assertTrue($svc->check('abusive text')['flagged']);
        $this->assertFalse($svc->check('fine text')['flagged']);
        $this->assertFalse($svc->check('provider down')['flagged']); // fail-open
        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'gemini-2.5-flash-lite') && $r->hasHeader('x-goog-api-key'));
    }

    public function test_openai_layer_uses_omni_moderation(): void
    {
        config()->set('services.moderation.providers', 'openai');
        Http::fake(['api.openai.com/v1/moderations' => Http::response(['results' => [['flagged' => true, 'categories' => ['harassment' => true]]]])]);
        $this->assertSame('openai', app(ContentModerationService::class)->check('x')['provider']);
        Http::assertSent(fn (Request $r) => $r['model'] === 'omni-moderation-latest');
    }

    public function test_abusive_post_is_rejected_with_warning_and_clean_post_is_saved(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $this->actingAs($user)->from('/community')
            ->post(route('user.community.posts.store'), ['body' => 'خدمة زبالة يا ابن الكلب', 'service' => 'inspection', 'rating' => 1])
            ->assertRedirect('/community')
            ->assertSessionHasErrors(['body' => __('ui.content_moderation_blocked')]);
        $this->assertSame(0, CommunityPost::count());

        $this->actingAs($user)->post(route('user.community.posts.store'), ['body' => 'خدمة ممتازة', 'service' => 'inspection', 'rating' => 5])->assertRedirect();
        $this->assertSame(1, CommunityPost::count());
    }

    public function test_abusive_comment_returns_json_422_for_the_ajax_form(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $post = CommunityPost::factory()->create();
        $this->actingAs($user)->postJson(route('user.community.comments.store', $post), ['body' => 'fuck you'])
            ->assertStatus(422)
            ->assertJsonPath('errors.body.0', __('ui.content_moderation_blocked'));
        $this->assertSame(0, CommunityComment::count());
    }

    public function test_abusive_message_is_not_saved(): void
    {
        $a = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $b = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $this->actingAs($a)->post('/user/friends', ['recipient_id' => $b->id]);
        $this->actingAs($b)->patch('/user/friends/'.\App\Models\Friendship::firstOrFail()->id, ['action' => 'accept']);
        $conversation = Conversation::firstOrFail();
        $this->actingAs($a)->post(route('user.messages.store', $conversation), ['body' => 'يا شرموطة'])->assertSessionHasErrors('body');
        $this->assertSame(0, Message::where('body', 'يا شرموطة')->count());
    }
}
