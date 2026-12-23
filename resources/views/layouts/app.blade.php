<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="cream">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'DARAVI | سیستم حسابداری')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            font-family: Tahoma, Arial, sans-serif;
        }

        html[data-theme="cream"] {
            --bg: #f5f0e6;
            --surface: #fffdf8;
            --sidebar: #eee5d5;
            --text: #292820;
            --muted: #777366;
            --border: #e4dccd;
            --primary: #8b6a3e;
            --primary-soft: #eadcc5;
        }

        html[data-theme="dark"] {
            --bg: #20242b;
            --surface: #292e37;
            --sidebar: #252a32;
            --text: #f1f3f5;
            --muted: #a7adb7;
            --border: #3b424d;
            --primary: #8fa9d8;
            --primary-soft: #35435c;
        }

        html[data-theme="light-blue"] {
            --bg: #edf5fb;
            --surface: #ffffff;
            --sidebar: #e0edf7;
            --text: #263746;
            --muted: #718394;
            --border: #d7e5ef;
            --primary: #347eae;
            --primary-soft: #dcecf7;
        }

        html[data-theme="carbon-blue"] {
            --bg: #101923;
            --surface: #192532;
            --sidebar: #15212d;
            --text: #edf4fa;
            --muted: #91a2b3;
            --border: #2b3b4b;
            --primary: #55a9d8;
            --primary-soft: #203d52;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: Tahoma, Arial, sans-serif;
            transition: background .2s, color .2s;
        }

        button, input, select {
            font: inherit;
        }

        .app-shell {
            min-height: 100vh;
        }

        .app-header {
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: .5px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 20px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .theme-select {
            padding: 9px 12px;
            color: var(--text);
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 9px;
            cursor: pointer;
        }

        .user-chip {
            padding: 9px 14px;
            border-radius: 9px;
            background: var(--primary-soft);
            color: var(--text);
            font-size: 13px;
        }

        .app-body {
            display: flex;
            min-height: calc(100vh - 68px);
        }

        .app-sidebar {
            width: 250px;
            flex-shrink: 0;
            padding: 22px 14px;
            background: var(--sidebar);
            border-left: 1px solid var(--border);
        }

        .sidebar-caption {
            padding: 0 12px;
            margin: 10px 0 12px;
            color: var(--muted);
            font-size: 11px;
            font-weight: bold;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: var(--text);
            text-decoration: none;
            font-size: 13px;
            transition: background .2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--primary-soft);
        }

        .sidebar-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .app-main {
            flex: 1;
            min-width: 0;
            padding: 28px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .content-card {
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .app-footer {
            padding: 16px 24px;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
            border-top: 1px solid var(--border);
        }

        @media (max-width: 768px) {
            .app-header {
                padding: 0 14px;
            }

            .app-sidebar {
                width: 65px;
                padding: 16px 7px;
            }

            .sidebar-caption,
            .sidebar-link span:not(.sidebar-icon) {
                display: none;
            }

            .sidebar-link {
                justify-content: center;
                padding: 12px 5px;
            }

            .app-main {
                padding: 18px 12px;
            }

            .user-chip {
                display: none;
            }
        }
    </style>
</head>

<body>
<div class="app-shell">

    <header class="app-header">
        <div class="brand">
            <div class="brand-mark">D</div>
            <span>DARAVI</span>
        </div>

        <div class="header-actions">
            <select class="theme-select" id="themeSelector" aria-label="انتخاب پوسته">
                <option value="cream">کرم</option>
                <option value="dark">خاکستری تیره</option>
                <option value="light-blue">آبی روشن</option>
                <option value="carbon-blue">آبی کربنی</option>
            </select>

            <div class="user-chip">مدیریت سیستم</div>
        </div>
    </header>

    <div class="app-body">

        <aside class="app-sidebar">
            <div class="sidebar-caption">منوی اصلی</div>

            <a href="#/" class="sidebar-link">
                <span class="sidebar-icon">⌂</span>
                <span>داشبورد</span>
            </a>

            <a href="#/accounting" class="sidebar-link">
                <span class="sidebar-icon">▤</span>
                <span>حسابداری و مالی</span>
            </a>

            <a href="#/payments" class="sidebar-link">
                <span class="sidebar-icon">⇄</span>
                <span>دریافت و پرداخت</span>
            </a>

            <a href="#/sales" class="sidebar-link">
                <span class="sidebar-icon">▣</span>
                <span>فروش</span>
            </a>

            <a href="#/purchases" class="sidebar-link">
                <span class="sidebar-icon">▧</span>
                <span>خرید</span>
            </a>

            <a href="#/inventory" class="sidebar-link">
                <span class="sidebar-icon">▦</span>
                <span>انبار و کالا</span>
            </a>

            <a href="#/contacts" class="sidebar-link">
                <span class="sidebar-icon">♙</span>
                <span>اشخاص</span>
            </a>

            <div class="sidebar-caption">سیستم</div>

            <a href="#/reports" class="sidebar-link">
                <span class="sidebar-icon">▤</span>
                <span>گزارش‌ها</span>
            </a>

            <a href="#/settings" class="sidebar-link">
                <span class="sidebar-icon">⚙</span>
                <span>تنظیمات</span>
            </a>
        </aside>

        <main class="app-main">
            <div id="vue-app"></div>
        </main>

    </div>

    <footer class="app-footer">
        DARAVI Web Accounting System
        <span> | نسخه آزمایشی</span>
    </footer>

</div>

<script>
    const themeSelector = document.getElementById('themeSelector');

    const savedTheme = localStorage.getItem('daravi-theme') || 'cream';

    document.documentElement.setAttribute('data-theme', savedTheme);
    themeSelector.value = savedTheme;

    themeSelector.addEventListener('change', function () {
        document.documentElement.setAttribute('data-theme', this.value);
        localStorage.setItem('daravi-theme', this.value);
    });
</script>

</body>
</html>
