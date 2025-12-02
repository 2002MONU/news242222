    @include('layouts.header')

 <!-- Breaking News Section -->
@php
    $isDynamicWorldNews = isset($worldNews) && $worldNews instanceof Illuminate\Support\Collection && $worldNews->isNotEmpty();
    $heroNews = $isDynamicWorldNews ? $worldNews->first() : null;
    $heroImage = $heroNews?->image_url ?? 'https://24hnews.via-theme.com/img/parallax-image01.jpg';
@endphp
<section class="relative bg-cover bg-center h-[370px]"
         style="background-image: url('{{ $heroImage }}');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
           {{ $isDynamicWorldNews ? 'Latest World News' : 'Get the latest breaking news and top news headlines' }}
    </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
            {{ $heroNews?->title ?? '24h World News Channel' }}
    </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
          {{ $heroNews?->heading ?? 'Breaking international news and headlines' }}
    </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
          {{ $heroNews?->description ? Str::limit($heroNews->description, 150) : 'Visit 24 News for up-to-the-minute news, breaking news, video, audio and feature stories' }}
    </p>
    </div>
</section>
<br><br> 
<section class="bg-gray-100 py-6">
    <!-- Breaking News Banner -->
    <div class="bg-gray-200 flex items-center px-4 py-2 mb-6 shadow-sm">
        <span class="bg-orange-500 text-white font-bold px-3 py-1 mr-3">BREAKING NEWS</span>
        <div class="flex-1 overflow-hidden">
            <marquee behavior="scroll" direction="left" class="text-gray-800 font-medium">
                @php
                    // Get multiple breaking news items if available
                    $allBreakingNews = collect();
                    
                    // Add dynamic breaking news
                    if (isset($breakingNews) && $breakingNews) {
                        $allBreakingNews->push($breakingNews);
                    }
                    
                    // Add some world news as breaking news if available
                    if (isset($worldNews) && $worldNews->isNotEmpty()) {
                        $allBreakingNews = $allBreakingNews->concat($worldNews->take(3));
                    }
                    
                    // If we have dynamic news items, display them with scrolling
                    if ($allBreakingNews->isNotEmpty())
                    {
                        foreach ($allBreakingNews as $bn) {
                            $link = route('details', $bn->slug ?? $bn->id);
                            echo '<a href="' . $link . '" class="text-black font-semibold hover:text-red-600 transition">' . ($bn->name ?? ($bn->heading ?? 'Breaking News')) . ':</a> ' . ($bn->description ?? 'Latest breaking news updates from around the world.') . ' &nbsp;&nbsp;&nbsp; ';
                        }
                    } else {
                        // Show multiple static breaking news items with scrolling
                        $staticBreakingNews = [
                            ['title' => 'Politics: Election results show significant changes in government leadership.', 'category' => 'POLITICS'],
                            ['title' => 'Economy: Global markets respond to new trade agreements.', 'category' => 'ECONOMY'],
                            ['title' => 'Technology: Major breakthrough in renewable energy sources.', 'category' => 'TECHNOLOGY'],
                            ['title' => 'Health: New medical research shows promising results for disease treatment.', 'category' => 'HEALTH'],
                            ['title' => 'Sports: Championship finals draw record viewership worldwide.', 'category' => 'SPORTS']
                        ];
                        
                        foreach ($staticBreakingNews as $staticNews) {
                            echo '<span class="text-black font-semibold cursor-pointer hover:text-red-600 transition" onclick="alert(\'This would link to: ' . $staticNews['category'] . '\')">' . $staticNews['title'] . '</span> &nbsp;&nbsp;&nbsp; ';
                        }
                    }
                @endphp
            </marquee>
        </div>
    </div>

    <!-- Asia Section -->
    @php
        $asiaNews = $isDynamicWorldNews ? $worldNews->where('heading', 'LIKE', '%Asia%')->take(4) : collect();
        $defaultImages = [
            'https://24hnews.via-theme.com/img/world_slider-image17.jpg',
            'https://24hnews.via-theme.com/img/world_slider-image10.jpg',
            'https://24hnews.via-theme.com/img/world_slider-image15.jpg',
            'https://24hnews.via-theme.com/img/index_slider-image12.jpg'
        ];
        $defaultTags = ['ASIA', 'ASIA PEOPLE', 'ASIA ANIMALS', 'ASIAN FOOD'];
        $defaultContent = [
            'ASIA: TOKYO, JAPAN (37,126,000) (2012)',
            "JAPAN'S FEUDAL OF A RULING CLASS",
            '{{ $topContent }}',
            'VEGETARIAN RECIPES - ASIAN PASTA SALAD'
        ];
    @endphp
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">

        <!-- Left Large Image -->
        <div class="relative md:col-span-1">
            @php
                $leftNews = $asiaNews->first() ?? null;
                $leftImage = $leftNews ? ($leftNews->image_url ?? asset('storage/' . $leftNews->image)) : $defaultImages[0];
                $leftTag = $leftNews ? strtoupper($leftNews->heading ?? 'ASIA') : $defaultTags[0];
                $leftContent = $leftNews ? Str::limit($leftNews->description ?? $leftNews->title, 50) : $defaultContent[0];
            @endphp
            <img src="{{ $leftImage }}" alt="{{ $leftTag }}" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute bottom-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">{{ $leftTag }}</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                {{ $leftContent }}
            </div>
        </div>

        <!-- Middle Image -->
        <div class="relative md:col-span-1">
            @php
                $middleNews = $asiaNews->skip(1)->first() ?? null;
                $middleImage = $middleNews ? ($middleNews->image_url ?? asset('storage/' . $middleNews->image)) : $defaultImages[1];
                $middleTag = $middleNews ? strtoupper($middleNews->heading ?? 'ASIA PEOPLE') : $defaultTags[1];
                $middleContent = $middleNews ? Str::limit($middleNews->description ?? $middleNews->title, 50) : $defaultContent[1];
            @endphp
            <img src="{{ $middleImage }}" alt="{{ $middleTag }}" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded">{{ $middleTag }}</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                {{ $middleContent }}
            </div>
        </div>

        <!-- Right Side Small Grid -->
        <div class="grid grid-rows-2 gap-6">
            <!-- Top Right -->
            <div class="relative">
                @php
                    $topNews = $asiaNews->skip(2)->first() ?? null;
                    $topImage = $topNews ? ($topNews->image_url ?? asset('storage/' . $topNews->image)) : $defaultImages[2];
                    $topTag = $topNews ? strtoupper($topNews->heading ?? 'ASIA ANIMALS') : $defaultTags[2];
                    $topContent = $topNews ? Str::limit($topNews->description ?? $topNews->title, 40) : $defaultContent[2];
                @endphp
                <img src="{{ $topImage }}" alt="{{ $topTag }}" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-orange-600 text-white text-xs font-semibold px-3 py-1 rounded">{{ $topTag }}</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    THE RED PANDA, OR "FIREFOX," OR “LESSER PANDA”
                </div>
            </div>

            <!-- Bottom Right -->
            <div class="relative">
                @php
                    $bottomNews = $asiaNews->skip(3)->first() ?? null;
                    $bottomImage = $bottomNews ? ($bottomNews->image_url ?? asset('storage/' . $bottomNews->image)) : $defaultImages[3];
                    $bottomTag = $bottomNews ? strtoupper($bottomNews->heading ?? 'ASIAN FOOD') : $defaultTags[3];
                    $bottomContent = $bottomNews ? Str::limit($bottomNews->description ?? $bottomNews->title, 40) : $defaultContent[3];
                @endphp
                <img src="{{ $bottomImage }}" alt="{{ $bottomTag }}" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded">{{ $bottomTag }}</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    {{ $bottomContent }}
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========================
     Section 2 – World News
========================= -->
<section class="max-w-7xl mx-auto p-6 bg-gray-50">
  <!-- Header -->
  <div class="flex items-center mb-6">
    <span class="bg-red-600 text-white text-sm font-bold px-3 py-1 uppercase">World News</span>
    <span class="ml-3 text-gray-700 font-semibold">› Watch the latest news</span>
  </div>

  <!-- News Grid -->
  <div class="grid md:grid-cols-2 gap-6">
    @if ($isDynamicWorldNews)
        @forelse($worldNews as $news)
        <div class="flex bg-white shadow-sm rounded-lg overflow-hidden">
          <div class="relative w-1/2">
            <img src="{{ $news->image_url ?? ($news->image ? asset('storage/' . $news->image) : 'https://24hnews.via-theme.com/img/index_800x400-image01.jpg') }}" alt="{{ $news->title }}" class="h-full w-full object-cover">
            <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs px-2 py-1 uppercase">{{ strtoupper($news->heading ?? 'News') }}</span>
          </div>
          <div class="p-4 w-1/2">
            <a href="{{ route('details', $news->slug ?? $news->id) }}" class="hover:text-red-600">
              <h3 class="text-lg font-semibold text-gray-900 hover:text-red-600 transition border-b-2 border-red-600 inline-block">{{ $news->title }}</h3>
            </a>
            <p class="text-sm text-gray-600 mt-2">{{ \Illuminate\Support\Str::limit($news->description ?? '', 150) }}</p>
          </div>
        </div>
        @empty
        <div class="col-span-2 text-center py-12">
            <h2 class="text-2xl font-bold text-gray-800">No World News Available</h2>
            <p class="text-gray-600 mt-2">There is no world news content available at the moment.</p>
        </div>
        @endforelse
    @else
        <!-- Fallback static content -->
        @foreach ([
            [
                'img' => 'https://24hnews.via-theme.com/img/index_800x400-image01.jpg',
                'category' => 'POLITICS',
                'title' => 'Global Political Developments',
                'description' => 'Latest updates on international political events and diplomatic relations affecting the global community.'
            ],
            [
                'img' => 'https://24hnews.via-theme.com/img/index_800x400-image02.jpg',
                'category' => 'ECONOMY',
                'title' => 'World Economic Outlook',
                'description' => 'Analysis of global economic trends, market movements, and international trade developments.'
            ],
            [
                'img' => 'https://24hnews.via-theme.com/img/index_800x400-image03.jpg',
                'category' => 'ENVIRONMENT',
                'title' => 'Climate Change Summit',
                'description' => 'World leaders gather to discuss environmental policies and sustainable development initiatives.'
            ],
            [
                'img' => 'https://24hnews.via-theme.com/img/index_800x400-image04.jpg',
                'category' => 'TECHNOLOGY',
                'title' => 'Digital Innovation',
                'description' => 'Breakthrough technologies transforming industries and reshaping the future of global communication.'
            ]
        ] as $news)
        <div class="flex bg-white shadow-sm rounded-lg overflow-hidden">
          <div class="relative w-1/2">
            <img src="{{ $news['img'] }}" alt="{{ $news['title'] }}" class="h-full w-full object-cover">
            <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs px-2 py-1 uppercase">{{ $news['category'] }}</span>
          </div>
          <div class="p-4 w-1/2">
            <a href="#" class="hover:text-red-600">
              <h3 class="text-lg font-semibold text-gray-900 hover:text-red-600 transition border-b-2 border-red-600 inline-block">{{ $news['title'] }}</h3>
            </a>
            <p class="text-sm text-gray-600 mt-2">{{ $news['description'] }}</p>
          </div>
        </div>
        @endforeach
    @endif
  </div>
</section>

<section class="bg-white py-8 px-4 md:px-12">
    <!-- Section Heading -->
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-gray-900 text-white px-4 py-2 text-sm font-bold">NATIONAL NEWS</span>
        <span class="text-gray-700 font-semibold text-sm"> &gt; LATEST NEWS IN DETAILS</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Side - News Items -->
        <div class="lg:col-span-2 space-y-8">
            @if(isset($nationalNews) && $nationalNews->isNotEmpty())
                @foreach($nationalNews->take(3) as $index => $news)
                <div class="flex flex-col md:flex-row gap-4">
                    <a href="{{ route('details', $news->slug ?? $news->id) }}" class="w-full md:w-1/3">
                        <img src="{{ $news->image_url ?? ($news->image ? asset('storage/' . $news->image) : 'https://24hnews.via-theme.com/img/index_800x400-image05.jpg') }}" alt="{{ $news->title }}" class="w-full h-full object-cover hover:opacity-90 transition">
                    </a>
                    <div>
                        <span class="bg-blue-700 text-white px-2 py-1 text-xs rounded mb-2 inline-block">{{ strtoupper($news->heading ?? 'NEWS') }}</span>
                        <a href="{{ route('details', $news->slug ?? $news->id) }}" class="hover:text-red-600">
                            <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2 hover:text-red-600 transition">{{ $news->title }}</h2>
                        </a>
                        <p class="text-gray-700 text-sm">{{ Str::limit($news->description ?? 'Latest national news update', 120) }}</p>
                        <p class="text-gray-500 text-sm">{{ Str::limit($news->description ?? 'Additional details about this story', 100) }}</p>
                    </div>
                </div>
                @endforeach
            @else
                <!-- Fallback static content -->
                <!-- First News Card -->
                <div class="flex flex-col md:flex-row gap-4">
                    <img src="https://24hnews.via-theme.com/img/index_800x400-image05.jpg" alt="News Image" class="w-full md:w-1/3 object-cover">
                    <div>
                        <span class="bg-blue-700 text-white px-2 py-1 text-xs rounded mb-2 inline-block">POLITICS</span>
                        <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2">Woman in Mission Hills</h2>
                        <p class="text-gray-700 text-sm">A man and a woman were arrested after he allegedly fired off several rounds from a moving car.</p>
                        <p class="text-gray-500 text-sm">The male passenger was arrested for firing the gun and one of the women.</p>
                    </div>
                </div>

                <!-- Second News Card -->
                <div class="flex flex-col md:flex-row gap-4">
                    <img src="https://24hnews.via-theme.com/img/index_800x400-image06.jpg" alt="News Image" class="w-full md:w-1/3 object-cover">
                    <div>
                        <span class="bg-red-600 text-white px-2 py-1 text-xs rounded mb-2 inline-block">NEWS</span>
                        <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2">Mother Hopes Renewed</h2>
                        <p class="text-gray-700 text-sm">3 Years After Man's Death, Grieving Mother Hopes Renewed Reward Will Help Find Son's Killer.</p>
                        <p class="text-gray-500 text-sm">$20,000 reward was being renewed for information that will help solve the case.</p>
                    </div>
                </div>

                 <div class="flex flex-col md:flex-row gap-4">
                    <img src="https://24hnews.via-theme.com/img/index_800x400-image07.jpg" alt="News Image" class="w-full md:w-1/3 object-cover">
                    <div>
                        <span class="bg-blue-700 text-white px-2 py-1 text-xs rounded mb-2 inline-block">ECONOMY</span>
                        <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2">The Larger Economy?</h2>
                        <p class="text-gray-700 text-sm">How Do Non-Profits Affect The Larger Economy?</p>
                        <p class="text-gray-500 text-sm">According to the Bureau of Labor and Statistics, an aging population will entry-post to a greater need in our societies</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Side - Sidebar -->
        <div class="space-y-6">
            <!-- Ad Banner -->
            <div class="bg-black text-white h-[270px] flex items-center justify-center text-center text-sm relative">
                <div>
                    <div class="text-xl font-bold">24h News</div>
                    <p>NEWS | SPORT | TV SCHEDULE<br>POLITICS | TRAVEL | HEALTH AND MORE</p>
                    <button class="mt-4 px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white text-xs">BUY NOW</button>
                </div>
            </div>

            <!-- News Feed -->
            <div class="bg-white shadow-md border border-gray-200">
                <div class="bg-red-600 text-white px-4 py-2 font-bold text-lg">24H NEWS FEED</div>
                <div class="p-4 space-y-4">
                    @php
                        // Combine multiple news sources for a comprehensive feed
                        $feedNews = collect();
                        
                        // Add world news (skip first one to avoid duplication with hero)
                        if (isset($worldNews) && $worldNews->isNotEmpty()) {
                            $feedNews = $feedNews->concat($worldNews->skip(1)->take(3));
                        }
                        
                        // Add national news
                        if (isset($nationalNews) && $nationalNews->isNotEmpty()) {
                            $feedNews = $feedNews->concat($nationalNews->take(2));
                        }
                        
                        // If we don't have enough dynamic news, add some latest news from other categories
                        if ($feedNews->count() < 4 && isset($latestNews)) {
                            $feedNews = $feedNews->concat($latestNews->take(4 - $feedNews->count()));
                        }
                    @endphp
                    
                    @if($feedNews->isNotEmpty())
                        @foreach ($feedNews->take(4) as $news)
                        <a href="{{ route('details', $news->slug ?? $news->id) }}" class="flex gap-4 hover:bg-gray-50 p-2 rounded transition">
                            <img src="{{ $news->image_url ?? ($news->image ? asset('storage/' . $news->image) : 'https://24hnews.via-theme.com/img/index_370x185-image07.jpg') }}" alt="{{ $news->title }}" class="w-16 h-16 object-cover flex-shrink-0">
                            <div>
                                <h4 class="font-semibold hover:text-red-600 transition">{{ Str::limit($news->title, 30) }}</h4>
                                <p class="text-sm text-gray-600">{{ Str::limit($news->description ?? 'Latest news update', 50) }}</p>
                                <span class="text-xs text-red-600">{{ strtoupper($news->heading ?? 'NEWS') }}</span>
                            </div>
                        </a>
                        @endforeach
                    @else
                        <!-- Enhanced fallback static content with clickability -->
                        <div class="flex gap-4 hover:bg-gray-50 p-2 rounded transition cursor-pointer">
                            <img src="https://24hnews.via-theme.com/img/index_370x185-image07.jpg" alt="Antarctica" class="w-16 h-16 object-cover flex-shrink-0">
                            <div>
                                <h4 class="font-semibold hover:text-red-600 transition">Antarctica Stations</h4>
                                <p class="text-sm text-gray-600">New research factors in collapsing Antarctic ice sheet...</p>
                                <span class="text-xs text-red-600">ENVIRONMENT</span>
                            </div>
                        </div>

                        <div class="flex gap-4 hover:bg-gray-50 p-2 rounded transition cursor-pointer">
                            <img src="https://24hnews.via-theme.com/img/index_370x185-image08.jpg" alt="Yellow Fever" class="w-16 h-16 object-cover flex-shrink-0">
                            <div>
                                <h4 class="font-semibold hover:text-red-600 transition">Yellow fever outbreak</h4>
                                <p class="text-sm text-gray-600">Drug manufacturers globally produce...</p>
                                <span class="text-xs text-red-600">HEALTH</span>
                            </div>
                        </div>

                        <div class="flex gap-4 hover:bg-gray-50 p-2 rounded transition cursor-pointer">
                            <img src="https://24hnews.via-theme.com/img/index_370x185-image09.jpg" alt="Climate Change" class="w-16 h-16 object-cover flex-shrink-0">
                            <div>
                                <h4 class="font-semibold hover:text-red-600 transition">Climate Change Summit</h4>
                                <p class="text-sm text-gray-600">World leaders discuss environmental policies...</p>
                                <span class="text-xs text-red-600">ENVIRONMENT</span>
                            </div>
                        </div>

                        <div class="flex gap-4 hover:bg-gray-50 p-2 rounded transition cursor-pointer">
                            <img src="https://24hnews.via-theme.com/img/index_370x185-image10.jpg" alt="Technology" class="w-16 h-16 object-cover flex-shrink-0">
                            <div>
                                <h4 class="font-semibold hover:text-red-600 transition">Digital Innovation</h4>
                                <p class="text-sm text-gray-600">Latest developments in global technology sector...</p>
                                <span class="text-xs text-red-600">TECHNOLOGY</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!--   <h1>World Page</h1> -->
    @include('layouts.footer')