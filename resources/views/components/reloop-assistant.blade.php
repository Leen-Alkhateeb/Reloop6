@php
    $assistantIsArabic = app()->isLocale('ar');
    $assistantCopy = $assistantIsArabic ? [
        'title' => 'مساعد RELOOP',
        'subtitle' => 'دليل الأجهزة وإعادة الاستخدام',
        'welcome' => 'أهلًا! احكيلي نوع جهازك، حالته، والسعر اللي ببالك. بساعدك تقيّم السعر وتكتب وصف إعلان واضح، أو تلاقي الخطوة المناسبة لإصلاحه أو تدويره.',
        'placeholder' => 'اكتب سؤالك عن جهازك…',
        'send' => 'إرسال',
        'close' => 'إغلاق المحادثة',
        'reset' => 'محادثة جديدة',
        'busy' => 'بفكر بالإجابة…',
        'error' => 'ما زبط الإرسال هالمرة. جرّب كمان مرة.',
        'privacy' => 'لا ترسل كلمات مرور أو معلومات دفع. تقييم السعر إرشادي.',
        'suggestions' => ['ساعدني أقيّم سعر جهازي', 'ساعدني أكتب إعلان', 'وين أصلّح جهازي؟'],
        'launcher' => 'اسأل مساعد RELOOP',
    ] : [
        'title' => 'RELOOP assistant',
        'subtitle' => 'Device and reuse guide',
        'welcome' => 'Hi! Tell me your device model, condition, and the price you have in mind. I can help you think through the price, write a clear listing, or find the right next step for repair or recycling.',
        'placeholder' => 'Ask about your device…',
        'send' => 'Send',
        'close' => 'Close chat',
        'reset' => 'New conversation',
        'busy' => 'Thinking…',
        'error' => 'That message did not go through. Please try again.',
        'privacy' => 'Do not share passwords or payment details. Price guidance is an estimate.',
        'suggestions' => ['Help me estimate my device price', 'Help me write a listing', 'Where can I repair it?'],
        'launcher' => 'Ask RELOOP',
    ];
@endphp

<div class="reloop-assistant" data-reloop-assistant data-endpoint="{{ route('assistant.chat') }}" dir="{{ $assistantIsArabic ? 'rtl' : 'ltr' }}">
    <script type="application/json" data-assistant-copy>@json($assistantCopy)</script>

    <section class="reloop-assistant-panel" data-assistant-panel role="dialog" aria-modal="false" aria-label="{{ $assistantCopy['title'] }}" tabindex="-1" hidden>
        <header class="reloop-assistant-header">
            <div class="reloop-assistant-brand-mark" aria-hidden="true"><span class="material-symbols-outlined">eco</span></div>
            <div class="reloop-assistant-heading">
                <h2>{{ $assistantCopy['title'] }}</h2>
                <p><span class="reloop-assistant-status-dot"></span>{{ $assistantCopy['subtitle'] }}</p>
            </div>
            <div class="reloop-assistant-header-actions">
                <button class="reloop-assistant-icon-button" type="button" data-assistant-reset aria-label="{{ $assistantCopy['reset'] }}" title="{{ $assistantCopy['reset'] }}"><span class="material-symbols-outlined" aria-hidden="true">refresh</span></button>
                <button class="reloop-assistant-icon-button" type="button" data-assistant-close aria-label="{{ $assistantCopy['close'] }}" title="{{ $assistantCopy['close'] }}"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
            </div>
        </header>

        <div class="reloop-assistant-thread" data-assistant-thread role="log" aria-live="polite" aria-relevant="additions text">
            <div class="reloop-assistant-message assistant" data-assistant-welcome>{{ $assistantCopy['welcome'] }}</div>
        </div>

        <div class="reloop-assistant-suggestions" aria-label="{{ $assistantIsArabic ? 'أسئلة مقترحة' : 'Suggested questions' }}">
            @foreach ($assistantCopy['suggestions'] as $suggestion)
                <button type="button" class="reloop-assistant-suggestion" data-assistant-suggestion="{{ $suggestion }}">{{ $suggestion }}</button>
            @endforeach
        </div>

        <form class="reloop-assistant-form" data-assistant-form>
            <label class="sr-only" for="reloop-assistant-input">{{ $assistantCopy['placeholder'] }}</label>
            <textarea id="reloop-assistant-input" data-assistant-input rows="1" maxlength="1600" placeholder="{{ $assistantCopy['placeholder'] }}" required></textarea>
            <button class="reloop-assistant-send" data-assistant-send type="submit" aria-label="{{ $assistantCopy['send'] }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_upward</span></button>
        </form>
        <p class="reloop-assistant-privacy">{{ $assistantCopy['privacy'] }}</p>
    </section>

    <button class="reloop-assistant-launcher" type="button" data-assistant-open aria-expanded="false" aria-label="{{ $assistantCopy['launcher'] }}">
        <span class="reloop-assistant-launcher-icon material-symbols-outlined" aria-hidden="true">forum</span>
        <span class="reloop-assistant-launcher-label">{{ $assistantCopy['launcher'] }}</span>
        <span class="reloop-assistant-launcher-spark" aria-hidden="true">✦</span>
    </button>
</div>
