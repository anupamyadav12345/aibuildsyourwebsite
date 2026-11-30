
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home | AI Website Builder</title>

    <link rel="stylesheet" href="{{ asset('../css/home.css') }}">
</head>

<body>

    <div class="home-container">

        <!-- Hero Section -->
        <div class="hero-section">

            <h1>Build Your Business Website with AI</h1>

            <p>
                Create a professional website for your business
                using your existing business information.
            </p>

        </div>

        <div class="home-cards">

            <!-- Create Website Card -->
            <div class="home-card">

                <h2>Create Your Website</h2>

                <p>
                    Start building your business website with AI.
                    Provide your business details, upload documents
                    and photos, and let AI generate your website.
                </p>

                <a href="{{ route('business.form') }}" class="create-website-btn">
                    Create Website
                </a>

            </div>

            <!-- View Existing Website Card -->
            <div class="home-card">

                <h2>View Your Website</h2>

                <p>
                    Already generated your business website?
                    Enter your business name below to access
                    your previously generated website.
                </p>

                <form action="{{ route('website.find') }}" method="POST">

                    @csrf

                    <label for="business_name">
                        Business Name
                    </label>

                    <input
                        type="text"
                        id="business_name"
                        name="business_name"
                        placeholder="Enter your business name"
                        value="{{ old('business_name') }}"
                        required
                    >

                    @error('business_name')
                        <p class="error-message">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit" class="home-btn">
                        View Website
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>
