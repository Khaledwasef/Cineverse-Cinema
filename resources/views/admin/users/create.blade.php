@extends('layouts.admin')

@section('title', 'Create User — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       CREATE USER PAGE
    ===================================================== */
    .create-user-page {
        width: 100%;
        padding: 30px 40px;
    }

    /* =====================================================
       PAGE HEADER
    ===================================================== */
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
        padding: 0 15px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: rgba(255,255,255,.035);
        color: #777;
        font-size: 9px;
        font-weight: 600;
        text-decoration: none;
        transition: .25s;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255,255,255,.07);
    }

    /* =====================================================
       LAYOUT & CARDS
    ===================================================== */
    .form-wrapper {
        max-width: 800px; /* مخليها مش بعرض الشاشة كلها عشان الفورم تكون ملمومة وشيك */
    }

    .form-card {
        margin-bottom: 20px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        overflow: hidden;
    }

    .form-card-header {
        min-height: 63px;
        padding: 0 20px;
        display: flex;
        align-items: center;
        gap: 11px;
        border-bottom: 1px solid var(--border);
    }

    .form-card-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 7px;
        color: var(--red);
        background: rgba(229,9,20,.09);
        font-size: 11px;
    }

    .form-card-header h3 { color: #fff; font-size: 12px; font-weight: 700; }
    .form-card-header p { color: #555; font-size: 8px; margin-top: 3px; }
    .form-card-body { padding: 22px; }

    /* =====================================================
       FORM ELEMENTS
    ===================================================== */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group { display: flex; flex-direction: column; gap: 8px; }
    .form-group.full { grid-column: 1 / -1; }

    .form-label { color: #aaa; font-size: 9px; font-weight: 600; }
    .form-label span { color: var(--red); }

    .input-wrapper { position: relative; }

    .input-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #555;
        font-size: 10px;
        pointer-events: none;
    }

    .form-control {
        width: 100%;
        height: 42px;
        padding: 0 13px 0 38px;
        border: 1px solid var(--border);
        border-radius: 7px;
        outline: none;
        background: rgba(255,255,255,.035);
        color: #ddd;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 10px;
        box-sizing: border-box;
        transition: .25s;
    }

    .form-control:focus {
        border-color: rgba(229,9,20,.45);
        background: rgba(255,255,255,.05);
        box-shadow: 0 0 0 3px rgba(229,9,20,.04);
    }

    select.form-control option { background: #111; color: #fff; }

    .has-error { border-color: #ef4444 !important; }
    .input-error { color: #ef4444; font-size: 8px; }

    /* =====================================================
       ACTIONS
    ===================================================== */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 20px;
        border-top: 1px solid var(--border);
        background: rgba(255,255,255,.015);
    }

    .cancel-btn, .save-btn {
        height: 40px;
        padding: 0 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        font-size: 9px;
        font-weight: 700;
        transition: .25s;
        cursor: pointer;
    }

    .cancel-btn {
        border: 1px solid var(--border);
        background: transparent;
        color: #777;
        text-decoration: none;
    }

    .cancel-btn:hover { color: #fff; background: rgba(255,255,255,.05); }

    .save-btn {
        border: none;
        background: var(--red);
        color: #fff;
        box-shadow: 0 8px 20px rgba(229,9,20,.15);
    }

    .save-btn:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
    }

    @media(max-width: 650px) {
        .form-grid { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: flex-start; }
        .back-btn { width: 100%; justify-content: center; }
    }
</style>

<div class="create-user-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>Add New User</h2>
            <p>Create a new account and assign a role</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Users
        </a>
    </div>

    <div class="form-wrapper">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            {{-- PERSONAL INFORMATION CARD --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <div>
                        <h3>Personal Information</h3>
                        <p>Basic details about the user</p>
                    </div>
                </div>

                <div class="form-card-body">
                    <div class="form-grid">

                        {{-- FULL NAME --}}
                        <div class="form-group full">
                            <label class="form-label">Full Name <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-user input-icon"></i>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') has-error @enderror" placeholder="e.g. John Doe" required>
                            </div>
                            @error('name') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        {{-- EMAIL ADDRESS --}}
                        <div class="form-group full">
                            <label class="form-label">Email Address <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-envelope input-icon"></i>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') has-error @enderror" placeholder="e.g. john@cineverse.com" required>
                            </div>
                            @error('email') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- ROLE & SECURITY CARD --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3>Role & Security</h3>
                        <p>Set permissions and account password</p>
                    </div>
                </div>

                <div class="form-card-body">
                    <div class="form-grid">

                        {{-- ROLE --}}
                        <div class="form-group full">
                            <label class="form-label">Account Role <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-user-tag input-icon"></i>
                                <select name="role" class="form-control @error('role') has-error @enderror" required>
                                    <option value="" disabled selected>Select a role...</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Full Access)</option>
                                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff (POS & Bookings Only)</option>
                                    <option value="visitor" {{ old('role') == 'visitor' ? 'selected' : '' }}>Visitor (Regular Customer)</option>
                                </select>
                            </div>
                            @error('role') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="form-group">
                            <label class="form-label">Password <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-lock input-icon"></i>
                                <input type="password" name="password" class="form-control @error('password') has-error @enderror" placeholder="Min. 8 characters" required>
                            </div>
                            @error('password') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        {{-- CONFIRM PASSWORD --}}
                        <div class="form-group">
                            <label class="form-label">Confirm Password <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-lock input-icon"></i>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Re-type password" required>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- SUBMIT ACTIONS --}}
                <div class="form-actions">
                    <a href="{{ route('admin.users.index') }}" class="cancel-btn">Cancel</a>
                    <button type="submit" class="save-btn">
                        <i class="fa-solid fa-user-check"></i> Create User
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@endsection

