<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WSR Coin | BNB Chain Pre-Listing &amp; Tap-to-Mine</title>
    <meta name="description" content="Get WSR Coin on BNB Smart Chain before public listing. Invest with USDT, tap the center circle to mine daily WSR profit, and earn 5-level referral bonuses." />
    <link rel="icon" type="image/x-icon" href="/tst/goldenlogo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/assets/vendor/fonts/boxicons.css" />
    <style>
        :root {
            --bg-deep: #05060b;
            --bg-card: #0c0f1d;
            --bg-card-2: #12162b;
            --border: rgba(255, 255, 255, 0.08);
            --border-gold: rgba(245, 197, 24, 0.28);
            --gold: #f5c518;
            --gold-bright: #ffd700;
            --amber: #ff9f43;
            --green: #00ff87;
            --blue: #38bdf8;
            --purple: #c084fc;
            --text-main: #ffffff;
            --text-sub: #cbd5e1;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--bg-deep);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Ambient background glow */
        .bg-glow {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(circle at 15% 15%, rgba(245, 197, 24, 0.08), transparent 38%),
                radial-gradient(circle at 85% 25%, rgba(0, 255, 135, 0.05), transparent 36%),
                radial-gradient(circle at 50% 80%, rgba(56, 189, 248, 0.05), transparent 42%);
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Top Announcement Bar */
        .promo-bar {
            background: linear-gradient(90deg, rgba(245, 197, 24, 0.14), rgba(255, 159, 67, 0.14), rgba(245, 197, 24, 0.14));
            border-bottom: 1px solid var(--border-gold);
            padding: 9px 16px;
            text-align: center;
            font-size: 0.78rem;
            font-weight: 600;
            color: #fde68a;
            position: relative;
            z-index: 20;
        }

        .promo-bar span.badge-live {
            display: inline-block;
            background: var(--green);
            color: #04130b;
            font-weight: 800;
            font-size: 0.66rem;
            padding: 2px 8px;
            border-radius: 999px;
            margin-right: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 30;
            backdrop-filter: blur(14px);
            background: rgba(5, 6, 11, 0.82);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
        }

        .brand-coin {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold-bright), var(--amber));
            color: #05060b;
            font-weight: 900;
            font-size: 0.82rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 18px rgba(245, 197, 24, 0.4);
        }

        .brand-text strong {
            display: block;
            font-size: 1.05rem;
            letter-spacing: -0.3px;
        }

        .brand-text small {
            display: block;
            font-size: 0.68rem;
            color: var(--gold);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a {
            color: var(--text-sub);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--gold-bright), var(--amber));
            color: #05060b;
            font-weight: 800;
            font-size: 0.85rem;
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 8px 24px rgba(245, 197, 24, 0.25);
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(245, 197, 24, 0.4);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-main);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 18px;
            border-radius: 12px;
            border: 1px solid var(--border);
            cursor: pointer;
            text-decoration: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .btn-outline:hover {
            border-color: var(--gold);
            background: rgba(245, 197, 24, 0.08);
        }

        /* Hero */
        .hero {
            padding: 58px 0 40px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 36px;
            align-items: center;
        }

        .chain-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(245, 197, 24, 0.1);
            border: 1px solid var(--border-gold);
            color: var(--gold);
            font-size: 0.76rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: clamp(2.1rem, 4.2vw, 3.35rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -1.2px;
            margin-bottom: 18px;
        }

        .hero h1 .grad {
            background: linear-gradient(135deg, #ffffff 10%, var(--gold-bright) 55%, var(--amber) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p.lead {
            color: var(--text-sub);
            font-size: 1rem;
            max-width: 560px;
            margin-bottom: 26px;
        }

        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .hero-metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .metric-box {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 14px 16px;
        }

        .metric-box .m-val {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--gold-bright);
        }

        .metric-box .m-lbl {
            font-size: 0.73rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Hero Right Card: Pre-Listing Info */
        .presale-card {
            background: linear-gradient(160deg, var(--bg-card), var(--bg-card-2));
            border: 1px solid var(--border-gold);
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
        }

        .presale-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .presale-head h3 {
            font-size: 1.05rem;
            font-weight: 800;
        }

        .status-tag {
            background: rgba(0, 255, 135, 0.12);
            border: 1px solid rgba(0, 255, 135, 0.3);
            color: var(--green);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }

        .cd-box {
            background: #070913;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 6px;
            text-align: center;
        }

        .cd-box strong {
            display: block;
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
        }

        .cd-box span {
            font-size: 0.66rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 18px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            padding-bottom: 8px;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.08);
        }

        .info-row span {
            color: var(--text-muted);
        }

        .info-row strong {
            color: #fff;
            font-weight: 700;
        }

        .contract-pill {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #070913;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 0.76rem;
            color: var(--text-sub);
        }

        .contract-pill code {
            color: var(--gold);
            font-family: monospace;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .copy-mini {
            background: rgba(245, 197, 24, 0.14);
            border: 1px solid var(--border-gold);
            color: var(--gold);
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* Section Shell */
        .section {
            padding: 54px 0;
        }

        .section-head {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 36px;
        }

        .section-kicker {
            display: inline-block;
            color: var(--gold);
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            margin-bottom: 8px;
        }

        .section-head h2 {
            font-size: clamp(1.55rem, 3vw, 2.2rem);
            font-weight: 800;
            letter-spacing: -0.6px;
            margin-bottom: 10px;
        }

        .section-head p {
            color: var(--text-sub);
            font-size: 0.92rem;
        }

        /* Interactive Tap-to-Mine & USDT Invest Arena */
        .arena-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            align-items: stretch;
        }

        .card-panel {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 28px;
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .panel-title i {
            color: var(--gold);
            font-size: 1.35rem;
        }

        .panel-sub {
            color: var(--text-muted);
            font-size: 0.82rem;
            margin-bottom: 20px;
        }

        .tier-pills {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }

        .tier-btn {
            background: #070913;
            border: 1px solid var(--border);
            color: var(--text-sub);
            border-radius: 10px;
            padding: 9px 6px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tier-btn.active,
        .tier-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
            background: rgba(245, 197, 24, 0.1);
        }

        .input-group {
            margin-bottom: 16px;
        }

        .input-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-sub);
            margin-bottom: 6px;
        }

        .usdt-input-wrap {
            display: flex;
            align-items: center;
            background: #070913;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 4px 14px;
        }

        .usdt-input-wrap input {
            width: 100%;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 1.05rem;
            font-weight: 700;
            padding: 10px 0;
            outline: none;
        }

        .usdt-badge {
            background: rgba(0, 255, 135, 0.12);
            color: var(--green);
            font-size: 0.74rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 8px;
        }

        .calc-summary {
            background: #070913;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }

        .calc-item small {
            display: block;
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        .calc-item strong {
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--green);
        }

        .calc-item strong.gold-val {
            color: var(--gold-bright);
        }

        /* Center Tap-to-Mine Console */
        .mining-console {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            background: radial-gradient(circle at 50% 45%, rgba(245, 197, 24, 0.1), var(--bg-card) 70%);
            border: 1px solid var(--border-gold);
        }

        .mining-stats-top {
            width: 100%;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .mini-stat {
            flex: 1;
            background: rgba(7, 9, 19, 0.8);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px;
        }

        .mini-stat small {
            display: block;
            font-size: 0.68rem;
            color: var(--text-muted);
        }

        .mini-stat strong {
            font-size: 0.98rem;
            font-weight: 800;
            color: #fff;
        }

        .tap-stage {
            position: relative;
            width: 220px;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 12px 0;
            user-select: none;
        }

        .tap-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 2px dashed rgba(245, 197, 24, 0.35);
            animation: spinSlow 18s linear infinite;
            pointer-events: none;
        }

        .tap-circle-btn {
            position: relative;
            width: 176px;
            height: 176px;
            border-radius: 50%;
            border: 4px solid rgba(255, 215, 0, 0.65);
            background: radial-gradient(circle at 32% 28%, #ffe566, #f5c518 48%, #d97706 100%);
            color: #05060b;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 0 35px rgba(245, 197, 24, 0.45),
                inset 0 4px 12px rgba(255, 255, 255, 0.55);
            transition: transform 0.08s ease, box-shadow 0.15s ease;
        }

        .tap-circle-btn:hover {
            box-shadow:
                0 0 48px rgba(245, 197, 24, 0.65),
                inset 0 4px 14px rgba(255, 255, 255, 0.65);
        }

        .tap-circle-btn:active,
        .tap-circle-btn.tapped {
            transform: scale(0.93);
        }

        .tap-circle-btn .coin-sym {
            font-size: 2.05rem;
            font-weight: 900;
            letter-spacing: -1px;
            line-height: 1;
        }

        .tap-circle-btn .tap-lbl {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            margin-top: 6px;
            background: rgba(5, 6, 11, 0.15);
            padding: 3px 10px;
            border-radius: 999px;
        }

        .float-plus {
            position: absolute;
            font-size: 0.95rem;
            font-weight: 900;
            color: var(--green);
            text-shadow: 0 2px 10px rgba(0, 255, 135, 0.55);
            pointer-events: none;
            animation: floatUp 0.85s ease-out forwards;
        }

        .progress-wrap {
            width: 100%;
            margin-top: 8px;
        }

        .progress-labels {
            display: flex;
            justify-content: space-between;
            font-size: 0.74rem;
            color: var(--text-sub);
            margin-bottom: 6px;
        }

        .progress-track {
            width: 100%;
            height: 10px;
            border-radius: 999px;
            background: #070913;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--gold), var(--green));
            transition: width 0.25s ease;
        }

        /* 5-Level Referral Bonus */
        .ref-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .ref-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px 16px;
            text-align: center;
            transition: transform 0.2s, border-color 0.2s;
        }

        .ref-card:hover {
            transform: translateY(-4px);
            border-color: var(--border-gold);
        }

        .ref-lvl {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 800;
            color: var(--gold);
            background: rgba(245, 197, 24, 0.12);
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .ref-pct {
            font-size: 1.9rem;
            font-weight: 900;
            color: var(--green);
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .ref-desc {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Marketing & Tokenomics Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .feat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
        }

        .feat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(245, 197, 24, 0.12);
            border: 1px solid var(--border-gold);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 14px;
        }

        .feat-card h4 {
            font-size: 1rem;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .feat-card p {
            font-size: 0.82rem;
            color: var(--text-sub);
        }

        /* Marketing Share Kit */
        .mkt-box {
            background: linear-gradient(135deg, rgba(245, 197, 24, 0.09), rgba(12, 15, 29, 0.95));
            border: 1px solid var(--border-gold);
            border-radius: 24px;
            padding: 28px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 24px;
            align-items: center;
        }

        .pitch-box {
            background: #070913;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px;
            font-size: 0.8rem;
            color: var(--text-sub);
            margin-bottom: 12px;
        }

        .share-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Roadmap */
        .roadmap-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .road-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
        }

        .road-phase {
            font-size: 0.72rem;
            font-weight: 800;
            color: var(--blue);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
        }

        .road-card h4 {
            font-size: 0.96rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .road-card ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 0.78rem;
            color: var(--text-sub);
        }

        .road-card ul li::before {
            content: '• ';
            color: var(--gold);
            font-weight: 900;
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--border);
            padding: 28px 0 40px;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes floatUp {
            0% { opacity: 1; transform: translateY(0) scale(1); }
            100% { opacity: 0; transform: translateY(-64px) scale(1.15); }
        }

        @media (max-width: 960px) {
            .hero-grid,
            .arena-grid,
            .mkt-box {
                grid-template-columns: 1fr;
            }
            .ref-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .features-grid {
                grid-template-columns: 1fr 1fr;
            }
            .roadmap-grid {
                grid-template-columns: 1fr 1fr;
            }
            .nav-links {
                display: none;
            }
        }

        @media (max-width: 560px) {
            .hero-metrics,
            .tier-pills,
            .features-grid,
            .roadmap-grid,
            .ref-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bg-glow"></div>

    <!-- Top Promo Ticker -->
    <div class="promo-bar">
        <span class="badge-live">Pre-Listing</span>
        WSR Coin on BNB Smart Chain (BEP-20) — Invest with USDT, Tap to Mine Daily Profit &amp; Earn 5-Level Referral Rewards!
    </div>

    <!-- Navbar -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="#" class="brand">
                <div class="brand-coin">WSR</div>
                <div class="brand-text">
                    <strong>WSR COIN</strong>
                    <small>BNB SMART CHAIN</small>
                </div>
            </a>

            <nav class="nav-links">
                <a href="#mine-arena">USDT &amp; Tap Mine</a>
                <a href="#referrals">5-Level Bonus</a>
                <a href="#marketing">Market WSR</a>
                <a href="#roadmap">Roadmap</a>
            </nav>

            <div class="nav-actions">
                <a href="/login" class="btn-outline">Login</a>
                <a href="/register" class="btn-gold"><i class="bx bx-rocket"></i> Get WSR Now</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="chain-pill">
                    <i class="bx bx-coin-stack"></i>
                    BNB Chain (BEP-20) &bull; Not Yet Listed &bull; Early Access
                </div>
                <h1>
                    Invest USDT. Tap to Mine <span class="grad">WSR Coin</span> Every Day.
                </h1>
                <p class="lead">
                    Secure WSR before public DEX/CEX listing. Activate your USDT package, tap the center mining circle daily to claim your WSR profit, and build passive income across a 5-level referral network.
                </p>
                <div class="hero-cta">
                    <a href="#mine-arena" class="btn-gold"><i class="bx bx-pointer"></i> Try Tap-to-Mine Demo</a>
                    <a href="#marketing" class="btn-outline"><i class="bx bx-share-alt"></i> Promote &amp; Market WSR</a>
                </div>
                <div class="hero-metrics">
                    <div class="metric-box">
                        <div class="m-val">1.5% – 3.0%</div>
                        <div class="m-lbl">Daily Mining Profit</div>
                    </div>
                    <div class="metric-box">
                        <div class="m-val">5 Levels</div>
                        <div class="m-lbl">Referral Bonus Depth</div>
                    </div>
                    <div class="metric-box">
                        <div class="m-val">BEP-20</div>
                        <div class="m-lbl">BNB Smart Chain</div>
                    </div>
                </div>
            </div>

            <!-- Pre-Listing Card -->
            <div class="presale-card">
                <div class="presale-head">
                    <h3>WSR Pre-Listing Phase 1</h3>
                    <span class="status-tag">OPEN NOW</span>
                </div>

                <div class="countdown-grid">
                    <div class="cd-box"><strong id="cd-days">14</strong><span>Days</span></div>
                    <div class="cd-box"><strong id="cd-hours">08</strong><span>Hours</span></div>
                    <div class="cd-box"><strong id="cd-mins">42</strong><span>Mins</span></div>
                    <div class="cd-box"><strong id="cd-secs">19</strong><span>Secs</span></div>
                </div>

                <div class="info-list">
                    <div class="info-row"><span>Token Name / Symbol</span><strong>WSR Coin (WSR)</strong></div>
                    <div class="info-row"><span>Network</span><strong>BNB Smart Chain (BEP-20)</strong></div>
                    <div class="info-row"><span>Pre-Listing Price</span><strong style="color:var(--gold-bright);">1 WSR = $0.05 USDT</strong></div>
                    <div class="info-row"><span>Target Listing Price</span><strong style="color:var(--green);">$0.25 USDT (5x)</strong></div>
                    <div class="info-row"><span>Investment Currency</span><strong>USDT (BEP-20)</strong></div>
                </div>

                <div class="contract-pill">
                    <code id="contract-addr">0xWSR0000BNBCHAINPRELISTING777BEP20</code>
                    <button type="button" class="copy-mini" onclick="copyText('contract-addr', this)">Copy</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Invest USDT & Center Tap-to-Mine Section -->
    <section class="section" id="mine-arena">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Interactive Mining Console</span>
                <h2>Invest USDT &amp; Tap the Center Circle to Mine WSR</h2>
                <p>Choose your USDT investment amount to preview daily WSR mining rewards, then tap the glowing center circle to mine your daily coin profit.</p>
            </div>

            <div class="arena-grid">
                <!-- Left: USDT Investment Calculator -->
                <div class="card-panel">
                    <div class="panel-title"><i class="bx bx-dollar-circle"></i> Step 1: Invest with USDT</div>
                    <p class="panel-sub">Select a quick package or enter a custom USDT amount to activate your daily mining power.</p>

                    <div class="tier-pills">
                        <button type="button" class="tier-btn" onclick="setUsdt(50, this)">$50</button>
                        <button type="button" class="tier-btn active" onclick="setUsdt(100, this)">$100</button>
                        <button type="button" class="tier-btn" onclick="setUsdt(500, this)">$500</button>
                        <button type="button" class="tier-btn" onclick="setUsdt(1000, this)">$1,000</button>
                    </div>

                    <div class="input-group">
                        <label for="usdt-amount">Investment Amount (USDT)</label>
                        <div class="usdt-input-wrap">
                            <input type="number" id="usdt-amount" value="100" min="10" step="10" oninput="recalcMining()" />
                            <span class="usdt-badge">USDT BEP-20</span>
                        </div>
                    </div>

                    <div class="calc-summary">
                        <div class="calc-item">
                            <small>Daily Profit Rate</small>
                            <strong id="calc-rate">2.0% / day</strong>
                        </div>
                        <div class="calc-item">
                            <small>Daily USDT Value</small>
                            <strong id="calc-daily-usdt">$2.00 USDT</strong>
                        </div>
                        <div class="calc-item">
                            <small>Daily Mined Coins</small>
                            <strong class="gold-val" id="calc-daily-wsr">40.00 WSR</strong>
                        </div>
                        <div class="calc-item">
                            <small>30-Day WSR Yield</small>
                            <strong class="gold-val" id="calc-monthly-wsr">1,200 WSR</strong>
                        </div>
                    </div>

                    <a href="/register" class="btn-gold" style="width:100%;">
                        <i class="bx bx-wallet"></i> Activate USDT Mining Plan
                    </a>
                </div>

                <!-- Right: Center Tap-to-Mine Circle -->
                <div class="card-panel mining-console">
                    <div class="mining-stats-top">
                        <div class="mini-stat">
                            <small>Mined Today</small>
                            <strong id="mined-today" style="color:var(--green);">0.00 WSR</strong>
                        </div>
                        <div class="mini-stat">
                            <small>Daily Cap</small>
                            <strong id="daily-cap" style="color:var(--gold-bright);">40.00 WSR</strong>
                        </div>
                        <div class="mini-stat">
                            <small>Total Taps</small>
                            <strong id="tap-count">0</strong>
                        </div>
                    </div>

                    <div class="tap-stage" id="tap-stage">
                        <div class="tap-ring"></div>
                        <button type="button" class="tap-circle-btn" id="tap-btn" onclick="tapMine(event)">
                            <span class="coin-sym">WSR</span>
                            <span class="tap-lbl">Tap to Mine</span>
                        </button>
                    </div>

                    <div class="progress-wrap">
                        <div class="progress-labels">
                            <span>Daily Mining Progress</span>
                            <span id="progress-pct">0%</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" id="progress-fill"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5-Level Referral Bonus -->
    <section class="section" id="referrals">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Community Growth Engine</span>
                <h2>5-Level Referral Bonus Structure</h2>
                <p>Invite friends to invest USDT and mine WSR. Earn instant multi-level commissions across 5 generations.</p>
            </div>

            <div class="ref-grid">
                <div class="ref-card">
                    <span class="ref-lvl">LEVEL 1</span>
                    <div class="ref-pct">10%</div>
                    <div class="ref-desc">Direct referrals you personally invite</div>
                </div>
                <div class="ref-card">
                    <span class="ref-lvl">LEVEL 2</span>
                    <div class="ref-pct">5%</div>
                    <div class="ref-desc">Team members invited by Level 1</div>
                </div>
                <div class="ref-card">
                    <span class="ref-lvl">LEVEL 3</span>
                    <div class="ref-pct">3%</div>
                    <div class="ref-desc">Third-tier network expansion bonus</div>
                </div>
                <div class="ref-card">
                    <span class="ref-lvl">LEVEL 4</span>
                    <div class="ref-pct">2%</div>
                    <div class="ref-desc">Fourth-tier community mining reward</div>
                </div>
                <div class="ref-card">
                    <span class="ref-lvl">LEVEL 5</span>
                    <div class="ref-pct">1%</div>
                    <div class="ref-desc">Deep network passive bonus</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features to Market WSR Coin -->
    <section class="section" id="marketing">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Marketing &amp; Growth Toolkit</span>
                <h2>Built-In Features to Market WSR Coin</h2>
                <p>Everything needed to attract early adopters, grow viral referrals, and build pre-listing demand on BNB Chain.</p>
            </div>

            <div class="features-grid" style="margin-bottom: 24px;">
                <div class="feat-card">
                    <div class="feat-icon"><i class="bx bx-trending-up"></i></div>
                    <h4>Pre-Listing Price Advantage</h4>
                    <p>Early USDT investors mine WSR at $0.05 before public PancakeSwap &amp; CEX listing at a $0.25 target.</p>
                </div>
                <div class="feat-card">
                    <div class="feat-icon"><i class="bx bx-bolt-circle"></i></div>
                    <h4>Daily Tap-to-Mine Retention</h4>
                    <p>Gamified center tap button keeps users returning every 24 hours to claim daily WSR profit.</p>
                </div>
                <div class="feat-card">
                    <div class="feat-icon"><i class="bx bx-network-chart"></i></div>
                    <h4>Viral 5-Level Referral Loop</h4>
                    <p>Up to 21% total network rewards incentivize promoters, leaders, and influencers to market WSR.</p>
                </div>
                <div class="feat-card">
                    <div class="feat-icon"><i class="bx bx-shield-quarter"></i></div>
                    <h4>BNB Chain Low Gas &amp; Speed</h4>
                    <p>Built on BEP-20 for fast confirmations, minimal fees, and seamless USDT deposits &amp; withdrawals.</p>
                </div>
                <div class="feat-card">
                    <div class="feat-icon"><i class="bx bx-flame"></i></div>
                    <h4>Deflationary Supply &amp; Burn</h4>
                    <p>Fixed total supply with scheduled token burns and liquidity lock upon public exchange launch.</p>
                </div>
                <div class="feat-card">
                    <div class="feat-icon"><i class="bx bx-megaphone"></i></div>
                    <h4>Ready-to-Share Promo Kit</h4>
                    <p>Instant promo pitch and social share links below so anyone can market WSR in one click.</p>
                </div>
            </div>

            <!-- Share & Promote Box -->
            <div class="mkt-box">
                <div>
                    <h3 style="font-size:1.25rem;font-weight:800;margin-bottom:8px;">Promote WSR &amp; Earn 5-Level Bonuses</h3>
                    <p style="font-size:0.86rem;color:var(--text-sub);margin-bottom:14px;">
                        Copy this ready-made promotional message or share directly on Telegram, WhatsApp, and X to grow your WSR team.
                    </p>
                    <div class="share-row">
                        <a id="share-tg" target="_blank" rel="noopener" class="btn-outline"><i class="bx bxl-telegram"></i> Share on Telegram</a>
                        <a id="share-wa" target="_blank" rel="noopener" class="btn-outline"><i class="bx bxl-whatsapp"></i> Share on WhatsApp</a>
                        <a id="share-x" target="_blank" rel="noopener" class="btn-outline"><i class="bx bxl-twitter"></i> Post on X</a>
                    </div>
                </div>
                <div>
                    <div class="pitch-box" id="promo-pitch">
                        🚀 Get WSR Coin on BNB Chain BEFORE public listing! Invest with USDT, tap the center button daily to mine WSR profit, and earn 5-Level Referral Bonuses (10% / 5% / 3% / 2% / 1%). Join early now!
                    </div>
                    <button type="button" class="btn-gold" style="width:100%;" onclick="copyText('promo-pitch', this)">
                        <i class="bx bx-copy"></i> Copy Marketing Message
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Roadmap -->
    <section class="section" id="roadmap">
        <div class="container">
            <div class="section-head">
                <span class="section-kicker">Launch Timeline</span>
                <h2>WSR Coin Roadmap</h2>
                <p>From early-bird USDT mining to public BNB Chain DEX &amp; global exchange listings.</p>
            </div>

            <div class="roadmap-grid">
                <div class="road-card">
                    <div class="road-phase">Phase 1 &bull; Live</div>
                    <h4>Pre-Listing &amp; Tap Mining</h4>
                    <ul>
                        <li>BEP-20 smart contract deployment</li>
                        <li>USDT investment packages live</li>
                        <li>Daily center Tap-to-Mine launch</li>
                        <li>5-Level referral bonus activation</li>
                    </ul>
                </div>
                <div class="road-card">
                    <div class="road-phase">Phase 2</div>
                    <h4>Global Marketing Push</h4>
                    <ul>
                        <li>Influencer &amp; community campaigns</li>
                        <li>50,000+ WSR miners milestone</li>
                        <li>Leaderboards &amp; promoter rewards</li>
                        <li>Smart contract security audit</li>
                    </ul>
                </div>
                <div class="road-card">
                    <div class="road-phase">Phase 3</div>
                    <h4>PancakeSwap Listing</h4>
                    <ul>
                        <li>WSR/USDT liquidity pool launch</li>
                        <li>CoinGecko &amp; CoinMarketCap listing</li>
                        <li>Locked liquidity &amp; burn event</li>
                        <li>Open market trading enabled</li>
                    </ul>
                </div>
                <div class="road-card">
                    <div class="road-phase">Phase 4</div>
                    <h4>CEX &amp; Ecosystem</h4>
                    <ul>
                        <li>Tier-2 &amp; Tier-1 CEX listings</li>
                        <li>WSR staking &amp; merchant utility</li>
                        <li>Cross-chain bridge expansion</li>
                        <li>Mobile mining app release</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} WSR Coin &bull; BNB Smart Chain (BEP-20) Pre-Listing Portal. All rights reserved.</p>
        </div>
    </footer>

    <script>
        var wsrPrice = 0.05;
        var dailyCapWsr = 40;
        var minedTodayWsr = 0;
        var tapCount = 0;

        function setUsdt(amount, btn) {
            document.getElementById('usdt-amount').value = amount;
            var buttons = document.querySelectorAll('.tier-btn');
            buttons.forEach(function (b) { b.classList.remove('active'); });
            if (btn) btn.classList.add('active');
            recalcMining();
        }

        function recalcMining() {
            var usdt = parseFloat(document.getElementById('usdt-amount').value) || 0;
            if (usdt < 0) usdt = 0;

            var rate = usdt >= 1000 ? 0.03 : (usdt >= 500 ? 0.025 : 0.02);
            var dailyUsdt = usdt * rate;
            dailyCapWsr = dailyUsdt / wsrPrice;
            var monthlyWsr = dailyCapWsr * 30;

            document.getElementById('calc-rate').textContent = (rate * 100).toFixed(1) + '% / day';
            document.getElementById('calc-daily-usdt').textContent = '$' + dailyUsdt.toFixed(2) + ' USDT';
            document.getElementById('calc-daily-wsr').textContent = dailyCapWsr.toFixed(2) + ' WSR';
            document.getElementById('calc-monthly-wsr').textContent = monthlyWsr.toLocaleString(undefined, { maximumFractionDigits: 0 }) + ' WSR';
            document.getElementById('daily-cap').textContent = dailyCapWsr.toFixed(2) + ' WSR';

            if (minedTodayWsr > dailyCapWsr) {
                minedTodayWsr = dailyCapWsr;
            }
            updateProgress();
        }

        function tapMine(event) {
            if (dailyCapWsr <= 0) return;

            var perTap = Math.max(dailyCapWsr / 20, 0.25);
            if (minedTodayWsr >= dailyCapWsr) {
                minedTodayWsr = 0;
                tapCount = 0;
            }

            var added = Math.min(perTap, dailyCapWsr - minedTodayWsr);
            minedTodayWsr += added;
            tapCount += 1;

            document.getElementById('mined-today').textContent = minedTodayWsr.toFixed(2) + ' WSR';
            document.getElementById('tap-count').textContent = tapCount;
            updateProgress();

            spawnFloatPlus(added, event);
        }

        function updateProgress() {
            var pct = dailyCapWsr > 0 ? Math.min((minedTodayWsr / dailyCapWsr) * 100, 100) : 0;
            document.getElementById('progress-fill').style.width = pct.toFixed(0) + '%';
            document.getElementById('progress-pct').textContent = pct.toFixed(0) + '%';
            document.getElementById('mined-today').textContent = minedTodayWsr.toFixed(2) + ' WSR';
        }

        function spawnFloatPlus(amount, event) {
            var stage = document.getElementById('tap-stage');
            var rect = stage.getBoundingClientRect();
            var el = document.createElement('span');
            el.className = 'float-plus';
            el.textContent = '+' + amount.toFixed(2) + ' WSR';

            var x = event && event.clientX ? (event.clientX - rect.left - 24) : 80;
            var y = event && event.clientY ? (event.clientY - rect.top - 16) : 70;
            el.style.left = x + 'px';
            el.style.top = y + 'px';

            stage.appendChild(el);
            setTimeout(function () {
                if (el.parentNode) el.parentNode.removeChild(el);
            }, 850);
        }

        function copyText(elementId, btn) {
            var text = document.getElementById(elementId).innerText.trim();
            navigator.clipboard.writeText(text).then(function () {
                var original = btn.innerHTML;
                btn.innerHTML = 'Copied!';
                setTimeout(function () { btn.innerHTML = original; }, 1400);
            });
        }

        // Social share links
        (function initShareLinks() {
            var pitch = encodeURIComponent(document.getElementById('promo-pitch').innerText.trim() + ' ' + window.location.href);
            var url = encodeURIComponent(window.location.href);
            document.getElementById('share-tg').href = 'https://t.me/share/url?url=' + url + '&text=' + pitch;
            document.getElementById('share-wa').href = 'https://wa.me/?text=' + pitch;
            document.getElementById('share-x').href = 'https://twitter.com/intent/tweet?text=' + pitch;
        })();

        // Simple live countdown ticker
        (function initCountdown() {
            var target = Date.now() + (14 * 86400 + 8 * 3600 + 42 * 60 + 19) * 1000;
            setInterval(function () {
                var diff = Math.max(0, target - Date.now());
                var d = Math.floor(diff / 86400000);
                var h = Math.floor((diff % 86400000) / 3600000);
                var m = Math.floor((diff % 3600000) / 60000);
                var s = Math.floor((diff % 60000) / 1000);
                document.getElementById('cd-days').textContent = String(d).padStart(2, '0');
                document.getElementById('cd-hours').textContent = String(h).padStart(2, '0');
                document.getElementById('cd-mins').textContent = String(m).padStart(2, '0');
                document.getElementById('cd-secs').textContent = String(s).padStart(2, '0');
            }, 1000);
        })();

        recalcMining();
    </script>
</body>
</html>

