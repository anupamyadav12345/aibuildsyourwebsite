
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $business->business_name }}</title>

    @vite(['resources/css/template.css'])
</head>

<body>

    @php
        $content = $website?->website_content ?? [];
    @endphp

    {{-- AI Generated Hero Section --}}
    <header>
        <h1>{{ $content['hero']['heading'] ?? $business->business_name }}</h1>

        <p>
            {{ $content['hero']['subheading'] ?? $business->city }}
        </p>
    </header>

    <main>

        {{-- AI Generated About Section --}}
        <section>
            <h2>{{ $content['about']['title'] ?? 'About Us' }}</h2>

            <p>
                {{ $content['about']['description'] ?? 'Business information is not available.' }}
            </p>
        </section>

        {{-- AI Generated Services --}}
        <section>
            <h2>Our Services</h2>

            @forelse($content['services'] ?? [] as $service)
                <div>
                    @if(is_array($service))
                        <h3>{{ $service['name'] ?? $service['title'] ?? 'Service' }}</h3>
                        <p>{{ $service['description'] ?? '' }}</p>
                    @else
                        <p>{{ $service }}</p>
                    @endif
                </div>
            @empty
                <p>No services available.</p>
            @endforelse
        </section>

        {{-- AI Generated Contact Information --}}
        <section>
            <h2>Contact Us</h2>

            <p>City: {{ $content['contact']['city'] ?? 'Not provided' }}</p>
            <p>Phone: {{ $content['contact']['phone'] ?? 'Not provided' }}</p>
            <p>Email: {{ $content['contact']['email'] ?? 'Not provided' }}</p>
            <p>Address: {{ $content['contact']['address'] ?? 'Not provided' }}</p>
        </section>

        {{-- Owner Confirmation --}}
        @if(!empty($content['needs_owner_confirmation']))
            <section>
                <h2>Information Requiring Confirmation</h2>

                @foreach($content['needs_owner_confirmation'] as $item)
                    <p>{{ $item }}</p>
                @endforeach
            </section>
        @endif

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
            <p><strong>Business ID:</strong> {{ $business->id }}</p>
            <p><strong>Files retrieved:</strong> {{ $business->files->count() }}</p>
            <p><strong>Generated website:</strong> {{ $website ? 'Yes' : 'No' }}</p>
        </section>

    </main>

</body>
</html>
