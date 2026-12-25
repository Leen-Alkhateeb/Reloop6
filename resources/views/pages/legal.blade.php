@extends('layouts.app')

@php
    $isArabic = app()->isLocale('ar');
    $isPrivacy = $document === 'privacy';

    $privacySections = $isArabic ? [
        ['من نحن وكيف تتواصل معنا', 'تُدار منصة RELOOP لخدمات الأجهزة المستعملة والمجددة وإعادة الاستخدام. للاستفسارات أو طلبات الخصوصية، راسلنا على <a href="mailto:'.e(config('app.support_email')).'">'.e(config('app.support_email')).'</a>. يجب استكمال الاسم القانوني المسجل وعنوان المراسلات الرسمي للجهة المشغلة قبل اعتماد هذه السياسة للنشر التجاري النهائي؛ لا نعرض هنا عنواناً غير متوفر لدينا.'],
        ['البيانات التي قد نجمعها', 'قد نعالج بيانات الحساب مثل الاسم والبريد الإلكتروني وكلمة المرور المشفّرة، وبيانات الملف الشخصي التي تختار إضافتها مثل الهاتف والمدينة والعنوان والصورة والوصف. ونعالج بيانات الأجهزة والإعلانات والصور والسعر والحالة والمخزون، والطلبات ومعلومات التواصل والتوصيل التي تدخلها، ورسائل الدعم والمنشورات والتعليقات والرسائل داخل المجتمع، إضافة إلى بيانات الجلسة واللغة والتفضيلات اللازمة لتشغيل الموقع.'],
        ['لماذا نستخدمها', 'نستخدم البيانات لإنشاء الحساب وتأمينه، وعرض الإعلانات وإدارتها، ومعالجة طلبات الشراء والتواصل بشأنها، وتشغيل ميزات المجتمع والمحفظة ومراكز التسليم، ومراجعة طلبات الفحص، والرد على الدعم، ومنع إساءة الاستخدام، وتحسين موثوقية الموقع والوفاء بالالتزامات القانونية.'],
        ['الفحص بالذكاء الاصطناعي والمحادثة', 'إذا استخدمت فحص الصور، تُرسل الصور والتفاصيل التي تقدمها إلى خدمة Google Gemini لتحليلها، وقد تحفظ نتيجة الفحص في المنصة لمراجعتها. نتائج الفحص تقديرية وليست فحصاً فنياً نهائياً. إذا استخدمت المساعد، يُرسل نص المحادثة اللازمة لتوليد الرد إلى مزود خدمة الذكاء الاصطناعي؛ لا ترسل كلمات مرور أو بيانات دفع أو معلومات حساسة. يخضع مزود الخدمة أيضاً لسياساته، وقد تتم المعالجة خارج الأردن.'],
        ['ما يظهر للآخرين', 'قد تكون الإعلانات والمنشورات والتعليقات واسم العرض والصورة والبيانات التي تضيفها إليها ظاهرة لزوار الموقع أو مستخدميه. لا تضع في محتوى عام عنوانك أو رقمك أو بيانات شخص آخر إلا إذا كان ذلك ضرورياً وبموافقته.'],
        ['متى نشارك البيانات', 'نشارك الحد الضروري مع موظفي ومشرفي RELOOP لمعالجة الطلبات والدعم والمراجعة، ومع مزودي الاستضافة والبريد وخدمات الذكاء الاصطناعي والتشغيل، ومع الطرف الآخر في المعاملة عندما يحتاج بيانات التواصل أو التسليم التي قدمتها. وقد نفصح عنها إذا ألزمنا القانون أو طلبت جهة مختصة ذلك وفق الإجراءات القانونية. لا نبيع بياناتك الشخصية.'],
        ['الاحتفاظ والحماية', 'نحتفظ بالبيانات طوال الحاجة لتشغيل الحساب والطلبات وحل النزاعات والوفاء بالمتطلبات القانونية، ثم نحذفها أو نقلل إمكانية ربطها بك عندما تسمح المتطلبات بذلك. نستخدم ضوابط تقنية وتنظيمية معقولة، لكن لا توجد وسيلة نقل أو تخزين إلكترونية مضمونة بالكامل.'],
        ['حقوقك وطلباتك', 'وفق القانون الأردني المنطبق، يمكنك طلب معرفة البيانات ومعالجتها، والوصول إليها والحصول على نسخة، وتصحيحها أو تحديثها، وسحب الموافقة حيث تكون هي الأساس، وطلب تقييد المعالجة أو المحو أو إخفاء الهوية، والاعتراض على المعالجة أو النقل حيث ينطبق ذلك. أرسل الطلب إلى بريد الدعم مع وصف واضح؛ قد نطلب معلومات معقولة للتحقق من الهوية، ونرد وفق المدد والإجراءات القانونية.'],
        ['الكوكيز والتقنيات الضرورية', 'يستخدم الموقع بيانات الجلسة والكوكيز اللازمة لتسجيل الدخول وحماية النماذج وتذكر اللغة أو التفضيلات. تعطيلها قد يمنع بعض الوظائف من العمل.'],
        ['الأطفال والتغييرات', 'الخدمات موجهة لمن يستطيع إنشاء حساب والتعاقد وفق القانون المعمول به. لا تجمع بيانات طفل دون موافقة وليه عندما يشترط القانون ذلك. قد نحدّث هذه السياسة عند تغير الخدمات أو القانون، وسننشر النسخة الأحدث هنا مع تاريخ تحديثها.'],
    ] : [
        ['Who operates RELOOP and how to contact us', 'RELOOP operates this platform for used and refurbished devices and reuse services. For privacy questions or requests, email <a href="mailto:'.e(config('app.support_email')).'">'.e(config('app.support_email')).'</a>. The registered legal entity name and official postal address must be added by the operator before this policy is treated as final for public commercial use; no unverified address is stated here.'],
        ['Information we may collect', 'This may include account details such as your name, email address and password (stored in protected form); profile details you choose to add such as phone, city, address, photo and bio; device listings and inspection details, images, prices, condition and stock; order, contact and delivery information you submit; support requests; community posts, comments and messages; and session, language and preference data needed to run the site.'],
        ['How we use information', 'We use information to create and secure accounts, publish and manage listings, process and communicate about orders, operate community, wallet and drop-off features, review inspection requests, answer support requests, prevent misuse, maintain the platform and meet legal obligations.'],
        ['AI inspections and assistant', 'When you use image inspection, the images and details you provide are sent to Google Gemini for analysis, and the resulting inspection may be saved on the platform for review. An AI result is an estimate, not a final technical inspection. When you use the assistant, the conversation text needed to generate a reply is sent to the AI service provider. Do not submit passwords, payment details or sensitive information. The provider also applies its own policies, and processing may occur outside Jordan.'],
        ['Information visible to other users', 'Listings, community posts and comments, your display name, profile photo and other details you choose to include may be visible to visitors or users. Do not publish your address, phone number or another person’s information unless it is necessary and you have permission.'],
        ['When information is shared', 'We share only what is needed with RELOOP staff and administrators for orders, support and review; with hosting, email, AI and operational service providers; and with the other party to a transaction when they need contact or delivery details you supplied. We may disclose information when required by law or a competent authority through lawful process. We do not sell personal information.'],
        ['Retention and security', 'We keep information while needed to operate accounts and orders, resolve disputes and meet legal requirements, then delete it or reduce its link to you when those requirements allow. We use reasonable technical and organizational safeguards, but no electronic storage or transmission method is completely secure.'],
        ['Your requests and rights', 'Under applicable Jordanian law, you may request information about processing, access and a copy, correction or update, withdrawal of consent where consent is the basis, restriction or erasure/anonymization, and objection to processing or transfer where applicable. Email support with a clear description. We may ask for reasonable identity verification and will respond under applicable legal procedures and deadlines.'],
        ['Cookies and essential technologies', 'The site uses session data and cookies needed for sign-in, form security, and remembering language or preferences. Disabling them may prevent some features from working.'],
        ['Children and policy changes', 'The services are for people able to create an account and contract under applicable law. We do not knowingly collect a child’s information without guardian consent where required. We may update this policy as services or laws change; the latest version and its update date will appear here.'],
    ];

    $termsSections = $isArabic ? [
        ['1. قبول الشروط ونطاق الخدمة', 'باستخدام RELOOP أو إنشاء حساب، توافق على هذه الشروط وعلى القوانين الإلزامية المنطبقة. تقدم المنصة أدوات لعرض الأجهزة، والتواصل بين المستخدمين، وطلب الفحص، ومتابعة بعض الخدمات والطلبات. قد تتغير الميزات أو تتوقف للصيانة أو لأسباب تشغيلية.'],
        ['2. الحساب والأمان', 'قدّم معلومات صحيحة ومحدّثة، واحفظ بيانات الدخول ولا تسمح لغيرك باستخدام حسابك. أنت مسؤول عن النشاط الذي يجري من حسابك إلى أن تبلغنا عن استخدام غير مصرح به. يحق لنا طلب تحقق إضافي أو تقييد الحساب عند الاشتباه بمخالفة أو لحماية المستخدمين.'],
        ['3. الإعلانات والأجهزة', 'يجب أن تملك حق عرض الجهاز وأن تصف حالته ومواصفاته وصوره وسعره ومخزونه بدقة، وأن تكشف عن العيوب المعروفة والملحقات الناقصة. يُمنع نشر جهاز مسروق أو مقلد أو غير قانوني، أو صور أو معلومات مضللة، أو محتوى ينتهك حقوق الآخرين. نشر الإعلان لا يعني أن RELOOP صادق عليه أو ضمن جودته.'],
        ['4. الطلبات والبيع والتوصيل', 'يجب مراجعة السعر والحالة والتفاصيل قبل إرسال الطلب. الطلب المسجل في الموقع هو طلب يخضع للتأكيد والإجراءات الظاهرة في صفحة الطلب؛ لا تعتبره مكتملاً حتى تظهر حالته مؤكداً أو مكتملاً. أدخل معلومات التواصل والتسليم الصحيحة، واتفق الأطراف على التسليم وفق التفاصيل المعروضة. لا تجمع المنصة بيانات بطاقة دفع في نموذج الطلب الحالي. تبقى حقوق المستهلك الإلزامية محفوظة ولا تنتقص منها هذه الشروط.'],
        ['5. الفحص وتقديرات الذكاء الاصطناعي', 'الفحص الآلي أو تقدير السعر استرشادي وقد يخطئ بسبب الصور أو نقص المعلومات. لا يحل محل تقييم فني مستقل، ولا يضمن السعر أو قابلية الإصلاح أو إعادة البيع. القرار النهائي بشأن الجهاز أو الصفقة للمستخدمين، مع مراعاة الحقوق القانونية.'],
        ['6. المحفظة والنقاط والمكافآت', 'تخضع النقاط والمكافآت للقواعد المعروضة وقت استخدامها، وقد تتغير أو تنتهي عند انتهاء البرنامج أو وفق القانون. لا تمثل النقاط نقوداً قابلة للسحب ما لم يذكر الموقع ذلك صراحة. لا يجوز بيع النقاط أو إساءة استخدام العروض أو إنشاء حسابات للتحايل.'],
        ['7. المجتمع والتعليقات والرسائل', 'احترم الآخرين. يُمنع التهديد أو التحرش أو خطاب الكراهية أو السب، والاحتيال والرسائل المزعجة، ونشر معلومات خاصة دون إذن، وانتحال الشخصية، أو نشر محتوى غير قانوني أو ينتهك الملكية الفكرية. لا تضع في التعليقات معلومات دفع أو كلمات مرور. يمكن الإبلاغ عن المحتوى المسيء عبر الدعم.'],
        ['8. محتوى المستخدم والإشراف', 'تبقى ملكية المحتوى لك. بمنشورك تمنح RELOOP إذناً محدوداً وغير حصري لعرضه وتخزينه وتنسيقه داخل الخدمات لتشغيلها والترويج لها، ما دام المحتوى منشوراً وبالقدر اللازم لذلك. أنت مسؤول عن امتلاك الحقوق اللازمة. يجوز لنا إخفاء أو إزالة محتوى مخالف أو تقييد الحساب مع مراعاة القانون والإجراءات المتاحة.'],
        ['9. الملكية الفكرية', 'اسم RELOOP وشعاراته وتصميمه وبرمجياته ومحتواه المملوك محمية. لا يجوز نسخها أو استخدامها تجارياً دون إذن، ولا يجوز استخدام الموقع لاستخراج البيانات أو تعطيله أو تجاوز ضوابطه.'],
        ['10. المسؤولية والحقوق القانونية', 'نبذل جهداً معقولاً لإتاحة الخدمات، لكن قد تقع انقطاعات أو أخطاء أو تأخير. لا نضمن صحة كل إعلان أو سلوك مستخدم أو نتيجة تحليل آلي، ولا نعد طرفاً في كل اتفاق بين المستخدمين إلا بقدر ما تنص عليه صفحة الخدمة أو القانون. لا تحد هذه الشروط من أي حق أو مسؤولية لا يسمح القانون الأردني باستبعاده أو تقييده.'],
        ['11. الشكاوى والقانون المنطبق', 'للتواصل أو تقديم شكوى، راسل <a href="mailto:'.e(config('app.support_email')).'">'.e(config('app.support_email')).'</a> مع رقم الطلب إن وجد. تخضع هذه الشروط لقوانين المملكة الأردنية الهاشمية، مع بقاء الاختصاص للجهات والمحاكم المختصة وفق القانون. إذا بطل بند، تبقى البنود الأخرى سارية بالقدر المسموح.'],
        ['12. تحديث الشروط', 'قد نحدّث الشروط عند تغيير الخدمات أو المتطلبات القانونية. ننشر النسخة المحدثة هنا وتاريخ سريانها. استمرار استخدامك بعد السريان يعني قبول التحديثات بالقدر الذي يسمح به القانون؛ وإذا لم توافق، فتوقف عن استخدام الخدمة وتواصل معنا بشأن حسابك وطلباتك.'],
    ] : [
        ['1. Acceptance and scope', 'By using RELOOP or creating an account, you agree to these terms and applicable mandatory laws. The platform provides tools to list devices, connect users, request inspections and follow certain services and orders. Features may change or be unavailable for maintenance or operational reasons.'],
        ['2. Accounts and security', 'Provide accurate, current information; protect your sign-in details and do not let others use your account. You are responsible for activity through your account until you report unauthorized use. We may request additional verification or restrict an account when we suspect a violation or need to protect users.'],
        ['3. Listings and devices', 'You must have the right to list a device and accurately describe its condition, specifications, photos, price and stock, including known defects and missing accessories. Stolen, counterfeit or unlawful devices, misleading information and content that infringes others’ rights are prohibited. A listing does not mean RELOOP has verified or guaranteed its quality.'],
        ['4. Orders, sales and delivery', 'Review the price, condition and details before submitting an order. A site order is subject to confirmation and the steps shown on its order page; it is not complete until its status says confirmed or completed. Provide accurate contact and delivery information, and arrange handover according to the displayed details. The current order form does not collect payment card details. Mandatory consumer rights remain intact and are not waived by these terms.'],
        ['5. Inspections and AI estimates', 'Automated inspections and price estimates are guidance and may be wrong because of image quality or missing details. They do not replace an independent technical assessment and do not guarantee price, repairability or resale. Users make the final device and transaction decisions, subject to their legal rights.'],
        ['6. Wallet, points and rewards', 'Points and rewards follow the rules shown when used and may change or expire when a program ends or as law requires. Points are not withdrawable money unless the site expressly says so. Selling points, abusing offers or creating accounts to evade program rules is prohibited.'],
        ['7. Community, comments and messages', 'Treat others respectfully. Threats, harassment, hate speech, insults, fraud, spam, publishing private information without permission, impersonation, and unlawful or infringing content are prohibited. Do not post payment details or passwords in comments. Report abusive content through support.'],
        ['8. User content and moderation', 'You retain ownership of your content. By posting it, you give RELOOP a limited, non-exclusive permission to display, store and format it within the services to operate and promote them while it remains posted and as reasonably needed for that purpose. You are responsible for having the necessary rights. We may hide or remove violating content or restrict accounts, subject to applicable law and available procedures.'],
        ['9. Intellectual property', 'The RELOOP name, logos, design, software and owned content are protected. Do not copy or use them commercially without permission, scrape the service, disrupt it or bypass its controls.'],
        ['10. Availability, responsibility and legal rights', 'We make reasonable efforts to keep the services available, but outages, errors and delays may occur. We do not guarantee every listing, user’s conduct or automated analysis result, and are not a party to every user agreement except as stated in a service page or required by law. These terms do not limit any right or liability that Jordanian law does not allow to be excluded or limited.'],
        ['11. Complaints and governing law', 'For help or complaints, email <a href="mailto:'.e(config('app.support_email')).'">'.e(config('app.support_email')).'</a> and include an order number if available. These terms are governed by the laws of the Hashemite Kingdom of Jordan, with jurisdiction determined by the competent authorities and courts under applicable law. If one clause is invalid, the remaining clauses continue to apply to the extent permitted.'],
        ['12. Changes to these terms', 'We may update these terms when services or legal requirements change. The updated version and effective date will be posted here. Continued use after the effective date indicates acceptance to the extent permitted by law; if you disagree, stop using the service and contact us about your account and orders.'],
    ];

    $sections = $isPrivacy ? $privacySections : $termsSections;
    $title = $isPrivacy ? ($isArabic ? 'سياسة الخصوصية' : 'Privacy policy') : ($isArabic ? 'الشروط والأحكام' : 'Terms & conditions');
@endphp

@section('title', $title)
@section('content')
<div class="legal-page" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <section class="legal-hero">
        <div class="legal-hero-copy">
            <span class="legal-kicker">{{ $isArabic ? 'RELOOP · معلومات قانونية' : 'RELOOP · LEGAL INFORMATION' }}</span>
            <h1>{{ $title }}</h1>
            <p>{{ $isPrivacy
                ? ($isArabic ? 'كيف نتعامل مع بياناتك عند استخدام خدمات RELOOP.' : 'How we handle information when you use RELOOP services.')
                : ($isArabic ? 'القواعد التي تنظّم استخدام المنصة والإعلانات والطلبات والمجتمع.' : 'The rules for using the platform, listings, orders and community.') }}</p>
            <span class="legal-updated">{{ $isArabic ? 'آخر تحديث: 26 كانون الأول 2026' : 'Last updated: December 26, 2026' }}</span>
        </div>
        <div class="legal-hero-mark" aria-hidden="true"><span class="material-symbols-outlined">{{ $isPrivacy ? 'shield_lock' : 'verified_user' }}</span></div>
    </section>

    <nav class="legal-switch" aria-label="{{ $isArabic ? 'المستندات القانونية' : 'Legal documents' }}">
        <a class="{{ $isPrivacy ? 'is-active' : '' }}" href="{{ route('privacy') }}"><span class="material-symbols-outlined" aria-hidden="true">shield</span>{{ $isArabic ? 'الخصوصية' : 'Privacy' }}</a>
        <a class="{{ !$isPrivacy ? 'is-active' : '' }}" href="{{ route('terms') }}"><span class="material-symbols-outlined" aria-hidden="true">gavel</span>{{ $isArabic ? 'الشروط والأحكام' : 'Terms & conditions' }}</a>
    </nav>

    <div class="legal-layout">
        <aside class="legal-aside">
            <span class="material-symbols-outlined" aria-hidden="true">info</span>
            <strong>{{ $isArabic ? 'بحاجة لمساعدة؟' : 'Need help?' }}</strong>
            <p>{{ $isArabic ? 'تواصل معنا بخصوص سياسة الخصوصية أو شروط الاستخدام.' : 'Contact us about this policy or these terms.' }}</p>
            <a href="mailto:{{ config('app.support_email') }}" dir="ltr">{{ config('app.support_email') }}</a>
        </aside>
        <div class="legal-sections">
            @foreach($sections as $index => [$heading, $body])
                <section class="legal-section" id="legal-{{ $index + 1 }}">
                    <span class="legal-section-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <div><h2>{{ $heading }}</h2><p>{!! $body !!}</p></div>
                </section>
            @endforeach

            <section class="legal-sources">
                <h2>{{ $isArabic ? 'مراجع قانونية أردنية' : 'Jordanian legal references' }}</h2>
                <p>{{ $isArabic ? 'هذه الروابط لمصادر رسمية، وذكرها لا يغني عن مراجعة القانون المنطبق على حالتك.' : 'These are official source links; their inclusion is not a substitute for checking the law applicable to your situation.' }}</p>
                <a href="https://www.modee.gov.jo/ebv4.0/root_storage/en/eb_list_page/official_translation_of_the_personal_data_protection_law_no.24_of_2023_-_stamped-2.pdf" target="_blank" rel="noopener noreferrer">{{ $isArabic ? 'قانون حماية البيانات الشخصية رقم 24 لسنة 2023 (ترجمة رسمية)' : 'Personal Data Protection Law No. 24 of 2023 (official translation)' }}<span class="material-symbols-outlined" aria-hidden="true">open_in_new</span></a>
                <a href="https://www.mit.gov.jo/ebv4.0/root_storage/ar/eb_list_page/%D9%82%D8%A7%D9%86%D9%88%D9%86_%D8%AD%D9%85%D8%A7%D9%8A%D8%A9_%D8%A7%D9%84%D9%85%D8%B3%D8%AA%D9%87%D9%84%D9%83.pdf" target="_blank" rel="noopener noreferrer">{{ $isArabic ? 'قانون حماية المستهلك الأردني رقم 7 لسنة 2017' : 'Jordan Consumer Protection Law No. 7 of 2017' }}<span class="material-symbols-outlined" aria-hidden="true">open_in_new</span></a>
            </section>
        </div>
    </div>
</div>
@endsection
