<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php $settings = \App\Models\Setting::getSettings(); @endphp
    <title>{{ $settings->site_name ?? 'Asmita Tv news' }} |
        {{ $settings->meta_description ?? 'Your Asmita TV News Source' }}</title>
    <link rel="icon" href="{{ $settings->favicon_url }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-yS7kk8uULeQSCZsVCJkpHrhWvQCT2pEN8hX2R6MSIYQDJXqXv9+Zo+Jg+WpTFo6fHtWEmW1vGv7rL+Z9A1G2JQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<script>
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,hi,or'
        }, 'google_translate_element');

        // WAIT for Google Translate widget to load, then set default to Odia
        setTimeout(function () {
            setDefaultLanguage('or');
        }, 1000);
    }

    function setDefaultLanguage(lang) {
        var googleSelect = document.querySelector("select.goog-te-combo");
        if (googleSelect) {
            googleSelect.value = lang;
            googleSelect.dispatchEvent(new Event('change'));

            // Also update your custom dropdown
            document.getElementById("languageSelect").value = lang;
        }
    }

    function translateLanguage() {
        var lang = document.getElementById("languageSelect").value;
        var googleSelect = document.querySelector("select.goog-te-combo");

        if (googleSelect) {
            googleSelect.value = lang;
            googleSelect.dispatchEvent(new Event('change'));
        }
    }
</script>

<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<body class="font-sans bg-white text-gray-900">

    <!-- Top Bar -->
    <div class="bg-gray-800 text-gray-300 text-sm py-2 px-6 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            @if($settings->facebook_url)
                <a href="{{ $settings->facebook_url }}" target="_blank" class="hover:text-white"><i
                        class="fab fa-facebook-f"></i></a>
            @else
                <a href="#" class="hover:text-white"><i class="fab fa-facebook-f"></i></a>
            @endif
            @if($settings->twitter_url)
                <a href="{{ $settings->twitter_url }}" target="_blank" class="hover:text-white"><i
                        class="fab fa-twitter"></i></a>
            @else
                <a href="#" class="hover:text-white"><i class="fab fa-twitter"></i></a>
            @endif
            @if($settings->youtube_url)
                <a href="{{ $settings->youtube_url }}" target="_blank" class="hover:text-white"><i
                        class="fab fa-youtube"></i></a>
            @else
                <a href="#" class="hover:text-white"><i class="fab fa-youtube"></i></a>
            @endif
            @if($settings->instagram_url)
                <a href="{{ $settings->instagram_url }}" target="_blank" class="hover:text-white"><i
                        class="fab fa-instagram"></i></a>
            @else
                <a href="#" class="hover:text-white"><i class="fab fa-instagram"></i></a>
            @endif
            @if($settings->linkedin_url)
                <a href="{{ $settings->linkedin_url }}" target="_blank" class="hover:text-white"><i
                        class="fab fa-linkedin"></i></a>
            @else
                <a href="#" class="hover:text-white"><i class="fab fa-linkedin"></i></a>
            @endif
            <span class="ml-4">📞 {{ $settings->contact_phone ?? '+00 (123) 456 7890' }}</span>
            <span>✉️ {{ $settings->contact_email ?? 'info@domain.com' }}</span>
        </div>

        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-location-dot"></i>
            <i class="fa-solid fa-user"></i>
        </div>
        <div id="google_translate_element" style="display:none;"></div>
        <div class="custom-translate notranslate">
            <select id="languageSelect" onchange="translateLanguage()" class="notranslate">
                <option value="" class="notranslate">Select Language</option>
                <option value="en" class="notranslate">English</option>
                <option value="hi" class="notranslate">Hindi</option>
                <option value="or" class="notranslate">Odia</option>
            </select>
        </div>
    </div>

    <!-- Header -->
    <header class="flex justify-between items-center px-6 py-4 border-b">
        <div class="flex items-center space-x-3">
            <div class="text-3xl font-bold text-red-600">{{ $settings->site_name ?? 'Asmita TV' }}<span
                    class="text-gray-900">News</span></div>
            <p class="text-sm text-gray-500">Your {{ $settings->site_name ?? 'Asmita TV' }} News Source</p>
        </div>
        <div class="hidden md:block">
            @php $settings = \App\Models\Setting::getSettings(); @endphp
            <img src="{{ $settings->banner_image_url }}" alt="Ad Banner" class="rounded-md shadow">
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-red-600 text-white">
        <div class="flex justify-between items-center px-6">
            <ul class="flex space-x-4 text-sm font-semibold">
                <li><a href="{{ route('home') }}" class="hover:bg-red-700 px-3 py-3 block">HOME</a></li>
                <li><a href="{{ route('world') }}" class="hover:bg-red-700 px-3 py-3 block">WORLD</a></li>
                <li><a href="{{ route('news') }}" class="hover:bg-red-700 px-3 py-3 block">NEWS</a></li>
                <li><a href="{{ route('sport') }}" class="hover:bg-red-700 px-3 py-3 block">SPORT</a></li>
                <li><a href="{{ route('health') }}" class="hover:bg-red-700 px-3 py-3 block">HEALTH</a></li>
                <li><a href="{{ route('travel') }}" class="hover:bg-red-700 px-3 py-3 block">TRAVEL</a></li>
                <li><a href="{{ route('art') }}" class="hover:bg-red-700 px-3 py-3 block">ART & ENTERTAINMENT</a></li>
                <li><a href="{{ route('tv') }}" class="hover:bg-red-700 px-3 py-3 block">TV SCHEDULE</a></li>
                @php
                    $navbars = \App\Models\Navbar::with('activeCategories')
                        ->where('status', 1)
                        ->orderBy('priority')
                        ->get();
                @endphp

                @foreach($navbars as $nav)
                    <li class="relative has-dropdown">

                        <div class="flex items-center">

                            {{-- If it has subcategories → parent is clickable to toggle dropdown --}}
                            @if($nav->activeCategories->isNotEmpty())
                                <span class="dropdown-toggle px-3 py-3 block text-white cursor-pointer" aria-expanded="false">
                                   <a class="hover:bg-red-700  block">{{ strtoupper($nav->name) }}</a> 
                                </span>
                            @else
                                {{-- If NO subcategories → parent IS clickable --}}
                                <a class="hover:bg-red-700 px-3 py-3 block text-white"
                                    href="{{ route('more', ['slug' => $nav->slug ?? $nav->id]) }}">
                                    {{ strtoupper($nav->name) }}
                                </a>
                            @endif

                            {{-- Dropdown Arrow only if subcategories exist --}}
                            @if($nav->activeCategories->isNotEmpty())
                                <button type="button" class="dropdown-toggle px-2 py-3 text-white cursor-pointer"
                                    aria-expanded="false">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            @endif

                        </div>

                        {{-- Submenu --}}
                        @if($nav->activeCategories->isNotEmpty())
                            <ul
                                class="absolute left-0 top-full mt-2 hidden dropdown-menu bg-white text-gray-800 shadow-lg w-40 rounded-md z-50">
                                @foreach($nav->activeCategories as $cat)
                                    <li>
                                        <a href="{{ route('more', ['slug' => $cat->name ?? $cat->id]) }}"
                                            class="block px-4 py-2 hover:bg-red-600 hover:text-white">
                                            {{ strtoupper($cat->name) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                    </li>
                @endforeach


        </div>
    </nav>

    <div class="text-sm text-right px-3 py-3 bg-gray-100">
        <p id="date" class="text-gray-800 inline-block mr-2"></p>
        <p id="clock" class="font-bold bg-red-700 text-white px-2 rounded inline-block"></p>
    </div>

    <script>
        // Function to update date and time dynamically
        function updateDateTime() {
            const now = new Date();

            // Format date
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const formattedDate = now.toLocaleDateString('en-US', options);

            // Format time
            const formattedTime = now.toLocaleTimeString();

            // Update elements
            document.getElementById('date').innerText = formattedDate;
            document.getElementById('clock').innerText = formattedTime;
        }

        // Run every second
        setInterval(updateDateTime, 1000);
        updateDateTime();
    </script>

    <script>
        // Navbar dropdown click toggles - show submenu only on click (not hover)
        document.addEventListener('DOMContentLoaded', function () {
            const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

            function closeAllDropdowns() {
                document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.add('hidden'));
                document.querySelectorAll('.dropdown-toggle').forEach(btn => btn.setAttribute('aria-expanded', 'false'));
            }

            dropdownToggles.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const li = btn.closest('.has-dropdown');
                    if (!li) return;
                    const menu = li.querySelector('.dropdown-menu');
                    if (!menu) return;
                    const expanded = btn.getAttribute('aria-expanded') === 'true';
                    // close others first
                    closeAllDropdowns();
                    if (!expanded) {
                        menu.classList.remove('hidden');
                        btn.setAttribute('aria-expanded', 'true');
                    } else {
                        menu.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                    }
                });
            });
            // Click outside to close
            document.addEventListener('click', function () {
                closeAllDropdowns();
            });

            // Close on escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns();
                }
            });
        });
    </script>