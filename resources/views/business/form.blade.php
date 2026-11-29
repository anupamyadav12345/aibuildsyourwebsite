@extends('layout.app')

@section('title','Create Business website')

@section('content')


<div class="page-heading">
    <h1>Build Your Business Website</h1>
    <p>
        Share your business details, links or documents.
        Our AI will use this information to create your website.
    </p>
</div>

<form
    id="businessForm"
    action="{{ route('business.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    @if ($errors->any())
        <div class="error-container">
            <h3>Please correct the following errors:</h3>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-section">
        <h2>Business Information</h2>
        <label for="business_name">Business Name *</label>
        <small>Required. Maximum 150 characters.</small>
        <input
            type="text"
            name="business_name"
            id="business_name"
            placeholder="Enter your business name"
            value="{{ old('business_name') }}"
            maxlength="150"
            required
        >
        @error('business_name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="city">City</label>
        <small>Optional. Maximum 100 characters.</small>
        <input
            type="text"
            name="city"
            id="city"
            placeholder="Enter your business city"
            value="{{ old('city') }}"
            maxlength="100"
        >
        @error('city')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-section">
        <h2>Online Presence</h2>

        <label for="website_url">Website URL</label>
        <input
            type="url"
            name="website_url"
            id="website_url"
            placeholder="https://example.com"
            value="{{ old('website_url') }}"
        >
        @error('website_url')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="instagram_url">Instagram URL</label>
        <input
            type="url"
            name="instagram_url"
            id="instagram_url"
            placeholder="https://instagram.com/yourbusiness"
            value="{{ old('instagram_url') }}"
        >
        @error('instagram_url')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="facebook_url">Facebook URL</label>
        <input
            type="url"
            name="facebook_url"
            id="facebook_url"
            placeholder="https://facebook.com/yourbusiness"
            value="{{ old('facebook_url') }}"
        >
        @error('facebook_url')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="google_business_url">Google Business Listing URL</label>
        <input
            type="url"
            name="google_business_url"
            id="google_business_url"
            placeholder="Paste your Google Business listing link"
            value="{{ old('google_business_url') }}"
        >
        @error('google_business_url')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-section">
        <h2>Business Documents and Photos</h2>

        <label for="business_pdf">Business PDF / Document</label>
        <small>Max 1 PDF. Maximum file size: 5 MB.</small>
        <input
            type="file"
            name="business_pdf"
            id="business_pdf"
            accept=".pdf"
        >
        @error('business_pdf')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="price_list">Price List (PDF)</label>
        <small>Max 1 PDF1. Maximum file size: 5 MB.</small>
        <input
            type="file"
            name="price_list"
            id="price_list"
            accept=".pdf"
        >
        @error('price_list')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="photos">Business Photos</label>
        <small>JPG or PNG only. Maximum 4 photos, 5 MB per photo.</small>
        <input
            type="file"
            name="photos[]"
            id="photos"
            accept=".jpg,.jpeg,.png"
            multiple
        >
        @error('photos')
            <p class="error">{{ $message }}</p>
        @enderror
        @error('photos.*')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit">Generate My Website</button>
</form>

@endsection