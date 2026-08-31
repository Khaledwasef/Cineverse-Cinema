@extends('layouts.admin')

@section('title', 'Users Management — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       USERS PAGE
    ===================================================== */
    .users-page {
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

    .add-btn {
        height: 40px;
        padding: 0 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        background: var(--red);
        color: #fff;
        font-size: 9px;
        font-weight: 700;
        text-decoration: none;
        transition: .25s;
        box-shadow: 0 8px 20px rgba(229, 9, 20, .15);
    }

    .add-btn:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
    }

    /* =====================================================
       FILTER CARD
    ===================================================== */
    .filter-card {
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .filter-body {
        padding: 18px;
        display: grid;
        grid-template-columns: 2fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .filter-group { display: flex; flex-direction: column; gap: 7px; }
    .filter-label { color: #777; font-size: 8px; font-weight: 600; }

    .filter-control {
        width: 100%;
        height: 39px;
        padding: 0 12px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: rgba(255, 255, 255, .035);
        color: #ddd;
        outline: none;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 9px;
        transition: .25s;
    }

    .filter-control:focus {
        border-color: rgba(229, 9, 20, .45);
        background: rgba(255, 255, 255, .05);
    }

    select.filter-control option { background: #111; color: #fff; }

    .filter-btn {
        height: 39px;
        padding: 0 17px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: rgba(255, 255, 255, .035);
        color: #aaa;
        font-size: 9px;
        font-weight: 600;
        cursor: pointer;
        transition: .25s;
    }

    .filter-btn:hover { color: #fff; background: rgba(255, 255, 255, .07); }

    /* =====================================================
       TABLE
    ===================================================== */
    .table-card {
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        overflow: hidden;
    }

    .table-header {
        min-height: 62px;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border);
    }

    .table-header-left { display: flex; align-items: center; gap: 11px; }
    .table-icon {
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

    .table-header h3 { color: #fff; font-size: 12px; font-weight: 700; }
    .table-header p { color: #555; font-size: 8px; margin-top: 3px; }
    .user-count { color: #666; font-size: 8px; }

    .table-wrapper { width: 100%; overflow-x: auto; }
    .users-table { width: 100%; min-width: 800px; border-collapse: collapse; }
    .users-table thead { background: rgba(255, 255, 255, .018); }
    .users-table th {
        padding: 13px 18px;
        color: #555;
        font-size: 8px;
        font-weight: 700;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }
    .users-table td {
        padding: 15px 18px;
        border-bottom: 1px solid rgba(255, 255, 255, .04);
        vertical-align: middle;
    }
    .users-table tbody tr:hover { background: rgba(255, 255, 255, .018); }
    .users-table tbody tr:last-child td { border-bottom: none; }

    /* =====================================================
       USER CELL
    ===================================================== */
    .user-cell { display: flex; align-items: center; gap: 12px; }
    .user-avatar {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, .05);
        color: #aaa;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .user-info strong { display: block; color: #ddd; font-size: 10px; font-weight: 700; margin-bottom: 3px; }
    .user-info span { color: #666; font-size: 8px; }

    /* =====================================================
       ROLE BADGES
    ===================================================== */
    .role-badge {
        padding: 5px 10px;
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

    /* =====================================================
       ACTIONS
    ===================================================== */
    .actions { display: flex; align-items: center; gap: 6px; }
    .action-btn {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: rgba(255, 255, 255, .025);
        color: #666;
        font-size: 8px;
        text-decoration: none;
        transition: .2s;
        cursor: pointer;
    }
    .action-btn:hover { color: #fff; background: rgba(255, 255, 255, .07); }
    .action-btn.edit:hover { color: #60a5fa; border-color: rgba(96, 165, 250, .25); }
    .action-btn.view:hover { color: #4ade80; border-color: rgba(74, 222, 128, .25); }
    .action-btn.delete:hover { color: #ef4444; border-color: rgba(239, 68, 68, .25); }

    .pagination-wrapper { padding: 16px 20px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; }

    
</style>

<div class="users-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>System Users</h2>
            <p>Manage administrators, staff, and visitors</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="add-btn">
            <i class="fa-solid fa-user-plus"></i> Add User
        </a>
    </div>

    {{-- FILTERS --}}
    <div class="filter-card">
        <form action="{{ route('admin.users.index') }}" method="GET" class="filter-body">

            <div class="filter-group">
                <label class="filter-label">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="filter-control" placeholder="Search by name or email...">
            </div>

            <div class="filter-group">
                <label class="filter-label">Role</label>
                <select name="role" class="filter-control">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="visitor" {{ request('role') == 'visitor' ? 'selected' : '' }}>Visitor</option>
                </select>
            </div>

            <button type="submit" class="filter-btn">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="table-card">
        <div class="table-header">
            <div class="table-header-left">
                <div class="table-icon"><i class="fa-solid fa-users"></i></div>
                <div>
                    <h3>All Users</h3>
                    <p>List of registered accounts</p>
                </div>
            </div>
            <div class="user-count">{{ $users->total() }} users</div>
        </div>

        <div class="table-wrapper">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>USER</th>
                        <th>ROLE</th>
                        <th>JOINED DATE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="user-cell">
                                @php
                                    $words = explode(' ', $user->name);
                                    $initials = count($words) >= 2
                                        ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                                        : strtoupper(substr($user->name, 0, 2));
                                @endphp
                                <div class="user-avatar">{{ $initials }}</div>
<div class="user-info">
                                    <a href="{{ route('admin.users.show', $user) }}" style="color: inherit; text-decoration: none;"><strong>{{ $user->name }}</strong></a>
                                    <span>{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($user->role === 'admin')
                                <span class="role-badge role-admin"><i class="fa-solid fa-crown"></i> Admin</span>
                            @elseif($user->role === 'staff')
                                <span class="role-badge role-staff"><i class="fa-solid fa-user-tie"></i> Staff</span>
                            @else
                                <span class="role-badge role-visitor"><i class="fa-solid fa-user"></i> Visitor</span>
                            @endif
                        </td>

                        <td>
                            <div class="user-info">
                                <strong>{{ $user->created_at->format('d M Y') }}</strong>
                                <span>{{ $user->created_at->diffForHumans() }}</span>
                            </div>
                        </td>

                        <td>
<div class="actions">
                                <a href="{{ route('admin.users.show', $user) }}" class="action-btn view" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $user) }}" class="action-btn edit" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                @if(auth()->id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return swalConfirm(this, event, { title: 'Delete this user?', html: 'Are you sure you want to delete this user? This action cannot be undone.' })" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: #666;">
                            <i class="fa-solid fa-user-slash" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                            No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>

</div>

@endsection

