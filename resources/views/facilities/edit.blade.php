{{--
| FILE: resources/views/facilities/edit.blade.php
| MODULE: Facility Management
--}}

@extends('layouts.app')

@section('title', 'Edit Facility | Campus Facility Booking System')

@section('content')

<div class="fx-page">

    @include('facilities._nav')

    <main class="fx-container">

        <section class="fx-hero">
            <div>
                <div class="fx-hero-icon">✏️</div>
                <h2>Edit Facility</h2>
                <p>Update facility information and availability.</p>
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
            <form action="{{ route('facilities.update', $facility) }}" method="POST">
                @csrf
                @method('PUT')

                @include('facilities._form', ['facility' => $facility])

                <div class="fx-actions">
                    <button type="submit" class="fx-btn">Save changes</button>
                    <a href="{{ route('facilities.show', $facility) }}" class="fx-btn fx-btn-light">Cancel</a>
                </div>
            </form>
        </div>

    </main>
</div>

@endsection
