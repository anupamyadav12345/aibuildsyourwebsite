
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
        $content = $website->website_content ?? [];
        $hero = $content['hero'] ?? [];
        $about = $content['about'] ?? [];
        $contact = $content['contact'] ?? [];
        $services = $content['services'] ?? [];
    @endphp

    <!-- Navigation -->
    <header class="header">
        <div class="container navbar">

            <h2 class="logo">
                {{ $business->business_name }}
            </h2>

            <nav>
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#services">Services</a>
                <a href="#contact">Contact</a>
            </nav>

        </div>
    </header>


    <!-- Hero Section -->
    <section class="hero" id="home">

        <div class="container hero-content">

            <p class="location">
                {{ $business->city ?? '' }}
            </p>

            <h1>
                {{ $hero['heading'] ?? $business->business_name }}
            </h1>

            <p>
                {{ $hero['subheading'] ?? 'Welcome to our website.' }}
            </p>

            <a href="#contact" class="btn">
                Contact Us
            </a>

        </div>

    </section>


    <!-- About Section -->
    <section class="section" id="about">

        <div class="container">

            <h2>
                {{ $about['title'] ?? 'About Us' }}
            </h2>

            <p>
                {{ $about['description'] ?? 'Learn more about our business.' }}
            </p>

        </div>

    </section>


    <!-- Services Section -->
    <section class="section services" id="services">

        <div class="container">

            <h2>Our Services</h2>

            <div class="service-list">

                @forelse($services as $service)

                    <div class="service-card">

                        @if(is_array($service))
                            <h3>{{ $service['name'] ?? 'Service' }}</h3>
                            <p>{{ $service['description'] ?? '' }}</p>
                        @else
                            <h3>{{ $service }}</h3>
                        @endif

                    </div>

                @empty

                    <p>Service information is not available yet.</p>

                @endforelse

            </div>

        </div>

    </section>


    <!-- Business Photos -->
    @php
        $photos = $business->files->where('file_type', 'photo');
    @endphp

    @if($photos->isNotEmpty())

        <section class="section">

            <div class="container">

                <h2>Our Gallery</h2>

                <div class="gallery">

                    @foreach($photos as $photo)

                        <img
                            src="{{ asset('storage/' . $photo->file_path) }}"
                            alt="{{ $business->business_name }}"
                        >

                    @endforeach

                </div>

            </div>

        </section>

    @endif


    <!-- Contact Section -->
    <section class="section contact" id="contact">

        <div class="container">

            <h2>Contact Us</h2>

            @if(!empty($contact['city']))
                <p>City: {{ $contact['city'] }}</p>
            @endif

            @if(!empty($contact['address']))
                <p>Address: {{ $contact['address'] }}</p>
            @endif

            @if(!empty($contact['phone']))
                <p>Phone: {{ $contact['phone'] }}</p>
            @endif

            @if(!empty($contact['email']))
                <p>Email: {{ $contact['email'] }}</p>
            @endif

        </div>

    </section>


    <!-- Footer -->
    <footer class="footer">

        <div class="container">

            <p>
                &copy; {{ date('Y') }}
                {{ $business->business_name }}.
                All rights reserved.
            </p>

        </div>

    </footer>

</body>
</html>
