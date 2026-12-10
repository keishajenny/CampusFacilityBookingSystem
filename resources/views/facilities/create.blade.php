{{--
| FILE: resources/views/facilities/create.blade.php
| MODULE: Facility Management
--}}

@extends('layouts.app')

@section('title', 'Add New Facility | Campus Facility Booking System')

@section('content')

<div class="fx-page">

    @include('facilities._nav')

    <main class="fx-container">

        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">➕</div>
                <h2>Add New Facility</h2>
                <p>Register a new campus facility.</p>
            </div>

            <a href="{{ route('facilities.index') }}" class="fx-btn fx-btn-white">Back to facilities</a>
        </section>

        @if ($errors->any())
            <div class="fx-alert fx-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="fx-panel fx-form">
            <form action="{{ route('facilities.store') }}" method="POST">
                @csrf

                @include('facilities._form')

                <div class="fx-actions">
                    <button type="submit" class="fx-btn">Create facility</button>
                    <a href="{{ route('facilities.index') }}" class="fx-btn fx-btn-light">Cancel</a>
                </div>
            </form>
        </div>

    </main>
</div>

@endsection
