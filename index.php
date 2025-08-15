<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>[NOME DO EBOOK] — Domine [Tema] e Venda Mais | [SUA MARCA]</title>
    <meta name="description" content="Transforme seus resultados em semanas com este ebook prático sobre [Tema]. 8+ módulos, 120+ páginas, frameworks prontos e 4 bônus exclusivos. Garantia de 7 dias.">
    <meta name="keywords" content="ebook, [tema], marketing digital, estratégia, vendas, crescimento, curso online">
    <meta name="author" content="[SUA MARCA]">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://seudominio.com/">
    <meta property="og:title" content="[NOME DO EBOOK] — Domine [Tema] e Venda Mais">
    <meta property="og:description" content="Transforme seus resultados em semanas com este ebook prático sobre [Tema]. 8+ módulos, 120+ páginas, frameworks prontos e 4 bônus exclusivos.">
    <meta property="og:image" content="https://seudominio.com/images/ebook-preview.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="[SUA MARCA]">
    <meta property="og:locale" content="pt_BR">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://seudominio.com/">
    <meta property="twitter:title" content="[NOME DO EBOOK] — Domine [Tema] e Venda Mais">
    <meta property="twitter:description" content="Transforme seus resultados em semanas com este ebook prático sobre [Tema]. 8+ módulos, 120+ páginas, frameworks prontos e 4 bônus exclusivos.">
    <meta property="twitter:image" content="https://seudominio.com/images/ebook-preview.jpg">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="https://seudominio.com/">
    
    <!-- Preconnect para performance -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    
    <!-- Fonts com display=swap para performance -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;700;800&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    
    <!-- Preload critical CSS -->
    <style>
        /* Critical CSS inline para performance */
        :root {
            --bg: #0b0b10;
            --surface: #111118;
            --muted: #a1a1b5;
            --text: #e9e9f2;
            --primary-500: #6d4ae6;
            --primary-600: #5f3fe0;
            --primary-700: #5336d8;
            --accent-500: #ffd84d;
            --accent-600: #ffc928;
            --ring: #8b7cf1;
            --ok: #22c55e;
            --danger: #ef4444;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --shadow-1: 0 10px 30px rgba(0, 0, 0, .25);
            --shadow-2: 0 12px 40px rgba(93, 63, 224, .35);
            --shadow-soft: 0 8px 24px rgba(0, 0, 0, .18);
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color: var(--text);
            background: radial-gradient(1200px 600px at 80% -10%, rgba(125, 95, 255, .25), transparent 60%),
                radial-gradient(1000px 500px at 10% -20%, rgba(91, 60, 196, .25), transparent 60%),
                var(--bg);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, var(--surface) 25%, rgba(255,255,255,0.05) 50%, var(--surface) 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Focus states para acessibilidade */
        .btn:focus-visible,
        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--accent-500);
            outline-offset: 2px;
        }

        /* Skip to content link para acessibilidade */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 6px;
            background: var(--accent-500);
            color: var(--bg);
            padding: 8px;
            text-decoration: none;
            border-radius: 4px;
            z-index: 1000;
            transition: top 0.3s;
        }

        .skip-link:focus {
            top: 6px;
        }

        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: var(--accent-500);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Toast notifications */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--surface);
            color: var(--text);
            padding: 16px 20px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-2);
            z-index: 1000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast.success {
            border-left: 4px solid var(--ok);
        }

        .toast.error {
            border-left: 4px solid var(--danger);
        }

        /* Progress bar */
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-500), var(--primary-500));
            z-index: 1001;
            transition: width 0.3s ease;
        }

        /* Improved button states */
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn.loading {
            position: relative;
            color: transparent;
        }

        .btn.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        /* Enhanced hover effects */
        .card {
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }

        .card:hover::before {
            left: 100%;
        }

        /* Improved mobile experience */
        @media (max-width: 768px) {
            .hero {
                padding: 60px 0 40px;
            }
            
            .hero-copy h1 {
                font-size: clamp(24px, 6vw, 32px);
            }
            
            .kpis {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .sticky-cta {
                display: block;
            }
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            :root {
                --text: #ffffff;
                --muted: #cccccc;
                --surface: #000000;
            }
        }

        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Resto do CSS */
        a {
            color: inherit;
            text-decoration: none
        }

        img,
        svg {
            display: block;
            max-width: 100%;
            height: auto
        }

        /* Layout */
        .container {
            width: min(1200px, 92%);
            margin-inline: auto
        }

        /* Topbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: saturate(120%) blur(8px);
            background: rgba(11, 11, 16, .6);
            border-bottom: 1px solid rgba(255, 255, 255, .06);
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            letter-spacing: .2px
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: conic-gradient(from 210deg, #7f56d9, #5b3cc4, #7f56d9);
            box-shadow: var(--shadow-2);
        }

        .nav .actions {
            display: flex;
            gap: 10px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid transparent;
            font-weight: 700;
            letter-spacing: .2px;
            cursor: pointer;
            transition: .22s ease
        }

        .btn.ghost {
            background: transparent;
            border-color: rgba(255, 255, 255, .12);
            color: var(--text)
        }

        .btn.ghost:hover {
            border-color: rgba(255, 255, 255, .25);
            transform: translateY(-1px)
        }

        .btn.primary {
            background: linear-gradient(135deg, var(--accent-500), var(--accent-600));
            color: #1b1705;
            text-shadow: 0 1px 0 rgba(255, 255, 255, .35);
            box-shadow: 0 8px 18px rgba(255, 217, 77, .25)
        }

        .btn.primary:hover {
            filter: saturate(1.1) brightness(1.02);
            transform: translateY(-1px)
        }

        .btn.block {
            width: 100%
        }

        /* Hero */
        .hero {
            padding: 96px 0 48px
        }

        .hero-wrap {
            display: grid;
            gap: 32px;
            align-items: center;
            grid-template-columns: 1fr
        }

        .hero-copy h1 {
            font-family: Poppins, Inter, sans-serif;
            font-size: clamp(28px, 5vw, 56px);
            line-height: 1.05;
            letter-spacing: -.5px;
            margin: 6px 0 16px
        }

        .hero-copy p {
            color: var(--muted);
            font-size: clamp(15px, 2.2vw, 18px);
            max-width: 60ch;
            margin-bottom: 24px
        }

        .hero-cta {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 32px
        }

        .kpis {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 32px
        }

        .kpi {
            background: linear-gradient(180deg, rgba(255, 255, 255, .03), rgba(255, 255, 255, 0));
            border: 1px solid rgba(255, 255, 255, .06);
            border-radius: 12px;
            padding: 16px;
            text-align: center
        }

        .kpi b {
            font-size: 20px
        }

        .kpi small {
            display: block;
            color: var(--muted)
        }

        /* Mock */
        .mock {
            position: relative;
            width: min(520px, 92vw);
            margin-inline: auto;
            filter: drop-shadow(0 20px 70px rgba(93, 63, 224, .35))
        }

        .book {
            aspect-ratio: 3/4;
            border-radius: 16px;
            background: linear-gradient(145deg, #1b1b25 0%, #2a2144 50%, #5e44d5 100%), #31295b;
            border: 1px solid rgba(255, 255, 255, .08);
            padding: 24px;
            position: relative;
            overflow: hidden
        }

        .book:before {
            content: "";
            position: absolute;
            inset: -10% -10% auto auto;
            height: 55%;
            background: radial-gradient(220px 220px at right top, rgba(255, 255, 255, .18), transparent 50%)
        }

        .book .badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .18);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            backdrop-filter: blur(6px)
        }

        .book .title {
            position: absolute;
            bottom: 22px;
            left: 22px;
            right: 22px;
            font-family: Poppins, Inter, sans-serif;
            font-weight: 800;
            letter-spacing: .3px;
            font-size: clamp(22px, 4.2vw, 32px)
        }

        .book .title em {
            font-style: normal;
            color: #ffd84d;
            text-shadow: 0 1px 0 rgba(0, 0, 0, .4)
        }

        .book .waves {
            position: absolute;
            inset: auto 0 0 0;
            height: 46%;
            background: radial-gradient(80% 70% at 50% 100%, rgba(255, 255, 255, .09), transparent 60%), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="900" height="240" viewBox="0 0 900 240"><path d="M0 180 Q 150 120 300 160 T 600 150 T 900 170 V240 H0Z" fill="%23ffffff18"/></svg>') bottom/cover no-repeat;
            border-bottom-left-radius: 16px;
            border-bottom-right-radius: 16px
        }

        #conteudo,
        #depoimentos {
            padding: 80px 0;
        }

        #conteudo .grid-3,
        #depoimentos .quotes {
            gap: 32px;
        }

        #depoimentos {
            background: #111118;
        }

        /* Seções */
        section {
            padding: 80px 0
        }

        #conteudo {
            color: var(--text);
            padding: 60px 0;
        }

        #conteudo .section-head {
            text-align: center;
            margin-bottom: 40px;
        }

        #conteudo .section-head .eyebrow {
            display: block;
            color: var(--accent-500);
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        #conteudo .section-head h2 {
            font-size: 2.2rem;
            margin-bottom: 12px;
            font-weight: 800;
        }

        #conteudo .section-head p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        #conteudo .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            justify-items: center;
        }

        #conteudo .card {
            background: var(--surface);
            padding: 28px 20px;
            border-radius: var(--radius-lg);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: var(--shadow-soft);
            max-width: 320px;
        }

        #conteudo .card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-2);
        }

        #conteudo .card .icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
        }

        #conteudo .card .icon svg {
            width: 100%;
            height: 100%;
            stroke: var(--accent-500);
        }

        #conteudo .card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text);
        }

        #conteudo .card p {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(111, 86, 233, .35), rgba(111, 86, 233, .12));
            border: 1px solid rgba(255, 255, 255, .14);
            flex-shrink: 0;
        }

        .icon svg {
            width: 24px;
            height: 24px;
            max-width: 100%;
            max-height: 100%;
        }

        /* Social proof */
        #depoimentos {
            background: #0f0f14;
            color: var(--text);
            padding: 60px 0;
        }

        #depoimentos .section-head {
            text-align: center;
            margin-bottom: 50px;
        }

        #depoimentos .section-head .eyebrow {
            display: block;
            color: var(--accent-500);
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        #depoimentos .section-head h2 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        #depoimentos .section-head p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        #depoimentos .quotes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            justify-items: center;
        }

        #depoimentos .quote {
            background: var(--surface);
            padding: 28px 22px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #depoimentos .quote:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-2);
        }

        #depoimentos .quote p {
            font-size: 1rem;
            line-height: 1.6;
            color: var(--text);
            margin-bottom: 16px;
            position: relative;
        }

        #depoimentos .quote p::before {
            content: """;
            position: absolute;
            left: -12px;
            top: -10px;
            font-size: 2.5rem;
            color: var(--accent-500);
        }

        #depoimentos .quote .who {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--muted);
            text-align: right;
        }

        /* ===== Seção Oferta ===== */
        #oferta {
            background: var(--bg);
            color: var(--text);
            padding: 80px 20px;
            font-family: 'Inter', sans-serif;
        }

        .offer {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: center;
            align-items: flex-start;
        }

        /* Conteúdo principal */
        .offer-content {
            flex: 1 1 600px;
        }

        .section-head .eyebrow {
            color: var(--accent-500);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .section-head h2 {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .section-head p {
            color: var(--muted);
            font-size: 16px;
            margin-bottom: 30px;
        }

        /* Lista de benefícios */
        .list {
            list-style: none;
            padding: 0;
            margin: 0 0 30px;
        }

        .list li {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 16px;
            margin-bottom: 16px;
            color: var(--text);
        }

        .list li svg {
            width: 24px;
            height: 24px;
            stroke: var(--accent-500);
            flex-shrink: 0;
        }

        /* Badges */
        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .badge {
            background: linear-gradient(135deg, var(--accent-500), var(--accent-600));
            color: var(--bg);
            padding: 6px 16px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            box-shadow: var(--shadow-soft);
            transition: transform 0.3s ease;
        }

        .badge:hover {
            transform: translateY(-2px);
        }

        /* Card lateral */
        .offer-aside {
            flex: 0 0 360px;
        }

        .offer-aside .card {
            background: var(--surface);
            padding: 32px 24px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-2);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .offer-aside .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(109, 74, 230, 0.4);
        }

        /* Preço */
        .price {
            display: flex;
            justify-content: center;
            align-items: baseline;
            gap: 12px;
            margin-bottom: 18px;
        }

        .price .now {
            font-size: 38px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--accent-500), var(--accent-600));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulse 2s infinite;
        }

        .price .old {
            font-size: 18px;
            text-decoration: line-through;
            color: var(--muted);
        }

        /* Pulsação do preço */
        @keyframes pulse {
            0%,100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Botão CTA */
        .btn.primary {
            display: inline-block;
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--accent-500), var(--accent-600));
            color: var(--bg);
            font-weight: 800;
            font-size: 16px;
            border-radius: var(--radius-md);
            text-align: center;
            text-decoration: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            
        }

        .btn.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 216, 77, 0.5);
        }

        /* Compra segura */
        .secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            color: var(--muted);
            margin-top: 14px;
        }

        .secure svg {
            width: 18px;
            height: 18px;
            fill: var(--ok);
        }

        /* FAQ */
        #faq {
            background: #0f0f14;
            color: var(--text);
            padding: 80px 0;
        }

        #faq .section-head {
            text-align: center;
            margin-bottom: 60px;
        }

        #faq .section-head .eyebrow {
            display: block;
            color: var(--accent-500);
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        #faq .section-head h2 {
            font-size: 2.4rem;
            font-weight: 800;
            margin-bottom: 14px;
        }

        #faq .section-head p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Container das perguntas */
        #faq .faq {
            max-width: 820px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Cada item do FAQ */
        #faq .accordion {
            border-radius: var(--radius-lg);
            background: var(--surface);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            transition: all 0.35s ease;
            cursor: pointer;
        }

        /* Fundo alternado */
        #faq .accordion:nth-child(odd) {
            background: #111118;
        }

        /* Cabeçalho da pergunta */
        #faq .acc-head {
            width: 100%;
            background: none;
            border: none;
            padding: 20px 26px;
            text-align: left;
            color: var(--text);
            font-size: 1.05rem;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            transition: color 0.3s ease;
        }

        #faq .acc-head:hover {
            color: var(--accent-500);
        }

        #faq .acc-head svg {
            transition: transform 0.4s ease;
            stroke: var(--accent-500);
        }

        #faq .accordion[aria-expanded="true"] .acc-head svg {
            transform: rotate(180deg);
        }

        /* Corpo da resposta */
        #faq .acc-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.35s ease;
            padding: 0 26px;
            background: linear-gradient(135deg, #111118, #0f0f14);
        }

        #faq .accordion[aria-expanded="true"] .acc-body {
            max-height: 400px;
            padding: 16px 26px 22px 26px;
        }

        #faq .acc-body div {
            color: var(--muted);
            font-size: 0.97rem;
            line-height: 1.65;
        }

        /* Hover geral */
        #faq .accordion:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-2);
        }

        /* Footer */
        footer {
            background: var(--surface);
            color: var(--muted);
            padding: 24px 20px;
            text-align: center;
            font-size: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        footer .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
            justify-content: center;
        }

        footer p {
            margin: 0;
        }

        footer .footer-links {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        footer .footer-link {
            color: var(--accent-500);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s, text-decoration 0.3s;
        }

        footer .footer-link:hover {
            color: var(--accent-600);
            text-decoration: underline;
        }

        /* Sticky CTA (mobile) */
        .sticky-cta {
            position: sticky;
            bottom: 0;
            inset-inline: 0;
            z-index: 40;
            background: linear-gradient(180deg, rgba(11, 11, 16, 0), rgba(11, 11, 16, .92) 30%, rgba(11, 11, 16, 1) 100%);
            padding: 16px 0 18px;
            border-top: 1px solid rgba(255, 255, 255, .06);
            display: none
        }

        .sticky-cta .container {
            display: flex;
            gap: 10px
        }

        .sticky-cta .price-mini {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted)
        }

        /* Responsivo */
        @media (min-width:860px) {
            .hero {
                padding: 96px 0 48px
            }

            .hero-wrap {
                grid-template-columns: 1.1fr .9fr;
                align-items: center
            }

            .grid-3 {
                grid-template-columns: repeat(3, 1fr)
            }

            .quotes {
                grid-template-columns: repeat(3, 1fr)
            }

            .offer {
                grid-template-columns: 1fr 1fr
            }

            .sticky-cta {
                display: none
            }
        }
    </style>
</head>

<body>
    <!-- Progress bar -->
    <div class="progress-bar" id="progressBar"></div>

    <!-- Skip to content link -->
    <a href="#main-content" class="skip-link">Pular para o conteúdo principal</a>

    <!-- Schema.org markup -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "[NOME DO EBOOK]",
        "description": "Transforme seus resultados em semanas com este ebook prático sobre [Tema]. 8+ módulos, 120+ páginas, frameworks prontos e 4 bônus exclusivos.",
        "brand": {
            "@type": "Brand",
            "name": "[SUA MARCA]"
        },
        "offers": {
            "@type": "Offer",
            "price": "129.00",
            "priceCurrency": "BRL",
            "availability": "https://schema.org/InStock",
            "seller": {
                "@type": "Organization",
                "name": "[SUA MARCA]"
            }
        },
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "4.8",
            "reviewCount": "127"
        }
    }
    </script>

    <!-- Topbar -->
    <div class="topbar" role="banner">
        <div class="container nav">
            <div class="brand" aria-label="Marca">
                <div class="brand-logo" role="img" aria-label="Logo"></div>
                <span>[SUA MARCA]</span>
            </div>
            <nav class="actions" role="navigation" aria-label="Navegação principal">
                <a class="btn ghost ring" href="#conteudo" aria-label="Ver conteúdo do ebook">Conteúdo</a>
                <a class="btn ghost ring" href="#depoimentos" aria-label="Ver depoimentos de clientes">Provas</a>
                <a class="btn primary ring" href="#oferta" aria-label="Comprar o ebook agora">Quero o ebook</a>
            </nav>
        </div>
    </div>

    <!-- Hero -->
    <header class="hero" role="banner">
        <div class="container hero-wrap">
            <div class="hero-copy">
                <span class="eyebrow" aria-label="Tipo de produto">Ebook • Atualizado 2025</span>
                <h1>Domine <span style="color:#ffd84d;text-shadow:0 1px 0 rgba(0,0,0,.35)">[Tema]</span> e transforme seus resultados em semanas</h1>
                <p>Guia prático, direto e aplicável. Sem enrolação: frameworks, checklists, scripts e exemplos prontos para acelerar seu crescimento.</p>
                <div class="hero-cta">
                    <a class="btn primary ring" href="#oferta" aria-label="Comprar agora">Comprar agora</a>
                    <a class="btn ghost ring" href="#amostra" aria-label="Ver amostra gratuita">Ver amostra</a>
                </div>
                <div class="kpis" role="list" aria-label="Características do ebook">
                    <div class="kpi" role="listitem"><b>8+ módulos</b><small>Passo a passo</small></div>
                    <div class="kpi" role="listitem"><b>120+ páginas</b><small>Conteúdo denso</small></div>
                    <div class="kpi" role="listitem"><b>4 bônus</b><small>Templates e scripts</small></div>
                </div>
            </div>

            <!-- Mockup do livro -->
            <div class="mock reveal" aria-hidden="true">
                <div class="book">
                    <div class="badge">Edição Premium</div>
                    <div class="title">[NOME DO EBOOK]<br><em>Blueprint Completo</em></div>
                    <div class="waves"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main content -->
    <main id="main-content" role="main">
        <!-- Benefícios -->
        <section id="conteudo" aria-labelledby="conteudo-heading">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">O que você leva</span>
                    <h2 id="conteudo-heading">Benefícios que cortam caminho</h2>
                    <p>Você não precisa descobrir tudo do zero. Pegue o processo validado e aplique hoje.</p>
                </div>

                <div class="grid-3" role="list" aria-label="Lista de benefícios">
                    <article class="card reveal" role="listitem">
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" aria-label="Ícone de estratégia">
                                <path d="M4 12l5 5L20 6" stroke="#cfc8ff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3>Estratégia clara</h3>
                        <p>Roadmap enxuto com checkpoints objetivos para não se perder no meio do caminho.</p>
                    </article>

                    <article class="card reveal" role="listitem">
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" aria-label="Ícone de execução">
                                <path d="M3 12a9 9 0 1018 0A9 9 0 003 12z" stroke="#cfc8ff" stroke-width="2" />
                            </svg>
                        </div>
                        <h3>Execução rápida</h3>
                        <p>Templates, planilhas e scripts prontos. Copie, ajuste e rode.</p>
                    </article>

                    <article class="card reveal" role="listitem">
                        <div class="icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" aria-label="Ícone de escalabilidade">
                                <path d="M12 5v14M5 12h14" stroke="#cfc8ff" stroke-width="2.2" stroke-linecap="round" />
                            </svg>
                        </div>
                        <h3>Escalável</h3>
                        <p>Base preparada para evoluir: do primeiro resultado ao processo repetível.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Depoimentos -->
        <section id="depoimentos" aria-labelledby="depoimentos-heading">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">Prova social</span>
                    <h2 id="depoimentos-heading">Quem aplicou, aprovou</h2>
                    <p>Relatos reais de quem executou o método como está no ebook.</p>
                </div>

                <div class="quotes" role="list" aria-label="Depoimentos de clientes">
                    <blockquote class="quote reveal" role="listitem">
                        <p>"Finalmente um material direto. Em 10 dias tirei do papel um funil que eu enrolava há meses."</p>
                        <div class="who">— Maria S., Freelance</div>
                    </blockquote>
                    <blockquote class="quote reveal" role="listitem">
                        <p>"Usei os scripts e fechei 3 novos clientes no mesmo mês. Retorno óbvio."</p>
                        <div class="who">— João P., Agência</div>
                    </blockquote>
                    <blockquote class="quote reveal" role="listitem">
                        <p>"Didática limpa. Entrega o que promete sem firula."</p>
                        <div class="who">— Ana T., Produtora digital</div>
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- Oferta -->
        <section id="oferta" aria-labelledby="oferta-heading">
            <div class="container">
                <div class="offer">
                    <!-- Conteúdo principal -->
                    <div class="offer-content">
                        <div class="section-head">
                            <span class="eyebrow">Oferta limitada</span>
                            <h2 id="oferta-heading">Garanta agora com bônus exclusivos</h2>
                            <p>Compra segura, acesso imediato e atualização gratuita por 12 meses.</p>
                        </div>

                        <ul class="list" role="list" aria-label="Lista de benefícios incluídos">
                            <li role="listitem">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 12l5 5L20 6" stroke="#ffd84d" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span>Blueprint completo + checklists editáveis</span>
                            </li>
                            <li role="listitem">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 12l5 5L20 6" stroke="#ffd84d" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span>Planilha de métricas (LCP, FID/INP, CLS) pronta</span>
                            </li>
                            <li role="listitem">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 12l5 5L20 6" stroke="#ffd84d" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span>Pack de scripts e prompts operacionais</span>
                            </li>
                        </ul>

                        <div class="badges" role="list" aria-label="Características da oferta">
                            <div class="badge" role="listitem">Acesso imediato</div>
                            <div class="badge" role="listitem">Atualização 12 meses</div>
                            <div class="badge" role="listitem">Garantia 7 dias</div>
                        </div>
                    </div>

                    <!-- Card lateral -->
                    <aside class="offer-aside">
                        <div class="card">
                            <div class="price" aria-label="Preço do produto">
                                <div class="now">R$ 129</div>
                                <div class="old">R$ 199</div>
                            </div>
                            <p>Em até 12x no cartão • Entrega por email imediatamente após a compra.</p>
                            <a class="btn primary" href="#checkout" id="main-cta" aria-label="Comprar o ebook por R$ 129">
                                <span>Quero o ebook agora</span>
                            </a>
                            <div class="secure" aria-label="Informações de segurança">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                                    <path d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2zm-1 15l-4-4 1.41-1.41L11 13.17l5.59-5.58L18 9z" fill="#22c55e"></path>
                                </svg>
                                Compra segura • SSL
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" aria-labelledby="faq-heading">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">Dúvidas</span>
                    <h2 id="faq-heading">Perguntas frequentes</h2>
                    <p>Sem rodeio. Resposta curta e objetiva.</p>
                </div>

                <div class="faq" role="list" aria-label="Perguntas frequentes">
                    <div class="accordion" role="listitem">
                        <button class="acc-head ring" aria-expanded="false" aria-controls="faq-1">
                            Como recebo o ebook?
                            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" fill="none" stroke="#cfc8ff" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </button>
                        <div class="acc-body" id="faq-1" role="region" aria-labelledby="faq-1">
                            <div>O link de download chega no seu email imediatamente após a aprovação do pagamento.</div>
                        </div>
                    </div>

                    <div class="accordion" role="listitem">
                        <button class="acc-head ring" aria-expanded="false" aria-controls="faq-2">
                            Tem garantia?
                            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" fill="none" stroke="#cfc8ff" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </button>
                        <div class="acc-body" id="faq-2" role="region" aria-labelledby="faq-2">
                            <div>Sim. 7 dias. Se não curtir, peça o reembolso e pronto.</div>
                        </div>
                    </div>

                    <div class="accordion" role="listitem">
                        <button class="acc-head ring" aria-expanded="false" aria-controls="faq-3">
                            Posso usar em quantos dispositivos?
                            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" fill="none" stroke="#cfc8ff" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </button>
                        <div class="acc-body" id="faq-3" role="region" aria-labelledby="faq-3">
                            <div>Uso pessoal e ilimitado nos seus dispositivos. Distribuição proibida.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Sticky CTA (mobile) -->
    <div class="sticky-cta" aria-hidden="false">
        <div class="container">
            <div class="price-mini"><span>R$129</span></div>
            <a class="btn primary block ring" href="#checkout" aria-label="Comprar agora">Comprar agora</a>
        </div>
    </div>

    <!-- Footer -->
    <footer role="contentinfo">
        <div class="footer-container">
            <p>© 2025 [Sua Marca]. Todos os direitos reservados</p>
            <div class="footer-links">
                <a href="#!" class="footer-link">Termos de Uso</a>
                <a href="#!" class="footer-link">Política de Privacidade</a>
                <a href="#!" class="footer-link">Suporte</a>
            </div>
        </div>
    </footer>

    <!-- Toast container -->
    <div id="toast-container" aria-live="polite" aria-atomic="true"></div>

    <script>
        // Performance e UX melhorados
        (function() {
            'use strict';

            // Progress bar
            const progressBar = document.getElementById('progressBar');
            if (progressBar) {
                window.addEventListener('scroll', () => {
                    const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
                    progressBar.style.width = scrolled + '%';
                });
            }

            // Toast notifications
            function showToast(message, type = 'success') {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                toast.textContent = message;
                
                container.appendChild(toast);
                
                // Trigger animation
                setTimeout(() => toast.classList.add('show'), 100);
                
                // Auto remove
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => container.removeChild(toast), 300);
                }, 4000);
            }

            // Loading states para botões
            function setButtonLoading(button, loading = true) {
                if (loading) {
                    button.classList.add('loading');
                    button.disabled = true;
                    button.setAttribute('aria-busy', 'true');
                } else {
                    button.classList.remove('loading');
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                }
            }

            // Scroll suave para âncoras internas com offset para header fixo
            document.querySelectorAll('a[href^="#"]').forEach(a => {
                a.addEventListener('click', e => {
                    const id = a.getAttribute('href');
                    if (id.length > 1) {
                        e.preventDefault();
                        const target = document.querySelector(id);
                        if (target) {
                            const headerHeight = document.querySelector('.topbar').offsetHeight;
                            const targetPosition = target.offsetTop - headerHeight - 20;
                            
                            window.scrollTo({
                                top: targetPosition,
                                behavior: 'smooth'
                            });

                            // Update URL without page jump
                            history.pushState(null, null, id);
                        }
                    }
                });
            });

            // Reveal on view com Intersection Observer
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('on');
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            // Aplicar reveal aos elementos
            document.querySelectorAll('.reveal').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                revealObserver.observe(el);
            });

            // FAQ Accordion melhorado
            document.querySelectorAll('.accordion').forEach((acc, index) => {
                const head = acc.querySelector('.acc-head');
                const body = acc.querySelector('.acc-body');
                
                // IDs únicos para acessibilidade
                const headId = `faq-head-${index + 1}`;
                const bodyId = `faq-body-${index + 1}`;
                
                head.id = headId;
                body.id = bodyId;
                head.setAttribute('aria-controls', bodyId);
                body.setAttribute('aria-labelledby', headId);
                
                head.addEventListener('click', () => {
                    const isExpanded = head.getAttribute('aria-expanded') === 'true';
                    
                    // Fechar todos os outros
                    document.querySelectorAll('.accordion').forEach(otherAcc => {
                        if (otherAcc !== acc) {
                            const otherHead = otherAcc.querySelector('.acc-head');
                            const otherBody = otherAcc.querySelector('.acc-body');
                            otherHead.setAttribute('aria-expanded', 'false');
                            otherBody.style.maxHeight = null;
                        }
                    });
                    
                    // Toggle atual
                    if (!isExpanded) {
                        head.setAttribute('aria-expanded', 'true');
                        body.style.maxHeight = body.scrollHeight + 'px';
                        
                        // Focus no conteúdo para leitores de tela
                        setTimeout(() => body.focus(), 300);
                    } else {
                        head.setAttribute('aria-expanded', 'false');
                        body.style.maxHeight = null;
                    }
                });
                
                // Keyboard navigation
                head.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        head.click();
                    }
                });
            });

            // Abrir primeiro item do FAQ no desktop por UX
            if (window.matchMedia('(min-width: 860px)').matches) {
                const first = document.querySelector('.accordion');
                if (first) {
                    const head = first.querySelector('.acc-head');
                    const body = first.querySelector('.acc-body');
                    head.setAttribute('aria-expanded', 'true');
                    body.style.maxHeight = body.scrollHeight + 'px';
                }
            }

            // Lazy loading para imagens (se houver)
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            imageObserver.unobserve(img);
                        }
                    });
                });
                
                document.querySelectorAll('img[data-src]').forEach(img => {
                    imageObserver.observe(img);
                });
            }

            // Performance: Debounce para eventos de scroll
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Analytics e tracking de eventos
            function trackEvent(action, label, value) {
                // Google Analytics 4
                if (typeof gtag !== 'undefined') {
                    gtag('event', action, {
                        event_category: 'engagement',
                        event_label: label,
                        value: value
                    });
                }
                
                // Facebook Pixel
                if (typeof fbq !== 'undefined') {
                    fbq('track', action, {
                        content_name: label,
                        value: value
                    });
                }
                
                // Console para debug
                console.log('Event tracked:', { action, label, value });
            }

            // Tracking de CTA clicks
            document.querySelectorAll('a[href="#checkout"], .btn.primary').forEach(cta => {
                cta.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    // Simular loading
                    setButtonLoading(cta, true);
                    
                    // Track event
                    trackEvent('cta_click', 'main_cta', 1);
                    
                    // Simular processo de checkout
                    setTimeout(() => {
                        setButtonLoading(cta, false);
                        
                        // Mostrar toast de sucesso
                        showToast('Redirecionando para o checkout...', 'success');
                        
                        // Aqui você redirecionaria para o checkout real
                        setTimeout(() => {
                            alert('Substitua este alert pelo link do seu checkout (ex: Stripe, Eduzz, Hotmart).');
                        }, 1000);
                    }, 1500);
                });
            });

            // Tracking de scroll depth
            let maxScroll = 0;
            const scrollDepthObserver = debounce(() => {
                const scrollPercent = Math.round((window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100);
                
                if (scrollPercent > maxScroll) {
                    maxScroll = scrollPercent;
                    
                    // Track milestones de scroll
                    if (maxScroll >= 25 && maxScroll < 50) {
                        trackEvent('scroll_depth', '25%', maxScroll);
                    } else if (maxScroll >= 50 && maxScroll < 75) {
                        trackEvent('scroll_depth', '50%', maxScroll);
                    } else if (maxScroll >= 75 && maxScroll < 90) {
                        trackEvent('scroll_depth', '75%', maxScroll);
                    } else if (maxScroll >= 90) {
                        trackEvent('scroll_depth', '90%', maxScroll);
                    }
                }
            }, 100);

            window.addEventListener('scroll', scrollDepthObserver);

            // Tracking de tempo na página
            let startTime = Date.now();
            let timeTrackingInterval;
            
            function trackTimeOnPage() {
                const timeSpent = Math.round((Date.now() - startTime) / 1000);
                
                // Track a cada 30 segundos
                if (timeSpent % 30 === 0) {
                    trackEvent('time_on_page', `${timeSpent}s`, timeSpent);
                }
            }
            
            timeTrackingInterval = setInterval(trackTimeOnPage, 1000);
            
            // Cleanup quando a página for fechada
            window.addEventListener('beforeunload', () => {
                clearInterval(timeTrackingInterval);
                const totalTime = Math.round((Date.now() - startTime) / 1000);
                trackEvent('page_exit', 'total_time', totalTime);
            });

            // Melhorar performance em dispositivos móveis
            if ('serviceWorker' in navigator && window.location.protocol === 'https:') {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then(registration => {
                            console.log('SW registered: ', registration);
                        })
                        .catch(registrationError => {
                            console.log('SW registration failed: ', registrationError);
                        });
                });
            }

            // Preload de recursos críticos
            function preloadCriticalResources() {
                const criticalImages = [
                    // Adicione aqui URLs de imagens críticas
                ];
                
                criticalImages.forEach(src => {
                    const link = document.createElement('link');
                    link.rel = 'preload';
                    link.as = 'image';
                    link.href = src;
                    document.head.appendChild(link);
                });
            }
            
            // Executar preload quando a página estiver carregada
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', preloadCriticalResources);
            } else {
                preloadCriticalResources();
            }

            // Melhorar acessibilidade do teclado
            document.addEventListener('keydown', (e) => {
                // Skip to content com Alt + S
                if (e.altKey && e.key === 's') {
                    e.preventDefault();
                    document.getElementById('main-content').focus();
                }
                
                // Navegação por tab com indicador visual
                if (e.key === 'Tab') {
                    document.body.classList.add('keyboard-navigation');
                }
            });
            
            document.addEventListener('mousedown', () => {
                document.body.classList.remove('keyboard-navigation');
            });

            // Feedback visual para interações
            document.querySelectorAll('.btn, .card, .accordion').forEach(element => {
                element.addEventListener('mouseenter', () => {
                    element.style.transform = 'translateY(-2px)';
                });
                
                element.addEventListener('mouseleave', () => {
                    element.style.transform = 'translateY(0)';
                });
            });

            // Error handling melhorado
            window.addEventListener('error', (e) => {
                console.error('Global error:', e.error);
                trackEvent('error', e.message, 1);
            });

            // Performance monitoring
            if ('performance' in window) {
                window.addEventListener('load', () => {
                    setTimeout(() => {
                        const perfData = performance.getEntriesByType('navigation')[0];
                        const loadTime = Math.round(perfData.loadEventEnd - perfData.loadEventStart);
                        
                        trackEvent('page_load_time', 'load_time', loadTime);
                        
                        if (loadTime > 3000) {
                            console.warn('Page load time is slow:', loadTime + 'ms');
                        }
                    }, 0);
                });
            }

            // Service Worker para cache offline (opcional)
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then(registration => {
                            console.log('Service Worker registered successfully');
                        })
                        .catch(error => {
                            console.log('Service Worker registration failed:', error);
                        });
                });
            }

        })();
    </script>
</body>

</html>