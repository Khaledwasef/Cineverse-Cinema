@extends('layouts.admin')

@section('title', 'Halls — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       HALLS PAGE
    ===================================================== */

    .halls-page {
        width: 100%;
        padding: 30px 40px;
    }


    /* =====================================================
       PAGE HEADER
    ===================================================== */

    .halls-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        margin-bottom: 28px;
    }


    .halls-title h2 {

        font-family: 'Playfair Display', 'Cairo', serif;

        font-size: 30px;

        margin-bottom: 6px;

        color: #fff;
    }


    .halls-title p {

        color: #666;

        font-size: 10px;
    }


    .add-hall-btn {

        height: 43px;

        padding: 0 18px;

        display: inline-flex;

        align-items: center;

        gap: 9px;

        border: none;

        border-radius: 7px;

        background: var(--red);

        color: #fff;

        font-family: 'Inter', 'Cairo', sans-serif;

        font-size: 10px;

        font-weight: 700;

        text-decoration: none;

        cursor: pointer;

        transition: .3s;

        box-shadow:
            0 10px 25px rgba(229, 9, 20, .15);
    }


    .add-hall-btn:hover {

        background: var(--red-dark);

        transform: translateY(-2px);

        box-shadow:
            0 14px 30px rgba(229, 9, 20, .25);
    }


    /* =====================================================
       STATISTICS
    ===================================================== */

    .hall-stats {

        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 15px;

        margin-bottom: 25px;
    }


    .hall-stat {

        position: relative;

        min-height: 105px;

        padding: 18px;

        border: 1px solid var(--border);

        border-radius: 10px;

        background: var(--surface);

        transition: .3s;
    }


    .hall-stat:hover {

        transform: translateY(-2px);

        border-color:
            rgba(255, 255, 255, .13);
    }


    .hall-stat-top {

        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 13px;
    }


    .hall-stat-icon {

        width: 32px;

        height: 32px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 7px;

        color: var(--red);

        background:
            rgba(229, 9, 20, .09);

        font-size: 11px;
    }


    .hall-stat-icon.green {

        color: #22c55e;

        background:
            rgba(34, 197, 94, .08);
    }


    .hall-stat-icon.blue {

        color: #3b82f6;

        background:
            rgba(59, 130, 246, .08);
    }


    .hall-stat-icon.yellow {

        color: #f59e0b;

        background:
            rgba(245, 158, 11, .08);
    }


    .hall-stat h3 {

        color: #fff;

        font-size: 20px;

        margin-bottom: 4px;
    }


    .hall-stat p {

        color: #666;

        font-size: 9px;
    }


    /* =====================================================
       FILTER CARD
    ===================================================== */

    .filter-card {

        padding: 16px;

        margin-bottom: 18px;

        border: 1px solid var(--border);

        border-radius: 10px;

        background: var(--surface);
    }


    .filter-form {

        display: grid;

        grid-template-columns:
            1.5fr 1fr auto;

        gap: 10px;

        align-items: center;
    }


    .filter-input {

        position: relative;
    }


    .filter-input i {

        position: absolute;

        top: 50%;

        left: 13px;

        transform: translateY(-50%);

        color: #555;

        font-size: 10px;

        pointer-events: none;
    }


    .filter-control {

        width: 100%;

        height: 40px;

        padding: 0 12px;

        border: 1px solid var(--border);

        border-radius: 7px;

        outline: none;

        background:
            rgba(255, 255, 255, .035);

        color: #ddd;

        font-family: 'Inter', 'Cairo', sans-serif;

        font-size: 10px;

        transition: .25s;
    }


    .filter-input .filter-control {

        padding-left: 34px;
    }


    .filter-control:focus {

        border-color:
            rgba(229, 9, 20, .4);

        background:
            rgba(255, 255, 255, .05);
    }


    .filter-control option {

        background: #111;

        color: #fff;
    }


    .filter-btn {

        height: 40px;

        padding: 0 18px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        border: 1px solid var(--border);

        border-radius: 7px;

        background:
            rgba(255, 255, 255, .045);

        color: #aaa;

        font-size: 10px;

        font-weight: 600;

        cursor: pointer;

        transition: .25s;
    }


    .filter-btn:hover {

        color: #fff;

        background:
            rgba(255, 255, 255, .07);
    }


    /* =====================================================
       HALLS CARD
    ===================================================== */

    .halls-card {

        overflow: hidden;

        border: 1px solid var(--border);

        border-radius: 11px;

        background: var(--surface);
    }


    .halls-card-header {

        min-height: 65px;

        padding: 0 20px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        border-bottom: 1px solid var(--border);
    }


    .halls-card-header-left {

        display: flex;

        align-items: center;

        gap: 10px;
    }


    .halls-card-header h3 {

        color: #fff;

        font-size: 13px;

        font-weight: 700;
    }


    .halls-count {

        padding: 4px 8px;

        border-radius: 20px;

        background:
            rgba(255, 255, 255, .05);

        color: #888;

        font-size: 8px;
    }


    /* =====================================================
       TABLE
    ===================================================== */

    .halls-table-wrapper {

        overflow-x: auto;
    }


    .halls-table {

        width: 100%;

        min-width: 800px;

        border-collapse: collapse;
    }


    .halls-table th {

        padding: 13px 20px;

        text-align: left;

        color: #555;

        font-size: 8px;

        font-weight: 700;

        letter-spacing: .7px;

        text-transform: uppercase;

        white-space: nowrap;
    }


    .halls-table td {

        padding: 15px 20px;

        border-top:
            1px solid rgba(255, 255, 255, .045);

        color: #888;

        font-size: 10px;

        vertical-align: middle;
    }


    .halls-table tbody tr {

        transition: .2s;
    }


    .halls-table tbody tr:hover {

        background:
            rgba(255, 255, 255, .018);
    }


    /* =====================================================
       HALL INFO
    ===================================================== */

    .hall-info {

        display: flex;

        align-items: center;

        gap: 12px;
    }


    .hall-icon {

        width: 42px;

        height: 42px;

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        border-radius: 8px;

        color: var(--red);

        background:
            rgba(229, 9, 20, .08);

        font-size: 14px;
    }


    .hall-details strong {

        display: block;

        margin-bottom: 5px;

        color: #fff;

        font-size: 10px;
    }


    .hall-details span {

        color: #555;

        font-size: 8px;
    }


    /* =====================================================
       TYPE
    ===================================================== */

    .hall-type {

        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding: 5px 8px;

        border-radius: 5px;

        background:
            rgba(255, 255, 255, .045);

        color: #aaa;

        font-size: 8px;
    }


    .hall-type.imax {

        color: #3b82f6;

        background:
            rgba(59, 130, 246, .08);
    }


    .hall-type.vip {

        color: #f59e0b;

        background:
            rgba(245, 158, 11, .08);
    }


    .hall-type.premium {

        color: #a855f7;

        background:
            rgba(168, 85, 247, .08);
    }


    /* =====================================================
       CAPACITY
    ===================================================== */

    .capacity {

        display: flex;

        align-items: center;

        gap: 7px;

        color: #aaa;
    }


    .capacity i {

        color: #555;

        font-size: 9px;
    }


    /* =====================================================
       STATUS
    ===================================================== */

    .hall-status {

        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding: 5px 9px;

        border-radius: 20px;

        font-size: 8px;
    }


    .hall-status::before {

        content: "";

        width: 5px;

        height: 5px;

        border-radius: 50%;
    }


    .hall-status.active {

        color: #22c55e;

        background:
            rgba(34, 197, 94, .08);
    }


    .hall-status.active::before {

        background: #22c55e;
    }


    .hall-status.maintenance {

        color: #f59e0b;

        background:
            rgba(245, 158, 11, .08);
    }


    .hall-status.maintenance::before {

        background: #f59e0b;
    }


    .hall-status.inactive {

        color: #777;

        background:
            rgba(255, 255, 255, .05);
    }


    .hall-status.inactive::before {

        background: #777;
    }


    /* =====================================================
       ACTIONS
    ===================================================== */

    .hall-actions {

        display: flex;

        align-items: center;

        gap: 5px;
    }


    .action-btn {

        width: 30px;

        height: 30px;

        display: flex;

        align-items: center;

        justify-content: center;

        border: 1px solid transparent;

        border-radius: 6px;

        background: transparent;

        color: #555;

        text-decoration: none;

        cursor: pointer;

        transition: .2s;
    }


    .action-btn:hover {

        color: #fff;

        border-color: var(--border);

        background:
            rgba(255, 255, 255, .05);
    }


    .action-btn.edit:hover {

        color: #3b82f6;
    }


    .action-btn.delete:hover {

        color: var(--red);
    }


    /* =====================================================
       PAGINATION
    ===================================================== */

    .pagination-wrapper {

        min-height: 65px;

        padding: 0 20px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        border-top: 1px solid var(--border);
    }


    .pagination-info {

        color: #555;

        font-size: 9px;
    }


    .pagination {

        display: flex;

        align-items: center;

        gap: 5px;
    }


    .page-btn {

        min-width: 30px;

        height: 30px;

        padding: 0 8px;

        display: flex;

        align-items: center;

        justify-content: center;

        border: 1px solid var(--border);

        border-radius: 6px;

        background: transparent;

        color: #666;

        font-size: 9px;

        cursor: pointer;

        transition: .2s;
    }


    .page-btn:hover {

        color: #fff;

        background:
            rgba(255, 255, 255, .05);
    }


    .page-btn.active {

        color: #fff;

        border-color: var(--red);

        background: var(--red);
    }


    /* =====================================================
       EMPTY STATE
    ===================================================== */

    .empty-state {

        padding: 80px 20px;

        text-align: center;
    }


    .empty-icon {

        width: 55px;

        height: 55px;

        margin: 0 auto 15px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 12px;

        color: #555;

        background:
            rgba(255, 255, 255, .04);

        font-size: 20px;
    }


    .empty-state h3 {

        color: #ccc;

        font-size: 13px;

        margin-bottom: 7px;
    }


    .empty-state p {

        color: #555;

        font-size: 9px;

        margin-bottom: 18px;
    }

    /* =====================================================
       alert
    ===================================================== */

    .success-alert {

        padding: 12px 20px;

        margin-bottom: 18px;

        border: 1px solid var(--border);

        border-radius: 10px;

        background:
            rgba(34, 197, 94, .08);

        color: #22c55e;

        font-size: 10px;
    }

    .success-alert i {

        margin-right: 8px;

        font-size: 12px;
    }

    .delete-alert {

        padding: 12px 20px;

        margin-bottom: 18px;

        border: 1px solid var(--border);

        border-radius: 10px;

        background:
            rgba(229, 9, 20, .08);

        color: var(--red);

        font-size: 10px;
    }

    .delete-alert i {

        margin-right: 8px;

        font-size: 12px;
    }

    .update-alert {

        padding: 12px 20px;

        margin-bottom: 18px;

        border: 1px solid var(--border);

        border-radius: 10px;

        background:
            rgba(59, 130, 246, .08);

        color: #3b82f6;

        font-size: 10px;
    }

    .update-alert i {

        margin-right: 8px;

        font-size: 12px;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media(max-width: 1000px) {

        .hall-stats {

            grid-template-columns:
                repeat(2, 1fr);
        }


        .filter-form {

            grid-template-columns:
                1fr 1fr;
        }

    }


    @media(max-width: 650px) {

        .halls-header {

            align-items: flex-start;

            flex-direction: column;
        }


        .add-hall-btn {

            width: 100%;

            justify-content: center;
        }


        .hall-stats {

            grid-template-columns:
                repeat(2, 1fr);
        }


        .filter-form {

            grid-template-columns: 1fr;
        }


        .filter-btn {

            width: 100%;
        }


        .pagination-wrapper {

            flex-direction: column;

            gap: 12px;

            padding: 15px;
        }

    }


    @media(max-width: 400px) {

        .hall-stats {

            grid-template-columns: 1fr;
        }

    }
</style>


<div class="halls-page">
    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <div class="halls-header">

        <div class="halls-title">

            <h2>
                Cinema Halls
            </h2>

            <p>
                Manage your cinema halls, capacity and availability
            </p>

        </div>


        <a
            href="{{ route('admin.halls.create') }}"
            class="add-hall-btn">

            <i class="fa-solid fa-plus"></i>

            Add New Hall

        </a>

    </div>


    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div class="hall-stats">


        <div class="hall-stat">

            <div class="hall-stat-top">

                <div class="hall-stat-icon">

                    <i class="fa-solid fa-building"></i>

                </div>

            </div>

            <h3>
                {{ $halls->total() }}
            </h3>

            <p>
                Total Halls
            </p>

        </div>


        <div class="hall-stat">

            <div class="hall-stat-top">

                <div class="hall-stat-icon green">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

            </div>

            <h3>
                {{ $halls->where('status', 'active')->count() }}
            </h3>

            <p>
                Active Halls
            </p>

        </div>


        <div class="hall-stat">

            <div class="hall-stat-top">

                <div class="hall-stat-icon blue">

                    <i class="fa-solid fa-chair"></i>

                </div>

            </div>

            <h3>
                {{ $halls->sum('capacity') }}
            </h3>

            <p>
                Total Seats
            </p>

        </div>


        <div class="hall-stat">

            <div class="hall-stat-top">

                <div class="hall-stat-icon yellow">

                    <i class="fa-solid fa-screwdriver-wrench"></i>

                </div>

            </div>

            <h3>
                {{ $halls->where('status', 'maintenance')->count() }}
            </h3>

            <p>
                Under Maintenance
            </p>

        </div>


    </div>


    <!-- =====================================================
         FILTERS
    ====================================================== -->

    <div class="filter-card">

        <form
            method="GET"
            action="{{ route('admin.halls.index') }}"
            class="filter-form">


            <!-- SEARCH -->

            <div class="filter-input">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="filter-control"
                    placeholder="Search halls...">

            </div>


            <!-- STATUS -->

            <select
                name="status"
                class="filter-control">

                <option value="">
                    All Status
                </option>

                <option
                    value="active"
                    {{ request('status') == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option
                    value="maintenance"
                    {{ request('status') == 'maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>

                <option
                    value="inactive"
                    {{ request('status') == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>


            <!-- FILTER BUTTON -->

            <button
                type="submit"
                class="filter-btn">

                <i class="fa-solid fa-filter"></i>

                Filter

            </button>


        </form>

    </div>


    <!-- =====================================================
         HALLS TABLE
    ====================================================== -->

    <div class="halls-card">


        <!-- HEADER -->

        <div class="halls-card-header">

            <div class="halls-card-header-left">

                <h3>
                    All Halls
                </h3>

                <span class="halls-count">

                    {{ $halls->total() }}

                    {{ Str::plural('Hall', $halls->total()) }}

                </span>

            </div>

        </div>


        @if($halls->count())


        <!-- TABLE -->

        <div class="halls-table-wrapper">

            <table class="halls-table">


                <thead>

                    <tr>

                        <th>
                            Hall
                        </th>

                        <th>
                            Type
                        </th>

                        <th>
                            Capacity
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>


                    @foreach($halls as $hall)

                    <tr>


                        <!-- HALL -->

                        <td>

                            <div class="hall-info">

                                <div class="hall-icon">

                                    <i class="fa-solid fa-door-open"></i>

                                </div>


                                <div class="hall-details">

                                    <strong>
                                        {{ $hall->name }}
                                    </strong>

                                    <span>

                                        Hall ID:
                                        #{{ str_pad($hall->id, 3, '0', STR_PAD_LEFT) }}

                                    </span>

                                </div>

                            </div>

                        </td>


                        <!-- TYPE -->

                        <td>

                            @php

                            $typeClass =
                            match(strtolower($hall->type ?? 'standard')) {

                            'imax' => 'imax',

                            'vip' => 'vip',

                            'premium' => 'premium',

                            default => ''

                            };

                            @endphp


                            <span
                                class="hall-type {{ $typeClass }}">

                                <i class="fa-solid fa-ticket"></i>

                                {{ $hall->type ?? 'Standard' }}

                            </span>

                        </td>


                        <!-- CAPACITY -->

                        <td>

                            <div class="capacity">

                                <i class="fa-solid fa-chair"></i>

                                {{ $hall->capacity }}

                                Seats

                            </div>

                        </td>


                        <!-- STATUS -->

                        <td>

                            <span
                                class="hall-status {{ $hall->status }}">

                                {{ ucfirst($hall->status) }}

                            </span>

                        </td>


                        <!-- ACTIONS -->

                        <td>

                            <div class="hall-actions">


                                <!-- EDIT -->

                                <a
                                    href="{{ route('admin.halls.edit', $hall->id) }}"
                                    class="action-btn edit"
                                    title="Edit Hall">

                                    <i class="fa-solid fa-pen"></i>

                                </a>


                                <!-- DELETE -->

                                <form
                                    action="{{ route('admin.halls.destroy', $hall->id) }}"
                                    method="POST"
                                    onsubmit="return swalConfirm(this, event, { title: 'Delete this hall?', html: 'Are you sure you want to delete this hall? This action cannot be undone.' })">

                                    @csrf

                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="action-btn delete"
                                        title="Delete Hall">

                                        <i class="fa-regular fa-trash-can"></i>

                                    </button>

                                </form>


                            </div>

                        </td>


                    </tr>

                    @endforeach


                </tbody>


            </table>

        </div>


        <!-- =================================================
                 PAGINATION
            ================================================== -->

        @if($halls->hasPages())

        <div class="pagination-wrapper">


            <div class="pagination-info">

                Showing

                <strong style="color:#aaa;">

                    {{ $halls->firstItem() }}

                    -

                    {{ $halls->lastItem() }}

                </strong>

                of

                <strong style="color:#aaa;">

                    {{ $halls->total() }}

                </strong>

                halls

            </div>


            <div class="pagination">

                @if($halls->onFirstPage())

                <span class="page-btn">

                    <i class="fa-solid fa-chevron-left"></i>

                </span>

                @else

                <a
                    href="{{ $halls->previousPageUrl() }}"
                    class="page-btn">

                    <i class="fa-solid fa-chevron-left"></i>

                </a>

                @endif


                @foreach($halls->getUrlRange(1, $halls->lastPage()) as $page => $url)

                <a
                    href="{{ $url }}"
                    class="page-btn {{ $page == $halls->currentPage() ? 'active' : '' }}">

                    {{ $page }}

                </a>

                @endforeach


                @if($halls->hasMorePages())

                <a
                    href="{{ $halls->nextPageUrl() }}"
                    class="page-btn">

                    <i class="fa-solid fa-chevron-right"></i>

                </a>

                @else

                <span class="page-btn">

                    <i class="fa-solid fa-chevron-right"></i>

                </span>

                @endif


            </div>


        </div>

        @endif


        @else


        <!-- =================================================
                 EMPTY STATE
            ================================================== -->

        <div class="empty-state">


            <div class="empty-icon">

                <i class="fa-solid fa-building"></i>

            </div>


            <h3>
                No halls found
            </h3>


            <p>
                You haven't added any cinema halls yet.
            </p>


            <a
                href="{{ route('admin.halls.create') }}"
                class="add-hall-btn">

                <i class="fa-solid fa-plus"></i>

                Add Your First Hall

            </a>


        </div>


        @endif


    </div>


</div>

@endsection
