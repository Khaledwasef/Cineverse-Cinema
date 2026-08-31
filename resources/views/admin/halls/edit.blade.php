@extends('layouts.admin')

@section('title', 'Edit Hall — CINEVERSE')

@section('content')

<style>
    /* =========================================================
   CREATE/EDIT HALL
========================================================= */

    .create-hall-page {
        width: 100%;
        padding: 20px 30px;
    }


    /* =========================================================
   PAGE HEADER
========================================================= */

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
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

        background: rgba(255, 255, 255, .035);
        color: #777;

        font-size: 9px;
        font-weight: 600;
        text-decoration: none;

        transition: .25s;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .07);
    }


    /* =========================================================
   MAIN FORM
========================================================= */

    .hall-form {
        width: 100%;
    }


    /* =========================================================
   CARD
========================================================= */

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
        background: rgba(229, 9, 20, .09);

        font-size: 11px;
    }

    .form-card-header h3 {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .form-card-header p {
        color: #555;
        font-size: 8px;
        margin-top: 3px;
    }

    .form-card-body {
        padding: 22px;
    }


    /* =========================================================
   BASIC INFORMATION
========================================================= */

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label {
        color: #aaa;
        font-size: 9px;
        font-weight: 600;
    }

    .form-label span {
        color: var(--red);
        margin-left: 2px;
    }

    .form-control {
        width: 100%;
        height: 42px;

        padding: 0 13px;

        border: 1px solid var(--border);
        border-radius: 7px;

        outline: none;

        background: rgba(255, 255, 255, .035);
        color: #ddd;

        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 10px;

        transition: .25s;
    }

    .form-control:focus {
        border-color: rgba(229, 9, 20, .45);

        background: rgba(255, 255, 255, .05);

        box-shadow:
            0 0 0 3px rgba(229, 9, 20, .04);
    }

    select.form-control {
        cursor: pointer;
    }

    select.form-control option {
        background: #111;
        color: #fff;
    }

    textarea.form-control {
        min-height: 110px;
        height: auto;
        padding: 13px;
        resize: vertical;
    }


    /* =========================================================
   LAYOUT BUILDER
========================================================= */

    .builder-wrapper {
        display: grid;

        grid-template-columns: 180px minmax(0, 1fr) 220px;

        min-height: 720px;

        border: 1px solid rgba(255, 255, 255, .06);
        border-radius: 10px;

        overflow: hidden;

        background: #080808;
    }


    /* =========================================================
   TOOLBAR
========================================================= */

    .builder-sidebar {
        padding: 18px;

        border-right: 1px solid rgba(255, 255, 255, .06);

        background: #0d0d0d;
    }

    .sidebar-title {
        color: #888;

        font-size: 8px;
        font-weight: 800;

        letter-spacing: 1.5px;

        margin-bottom: 14px;
    }

    .tool-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .tool-item {
        min-height: 48px;

        padding: 8px 10px;

        display: flex;
        align-items: center;
        gap: 10px;

        border: 1px solid rgba(255, 255, 255, .06);
        border-radius: 7px;

        background: rgba(255, 255, 255, .025);

        cursor: grab;

        transition: .2s;
    }

    .tool-item:hover {
        border-color: rgba(229, 9, 20, .3);
        background: rgba(229, 9, 20, .04);
    }

    .tool-item:active {
        cursor: grabbing;
    }

    .tool-icon {
        width: 30px;
        height: 30px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 6px;

        background: rgba(255, 255, 255, .05);

        color: #aaa;

        font-size: 11px;
    }

    .tool-text strong {
        display: block;

        color: #aaa;

        font-size: 8px;

        margin-bottom: 3px;
    }

    .tool-text span {
        color: #444;

        font-size: 7px;
    }


    /* =========================================================
   GENERATOR
========================================================= */

    .generator-box {
        margin-top: 25px;

        padding-top: 18px;

        border-top: 1px solid rgba(255, 255, 255, .06);
    }

    .generator-field {
        margin-bottom: 10px;
    }

    .generator-field label {
        display: block;

        color: #666;

        font-size: 7px;

        margin-bottom: 5px;
    }

    .generator-field input {
        width: 100%;
        height: 32px;

        padding: 0 8px;

        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 5px;

        background: rgba(255, 255, 255, .035);

        color: #ddd;

        outline: none;

        font-size: 8px;
    }

    .generator-field input:focus {
        border-color: rgba(229, 9, 20, .4);
    }

    .generate-btn {
        width: 100%;
        height: 34px;

        margin-top: 5px;

        border: none;
        border-radius: 6px;

        background: var(--red);
        color: #fff;

        font-size: 8px;
        font-weight: 700;

        cursor: pointer;

        transition: .2s;
    }

    .generate-btn:hover {
        background: var(--red-dark);
    }


    /* =========================================================
   CANVAS AREA
========================================================= */

    .builder-canvas-wrapper {
        position: relative;

        min-width: 0;

        overflow: auto;

        background:
            linear-gradient(rgba(255, 255, 255, .025) 1px,
                transparent 1px),
            linear-gradient(90deg,
                rgba(255, 255, 255, .025) 1px,
                transparent 1px);

        background-size: 25px 25px;
    }


    /* =========================================================
   CANVAS TOP BAR
========================================================= */

    .canvas-toolbar {
        position: sticky;
        top: 0;

        width: 100%;
        left: 0;
        height: 48px;

        padding: 0 15px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        border-bottom: 1px solid rgba(255, 255, 255, .06);

        background: rgba(10, 10, 10, .95);
        z-index: 1000;
    }

    .canvas-toolbar-left,
    .canvas-toolbar-right {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .canvas-status {
        color: #555;
        font-size: 8px;
    }

    .canvas-tool-btn {
        width: 30px;
        height: 30px;

        display: flex;
        align-items: center;
        justify-content: center;

        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 5px;

        background: rgba(255, 255, 255, .03);

        color: #777;

        cursor: pointer;

        transition: .2s;
    }

    .canvas-tool-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .07);
    }


    /* =========================================================
   HALL CANVAS
========================================================= */

    .hall-canvas {
        position: absolute;
        top: 48px;
        left: 0;
        width: 1400px;
        height: 650px;
        transform-origin: 0 0;
        transition: transform 0.1s ease-out;
    }


    /* =========================================================
   SCREEN
========================================================= */

    .screen-element {
        position: absolute;

        left: 350px;
        top: 45px;

        width: 550px;
        height: 45px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 0 0 50% 50%;

        border-bottom: 5px solid rgba(255, 255, 255, .7);

        color: #666;

        font-size: 8px;
        font-weight: 700;

        letter-spacing: 4px;

        text-shadow:
            0 0 15px rgba(255, 255, 255, .2);

        cursor: move;
    }

    .screen-element::after {
        content: "";

        position: absolute;

        bottom: -7px;

        left: 10%;

        width: 80%;

        height: 15px;

        border-radius: 50%;

        background: rgba(255, 255, 255, .08);

        filter: blur(10px);
    }


    /* =========================================================
   SEAT
========================================================= */

    .layout-seat {
        position: absolute;

        width: 44px;
        height: 48px;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        border: 1px solid rgba(255, 255, 255, .15);

        border-radius: 9px 9px 5px 5px;

        background:
            linear-gradient(145deg,
                #242424,
                #111);

        color: #888;

        font-size: 7px;

        cursor: grab;

        user-select: none;

        transition:
            border-color .15s,
            box-shadow .15s,
            transform .15s;
    }

    .layout-seat::before {
        content: "";

        position: absolute;

        top: 5px;
        left: 6px;
        right: 6px;

        height: 17px;

        border-radius: 6px 6px 3px 3px;

        background: #2d2d2d;

        border: 1px solid rgba(255, 255, 255, .08);
    }

    .layout-seat::after {
        content: "";

        position: absolute;

        bottom: 5px;
        left: 8px;
        right: 8px;

        height: 9px;

        border-radius: 3px;

        background: #191919;
    }

    .layout-seat:hover {
        z-index: 100;

        border-color: rgba(229, 9, 20, .7);

        box-shadow:
            0 0 0 3px rgba(229, 9, 20, .08),
            0 8px 20px rgba(0, 0, 0, .5);
    }

    .layout-seat.selected {
        border-color: var(--red);

        box-shadow:
            0 0 0 3px rgba(229, 9, 20, .15),
            0 8px 25px rgba(0, 0, 0, .6);

        transform: scale(1.08);

        z-index: 200;
    }

    .layout-seat span {
        position: relative;

        z-index: 2;

        margin-top: 17px;

        color: #aaa;

        font-size: 15px;

        font-weight: 700;
    }


    /* =========================================================
   SEAT TYPES
========================================================= */

    .layout-seat.vip {
        border-color: rgba(212, 175, 55, .45);

        background:
            linear-gradient(145deg,
                #3a3015,
                #17130a);
    }

    .layout-seat.vip::before {
        background: #4a3d19;
    }

    .layout-seat.vip span {
        color: #d4af37;
    }

    .layout-seat.disabled {
        border-color: rgba(80, 150, 255, .5);

        background:
            linear-gradient(145deg,
                #142337,
                #0b1118);
    }

    .layout-seat.disabled::before {
        background: #18304c;
    }

    .layout-seat.disabled span {
        color: #70a9ff;
    }


    /* =========================================================
   AISLE
========================================================= */

    .aisle-element {
        position: absolute;

        width: 120px;
        height: 35px;

        display: flex;
        align-items: center;
        justify-content: center;

        border: 1px dashed rgba(255, 255, 255, .12);

        border-radius: 5px;

        background: rgba(255, 255, 255, .015);

        color: #444;

        font-size: 7px;
        letter-spacing: 1px;

        cursor: move;
    }


    /* =========================================================
   RIGHT PROPERTIES
========================================================= */

    .properties-sidebar {
        padding: 18px;

        border-left: 1px solid rgba(255, 255, 255, .06);

        background: #0d0d0d;
    }

    .property-section {
        padding-bottom: 18px;

        margin-bottom: 18px;

        border-bottom: 1px solid rgba(255, 255, 255, .06);
    }

    .property-section:last-child {
        border-bottom: none;
    }

    .property-title {
        color: #888;

        font-size: 8px;
        font-weight: 800;

        letter-spacing: 1.2px;

        margin-bottom: 14px;
    }

    .property-row {
        margin-bottom: 10px;
    }

    .property-row label {
        display: block;

        color: #555;

        font-size: 7px;

        margin-bottom: 5px;
    }

    .property-row input,
    .property-row select {
        width: 100%;
        height: 32px;

        padding: 0 8px;

        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 5px;

        outline: none;

        background: rgba(255, 255, 255, .035);

        color: #bbb;

        font-size: 8px;
    }

    .property-row input:focus,
    .property-row select:focus {
        border-color: rgba(229, 9, 20, .4);
    }

    .property-row select option {
        background: #111;
    }

    .delete-seat-btn {
        width: 100%;
        height: 34px;

        border: 1px solid rgba(239, 68, 68, .25);
        border-radius: 6px;

        background: rgba(239, 68, 68, .05);

        color: #ef4444;

        font-size: 8px;
        font-weight: 700;

        cursor: pointer;

        transition: .2s;
    }

    .delete-seat-btn:hover {
        background: rgba(239, 68, 68, .12);
    }


    /* =========================================================
   EMPTY PROPERTY
========================================================= */

    .properties-empty {
        padding: 30px 10px;

        text-align: center;

        color: #444;

        font-size: 8px;

        line-height: 1.7;
    }

    .properties-empty i {
        display: block;

        margin-bottom: 10px;

        font-size: 22px;

        color: #292929;
    }


    /* =========================================================
   LEGEND
========================================================= */

    .legend {
        display: flex;

        align-items: center;

        gap: 15px;

        margin-top: 15px;
    }

    .legend-item {
        display: flex;

        align-items: center;

        gap: 6px;

        color: #555;

        font-size: 7px;
    }

    .legend-dot {
        width: 10px;
        height: 10px;

        border-radius: 3px;

        background: #252525;
    }

    .legend-dot.vip {
        background: #3a3015;

        border: 1px solid #8d7628;
    }

    .legend-dot.disabled {
        background: #142337;

        border: 1px solid #386da8;
    }


    /* =========================================================
   ACTIONS
========================================================= */

    .form-actions {
        display: flex;

        align-items: center;

        justify-content: flex-end;

        gap: 10px;

        padding: 18px 20px;

        border-top: 1px solid var(--border);

        background: rgba(255, 255, 255, .015);
    }

    .cancel-btn {
        height: 40px;

        padding: 0 19px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border: 1px solid var(--border);

        border-radius: 7px;

        background: transparent;

        color: #777;

        font-size: 9px;

        font-weight: 600;

        text-decoration: none;
    }

    .save-btn {
        height: 40px;

        padding: 0 21px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        border: none;

        border-radius: 7px;

        background: var(--red);

        color: #fff;

        font-size: 9px;

        font-weight: 700;

        cursor: pointer;

        box-shadow:
            0 8px 20px rgba(229, 9, 20, .15);
    }


    /* =========================================================
   RESPONSIVE
========================================================= */

    @media(max-width: 1200px) {

        .builder-wrapper {
            grid-template-columns: 160px minmax(0, 1fr);
        }

        .properties-sidebar {
            display: none;
        }
    }

    @media(max-width: 800px) {

        .builder-wrapper {
            grid-template-columns: 1fr;
        }

        .builder-sidebar {
            display: none;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

    }
</style>


<div class="create-hall-page">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}

    <div class="page-header">

        <div class="page-header-left">

            <h2>
                Edit Hall
            </h2>

            <p>
                Update information and layout for {{ $hall->name }}
            </p>

        </div>

        <a
            href="{{ route('admin.halls.index') }}"
            class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Halls
        </a>

    </div>


    {{-- =====================================================
         FORM
    ====================================================== --}}

    <form
        action="{{ route('admin.halls.update', $hall->id ?? '') }}"
        method="POST"
        class="hall-form"
        id="hallForm">

        @csrf
        @method('PUT')


        {{-- Layout JSON --}}
        <textarea name="layout" id="hallLayout" style="display: none;">{{ $hall->layout }}</textarea>


        {{-- =================================================
             BASIC INFORMATION
        ================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <div class="form-card-icon">
                    <i class="fa-solid fa-building"></i>
                </div>

                <div>

                    <h3>
                        Hall Information
                    </h3>

                    <p>
                        Enter the basic information about the hall
                    </p>

                </div>

            </div>


            <div class="form-card-body">

                <div class="form-grid">

                    {{-- NAME --}}

                    <div class="form-group">

                        <label class="form-label">
                            Hall Name <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $hall->name) }}"
                            class="form-control @error('name') has-error @enderror"
                            placeholder="e.g. Hall 1"
                            required>

                        @error('name')
                        <div class="input-error">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>


                    {{-- TYPE --}}

                    <div class="form-group">

                        <label class="form-label">
                            Hall Type <span>*</span>
                        </label>

                        <select
                            name="type"
                            class="form-control"
                            required>

                            <option value="">
                                Select hall type
                            </option>

                            <option
                                value="standard"
                                {{ old('type' , $hall->type) == 'standard' ? 'selected' : '' }}>
                                Standard
                            </option>

                            <option
                                value="premium"
                                {{ old('type' , $hall->type) == 'premium' ? 'selected' : '' }}>
                                Premium
                            </option>

                            <option
                                value="vip"
                                {{ old('type' , $hall->type) == 'vip' ? 'selected' : '' }}>
                                VIP
                            </option>

                            <option
                                value="imax"
                                {{ old('type' , $hall->type) == 'imax' ? 'selected' : '' }}>
                                IMAX
                            </option>

                        </select>

                    </div>


                    {{-- CAPACITY --}}

                    <div class="form-group">

                        <label class="form-label">
                            Total Seats
                        </label>

                        <input
                            type="number"
                            name="capacity"
                            id="capacity"
                            value="{{ old('capacity', $hall->capacity) }}"
                            class="form-control"
                            placeholder="Generated automatically"
                            min="1"
                            readonly>

                    </div>


                    {{-- DESCRIPTION --}}

                    <div class="form-group">

                        <label class="form-label">
                            Hall Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            placeholder="Write a short description about the hall...">{{ old('description', $hall->description) }}</textarea>

                    </div>

                </div>

            </div>

        </div>


        {{-- =================================================
             HALL BUILDER
        ================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <div class="form-card-icon">
                    <i class="fa-solid fa-chair"></i>
                </div>

                <div>

                    <h3>
                        Hall Layout Builder
                    </h3>

                    <p>
                        Design the seating arrangement of your cinema hall
                    </p>

                </div>

            </div>


            <div class="form-card-body">


                <div class="builder-wrapper">


                    {{-- =================================================
                         LEFT SIDEBAR
                    ================================================== --}}

                    <aside class="builder-sidebar">

                        <div class="sidebar-title">
                            ELEMENTS
                        </div>


                        <div class="tool-list">


                            {{-- STANDARD SEAT --}}

                            <div
                                class="tool-item"
                                draggable="true"
                                data-tool="seat">

                                <div class="tool-icon">
                                    <i class="fa-solid fa-chair"></i>
                                </div>

                                <div class="tool-text">

                                    <strong>
                                        Standard Seat
                                    </strong>

                                    <span>
                                        Regular seat
                                    </span>

                                </div>

                            </div>


                            {{-- VIP --}}

                            <div
                                class="tool-item"
                                draggable="true"
                                data-tool="vip">

                                <div class="tool-icon">
                                    <i class="fa-solid fa-crown"></i>
                                </div>

                                <div class="tool-text">

                                    <strong>
                                        VIP Seat
                                    </strong>

                                    <span>
                                        Premium seat
                                    </span>

                                </div>

                            </div>


                            {{-- DISABLED --}}

                            <div
                                class="tool-item"
                                draggable="true"
                                data-tool="disabled">

                                <div class="tool-icon">
                                    <i class="fa-solid fa-wheelchair"></i>
                                </div>

                                <div class="tool-text">

                                    <strong>
                                        Accessible
                                    </strong>

                                    <span>
                                        Wheelchair space
                                    </span>

                                </div>

                            </div>


                            {{-- AISLE --}}

                            <div
                                class="tool-item"
                                draggable="true"
                                data-tool="aisle">

                                <div class="tool-icon">
                                    <i class="fa-solid fa-arrows-left-right"></i>
                                </div>

                                <div class="tool-text">

                                    <strong>
                                        Aisle
                                    </strong>

                                    <span>
                                        Walking area
                                    </span>

                                </div>

                            </div>


                        </div>


                        {{-- =================================================
                             GENERATOR
                        ================================================== --}}

                        <div class="generator-box">

                            <div class="sidebar-title">
                                AUTO GENERATOR
                            </div>


                            <div class="generator-field">

                                <label>
                                    NUMBER OF ROWS
                                </label>

                                <input
                                    type="number"
                                    id="rowsCount"
                                    value="8"
                                    min="1"
                                    max="30">

                            </div>


                            <div class="generator-field">

                                <label>
                                    SEATS PER ROW
                                </label>

                                <input
                                    type="number"
                                    id="seatsPerRow"
                                    value="12"
                                    min="1"
                                    max="40">

                            </div>


                            <div class="generator-field">

                                <label>
                                    AISLE AFTER SEAT
                                </label>

                                <input
                                    type="number"
                                    id="aisleAfter"
                                    value="6"
                                    min="0"
                                    max="39">

                            </div>


                            <button
                                type="button"
                                class="generate-btn"
                                id="generateLayout">

                                <i class="fa-solid fa-wand-magic-sparkles"></i>

                                Generate Layout

                            </button>

                        </div>

                    </aside>


                    {{-- =================================================
                         CANVAS
                    ================================================== --}}

                    <section class="builder-canvas-wrapper">


                        <div class="canvas-toolbar">

                            <div class="canvas-toolbar-left">

                                <span class="canvas-status">

                                    <i class="fa-solid fa-circle"
                                        style="color:#22c55e;font-size:5px;">
                                    </i>

                                    Layout Editor

                                </span>

                            </div>


                            <div class="canvas-toolbar-right">

                                <button
                                    type="button"
                                    class="canvas-tool-btn"
                                    id="zoomOut"
                                    title="Zoom Out">
                                    <i class="fa-solid fa-minus"></i>
                                </button>


                                <button
                                    type="button"
                                    class="canvas-tool-btn"
                                    id="zoomReset"
                                    title="Reset Zoom">
                                    <i class="fa-solid fa-expand"></i>
                                </button>


                                <button
                                    type="button"
                                    class="canvas-tool-btn"
                                    id="zoomIn"
                                    title="Zoom In">
                                    <i class="fa-solid fa-plus"></i>
                                </button>

                            </div>

                        </div>


                        <div
                            class="hall-canvas"
                            id="hallCanvas">


                            {{-- SCREEN --}}

                            <div
                                class="screen-element"
                                id="screenElement">

                                SCREEN

                            </div>


                            {{-- SEATS WILL BE GENERATED HERE --}}

                        </div>

                    </section>


                    {{-- =================================================
                         PROPERTIES
                    ================================================== --}}

                    <aside class="properties-sidebar">

                        <div
                            id="emptyProperties"
                            class="properties-empty">

                            <i class="fa-solid fa-arrow-pointer"></i>

                            Select a seat to edit
                            its properties.

                        </div>


                        <div
                            id="seatProperties"
                            style="display:none;">


                            <div class="property-section">

                                <div class="property-title">
                                    SEAT DETAILS
                                </div>


                                <div class="property-row">

                                    <label>
                                        SEAT NUMBER
                                    </label>

                                    <input
                                        type="text"
                                        id="propertySeatNumber">

                                </div>


                                <div class="property-row">

                                    <label>
                                        ROW
                                    </label>

                                    <input
                                        type="text"
                                        id="propertyRow">

                                </div>


                                <div class="property-row">

                                    <label>
                                        SEAT TYPE
                                    </label>

                                    <select id="propertyType">

                                        <option value="seat">
                                            Standard
                                        </option>

                                        <option value="vip">
                                            VIP
                                        </option>

                                        <option value="disabled">
                                            Accessible
                                        </option>

                                    </select>

                                </div>

                            </div>


                            <button
                                type="button"
                                class="delete-seat-btn"
                                id="deleteSeat">

                                <i class="fa-solid fa-trash"></i>

                                Delete Seat

                            </button>


                        </div>

                    </aside>

                </div>


                {{-- LEGEND --}}

                <div class="legend">

                    <div class="legend-item">

                        <span class="legend-dot"></span>

                        Standard

                    </div>

                    <div class="legend-item">

                        <span class="legend-dot vip"></span>

                        VIP

                    </div>

                    <div class="legend-item">

                        <span class="legend-dot disabled"></span>

                        Accessible

                    </div>

                </div>

            </div>

        </div>


        {{-- =================================================
             STATUS
        ================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <div class="form-card-icon">
                    <i class="fa-solid fa-toggle-on"></i>
                </div>

                <div>

                    <h3>
                        Hall Status
                    </h3>

                    <p>
                        Control the availability of this hall
                    </p>

                </div>

            </div>


            <div class="form-card-body">

                <div class="form-grid">

                    <label>

                        <input
                            type="radio"
                            name="status"
                            value="active"
                            {{ old('status', $hall->status) == 'active' ? 'checked' : '' }}>

                        Active

                    </label>


                    <label>

                        <input
                            type="radio"
                            name="status"
                            value="maintenance"
                            {{ old('status', $hall->status) == 'maintenance' ? 'checked' : '' }}>

                        Maintenance

                    </label>


                    <label>

                        <input
                            type="radio"
                            name="status"
                            value="inactive"
                            {{ old('status', $hall->status) == 'inactive' ? 'checked' : '' }}>

                        Inactive

                    </label>

                </div>

            </div>

        </div>


        {{-- =================================================
             ACTIONS
        ================================================== --}}

        <div class="form-card">

            <div class="form-actions">

                <a
                    href="{{ route('admin.halls.index') }}"
                    class="cancel-btn">
                    Cancel
                </a>


                <button
                    type="submit"
                    class="save-btn">

                    <i class="fa-solid fa-check"></i>

                    Update Hall

                </button>

            </div>

        </div>

    </form>

</div>


<script>
    /* =========================================================
       HALL BUILDER
    ========================================================= */

    const hallCanvas = document.getElementById('hallCanvas');
    const hallForm = document.getElementById('hallForm');
    const hallLayoutInput = document.getElementById('hallLayout');
    const capacityInput = document.getElementById('capacity');

    /* =========================================================
       STATE
    ========================================================= */
    let layoutItems = [];
    let selectedItems = [];
    let itemCounter = 0;
    let zoom = 1;

    /* =========================================================
       SNAP
    ========================================================= */
    const GRID_SIZE = 25;

    function snap(value) {
        return Math.round(value / GRID_SIZE) * GRID_SIZE;
    }

    /* =========================================================
       GENERATE ID
    ========================================================= */
    function generateId() {
        itemCounter++;
        return 'element-' + Date.now() + '-' + itemCounter;
    }

    /* =========================================================
       CREATE SEAT
    ========================================================= */
    function createSeat(type = 'seat', seatNumber = '', row = '', x = 200, y = 150) {
        const id = generateId();
        const seat = document.createElement('div');
        seat.className = 'layout-seat ' + type;
        seat.dataset.id = id;
        seat.dataset.type = type;
        seat.style.left = x + 'px';
        seat.style.top = y + 'px';

        const number = document.createElement('span');
        number.textContent = seatNumber || '—';
        seat.appendChild(number);

        const item = {
            id: id,
            type: type,
            seat_number: seatNumber,
            row: row,
            x: x,
            y: y
        };

        layoutItems.push(item);
        hallCanvas.appendChild(seat);
        makeDraggable(seat);
        selectItem(item);
        updateCapacity();

        return item;
    }

    /* =========================================================
       CREATE AISLE
    ========================================================= */
    function createAisle(x = 300, y = 300) {
        const id = generateId();
        const aisle = document.createElement('div');
        aisle.className = 'aisle-element';
        aisle.dataset.id = id;
        aisle.textContent = 'AISLE';
        aisle.style.left = x + 'px';
        aisle.style.top = y + 'px';

        const item = {
            id: id,
            type: 'aisle',
            x: x,
            y: y
        };

        layoutItems.push(item);
        hallCanvas.appendChild(aisle);
        makeDraggable(aisle);
        selectItem(item);
    }

    /* =========================================================
       DRAG TOOL
    ========================================================= */
    document.querySelectorAll('.tool-item').forEach(tool => {
        tool.addEventListener('dragstart', function(e) {
            e.dataTransfer.setData('tool', this.dataset.tool);
        });
    });

    /* =========================================================
       CANVAS DROP
    ========================================================= */
    hallCanvas.addEventListener('dragover', function(e) {
        e.preventDefault();
    });

    hallCanvas.addEventListener('drop', function(e) {
        e.preventDefault();
        const tool = e.dataTransfer.getData('tool');
        if (!tool) return;

        const rect = hallCanvas.getBoundingClientRect();
        const x = snap((e.clientX - rect.left) / zoom - 22);
        const y = snap((e.clientY - rect.top) / zoom - 24);

        if (tool === 'seat') {
            createSeat('seat', '', '', x, y);
        }
        if (tool === 'vip') {
            createSeat('vip', '', '', x, y);
        }
        if (tool === 'disabled') {
            createSeat('disabled', '', '', x, y);
        }
        if (tool === 'aisle') {
            createAisle(x, y);
        }
    });

    /* =========================================================
       MAKE DRAGGABLE
    ========================================================= */
    function makeDraggable(element) {
        let dragging = false;
        let offsetX = 0;
        let offsetY = 0;

        element.addEventListener('mousedown', function(e) {
            dragging = true;
            const rect = element.getBoundingClientRect();

            offsetX = e.clientX - rect.left;
            offsetY = e.clientY - rect.top;

            const item = layoutItems.find(x => x.id === element.dataset.id);
            if (item) {
                selectItem(item, e.ctrlKey || e.metaKey);
            }

            element.style.cursor = 'grabbing';
            e.preventDefault();
        });

        document.addEventListener('mousemove', function(e) {
            if (!dragging) return;

            const canvasRect = hallCanvas.getBoundingClientRect();
            let x = (e.clientX - canvasRect.left) / zoom - offsetX;
            let y = (e.clientY - canvasRect.top) / zoom - offsetY;

            x = snap(x);
            y = snap(y);

            element.style.left = x + 'px';
            element.style.top = y + 'px';

            const item = layoutItems.find(x => x.id === element.dataset.id);
            if (item) {
                item.x = x;
                item.y = y;
            }
        });

        document.addEventListener('mouseup', function() {
            dragging = false;
            element.style.cursor = 'grab';
        });
    }

    /* =========================================================
       SELECT ITEM (MULTI-SELECT SUPPORT)
    ========================================================= */
    function selectItem(item, keepExisting = false) {
        if (!keepExisting) {
            selectedItems = [];
        }

        if (!selectedItems.some(i => i.id === item.id)) {
            selectedItems.push(item);
        } else if (keepExisting) {
            selectedItems = selectedItems.filter(i => i.id !== item.id);
        }

        document.querySelectorAll('.layout-seat').forEach(seat => {
            const isSelected = selectedItems.some(i => i.id === seat.dataset.id);
            if (isSelected) {
                seat.classList.add('selected');
            } else {
                seat.classList.remove('selected');
            }
        });

        updatePropertiesPanel();
    }

    /* =========================================================
       UPDATE PROPERTIES PANEL
    ========================================================= */
    function updatePropertiesPanel() {
        const emptyProp = document.getElementById('emptyProperties');
        const seatProp = document.getElementById('seatProperties');

        if (selectedItems.length === 0) {
            emptyProp.style.display = 'block';
            seatProp.style.display = 'none';
        } else if (selectedItems.length === 1) {
            emptyProp.style.display = 'none';
            seatProp.style.display = 'block';

            const item = selectedItems[0];
            document.getElementById('propertySeatNumber').value = item.seat_number || '';
            document.getElementById('propertyRow').value = item.row || '';
            document.getElementById('propertyType').value = item.type;
        } else {
            emptyProp.style.display = 'none';
            seatProp.style.display = 'block';
            document.getElementById('propertySeatNumber').value = `${selectedItems.length} seats selected`;
            document.getElementById('propertyRow').value = '-';
        }
    }

    /* =========================================================
       SEAT PROPERTY EVENTS
    ========================================================= */
    document.getElementById('propertySeatNumber').addEventListener('input', function() {
        if (selectedItems.length === 1) {
            selectedItems[0].seat_number = this.value;
            const element = document.querySelector(`[data-id="${selectedItems[0].id}"]`);
            if (element) {
                element.querySelector('span').textContent = this.value || '—';
            }
        }
    });

    document.getElementById('propertyRow').addEventListener('input', function() {
        if (selectedItems.length === 1) {
            selectedItems[0].row = this.value;
        }
    });

    document.getElementById('propertyType').addEventListener('change', function() {
        if (selectedItems.length === 0) return;

        selectedItems.forEach(item => {
            item.type = this.value;
            const element = document.querySelector(`[data-id="${item.id}"]`);
            if (element) {
                element.className = 'layout-seat ' + this.value;
            }
        });
    });

    /* =========================================================
       DELETE SEATS
    ========================================================= */
    document.getElementById('deleteSeat').addEventListener('click', function() {
        if (selectedItems.length === 0) return;

        selectedItems.forEach(item => {
            const element = document.querySelector(`[data-id="${item.id}"]`);
            if (element) element.remove();

            layoutItems = layoutItems.filter(x => x.id !== item.id);
        });

        selectedItems = [];
        updatePropertiesPanel();
        updateCapacity();
    });

    /* =========================================================
       GENERATE COMPLETE LAYOUT
    ========================================================= */
    document.getElementById('generateLayout').addEventListener('click', function() {
        const rows = parseInt(document.getElementById('rowsCount').value);
        const seatsPerRow = parseInt(document.getElementById('seatsPerRow').value);
        const aisleAfter = parseInt(document.getElementById('aisleAfter').value);

        clearSeats();

        const seatWidth = 60;
        const rowHeight = 70;
        const startX = 300;
        const startY = 150;

        for (let r = 0; r < rows; r++) {
            const rowLetter = String.fromCharCode(65 + r);

            for (let s = 0; s < seatsPerRow; s++) {
                let extraSpace = s >= aisleAfter ? 80 : 0;
                const x = startX + (s * seatWidth) + extraSpace;
                const y = startY + (r * rowHeight);

                createSeat('seat', rowLetter + (s + 1), rowLetter, x, y);
            }
        }

        updateCapacity();
    });

    /* =========================================================
       CLEAR SEATS
    ========================================================= */
    function clearSeats() {
        document.querySelectorAll('.layout-seat, .aisle-element').forEach(element => element.remove());
        layoutItems = [];
        selectedItems = [];
        updatePropertiesPanel();
    }

    /* =========================================================
       CAPACITY
    ========================================================= */
    function updateCapacity() {
        const seats = layoutItems.filter(item => item.type === 'seat' || item.type === 'vip' || item.type === 'disabled');
        capacityInput.value = seats.length;
    }

    /* =========================================================
       ZOOM
    ========================================================= */
    function applyZoom() {
        hallCanvas.style.transform = `scale(${zoom})`;
    }

    document.getElementById('zoomIn').addEventListener('click', function() {
        zoom = Math.min(zoom + .1, 1.5);
        applyZoom();
    });

    document.getElementById('zoomOut').addEventListener('click', function() {
        zoom = Math.max(zoom - .1, .6);
        applyZoom();
    });

    document.getElementById('zoomReset').addEventListener('click', function() {
        zoom = 1;
        applyZoom();
    });

    /* =========================================================
       SCREEN DRAG
    ========================================================= */
    makeDraggable(document.getElementById('screenElement'));

    /* =========================================================
       SAVE JSON BEFORE SUBMIT
    ========================================================= */
    hallForm.addEventListener('submit', function() {
        hallLayoutInput.value = JSON.stringify({
            version: 1,
            canvas: {
                width: 1400,
                height: 650
            },
            screen: {
                x: parseInt(document.getElementById('screenElement').style.left) || 350,
                y: parseInt(document.getElementById('screenElement').style.top) || 45
            },
            elements: layoutItems
        });
    });

    /* =========================================================
       INITIAL GENERATION (LOAD EXISTING LAYOUT FOR EDIT)
    ========================================================= */
    /* =========================================================
       INITIAL GENERATION (LOAD EXISTING LAYOUT FOR EDIT)
    ========================================================= */
    const layoutInputValue = document.getElementById('hallLayout').value;
    let savedLayout = null;

    if (layoutInputValue && layoutInputValue.trim() !== '') {
        try {
            savedLayout = JSON.parse(layoutInputValue);
            if (typeof savedLayout === 'string') {
                savedLayout = JSON.parse(savedLayout);
            }
            console.log("Layout loaded successfully!", savedLayout);
        } catch (e) {
            console.error("Invalid layout JSON format. It failed to parse:", e);
        }
    }

    // لو الداتا سليمة وفيها عناصر، هنرسمها
    if (savedLayout && savedLayout.elements && savedLayout.elements.length > 0) {

        if (savedLayout.screen) {
            const screen = document.getElementById('screenElement');
            screen.style.left = savedLayout.screen.x + 'px';
            screen.style.top = savedLayout.screen.y + 'px';
        }

        savedLayout.elements.forEach(el => {
            if (el.type === 'aisle') {
                createAisle(el.x, el.y);
            } else {
                createSeat(el.type, el.seat_number, el.row, el.x, el.y);
            }
        });

        updateCapacity();

    } else {
        // لو مفيش خريطة متسجلة، هنطبع الديفولت
        console.log("No existing layout found. Generating default layout.");
        document.getElementById('generateLayout').click();
    }
</script>
@endsection

