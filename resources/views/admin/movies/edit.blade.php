@extends('layouts.admin')

@section('title', 'Add Movie — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       ADD MOVIE PAGE
    ===================================================== */

    .add-movie-page {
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

        display: inline-flex;

        align-items: center;

        gap: 8px;

        height: 38px;

        padding: 0 14px;

        border: 1px solid var(--border);

        border-radius: 7px;

        background: rgba(255, 255, 255, .035);

        color: #777;

        font-size: 10px;

        text-decoration: none;

        transition: .25s;
    }


    .back-btn:hover {

        color: #fff;

        background: rgba(255, 255, 255, .06);

        border-color: rgba(255, 255, 255, .14);
    }


    /* =====================================================
       FORM LAYOUT
    ===================================================== */

    .movie-form {

        display: grid;

        grid-template-columns:
            minmax(0, 1.65fr) minmax(280px, .75fr);

        gap: 20px;

        align-items: start;
    }


    /* =====================================================
       CARD
    ===================================================== */

    .form-card {

        border: 1px solid var(--border);

        border-radius: 11px;

        background: var(--surface);

        overflow: hidden;

        margin-bottom: 20px;
    }


    .form-card:last-child {

        margin-bottom: 0;
    }


    .form-card-header {

        min-height: 62px;

        padding: 0 20px;

        display: flex;

        align-items: center;

        gap: 11px;

        border-bottom: 1px solid var(--border);
    }


    .form-card-icon {

        width: 31px;

        height: 31px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 7px;

        color: var(--red);

        background: rgba(229, 9, 20, .09);

        font-size: 11px;
    }


    .form-card-header h3 {

        font-size: 12px;

        font-weight: 700;

        color: #fff;
    }


    .form-card-header p {

        color: #555;

        font-size: 8px;

        margin-top: 3px;
    }


    .form-card-body {

        padding: 22px;
    }


    /* =====================================================
       FORM GRID
    ===================================================== */

    .form-grid {

        display: grid;

        grid-template-columns:
            repeat(2, 1fr);

        gap: 18px;
    }


    .form-group {

        display: flex;

        flex-direction: column;

        gap: 8px;
    }


    .form-group.full {

        grid-column: 1 / -1;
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


    textarea.form-control {

        height: auto;

        min-height: 115px;

        padding: 13px;

        resize: vertical;

        line-height: 1.7;
    }


    .form-control::placeholder {

        color: #444;
    }


    .form-control:focus {

        border-color: rgba(229, 9, 20, .45);

        background: rgba(255, 255, 255, .05);

        box-shadow: 0 0 0 3px rgba(229, 9, 20, .04);
    }


    select.form-control {

        cursor: pointer;
    }


    select.form-control option {

        background: #111;

        color: #fff;
    }


    /* =====================================================
       INPUT WITH ICON
    ===================================================== */

    .input-wrapper {

        position: relative;
    }


    .input-wrapper .form-control {

        padding-left: 37px;
    }


    .input-icon {

        position: absolute;

        left: 13px;

        top: 50%;

        transform: translateY(-50%);

        color: #555;

        font-size: 10px;

        pointer-events: none;
    }


    /* =====================================================
       CHARACTER COUNT
    ===================================================== */

    .field-footer {

        display: flex;

        justify-content: space-between;

        color: #444;

        font-size: 8px;

        margin-top: -2px;
    }


    /* =====================================================
       POSTER UPLOAD
    ===================================================== */

    .poster-upload {

        position: relative;

        width: 100%;

        min-height: 340px;

        border: 1px dashed rgba(255, 255, 255, .13);

        border-radius: 9px;

        display: flex;

        align-items: center;

        justify-content: center;

        text-align: center;

        background: rgba(255, 255, 255, .018);

        overflow: hidden;

        transition: .25s;

        cursor: pointer;
    }


    .poster-upload:hover {

        border-color: rgba(229, 9, 20, .5);

        background: rgba(229, 9, 20, .025);
    }


    .poster-upload-content {

        padding: 30px;

    }


    .poster-icon {

        width: 55px;

        height: 55px;

        margin: 0 auto 15px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 10px;

        color: var(--red);

        background: rgba(229, 9, 20, .09);

        font-size: 18px;
    }


    .poster-upload h4 {

        color: #ddd;

        font-size: 11px;

        margin-bottom: 7px;
    }


    .poster-upload p {

        color: #555;

        font-size: 8px;

        line-height: 1.6;

        margin-bottom: 15px;
    }


    .upload-btn {

        display: inline-flex;

        align-items: center;

        gap: 7px;

        padding: 9px 13px;

        border-radius: 6px;

        color: #bbb;

        background: rgba(255, 255, 255, .06);

        font-size: 8px;

        font-weight: 600;
    }


    .poster-upload input {

        position: absolute;

        z-index: 10;

        inset: 0;

        opacity: 0;

        cursor: pointer;
    }


    .poster-preview {

        display: none;

        width: 100%;

        height: 100%;

        position: absolute;

        inset: 0;
    }


    .poster-preview img {

        width: 100%;

        height: 100%;

        object-fit: cover;
    }


    .poster-preview-overlay {

        position: absolute;

        inset: 0;

        display: flex;

        align-items: flex-end;

        justify-content: center;

        padding: 15px;

        background: linear-gradient(transparent 45%,
                rgba(0, 0, 0, .85));
    }


    .change-poster {

        padding: 9px 14px;

        border: 1px solid rgba(255, 255, 255, .15);

        border-radius: 6px;

        background: rgba(0, 0, 0, .65);

        color: #fff;

        font-size: 8px;

        cursor: pointer;
    }


    /* =====================================================
       SIDE INFO
    ===================================================== */

    .info-box {

        padding: 15px;

        border: 1px solid rgba(255, 255, 255, .06);

        border-radius: 8px;

        background: rgba(255, 255, 255, .025);

        margin-top: 15px;
    }


    .info-box-title {

        display: flex;

        align-items: center;

        gap: 7px;

        color: #aaa;

        font-size: 9px;

        font-weight: 600;

        margin-bottom: 9px;
    }


    .info-box-title i {

        color: var(--red);

        font-size: 9px;
    }


    .info-box p {

        color: #555;

        font-size: 8px;

        line-height: 1.7;
    }


    /* =====================================================
       SWITCH
    ===================================================== */

    .switch-row {

        display: flex;

        align-items: center;

        justify-content: space-between;

        padding: 13px 0;

        border-bottom: 1px solid rgba(255, 255, 255, .045);
    }


    .switch-row:last-child {

        border-bottom: none;

        padding-bottom: 0;
    }


    .switch-info strong {

        display: block;

        color: #bbb;

        font-size: 9px;

        margin-bottom: 4px;
    }


    .switch-info span {

        color: #555;

        font-size: 8px;
    }


    .switch {

        position: relative;

        width: 38px;

        height: 21px;
    }


    .switch input {

        opacity: 0;

        width: 0;

        height: 0;
    }


    .slider {

        position: absolute;

        inset: 0;

        border-radius: 30px;

        background: #222;

        cursor: pointer;

        transition: .25s;
    }


    .slider::before {

        content: "";

        position: absolute;

        width: 15px;

        height: 15px;

        left: 3px;

        top: 3px;

        border-radius: 50%;

        background: #666;

        transition: .25s;
    }


    .switch input:checked+.slider {

        background: rgba(229, 9, 20, .35);
    }


    .switch input:checked+.slider::before {

        transform: translateX(17px);

        background: var(--red);
    }


    /* =====================================================
       FORM ACTIONS
    ===================================================== */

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

        padding: 0 18px;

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

        transition: .25s;
    }


    .cancel-btn:hover {

        color: #fff;

        background: rgba(255, 255, 255, .05);
    }


    .save-btn {

        height: 40px;

        padding: 0 20px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        border: none;

        border-radius: 7px;

        background: var(--red);

        color: white;

        font-size: 9px;

        font-weight: 700;

        cursor: pointer;

        transition: .25s;

        box-shadow: 0 8px 20px rgba(229, 9, 20, .15);
    }


    .save-btn:hover {

        background: var(--red-dark);

        transform: translateY(-1px);

        box-shadow: 0 10px 25px rgba(229, 9, 20, .25);
    }


    /* =====================================================
       ERROR
    ===================================================== */

    .input-error {

        color: #ef4444;

        font-size: 8px;

        margin-top: -3px;
    }


    .has-error {

        border-color: rgba(239, 68, 68, .5) !important;
    }

    /* =====================================================
       ALERTS
    ===================================================== */
    .success-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: 1px solid rgba(34, 197, 94, 0.2);
        border-radius: 8px;
        background: rgba(34, 197, 94, 0.08);
        color: #22c55e;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 12px;
        font-weight: 600;
    }

    .success-alert i {
        font-size: 16px;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media(max-width: 1000px) {

        .movie-form {

            grid-template-columns: 1fr;
        }


        .poster-upload {

            min-height: 300px;
        }
    }


    @media(max-width: 650px) {

        .page-header {

            align-items: flex-start;

            flex-direction: column;
        }


        .form-grid {

            grid-template-columns: 1fr;
        }


        .form-group.full {

            grid-column: auto;
        }


        .form-card-body {

            padding: 17px;
        }


        .form-actions {

            flex-direction: column-reverse;
        }


        .cancel-btn,
        .save-btn {

            width: 100%;
        }
    }
</style>



<div class="add-movie-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <div class="page-header">

        <div class="page-header-left">

            <h2>
                Edit Movie
            </h2>

            <p>
                Update the movie details
            </p>

        </div>


        <a
            href="{{ route('admin.movies') }}"
            class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Movies

        </a>

    </div>


    <!-- =====================================================
         FORM
    ====================================================== -->

    <form
        action="{{ route('admin.movies.update', $movie->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="movie-form">

        @csrf
        @method('PUT')


        <!-- =================================================
             LEFT COLUMN
        ================================================== -->

        <div>


            <!-- =============================================
                 BASIC INFORMATION
            ============================================== -->

            <div class="form-card">


                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-film"></i>

                    </div>

                    <div>

                        <h3>
                            Basic Information
                        </h3>

                        <p>
                            Main information about the movie
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <div class="form-grid">


                        <!-- TITLE -->

                        <div class="form-group full">

                            <label class="form-label">
                                Movie Title <span>*</span>
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-heading input-icon"></i>

                                <input
                                    type="text"
                                    name="title"
                                    value="{{ old('title', $movie->title) }}"
                                    class="form-control @error('title') has-error @enderror"
                                    placeholder="Enter movie title"
                                    required>

                            </div>

                            @error('title')

                            <div class="input-error">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>


                        <!-- ORIGINAL TITLE -->

                        <div class="form-group">

                            <label class="form-label">
                                Original Title
                            </label>

                            <input
                                type="text"
                                name="original_title"
                                value="{{ old('original_title', $movie->original_title) }}"
                                class="form-control"
                                placeholder="Original movie title">

                        </div>


                        <!-- RELEASE DATE -->

                        <div class="form-group">

                            <label class="form-label">
                                Release Date <span>*</span>
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-regular fa-calendar input-icon"></i>

                                <input
                                    type="date"
                                    name="release_date"
                                    value="{{ old('release_date', $movie->release_date) }}"
                                    class="form-control @error('release_date') has-error @enderror"
                                    required>

                            </div>

                            @error('release_date')

                            <div class="input-error">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>


                        <!-- DESCRIPTION -->

                        <div class="form-group full">

                            <label class="form-label">
                                Description <span>*</span>
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                class="form-control @error('description') has-error @enderror"
                                placeholder="Write a short description about the movie..."
                                maxlength="1000"
                                required>{{ old('description', $movie->description) }}</textarea>

                            <div class="field-footer">

                                <span>
                                    Maximum 1000 characters
                                </span>

                                <span id="descriptionCount">
                                    0 / 1000
                                </span>

                            </div>

                            @error('description')

                            <div class="input-error">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>


                    </div>

                </div>

            </div>


            <!-- =============================================
                 MOVIE DETAILS
            ============================================== -->

            <div class="form-card">


                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-sliders"></i>

                    </div>

                    <div>

                        <h3>
                            Movie Details
                        </h3>

                        <p>
                            Classification and movie specifications
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <div class="form-grid">


                        <!-- GENRE -->

                        <div class="form-group">

                            <label class="form-label">
                                Genre <span>*</span>
                            </label>

                            <select
                                name="genre"
                                class="form-control @error('genre') has-error @enderror"
                                required>

                                <option value="">
                                    Select genre
                                </option>

                                <option
                                    value="action"
                                    {{ old('genre', $movie->genre) == 'action' ? 'selected' : '' }}>
                                    Action
                                </option>

                                <option
                                    value="comedy"
                                    {{ old('genre', $movie->genre) == 'comedy' ? 'selected' : '' }}>
                                    Comedy
                                </option>

                                <option
                                    value="drama"
                                    {{ old('genre', $movie->genre) == 'drama' ? 'selected' : '' }}>
                                    Drama
                                </option>

                                <option
                                    value="horror"
                                    {{ old('genre', $movie->genre) == 'horror' ? 'selected' : '' }}>
                                    Horror
                                </option>

                                <option
                                    value="sci-fi"
                                    {{ old('genre', $movie->genre) == 'sci-fi' ? 'selected' : '' }}>
                                    Sci-Fi
                                </option>

                                <option
                                    value="thriller"
                                    {{ old('genre', $movie->genre) == 'thriller' ? 'selected' : '' }}>
                                    Thriller
                                </option>

                            </select>

                        </div>


                        <!-- DURATION -->

                        <div class="form-group">

                            <label class="form-label">
                                Duration <span>*</span>
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-regular fa-clock input-icon"></i>

                                <input
                                    type="number"
                                    name="duration"
                                    value="{{ old('duration', $movie->duration) }}"
                                    min="1"
                                    class="form-control"
                                    placeholder="Minutes"
                                    required>

                            </div>

                        </div>


                        <!-- LANGUAGE -->

                        <div class="form-group">

                            <label class="form-label">
                                Language
                            </label>

                            <select
                                name="language"
                                class="form-control">

                                <option value="">
                                    Select language
                                </option>

                                <option value="English" {{ old('language', $movie->language) == 'English' ? 'selected' : '' }}>
                                    English
                                </option>

                                <option value="Arabic" {{ old('language', $movie->language) == 'Arabic' ? 'selected' : '' }}>
                                    Arabic
                                </option>

                                <option value="French" {{ old('language', $movie->language) == 'French' ? 'selected' : '' }}>
                                    French
                                </option>

                                <option value="Spanish" {{ old('language', $movie->language) == 'Spanish' ? 'selected' : '' }}>
                                    Spanish
                                </option>

                                <option value="Other" {{ old('language', $movie->language) == 'Other' ? 'selected' : '' }}>
                                    Other
                                </option>

                            </select>

                        </div>


                        <!-- RATING -->

                        <div class="form-group">

                            <label class="form-label">
                                Rating
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-star input-icon"></i>

                                <input
                                    type="number"
                                    name="rating"
                                    value="{{ old('rating', $movie->rating) }}"
                                    min="0"
                                    max="10"
                                    step="0.1"
                                    class="form-control"
                                    placeholder="0 - 10">

                            </div>

                        </div>


                        <!-- AGE RATING -->

                        <div class="form-group">

                            <label class="form-label">
                                Age Rating
                            </label>

                            <select
                                name="age_rating"
                                class="form-control">

                                <option value="">
                                    Select age rating
                                </option>

                                <option value="G" {{ old('age_rating', $movie->age_rating) == 'G' ? 'selected' : '' }}>
                                    G — General
                                </option>

                                <option value="PG" {{ old('age_rating', $movie->age_rating) == 'PG' ? 'selected' : '' }}>
                                    PG — Parental Guidance
                                </option>

                                <option value="PG-13" {{ old('age_rating', $movie->age_rating) == 'PG-13' ? 'selected' : '' }}>
                                    PG-13
                                </option>

                                <option value="R" {{ old('age_rating', $movie->age_rating) == 'R' ? 'selected' : '' }}>
                                    R — Restricted
                                </option>

                                <option value="18+" {{ old('age_rating', $movie->age_rating) == '18+' ? 'selected' : '' }}>
                                    18+
                                </option>

                            </select>

                        </div>


                        <!-- COUNTRY -->

                        <div class="form-group">

                            <label class="form-label">
                                Country
                            </label>

                            <input
                                type="text"
                                name="country"
                                value="{{ old('country', $movie->country) }}"
                                class="form-control"
                                placeholder="e.g. United States">

                        </div>


                        <!-- DIRECTOR -->

                        <div class="form-group full">

                            <label class="form-label">
                                Director
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-user-tie input-icon"></i>

                                <input
                                    type="text"
                                    name="director"
                                    value="{{ old('director', $movie->director) }}"
                                    class="form-control"
                                    placeholder="Director name">

                            </div>

                        </div>


                        <!-- CAST -->

                        <div class="form-group full">

                            <label class="form-label">
                                Cast
                            </label>

                            <input
                                type="text"
                                name="cast"
                                value="{{ old('cast', $movie->cast) }}"
                                class="form-control"
                                placeholder="e.g. Actor One, Actor Two, Actor Three">

                        </div>


                    </div>

                </div>

            </div>


            <!-- =============================================
                 TRAILER
            ============================================== -->

            <div class="form-card">


                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-brands fa-youtube"></i>

                    </div>

                    <div>

                        <h3>
                            Trailer & Media
                        </h3>

                        <p>
                            Add the movie trailer and promotional content
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <div class="form-grid">


                        <!-- TRAILER URL -->

                        <div class="form-group full">

                            <label class="form-label">
                                Trailer URL
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-link input-icon"></i>

                                <input
                                    type="url"
                                    name="trailer_url"
                                    value="{{ old('trailer_url', $movie->trailer_url) }}"
                                    class="form-control"
                                    placeholder="https://youtube.com/watch?v=...">

                            </div>

                        </div>


                    </div>

                </div>

            </div>


        </div>


        <!-- =================================================
             RIGHT COLUMN
        ================================================== -->

        <div>


            <!-- =============================================
                 POSTER
            ============================================== -->

            <div class="form-card">


                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-regular fa-image"></i>

                    </div>

                    <div>

                        <h3>
                            Movie Poster
                        </h3>

                        <p>
                            Upload the official poster
                        </p>

                    </div>

                </div>


                <div class="form-card-body">


                    <div class="poster-upload" id="posterUpload">

                        
                        <div
                            class="poster-upload-content"
                            id="posterUploadContent"
                            style="display: {{ $movie->poster ? 'none' : 'block' }};">

                            <div class="poster-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <h4>Upload Movie Poster</h4>
                            <p>Drag & drop your image here<br>or click to browse</p>
                            <span class="upload-btn">
                                <i class="fa-solid fa-upload"></i>
                                Choose Image
                            </span>
                        </div>


                        <input
                            type="file"
                            name="poster"
                            id="poster"
                            accept="image/jpeg,image/png,image/webp"
                            style="z-index: 10;">


                        <div
                            class="poster-preview"
                            id="posterPreview"
                            style="display: {{ $movie->poster ? 'block' : 'none' }};">

                            <img
                                src="{{ $movie->poster ? asset('storage/' . $movie->poster) : '' }}"
                                id="posterPreviewImage"
                                alt="Poster Preview">

                            <div class="poster-preview-overlay">
                                <span class="change-poster">
                                    <i class="fa-solid fa-camera"></i>
                                    Change Poster
                                </span>
                            </div>
                        </div>

                    </div>


                    <div class="info-box">

                        <div class="info-box-title">

                            <i class="fa-solid fa-circle-info"></i>

                            Poster Guidelines

                        </div>

                        <p>
                            Recommended size: 600 × 900 pixels.
                            Supported formats: JPG, PNG and WebP.
                            Maximum file size: 5 MB.
                        </p>

                    </div>


                </div>

            </div>


            <!-- =============================================
                 VISIBILITY
            ============================================== -->

            <div class="form-card">


                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-eye"></i>

                    </div>

                    <div>

                        <h3>
                            Visibility
                        </h3>

                        <p>
                            Control how the movie appears
                        </p>

                    </div>

                </div>


                <div class="form-card-body">


                    <!-- PUBLISHED -->

                    <div class="switch-row">

                        <div class="switch-info">

                            <strong>
                                Publish Movie
                            </strong>

                            <span>
                                Make movie visible to customers
                            </span>

                        </div>


                        <label class="switch">

                            <input
                                type="checkbox"
                                name="is_published"
                                value="1"
                                {{ old('is_published', $movie->is_published) ? 'checked' : '' }}>

                            <span class="slider"></span>

                        </label>

                    </div>


                    <!-- FEATURED -->

                    <div class="switch-row">

                        <div class="switch-info">

                            <strong>
                                Featured Movie
                            </strong>

                            <span>
                                Show movie in featured section
                            </span>

                        </div>


                        <label class="switch">

                            <input
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                {{ old('is_featured', $movie->is_featured) ? 'checked' : '' }}>

                            <span class="slider"></span>

                        </label>

                    </div>


                </div>

            </div>


            <!-- =============================================
                 STATUS
            ============================================== -->

            <div class="form-card">


                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                    <div>

                        <h3>
                            Movie Status
                        </h3>

                        <p>
                            Current availability
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <div class="form-group">

                        <label class="form-label">
                            Status <span>*</span>
                        </label>

                        <select
                            name="status"
                            class="form-control"
                            required>

                            <option
                                value="showing"
                                {{ old('status', $movie->status) == 'showing' ? 'selected' : '' }}>
                                Currently Showing
                            </option>

                            <option
                                value="coming_soon"
                                {{ old('status', $movie->status) == 'coming_soon' ? 'selected' : '' }}>
                                Coming Soon
                            </option>

                            <option
                                value="ended"
                                {{ old('status', $movie->status) == 'ended' ? 'selected' : '' }}>
                                Ended
                            </option>

                        </select>

                    </div>

                </div>

            </div>


        </div>


        <!-- =================================================
             FORM ACTIONS
        ================================================== -->

        <div
            class="form-card"
            style="grid-column: 1 / -1; margin-bottom: 0;">

            <div class="form-actions">


                <a
                    href="{{ route('admin.movies') }}"
                    class="cancel-btn">

                    Cancel

                </a>


                <button
                    type="submit"
                    class="save-btn">

                    <i class="fa-solid fa-check"></i>

                    Update Movie

                </button>


            </div>

        </div>


    </form>


</div>




<script>
    /* =====================================================
       DESCRIPTION COUNTER
    ===================================================== */

    const description =
        document.getElementById('description');

    const descriptionCount =
        document.getElementById('descriptionCount');


    function updateDescriptionCount() {

        const length =
            description.value.length;

        descriptionCount.textContent =
            `${length} / 1000`;
    }


    description.addEventListener(
        'input',
        updateDescriptionCount
    );


    updateDescriptionCount();


    /* =====================================================
       POSTER PREVIEW
    ===================================================== */

    const poster =
        document.getElementById('poster');

    const posterPreview =
        document.getElementById('posterPreview');

    const posterPreviewImage =
        document.getElementById('posterPreviewImage');

    const posterUploadContent =
        document.getElementById('posterUploadContent');


    poster.addEventListener('change', function() {

        const file = this.files[0];

        if (!file) {

            posterPreview.style.display = 'none';

            posterUploadContent.style.display = 'block';

            return;
        }


        if (!file.type.startsWith('image/')) {

            cineToast('Please select a valid image.', 'error');

            this.value = '';

            return;
        }


        const reader =
            new FileReader();


        reader.onload = function(event) {

            posterPreviewImage.src =
                event.target.result;

            posterPreview.style.display =
                'block';

            posterUploadContent.style.display =
                'none';
        };


        reader.readAsDataURL(file);

    });
</script>


@endsection

