@extends('layout.app')

@section('title', 'AI Builds My Website')

@section('content')

    <h1>Build Your Business Website with AI</h1>

    <p>
        Share your business information, upload your documents
        and let AI create your professional website.
    </p>

    <a href="{{ route('business.form') }}">
        Get Started
    </a>

@endsection