    @include('layouts.header')

 <!-- Breaking News Section -->
@php
    $heroNews = $worldNews->first();
    $heroImage = $heroNews ? asset('storage/' . $heroNews->image) : 'https://24hnews.via-theme.com/img/parallax-image01.jpg';
@endphp
<section class="relative bg-cover bg-center h-[370px]"
         style="background-image: url('{{ $heroImage }}');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
           {{ $heroNews ? 'Latest World News' : 'Get the latest breaking news and top news headlines' }}
    </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
            {{ $heroNews ? $heroNews->title : '24h World News Channel' }}
    </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
          {{ $heroNews ? $heroNews->heading : 'Breaking international news and headlines' }}
    </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
          {{ $heroNews ? Str::limit($heroNews->description, 150) : 'Visit 24 News for up-to-the-minute news, breaking news, video, audio and feature stories' }}
    </p>
    </div>
</section>
<br><br> 
<section class="bg-gray-100 py-6">
    <!-- Breaking News Banner -->
    <div class="bg-gray-200 flex items-center px-4 py-2 mb-6 shadow-sm">
        <span class="bg-orange-500 text-white font-bold px-3 py-1 mr-3">BREAKING NEWS</span>
        <p class="text-gray-800 font-medium">
            <span class="text-black font-semibold">Politics:</span> We see momentous or informative events that are relevant to a wide audience.
        </p>
    </div>

    <!-- Asia Section -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">

        <!-- Left Large Image -->
        <div class="relative md:col-span-1">
            <img src="https://24hnews.via-theme.com/img/world_slider-image17.jpg" alt="Asia Landscape" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute bottom-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">ASIA</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                ASIA: TOKYO, JAPAN (37,126,000) (2012)
            </div>
        </div>

        <!-- Middle Image -->
        <div class="relative md:col-span-1">
            <img src="https://24hnews.via-theme.com/img/world_slider-image10.jpg" alt="Asia People" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded">ASIA PEOPLE</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                JAPAN'S FEUDAL OF A RULING CLASS
            </div>
        </div>

        <!-- Right Side Small Grid -->
        <div class="grid grid-rows-2 gap-6">
            <!-- Top Right -->
            <div class="relative">
                <img src="https://24hnews.via-theme.com/img/world_slider-image15.jpg" alt="Asia Animals" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-orange-600 text-white text-xs font-semibold px-3 py-1 rounded">ASIA ANIMALS</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    THE RED PANDA, OR "FIREFOX," OR “LESSER PANDA”
                </div>
            </div>

            <!-- Bottom Right -->
            <div class="relative">
                <img src="https://24hnews.via-theme.com/img/index_slider-image12.jpg" alt="Asian Food" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded">ASIAN FOOD</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    VEGETARIAN RECIPES - ASIAN PASTA SALAD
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
    @forelse($worldNews as $news)
    <div class="flex bg-white shadow-sm rounded-lg overflow-hidden">
      <div class="relative w-1/2">
        <img src="{{ $news->image ? asset('storage/' . $news->image) : 'https://24hnews.via-theme.com/img/index_800x400-image01.jpg' }}" alt="{{ $news->title }}" class="h-full w-full object-cover">
        <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs px-2 py-1 uppercase">{{ strtoupper($news->heading ?? 'News') }}</span>
      </div>
      <div class="p-4 w-1/2">
        <h3 class="text-lg font-semibold text-gray-900 hover:text-red-600 cursor-pointer border-b-2 border-red-600 inline-block">{{ $news->title }}</h3>
        <p class="text-sm text-gray-600 mt-2">{{ \Illuminate\Support\Str::limit($news->description ?? '', 150) }}</p>
      </div>
    </div>
    @empty
    <div class="col-span-2 text-center py-12">
        <h2 class="text-2xl font-bold text-gray-800">No World News Available</h2>
        <p class="text-gray-600 mt-2">There is no world news content available at the moment.</p>
    </div>
    @endforelse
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
                    <p class="text-gray-700 text-sm">3 Years After Man’s Death, Grieving Mother Hopes Renewed Reward Will Help Find Son’s Killer.</p>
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
                    <!-- Feed Item 1 -->
                    <div class="flex gap-4">
                        <img src="/path/to/antarctica.jpg" alt="Antarctica" class="w-16 h-16 object-cover">
                        <div>
                            <h4 class="font-semibold">Antarctica Stations</h4>
                            <p class="text-sm text-gray-600">New research factors in collapsing Antarctic ice sheet...</p>
                        </div>
                    </div>

                    <!-- Feed Item 2 -->
                    <div class="flex gap-4">
                        <img src="/path/to/yellowfever.jpg" alt="Yellow Fever" class="w-16 h-16 object-cover">
                        <div>
                            <h4 class="font-semibold">Yellow fever outbreak</h4>
                            <p class="text-sm text-gray-600">Drug manufacturers globally produce...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--   <h1>World Page</h1> -->
    @include('layouts.footer')