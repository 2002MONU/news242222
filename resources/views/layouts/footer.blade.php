
<section class="bg-black text-gray-300 pt-10 pb-6 relative">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-10">

        <!-- About Us -->
        <div>
            <h2 class="text-lg font-semibold border-b-2 border-red-600 inline-block mb-3">About Us</h2>
            <p class="text-sm mb-4 leading-relaxed">
                @php $settings = \App\Models\Setting::getSettings(); @endphp
                {{ $settings->footer_about ?? 'When you\'re building a website, it\'s tempting to get distracted by all the bells and whistles of the design process and forget all about creating compelling content. But having awesome content on your website is crucial to making inbound marketing work for your business.' }}
            </p>
            <div class="flex items-center space-x-2 mt-4">
                <span class="font-bold text-white text-xl">{{ $settings->site_name ?? 'Asmita Tv news' }}</span>
            </div>
            <p class="text-sm mt-1 text-gray-400">Your {{ $settings->site_name ?? 'Asmita Tv news' }} Source</p>
        </div>

        <!-- News -->
        <div>
            <h2 class="text-lg font-semibold border-b-2 border-red-600 inline-block mb-3">News</h2>
            @php
                $recentNews = \App\Models\LatestNew::latest()->take(4)->get();
            @endphp
            <ul class="space-y-3">
                @forelse($recentNews as $news)
                <li class="flex items-start space-x-3">
                    <img src="{{ $news->image ? asset('storage/' . $news->image) : 'https://via.placeholder.com/60x60' }}" class="w-12 h-12 rounded-md object-cover" alt="{{ $news->title }}">
                    <p class="text-sm hover:text-red-500 cursor-pointer">{{ \Illuminate\Support\Str::limit($news->title, 60) }}</p>
                </li>
                @empty
                <li class="flex items-start space-x-3">
                    <img src="https://via.placeholder.com/60x60" class="rounded-md" alt="">
                    <p class="text-sm hover:text-red-500 cursor-pointer">No recent news available.</p>
                </li>
                @endforelse
            </ul>
        </div>

        <!-- Watch + Listen -->
        <div>
            <h2 class="text-lg font-semibold border-b-2 border-red-600 inline-block mb-3">Watch+Listen</h2>
            @php
                $recentVideos = \App\Models\HomeGallery::latest()->take(4)->get();
            @endphp
            <ul class="space-y-3">
                @forelse($recentVideos as $video)
                <li class="flex items-start space-x-3">
                    <img src="https://via.placeholder.com/60x60" class="w-12 h-12 rounded-md" alt="Video">
                    <p class="text-sm hover:text-red-500 cursor-pointer">{{ \Illuminate\Support\Str::limit($video->name ?? 'Watch our latest video content', 60) }}</p>
                </li>
                @empty
                <li class="flex items-start space-x-3">
                    <img src="https://via.placeholder.com/60x60" class="rounded-md" alt="">
                    <p class="text-sm hover:text-red-500 cursor-pointer">Watch live TV news and your favorite shows on demand.</p>
                </li>
                @endforelse
            </ul>
        </div>

        <!-- Tags -->
        <div>
            <h2 class="text-lg font-semibold border-b-2 border-red-600 inline-block mb-3">Tags</h2>
            <div class="flex flex-wrap gap-2">
                @php
                    $tagRoutes = [
                        'News' => 'news',
                        'Sports' => 'sport',
                        'Health' => 'health',
                        'Travel' => 'travel',
                        'Entertainment' => 'art',
                        'Schedule' => 'tv',
                    ];
                @endphp
                @foreach (['News','Sports','Schedule','Health','Business','Travel','Autos','Deals','Corporate','Markets','Design','Food','Broadcast News','Politics','Promo','Entertainment','Primetime News','Advertising','Android','Live Feed'] as $tag)
                    @if(isset($tagRoutes[$tag]))
                        <a href="{{ route($tagRoutes[$tag]) }}" class="bg-gray-800 hover:bg-red-600 text-white text-xs px-3 py-1 rounded">{{ $tag }}</a>
                    @else
                        <span class="bg-gray-800 hover:bg-red-600 text-white text-xs px-3 py-1 rounded cursor-pointer">{{ $tag }}</span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="border-t border-gray-700 mt-8 pt-4 text-center text-gray-500 text-sm">
        © {{ date('Y') }}, {{ $settings->site_name ?? 'Asmita Tv news' }}. All Rights Reserved
        <div class="flex justify-center mt-2 space-x-4 text-gray-400 text-lg">
            @if($settings->facebook_url)
                <a href="{{ $settings->facebook_url }}" target="_blank" class="fab fa-facebook-f hover:text-white"></a>
            @else
                <i class="fab fa-facebook-f hover:text-white"></i>
            @endif
            @if($settings->twitter_url)
                <a href="{{ $settings->twitter_url }}" target="_blank" class="fab fa-twitter hover:text-white"></a>
            @else
                <i class="fab fa-twitter hover:text-white"></i>
            @endif
            @if($settings->youtube_url)
                <a href="{{ $settings->youtube_url }}" target="_blank" class="fab fa-youtube hover:text-white"></a>
            @else
                <i class="fab fa-youtube hover:text-white"></i>
            @endif
            @if($settings->instagram_url)
                <a href="{{ $settings->instagram_url }}" target="_blank" class="fab fa-instagram hover:text-white"></a>
            @endif
            @if($settings->linkedin_url)
                <a href="{{ $settings->linkedin_url }}" target="_blank" class="fab fa-linkedin hover:text-white"></a>
            @endif
        </div>
    </div>
</section>