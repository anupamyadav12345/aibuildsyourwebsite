<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $business->business_name }}</title>

    @vite(['resources/css/template.css'])
</head>

<body>

    {{-- Hero Section --}}
    <header>
        <h1>{{ $business->business_name }}</h1>

        @if($business->city)
            <p>{{ $business->city }}</p>
        @endif
    </header>


    <main>

        {{-- Business Information --}}
        <section>
            <h2>Business Information</h2>

            <p class="label">Business ID</p>
            <p>{{ $business->id }}</p>

            <p class="label">Business Name</p>
            <p>{{ $business->business_name }}</p>

            <p class="label">City</p>
            <p>{{ $business->city ?? 'Not provided' }}</p>
        </section>


        {{-- Business Links --}}
        <section>
            <h2>Find Us Online</h2>

            @if($business->website_url)
                <p>
                    Website:
                    <a href="{{ $business->website_url }}" target="_blank" rel="noopener noreferrer">
                        Visit Website
                    </a>
                </p>
            @endif

            @if($business->instagram_url)
                <p>
                    Instagram:
                    <a href="{{ $business->instagram_url }}" target="_blank" rel="noopener noreferrer">
                        Visit Instagram
                    </a>
                </p>
            @endif

            @if($business->facebook_url)
                <p>
                    Facebook:
                    <a href="{{ $business->facebook_url }}" target="_blank" rel="noopener noreferrer">
                        Visit Facebook
                    </a>
                </p>
            @endif

            @if($business->google_business_url)
                <p>
                    Google Business:
                    <a href="{{ $business->google_business_url }}" target="_blank" rel="noopener noreferrer">
                        View Business
                    </a>
                </p>
            @endif

        </section>


        {{-- Uploaded Photos --}}
        <section>
            <h2>Our Photos</h2>

            <div class="business-photos">

                @forelse($business->files->where('file_type', 'photo') as $file)

                    <img
                        src="{{ asset('storage/' . $file->file_path) }}"
                        alt="{{ $file->original_name }}"
                    >

                @empty

                    <p>No photos uploaded.</p>

                @endforelse

            </div>
        </section>


        {{-- Uploaded Documents --}}
        <section>
            <h2>Uploaded Documents</h2>

            @forelse($business->files->whereIn('file_type', ['business_pdf', 'price_list']) as $file)

                <div>
                    <p><strong>{{ $file->original_name }}</strong></p>
                    <p>Type: {{ $file->file_type }}</p>

                    @if($file->extracted_text)
                        <details>
                            <summary>View extracted text</summary>
                            <pre>{{ $file->extracted_text }}</pre>
                        </details>
                    @endif
                </div>

            @empty

                <p>No documents uploaded.</p>

            @endforelse
        </section>


        {{-- Extracted Website Content --}}
        <section>
            <h2>Extracted Website Information</h2>

            @if($business->website_content)
                <p>{{ $business->website_content }}</p>
            @else
                <p>No website content extracted.</p>
            @endif
        </section>


        {{-- Database Verification --}}
        <section class="verification">
            <h2>Database Verification</h2>

            <p><strong>Record found:</strong> Yes</p>

            <p>
                <strong>Business ID:</strong>
                {{ $business->id }}
            </p>

            <p>
                <strong>Files retrieved:</strong>
                {{ $business->files->count() }}
            </p>
        </section>

    </main>

</body>
</html>