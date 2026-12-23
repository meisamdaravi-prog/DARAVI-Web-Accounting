@extends('layouts.app')

@section('title', 'داشبورد | DARAVI')

@section('content')

<div class="page-heading">
    <h1>داشبورد مدیریتی</h1>
    <p>نمای کلی وضعیت مالی و عملیاتی مجموعه</p>
    <div id="vue-status"></div>
</div>

<style>
    .welcome-panel {
        padding: 24px;
        margin-bottom: 24px;
        border-radius: 14px;
        background: var(--primary-soft);
        border: 1px solid var(--border);
    }

    .welcome-panel h2 {
        margin: 0 0 10px;
        font-size: 19px;
    }

    .welcome-panel p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        padding: 20px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 13px;
        min-width: 0;
    }

    .stat-label {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 15px;
    }

    .stat-value {
        font-size: 21px;
        font-weight: bold;
        margin-bottom: 10px;
        overflow-wrap: anywhere;
    }

    .stat-note {
        color: var(--muted);
        font-size: 11px;
    }

    .dashboard-columns {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 18px;
    }

    .section-title {
        font-size: 15px;
        font-weight: bold;
        margin: 0 0 20px;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        color: var(--text);
        text-decoration: none;
        font-size: 13px;
        transition: .2s;
    }

    .quick-action:hover {
        background: var(--primary-soft);
    }

    .quick-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: var(--primary-soft);
        font-size: 18px;
    }

    .activity-empty {
        padding: 25px 10px;
        text-align: center;
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
    }

    .system-status {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 20px;
        padding: 12px;
        border-radius: 9px;
        background: var(--bg);
        font-size: 12px;
    }

    .status-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #27ae60;
    }

    @media (max-width: 1100px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .dashboard-columns {
            grid-template-columns: 1fr;
        }

        .stat-value {
            font-size: 17px;
        }
    }
</style>

<div class="welcome-panel">
    <h2>به سامانه حسابداری DARAVI خوش آمدید</h2>
    <p>
        مدیریت یکپارچه امور مالی، خرید، فروش، انبار و عملیات مجموعه
        از طریق یک سامانه متمرکز.
    </p>
</div>

<div class="dashboard-grid">

    <div class="stat-card">
        <div class="stat-label">موجودی صندوق</div>
        <div class="stat-value">۰ ریال</div>
        <div class="stat-note">مجموع موجودی نقدی</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">مطالبات از مشتریان</div>
        <div class="stat-value">۰ ریال</div>
        <div class="stat-note">مانده حساب مشتریان</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">بدهی به تأمین‌کنندگان</div>
        <div class="stat-value">۰ ریال</div>
        <div class="stat-note">مانده حساب تأمین‌کنندگان</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">فروش امروز</div>
        <div class="stat-value">۰ ریال</div>
        <div class="stat-note">جمع فروش روز جاری</div>
    </div>

</div>

<div class="dashboard-columns">

    <section class="content-card">
        <h3 class="section-title">دسترسی سریع</h3>

        <div class="quick-actions">

            <a href="#" class="quick-action">
                <span class="quick-icon">＋</span>
                <span>ثبت فاکتور فروش</span>
            </a>

            <a href="#" class="quick-action">
                <span class="quick-icon">▤</span>
                <span>ثبت فاکتور خرید</span>
            </a>

            <a href="#" class="quick-action">
                <span class="quick-icon">⇩</span>
                <span>ثبت دریافت وجه</span>
            </a>

            <a href="#" class="quick-action">
                <span class="quick-icon">⇧</span>
                <span>ثبت پرداخت وجه</span>
            </a>

            <a href="#" class="quick-action">
                <span class="quick-icon">▦</span>
                <span>مدیریت کالا و انبار</span>
            </a>

            <a href="#" class="quick-action">
                <span class="quick-icon">♙</span>
                <span>مدیریت اشخاص</span>
            </a>

        </div>
    </section>

    <section class="content-card">
        <h3 class="section-title">آخرین فعالیت‌ها</h3>

        <div class="activity-empty">
            <div style="font-size:30px; margin-bottom:10px;">▤</div>
            هنوز فعالیتی برای نمایش ثبت نشده است.
        </div>

        <div class="system-status">
            <span class="status-dot"></span>
            <span>قالب اولیه سامانه آماده است.</span>
        </div>
    </section>

</div>

@endsection
