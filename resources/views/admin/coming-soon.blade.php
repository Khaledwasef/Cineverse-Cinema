@extends('layouts.admin')

@section('title', 'Coming Soon — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       COMING SOON PAGE
    ===================================================== */
    .coming-soon-page {
        width: 100%;
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }

    .coming-soon-card {
        max-width: 500px;
        width: 100%;
        text-align: center;
        padding: 50px 40px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: var(--surface);
        position: relative;
        overflow: hidden;
    }

    /* تأثير إضاءة خفيف فوق الكارت */
    .coming-soon-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 150px;
        height: 150px;
        background: var(--red);
        filter: blur(100px);
        opacity: 0.15;
        z-index: 0;
        pointer-events: none;
    }

    .coming-soon-content {
        position: relative;
        z-index: 1;
    }

    .icon-wrapper {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(229, 9, 20, 0.1);
        color: var(--red);
        font-size: 32px;
        border: 1px solid rgba(229, 9, 20, 0.2);

        /* حركة نبض بسيطة للأيقونة */
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(229, 9, 20, 0.2); }
        70% { box-shadow: 0 0 0 15px rgba(229, 9, 20, 0); }
        100% { box-shadow: 0 0 0 0 rgba(229, 9, 20, 0); }
    }

    .coming-soon-title {
        font-family: 'Playfair Display', 'Cairo', serif;
        font-size: 32px;
        color: #fff;
        margin-bottom: 12px;
    }

    .coming-soon-text {
        color: #888;
        font-size: 11px;
        line-height: 1.6;
        margin-bottom: 35px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        height: 45px;
        padding: 0 25px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border);
        color: #ddd;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    .action-btn:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }

    .progress-bar {
        width: 100%;
        height: 4px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        overflow: hidden;
        margin-top: 40px;
    }

    .progress-value {
        height: 100%;
        width: 65%; /* نسبة وهمية للتطوير */
        background: linear-gradient(90deg, var(--red), #ff4d4d);
        border-radius: 10px;
        position: relative;
        overflow: hidden;
    }

    /* لمعة متحركة جوه شريط التقدم */
    .progress-value::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 50%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: loading 2s infinite;
    }

    @keyframes loading {
        100% { left: 200%; }
    }
</style>

<div class="coming-soon-page">
    <div class="coming-soon-card">
        <div class="coming-soon-content">

            <div class="icon-wrapper">
                <i class="fa-solid fa-code"></i>
            </div>

            <h1 class="coming-soon-title">Under Development</h1>

            <p class="coming-soon-text">
                We're currently working hard to bring this feature to life.<br>
                It will be available in the upcoming updates of CINEVERSE.
            </p>

            <a href="{{ route('admin.dashboard') }}" class="action-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Return to Dashboard
            </a>

            <div class="progress-bar">
                <div class="progress-value"></div>
            </div>

        </div>
    </div>
</div>

@endsection

