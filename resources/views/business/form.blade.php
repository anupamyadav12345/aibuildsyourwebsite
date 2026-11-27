@extends('layout.app')

@section('title','Create Business website')

@section('content')

<div class="container">

    <h1>Build Your Business Website</h1>

    <p>
        Share any available information about your business.
        Our AI will use it to create your website.
    </p>

    <form
        action="{{ route('business.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <!-- VALIDATION ERRORS -->
        @if ($errors->any())
            <div class="error-container">
                <h3>Please correct these errors:</h3>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- 1. BUSINESS INFORMATION -->
        <section>

            <h2>1. Business Information</h2>

            <div>
                <label for="business_name">Business Name</label>

                <input
                    type="text"
                    id="business_name"
                    name="business_name"
                    value="{{ old('business_name') }}"
                    placeholder="Enter business name"
                >

                @error('business_name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category">Business Category</label>

                <input
                    type="text"
                    id="category"
                    name="category"
                    value="{{ old('category') }}"
                    placeholder="Restaurant, Salon, Clothing Store..."
                >

                @error('category')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="city">City</label>

                <input
                    type="text"
                    id="city"
                    name="city"
                    value="{{ old('city') }}"
                    placeholder="Enter city"
                >

                @error('city')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description">Business Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe your business and services"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

        </section>


        <hr>


        <!-- 2. CONTACT INFORMATION -->
        <section>

            <h2>2. Contact Information</h2>

            <div>
                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Enter phone number"
                >

                @error('phone')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact_email">Business Email</label>

                <input
                    type="email"
                    id="contact_email"
                    name="contact_email"
                    value="{{ old('contact_email') }}"
                    placeholder="business@example.com"
                >

                @error('contact_email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address">Business Address</label>

                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="Enter business address"
                >{{ old('address') }}</textarea>

                @error('address')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

        </section>


        <hr>


        <!-- 3. ONLINE PRESENCE -->
        <section>

            <h2>3. Online Presence</h2>

            <p>Provide any available business links.</p>

            <div>
                <label for="website_url">Existing Website</label>

                <input
                    type="url"
                    id="website_url"
                    name="website_url"
                    value="{{ old('website_url') }}"
                    placeholder="https://example.com"
                >

                @error('website_url')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="instagram_url">Instagram URL</label>

                <input
                    type="url"
                    id="instagram_url"
                    name="instagram_url"
                    value="{{ old('instagram_url') }}"
                    placeholder="https://instagram.com/..."
                >

                @error('instagram_url')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="facebook_url">Facebook URL</label>

                <input
                    type="url"
                    id="facebook_url"
                    name="facebook_url"
                    value="{{ old('facebook_url') }}"
                    placeholder="https://facebook.com/..."
                >

                @error('facebook_url')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="linkedin_url">LinkedIn URL</label>

                <input
                    type="url"
                    id="linkedin_url"
                    name="linkedin_url"
                    value="{{ old('linkedin_url') }}"
                    placeholder="https://linkedin.com/..."
                >

                @error('linkedin_url')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="google_business_url">Google Business Listing</label>

                <input
                    type="url"
                    id="google_business_url"
                    name="google_business_url"
                    value="{{ old('google_business_url') }}"
                    placeholder="Paste Google Business URL"
                >

                @error('google_business_url')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

        </section>


        <hr>


        <!-- 4. BUSINESS DOCUMENTS -->
        <section>

            <h2>4. Business Documents</h2>

            <div>
                <label for="business_pdf">Business Profile (PDF)</label>

                <input
                    type="file"
                    id="business_pdf"
                    name="business_pdf"
                    accept=".pdf,application/pdf"
                >

                @error('business_pdf')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price_list">Price List (PDF)</label>

                <input
                    type="file"
                    id="price_list"
                    name="price_list"
                    accept=".pdf,application/pdf"
                >

                @error('price_list')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="other_documents">Other Documents (PDF)</label>

                <input
                    type="file"
                    id="other_documents"
                    name="other_documents[]"
                    accept=".pdf,application/pdf"
                    multiple
                >

                @error('other_documents')
                    <p class="error">{{ $message }}</p>
                @enderror

                @error('other_documents.*')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

        </section>


        <hr>


        <!-- 5. BUSINESS IMAGES -->
        <section>

            <h2>5. Business Images</h2>

            <div>
                <label for="logo">Business Logo</label>

                <input
                    type="file"
                    id="logo"
                    name="logo"
                    accept="image/jpeg,image/png,image/webp"
                >

                @error('logo')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="photos">Business Photos</label>

                <input
                    type="file"
                    id="photos"
                    name="photos[]"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                >

                @error('photos')
                    <p class="error">{{ $message }}</p>
                @enderror

                @error('photos.*')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

        </section>


        <hr>


        <!-- 6. ADDITIONAL INSTRUCTIONS -->
        <section>

            <h2>6. Additional Instructions</h2>

            <label for="instructions">
                How would you like your website to look?
            </label>

            <textarea
                id="instructions"
                name="instructions"
                rows="4"
                placeholder="Example: I want a modern, premium-looking website..."
            >{{ old('instructions') }}</textarea>

            @error('instructions')
                <p class="error">{{ $message }}</p>
            @enderror

        </section>


        <br>

        <button type="submit">
            Submit Business Information
        </button>

    </form>

</div>

@endsection