@php($ar = app()->isLocale('ar'))
<section class="ds" data-device-story>
    <div class="ds-stage">
        <div class="ds-scene" aria-hidden="true">
            <div class="ds-phone">
                <div class="ds-layer ds-back"></div>
                <div class="ds-layer ds-battery"><i></i></div>
                <div class="ds-layer ds-board"><i></i><i></i><i></i></div>
                <div class="ds-layer ds-screen"><b>RELOOP</b></div>
            </div>
        </div>
        <div class="ds-copy" @if($ar) dir="rtl" @endif>
            <p class="ds-eyebrow">{{ $ar ? 'إعادة الاستخدام والتدوير' : 'REUSE · REPAIR · RECYCLE' }}</p>
            <h2 class="ds-wordmark-title {{ $ar ? 'ds-arabic-title' : 'ds-script-title' }}">{{ $ar ? 'جهازك القديم… لسه إله قيمة' : 'Your old device still has a life ahead' }}</h2>
            <p class="ds-intro">{{ $ar ? 'كل قطعة فيه ممكن تبدأ حياة جديدة، من الشاشة لآخر جزء.' : 'Every part can begin a new life, from the screen to the smallest component.' }}</p>
            <ol>
                <li><span>{{ $ar ? 'الشاشة' : 'Screen' }}</span>{{ $ar ? 'نفحصها، والسليمة منها ممكن ترجع للاستخدام.' : 'Tested, then reused when it still works.' }}</li>
                <li><span>{{ $ar ? 'اللوحة' : 'Board' }}</span>{{ $ar ? 'فيها معادن قابلة للاسترجاع وإعادة التدوير.' : 'Contains metals that can be recovered and recycled.' }}</li>
                <li><span>{{ $ar ? 'البطارية' : 'Battery' }}</span>{{ $ar ? 'تُزال وتُعالَج بطريقة آمنة.' : 'Removed and handled through safe processes.' }}</li>
                <li><span>{{ $ar ? 'الهيكل' : 'Body' }}</span>{{ $ar ? 'تُفرز مواده لتدخل في تدوير جديد.' : 'Materials are sorted for a new recycling cycle.' }}</li>
            </ol>
            <a href="{{ route('marketplace') }}">{{ $ar ? 'اكتشف السوق' : 'Explore the marketplace' }} <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>
