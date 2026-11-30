
@extends('layout.app')

@section('title', 'AI Website Builder')

@section('content')

<div class="container">

    <h1>Create Your Business Website</h1>

    <form action="{{ route('business.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- Business Name -->
        <div>
            <label for="business_name">Business Name *</label>

            <input
                type="text"
                name="business_name"
                id="business_name"
                value="{{ old('business_name') }}"
                required
                maxlength="150"
            >

            @error('business_name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- City -->
        <div>
            <label for="city">City</label>

            <input
                type="text"
                name="city"
                id="city"
                value="{{ old('city') }}"
            >

            @error('city')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Website URL -->
        <div>
            <label for="website_url">Website URL</label>

            <input
                type="url"
                name="website_url"
                id="website_url"
                value="{{ old('website_url') }}"
            >

            @error('website_url')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Instagram -->
        <div>
            <label for="instagram_url">Instagram URL</label>

            <input
                type="url"
                name="instagram_url"
                id="instagram_url"
                value="{{ old('instagram_url') }}"
            >

            @error('instagram_url')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Facebook -->
        <div>
            <label for="facebook_url">Facebook URL</label>

            <input
                type="url"
                name="facebook_url"
                id="facebook_url"
                value="{{ old('facebook_url') }}"
            >

            @error('facebook_url')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Google Business -->
        <div>
            <label for="google_business_url">Google Business URL</label>

            <input
                type="url"
                name="google_business_url"
                id="google_business_url"
                value="{{ old('google_business_url') }}"
            >

            @error('google_business_url')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Business PDF -->
        <div>
            <label for="business_pdf">Business PDF</label>

            <input
                type="file"
                name="business_pdf"
                id="business_pdf"
                accept=".pdf"
            >

            @error('business_pdf')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Price List -->
        <div>
            <label for="price_list">Price List PDF</label>

            <input
                type="file"
                name="price_list"
                id="price_list"
                accept=".pdf"
            >

            @error('price_list')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Photos -->
        <div>
            <label for="photos">Business Photos</label>

            <input
                type="file"
                name="photos[]"
                id="photos"
                accept="image/*"
                multiple
            >

            @error('photos')
                <p style="color: red;">{{ $message }}</p>
            @enderror

            @error('photos.*')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">
            Generate My Website
        </button>

    </form>

</div>

@endsection
