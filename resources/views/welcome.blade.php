<x-guest-layout>
    <style>
        :root {
            --primary-color: #ff7e5f;
            --secondary-color: #feb47b;
            --light-bg: #f9f9f9;
            --dark-bg: #222;
            --light-text: #333;
            --dark-text: #f1f1f1;
            --featured-bg: #ffffff;
        }

        [data-theme="dark"] {
            --primary-color: #ff7e5f;
            --secondary-color: #ff9772;
            --light-bg: #333;
            --dark-bg: #111;
            --light-text: #f1f1f1;
            --dark-text: #aaa;
            --featured-bg: #282828;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: var(--light-text);
            background-color: var(--light-bg);
            transition: background-color 0.3s, color 0.3s;
        }

        /* Navigation */
        .navigation {
            background: var(--dark-bg);
            color: var(--dark-text);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .dark-mode-toggle {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .dark-mode-toggle:hover {
            background: var(--secondary-color);
        }

        /* Header */
        .header {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            text-align: center;
            /* padding: 60px 20px; */
            height: 100vh;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .header .cta-buttons .button {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .header .cta-buttons .button:hover {
            background: #fff3e0;
        }

        .container {
            display: flex;
            align-items: center;
            text-align: center;
            justify-content: center;
            height: 100%;
        }

        @media (min-width: 768px) {
            .container {
                height: 75%;
            }
        }

        /* About Section */
        .about {
            text-align: center;
            padding: 40px 20px;
            background: var(--light-bg);
            color: var(--light-text);
        }

        .about h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .about .features {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .about .feature {
            max-width: 300px;
            margin: 10px;
        }

        /* Featured Articles */
        .featured-articles {
            padding: 40px 20px;
            background: var(--featured-bg);
            color: var(--light-text);
        }

        .featured-articles h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .featured-articles .articles {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .featured-articles .article {
            background: var(--light-bg);
            border-radius: 8px;
            margin: 10px;
            padding: 20px;
            max-width: 300px;
            text-align: center;
            transition: transform 0.2s;
        }

        .featured-articles .article:hover {
            transform: translateY(-5px);
        }

        .featured-articles .article img {
            width: 100%;
            border-radius: 8px;
        }

        /* Footer */
        .footer {
            background: var(--dark-bg);
            color: var(--dark-text);
            text-align: center;
            padding: 10px 0;
        }
    </style>

    <!-- Navigation Menu -->
    @livewire('navigation-menu')

    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <div>
                <h1>Inspire. Engage. Support.</h1>
                <p>A platform where ideas take shape, discussions thrive, and authors grow.</p>
                <div class="cta-buttons">
                    <a class="button text-decoration-none" href="{{ route('register') }}" wire:navigate>Join Us</a>
                    {{-- <button onclick="scrollToSection('explore')">Explore Articles</button> --}}
                </div>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section class="about" id="about">
        <h2>What is {{ config('app.name') }}?</h2>
        <p>Write, engage, and support! A platform for writers, readers, and critics to connect and thrive.</p>
        <div class="features">
            <div class="feature">
                <h3>Write</h3>
                <p>Unleash your creativity by writing articles on topics you’re passionate about.</p>
            </div>
            <div class="feature">
                <h3>Engage</h3>
                <p>Discuss, critique, and connect with like-minded individuals.</p>
            </div>
            <div class="feature">
                <h3>Support</h3>
                <p>Show your appreciation by supporting authors financially.</p>
            </div>
        </div>
    </section>

    {{-- <!-- Featured Articles Section -->
    <section class="featured-articles" id="explore">
        <h2>Featured Articles</h2>
        <div class="articles">
            <div class="article">
                <img src="article1.jpg" alt="Article 1">
                <h3>Article Title 1</h3>
                <p>Short description of the article...</p>
                <p><strong>Author:</strong> Jane Doe</p>
                <button>Read More</button>
                <button>Support Author</button>
            </div>
            <div class="article">
                <img src="article2.jpg" alt="Article 2">
                <h3>Article Title 2</h3>
                <p>Short description of the article...</p>
                <p><strong>Author:</strong> John Smith</p>
                <button>Read More</button>
                <button>Support Author</button>
            </div>
        </div>
    </section> --}}

    <!-- Footer -->
    <footer class="footer">
        <p>© 2024 {{ config('app.name') }}. All rights reserved.</p>
    </footer>

    <script>
        // Scroll to Section
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        }

        // Dark Mode Toggle
        function toggleDarkMode() {
            const currentTheme = document.body.getAttribute('data-theme');
            document.body.setAttribute('data-theme', currentTheme === 'dark' ? 'light' : 'dark');
        }
    </script>
</x-guest-layout>
