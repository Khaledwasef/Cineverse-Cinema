@extends('layouts.admin')

@section('title', 'User Profile — CINEVERSE')

@section('content')

<style>
    .user-show-page {
        width: 100%;
        padding: 30px 40px;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 28px;
    }

    .page-header-left h2 {
        font-family: 'Playfair Display', 'Cairo', serif;
        font-size: 30px;
        margin-bottom: 6px;
        color: #fff;
    }

    .page-header-left p {
        color: #666;
        font-size: 10px;
    }

    .back-btn {
        height: 40px;
        padding: 0 17px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 7px;
        background: rgba(255, 255, 255, .04);
        border: 1px solid var(--border);
        color: #aaa;
        font-size: 9px;
        font-weight: 700;
        text-decoration: none;
        transition: .25s;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .08);
    }

    .profile-card {
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--surface);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .profile-cover {
        height: 120px;
        background: linear-gradient(90deg, rgba(229, 9, 20, .9), rgba(80, 0, 8, .85));
        position: relative;
    }

    .profile-body {
        padding: 0 30px 30px;
        display: flex;
        gap: 28px;
        align-items: flex-end;
        position: relative;
    }

    .profile-avatar {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        border: 4px solid var(--surface);
        margin-top: -46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1a1a1a;
        color: var(--red);
        font-size: 28px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .profile-info {
        flex: 1;
        padding-bottom: 6px;
    }

    .profile-info h3 {
        color: #fff;
        font-size: 20px;
        margin-bottom: 6px;
    }

    .profile-info p {
        color: #666;
        font-size: 10px;
    }

    .profile-meta {
        display: flex;
        gap: 14px;
        padding-bottom: 8px;
        flex-wrap: wrap;
    }

    .role-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 8px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-transform: uppercase;
    }

    .role-admin { color: #c084fc; background: rgba(192, 132, 252, .1); border: 1px solid rgba(192, 132, 252, .2); }
    .role-staff { color: #60a5fa; background: rgba(59, 130, 246, .1); border: 1px solid rgba(59, 130, 246, .2); }
    .role-visitor { color: #9ca3af; background: rgba(255, 255, 255, .05); border: 1px solid rgba(255, 255, 255, .1); }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .stat-card {
        padding: 20px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
    }

    .stat-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: var(--red);
        background: rgba(229, 9, 20, .1);
        font-size: 12px;
        margin-bottom: 12px;
    }

    .stat-card h3 {
        color: #fff;
        font-size: 22px;
        margin-bottom: 4px;
    }

    .stat-card p {
        color: #555;
        font-size: 9px;
    }

    .detail-card {
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        overflow: hidden;
    }

    .detail-header {
        min-height: 60px;
        padding: 0 20px;
        display: flex;
        align-items: center;
        gap: 11px;
        border-bottom: 1px solid var(--border);
    }

    .detail-header-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        color: var(--red);
        background: rgba(229, 9, 20, .09);
        font-size: 11px;
    }

    .detail-header h3 {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .detail-body {
        padding: 20px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .detail-field .label {
        color: #555;
        font-size: 8px;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 6px;
    }

    .detail-field .value {
        color: #ddd;
        font-size: 11px;
    }

    @media(max-width: 900px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .profile-body { flex-direction: column; align-items: flex-start; }
        .detail-body { grid-template-columns: 1fr; }
    }
</style>

<div class="user-show-page">

    <div class="page-header">
        <div class="page-header-left">
            <h2>User Profile</h2>
            <p>Detailed information about {{ $user->name }}</p>
        </div>
        <a href="{{ route('admin.users.edit', $user) }}" class="back-btn">
            <i class="fa-solid fa-pen"></i> Edit User
        </a>
    </div>

    {{-- PROFILE CARD --}}
    <div class="profile-card">
        <div class="profile-cover"></div>
        <div class="profile-body">
            @php
                $words = explode(' ', $user->name);
                $initials = count($words) >= 2
                    ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                    : strtoupper(substr($user->name, 0, 2));
            @endphp
            <div class="profile-avatar">{{ $initials }}</div>
            <div class="profile-info">
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
            </div>
            <div class="profile-meta">
                @if($user->role === 'admin')
                    <span class="role-badge role-admin"><i class="fa-solid fa-crown"></i> Admin</span>
                @elseif($user->role === 'staff')
                    <span class="role-badge role-staff"><i class="fa-solid fa-user-tie"></i> Staff</span>
                @else
                    <span class="role-badge role-visitor"><i class="fa-solid fa-user"></i> Visitor</span>
                @endif
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-ticket"></i></div>
            <h3>{{ $user->bookings()->count() }}</h3>
            <p>Total Bookings</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            <h3>{{ $user->bookings()->where('status', 'confirmed')->count() }}</h3>
            <p>Confirmed Bookings</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
            <h3>{{ number_format($user->bookings()->where('status', 'confirmed')->sum('total_price'), 2) }} <small style="color:#555; font-size:9px;">EGP</small></h3>
            <p>Total Spent</p>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-heart"></i></div>
            <h3>{{ $user->watchlists()->count() }}</h3>
            <p>Watchlist Items</p>
        </div>
    </div>

    {{-- DETAILS --}}
    <div class="detail-card">
        <div class="detail-header">
            <div class="detail-header-icon"><i class="fa-solid fa-circle-info"></i></div>
            <h3>Account Details</h3>
        </div>
        <div class="detail-body">
            <div class="detail-field">
                <div class="label">Full Name</div>
                <div class="value">{{ $user->name }}</div>
            </div>
            <div class="detail-field">
                <div class="label">Email Address</div>
                <div class="value">{{ $user->email }}</div>
            </div>
            <div class="detail-field">
                <div class="label">Role</div>
                <div class="value" style="text-transform: capitalize;">{{ $user->role }}</div>
            </div>
            <div class="detail-field">
                <div class="label">Member Since</div>
                <div class="value">{{ $user->created_at->format('d M, Y') }}</div>
            </div>
            <div class="detail-field">
                <div class="label">Last Updated</div>
                <div class="value">{{ $user->updated_at->format('d M, Y H:i') }}</div>
            </div>
            <div class="detail-field">
                <div class="label">Email Verified</div>
                <div class="value">
                    @if($user->email_verified_at)
                        <span style="color:#22c55e;">Verified</span>
                    @else
                        <span style="color:#f59e0b;">Not Verified</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
