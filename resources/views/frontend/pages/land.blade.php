<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Google tag (gtag.js) — same measurement id as the current landing page --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-HR055WX2EV"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', 'G-HR055WX2EV');
    </script>

    {{-- TikTok Pixel — same pixel id as the current landing page --}}
    <script>
        ! function(w, d, t) {
            w.TiktokAnalyticsObject = t;
            var ttq = w[t] = w[t] || [];
            ttq.methods = ["page", "track", "identify", "instances", "debug", "on", "off", "once", "ready", "alias",
                "group", "enableCookie", "disableCookie", "holdConsent", "revokeConsent", "grantConsent"
            ], ttq.setAndDefer = function(t, e) {
                t[e] = function() {
                    t.push([e].concat(Array.prototype.slice.call(arguments, 0)))
                }
            };
            for (var i = 0; i < ttq.methods.length; i++) ttq.setAndDefer(ttq, ttq.methods[i]);
            ttq.instance = function(t) {
                for (
                    var e = ttq._i[t] || [], n = 0; n < ttq.methods.length; n++) ttq.setAndDefer(e, ttq.methods[n]);
                return e
            }, ttq.load = function(e, n) {
                var r = "https://analytics.tiktok.com/i18n/pixel/events.js",
                    o = n && n.partner;
                ttq._i = ttq._i || {}, ttq._i[e] = [], ttq._i[e]._u = r, ttq._t = ttq._t || {}, ttq._t[e] = +new Date,
                    ttq._o = ttq._o || {}, ttq._o[e] = n || {};
                n = document.createElement("script");
                n.type = "text/javascript", n.async = !0, n.src = r + "?sdkid=" + e + "&lib=" + t;
                e = document.getElementsByTagName("script")[0];
                e.parentNode.insertBefore(n, e)
            };

            ttq.load('DBUL02BC77UB463C6FU0');
            ttq.page();
        }(window, document, 'ttq');
    </script>

    <title>
        {{ setting('seo_landpage_title', setting('site_name', 'سين ياء') . ' | شركة خدمات النظافة والتعقيم الشامل') }}
    </title>
    <meta name="description"
        content="{{ setting('seo_landpage_description', 'شركة ' . setting('site_name', 'سين ياء') . ' - لخدمات التنظيف الشامل، تنظيف الفلل، الشقق، الكنب، السجاد، والمفروشات بالبخار بأحدث التقنيات وأعلى معايير الإتقان وبأفضل الأسعار التنافسية.') }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ url('/landpage') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_SA">
    <meta property="og:site_name" content="{{ setting('site_name', 'سين ياء') }}">
    <meta property="og:url" content="{{ url('/landpage') }}">
    <meta property="og:title"
        content="{{ setting('seo_landpage_title', setting('site_name', 'سين ياء') . ' | نظافة عميقة وتعقيم فندقي متكامل بأفضل الأسعار') }}">
    <meta property="og:description"
        content="{{ setting('seo_landpage_description', 'احجز خدمتك الآن مع شركة ' . setting('site_name', 'سين ياء') . '. تنظيف فلل وشقق ومفروشات بأحدث أجهزة البخار وأفضل مواد التعقيم الآمنة 100%.') }}">
    <meta property="og:image" content="{{ asset('assets/frontend/images/hero_final.png') }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/favicon_master.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/frontend/images/favicon_master.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@700;800;900&family=Tajawal:wght@400;500;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #287DA8;
            --primary-dark: #174E6B;
            --secondary: #29C6D1;
            --cta: #35B85A;
            --danger: #E74C3C;
            --cta-dark: #278D43;
            --background: #EAF8FC;
            --surface: #FFFFFF;
            --soft: #F2FAFD;
            --white: #FFFFFF;
            --border: #D8EAF1;
            --text: #243746;
            --muted: #64748B;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Tajawal", sans-serif;
            color: var(--text);
            background: radial-gradient(circle at top right, rgba(41, 198, 209, .28), transparent 34rem),
                linear-gradient(160deg, #D4F2F7 0%, var(--background) 48%, #FFFFFF 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px 96px;
        }

        .card {
            width: 100%;
            max-width: 520px;
            background: var(--surface);
            border: 1px solid rgba(216, 234, 241, .9);
            border-radius: 32px;
            box-shadow: 0 24px 60px rgba(23, 78, 107, .16);
            padding: 34px 28px 28px;
            text-align: center;
        }

        .logo {
            width: 118px;
            height: 118px;
            margin: 0 auto 18px;
            border-radius: 50%;
            border: 2px solid var(--border);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(40, 125, 168, .14);
        }

        .logo img {
            max-width: 92px;
            max-height: 92px;
            object-fit: contain;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--background);
            color: var(--primary);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 7px 16px;
            font-weight: 800;
            font-size: .92rem;
            margin-bottom: 16px;
        }

        .badge-danger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--danger);
            color: var(--white);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 7px 16px;
            font-weight: 800;
            font-size: .92rem;
            margin-bottom: 16px;
        }

        .badge i {
            color: var(--cta);
        }

        h1 {
            font-family: "Cairo", "Tajawal", sans-serif;
            font-size: 26px;
            line-height: 1.35;
            margin: 0 0 12px;
            color: var(--primary-dark);
            font-weight: 900;
        }

        h1 span {
            color: var(--secondary);
        }


        .features {
            display: grid;
            gap: 10px;
            margin-bottom: 18px;
            text-align: right;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 13px 16px;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .feature i {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border-radius: 12px;
            background: #DFF5F8;
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }


        .actions {
            display: grid;
            gap: 12px;
        }

        .btn {
            font-family: inherit;
            border: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            border-radius: 16px;
            padding: 16px 20px;
            font-size: 1.08rem;
            font-weight: 900;
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-whatsapp {
            background: var(--cta);
            color: #fff;
            box-shadow: 0 14px 28px rgba(53, 184, 90, .30);
        }

        .btn-whatsapp:hover {
            background: var(--cta-dark);
        }

        .btn-call {
            background: #fff;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-call:hover {
            background: var(--background);
        }

        .note {
            margin: 16px 0 0;
            color: var(--muted);
            font-size: .95rem;
            line-height: 1.8;
        }

        .note i {
            color: var(--cta);
        }

        .floating-whatsapp {
            border: 0;
            cursor: pointer;
            font-family: inherit;
            position: fixed;
            left: 18px;
            bottom: 18px;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: var(--cta);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            text-decoration: none;
            box-shadow: 0 14px 30px rgba(53, 184, 90, .38);
            z-index: 20;
        }

        /* Booking popup: choose WhatsApp or a phone call */
        .popup-overlay {
            position: fixed;
            inset: 0;
            background: rgba(23, 78, 107, .55);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            z-index: 50;
        }

        .popup-overlay.open {
            display: flex;
        }

        .popup {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 26px;
            padding: 30px 24px 24px;
            text-align: center;
            position: relative;
            box-shadow: 0 28px 70px rgba(23, 78, 107, .30);
            animation: popup-in .22s ease;
        }

        @keyframes popup-in {
            from {
                opacity: 0;
                transform: translateY(14px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .popup-close {
            position: absolute;
            top: 14px;
            left: 14px;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 50%;
            background: var(--background);
            color: var(--primary);
            cursor: pointer;
            font-size: 1rem;
        }

        .popup-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: #E9F9EE;
            color: var(--cta);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .popup h2 {
            font-family: "Cairo", "Tajawal", sans-serif;
            color: var(--primary-dark);
            font-size: 1.45rem;
            margin: 0 0 10px;
        }

        .popup p {
            color: var(--muted);
            line-height: 1.9;
            margin: 0 0 22px;
        }

        .popup .actions {
            gap: 10px;
        }

        @media (max-width: 480px) {
            body {
                align-items: flex-start;
                padding: 16px 12px 92px;
            }

            .card {
                border-radius: 26px;
                padding: 28px 18px 22px;
            }

            .logo {
                width: 104px;
                height: 104px;
            }
        }


        /* One viewport only: the whole card fits the available screen height */
        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        body {
            height: 100dvh;
            min-height: 0;
            padding: 12px 16px;
        }

        .card {
            max-height: calc(100dvh - 24px);
            overflow: hidden;
            padding: 24px 28px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            width: 96px;
            height: 96px;
            margin-bottom: 12px;
            flex: 0 0 auto;
        }

        .logo img {
            max-width: 78px;
            max-height: 78px;
        }

        .badge {
            margin-bottom: 12px;
            padding: 6px 14px;
        }

        h1 {
            margin-bottom: 18px;
        }

        .features {
            margin-bottom: 16px;
        }

        .feature {
            padding: 11px 16px;
        }

        .btn {
            padding: 14px 20px;
        }

        .note {
            margin-top: 12px;
        }

        /* Short screens: shrink the decorative parts, keep the buttons visible */
        @media (max-height: 720px) {
            .logo {
                width: 76px;
                height: 76px;
                margin-bottom: 8px;
            }

            .logo img {
                max-width: 62px;
                max-height: 62px;
            }

            .badge {
                margin-bottom: 8px;
                padding: 4px 12px;
                font-size: .85rem;
            }

            h1 {
                font-size: 23px;
                margin-bottom: 12px;
            }

            .features {
                gap: 8px;
                margin-bottom: 12px;
            }

            .feature {
                padding: 8px 14px;
            }

            .feature i {
                width: 32px;
                height: 32px;
                flex-basis: 32px;
            }

            .actions {
                gap: 10px;
            }

            .btn {
                padding: 12px 18px;
            }

            .note {
                margin-top: 10px;
                font-size: .9rem;
            }
        }

        @media (max-height: 600px) {

            .badge,
            .note {
                display: none;
            }

            .logo {
                width: 64px;
                height: 64px;
            }

            .card {
                padding: 18px 22px 16px;
            }
        }

        @media (max-width: 480px) {
            body {
                align-items: center;
                padding: 10px 12px;
            }

            .card {
                max-height: calc(100dvh - 20px);
                padding: 20px 18px 16px;
            }
        }

        /* Mobile first: card dead-centre, top gap equals bottom gap, no scroll */
        body {
            display: grid;
            place-items: center;
        }

        .card {
            margin: 0 auto;
        }

        @media (max-width: 600px) {

            html,
            body {
                height: 100%;
                overflow: hidden;
            }

            body {
                height: 100dvh;
                min-height: 0;
                padding: 12px;
                display: grid;
                place-items: center;
            }

            .card {
                width: 100%;
                max-width: 520px;
                max-height: calc(100dvh - 24px);
                margin: 0 auto;
                padding: 20px 18px 16px;
                border-radius: 26px;
                overflow: hidden;
            }

            .logo {
                width: 84px;
                height: 84px;
                margin-bottom: 10px;
            }

            .logo img {
                max-width: 68px;
                max-height: 68px;
            }

            .badge {
                margin-bottom: 10px;
                padding: 5px 13px;
                font-size: .88rem;
            }

            h1 {
                font-size: 24px;
                margin-bottom: 14px;
            }

            .features {
                gap: 8px;
                margin-bottom: 14px;
            }

            .feature {
                padding: 10px 14px;
                font-size: .96rem;
            }

            .feature i {
                width: 34px;
                height: 34px;
                flex-basis: 34px;
            }

            .actions {
                gap: 10px;
            }

            .btn {
                padding: 13px 18px;
                font-size: 1.02rem;
            }

            .note {
                margin-top: 10px;
                font-size: .9rem;
            }
        }

        @media (max-width: 600px) and (max-height: 680px) {
            .logo {
                width: 68px;
                height: 68px;
                margin-bottom: 8px;
            }

            .logo img {
                max-width: 55px;
                max-height: 55px;
            }

            .badge {
                display: none;
            }

            h1 {
                font-size: 22px;
                margin-bottom: 10px;
            }

            .feature {
                padding: 8px 12px;
                font-size: .92rem;
            }

            .feature i {
                width: 30px;
                height: 30px;
                flex-basis: 30px;
            }

            .btn {
                padding: 11px 16px;
            }

            .note {
                display: none;
            }
        }
    </style>
</head>

<body>
    @php
        $phone = setting('top_bar_phone', '0531109831');
        $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
        $whatsapp = setting('top_bar_whatsapp', '966531109831');
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
        $logo = setting('site_logo') ? asset(setting('site_logo')) : asset('assets/frontend/images/logo_master.png');
        $whatsappUrl =
            'https://wa.me/' .
            $cleanWhatsapp .
            '?text=' .
            urlencode('السلام عليكم، أرغب في الاستفسار عن خدمات شركة سين ياء كلين ... كيف طريقة حجز موعد معاينة؟');
    @endphp

    <main class="card">
        <div class="logo">
            <img src="{{ $logo }}" alt="{{ setting('site_name', 'سين ياء') }}">
        </div>


        <h1>
            مع {{ setting('site_name', 'سين ياء') }}<br>
            <span>بيتك يلمع من جديد</span>
        </h1>


        <div class="features">
            <div class="feature">
                <i class="fa-regular fa-clock"></i>
                مواعيد مرنة تناسبك
            </div>
            <div class="feature">
                <i class="fa-solid fa-couch"></i>
                غسيل الكنب والسجاد والمفروشات بالبخار
            </div>
            <div class="feature">
                <i class="fa-solid fa-house-chimney-window"></i>
                تنظيف عميق وشامل للفلل والشقق
            </div>
            <div class="feature">
                <i class="fa-solid fa-hammer"></i>
                تنظيف ما بعد التشطيب
            </div>
        </div>


        <div class="badge-danger">
            <i class="fa-solid fa-circle-check"></i>
            خصم 15% على أول حجز لك مع سين ياء كلين
        </div>
        <div class="actions">
            <button type="button" class="btn btn-whatsapp js-open-whatsapp-confirm" aria-haspopup="dialog">
                <i class="fa-brands fa-whatsapp"></i>
                احجز الحين على الواتساب
            </button>

            <a href="tel:{{ $cleanPhone }}" class="btn btn-call" data-analytics-position="simple_landing_call">
                <i class="fa-solid fa-phone"></i>
                اتصال مباشر: {{ $phone }}
            </a>
        </div>

        <p class="note">
            <i class="fa-solid fa-circle-check"></i>
            في خدمتكم على مدار الساعه، استجابة فورية وحجز مباشر.
        </p>
    </main>

    {{-- Booking popup: the visitor chooses WhatsApp or a phone call --}}
    <div class="popup-overlay" id="bookingPopup" role="dialog" aria-modal="true" aria-labelledby="bookingPopupTitle">
        <div class="popup">
            <button type="button" class="popup-close" id="closeBookingPopup" aria-label="إغلاق">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="popup-icon">
                <i class="fa-brands fa-whatsapp"></i>
            </div>

            <p>
                بنحولك الحين للواتساب عشان تكمل حجزك مع فريق {{ setting('site_name', 'سين ياء') }}
            </p>

            <div class="actions">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp"
                    data-analytics-position="whatsapp_confirm_popup_whatsapp">
                    <i class="fa-brands fa-whatsapp"></i>
                    تواصل واتساب
                </a>

            </div>
        </div>
    </div>

    <button type="button" class="floating-whatsapp js-open-whatsapp-confirm" aria-haspopup="dialog"
        aria-label="تواصل عبر واتساب">
        <i class="fa-brands fa-whatsapp"></i>
    </button>

    <script>
        // WhatsApp confirmation popup: opens from any WhatsApp button,
        // closes with the X button, a tap outside the card, or Escape.
        (function() {
            var overlay = document.getElementById('bookingPopup');
            var openBtns = document.querySelectorAll('.js-open-whatsapp-confirm');
            var closeBtn = document.getElementById('closeBookingPopup');
            if (!overlay || !openBtns.length || !closeBtn) return;

            var lastFocused = null;

            function openPopup() {
                lastFocused = document.activeElement;
                overlay.classList.add('open');
                document.body.style.overflow = 'hidden';
                closeBtn.focus();
            }

            function closePopup() {
                overlay.classList.remove('open');
                document.body.style.overflow = '';
                if (lastFocused) lastFocused.focus();
            }

            openBtns.forEach(function(btn) {
                btn.addEventListener('click', openPopup);
            });
            closeBtn.addEventListener('click', closePopup);
            overlay.addEventListener('click', function(event) {
                if (event.target === overlay) closePopup();
            });
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && overlay.classList.contains('open')) closePopup();
            });
        })();
    </script>

    {{-- Landing page analytics: WhatsApp / call click tracking --}}
    {{-- <script src="{{ asset('js/landing-analytics.js') }}?v={{ filemtime(public_path('js/landing-analytics.js')) }}" defer></script> --}}
</body>

</html>
