@include('layouts.header')

@php
    $imageFrom = static function ($record, string $fallback) {
        // Prefer model accessor `image_url` if present, otherwise support legacy 'image' column paths
        return $record?->image_url ?? ($record?->image ? asset('storage/' . $record->image) : $fallback);
    };
    $excerpt = static function ($text, int $limit = 150) {
        return \Illuminate\Support\Str::limit($text ?? '', $limit);
    };

    // Define video variables to avoid scope issues
    $mainVideo = $homeGalleries && $homeGalleries->count() > 0 ? $homeGalleries->first() : null;
    $videoNews = $homeGalleries && $homeGalleries->count() > 1 ? $homeGalleries->skip(1)->first() : null;
    $relatedVideos = $homeGalleries && $homeGalleries->count() > 2 ? $homeGalleries->skip(2)->take(2) : collect();
@endphp

<!-- Optional Content
<div class="p-8 text-center">
    @php $settings = \App\Models\Setting::getSettings(); @endphp
    <h1 class="text-2xl font-bold text-gray-800">Welcome to {{ $settings->site_name ?? 'Asmita Tv news' }}</h1>
    <p class="text-gray-600 mt-2">Stay updated with the latest headlines around the world.</p>
</div> -->


@php
    $heroSlider = $sliders->first();
    $heroImage = $imageFrom($heroSlider, 'https://24hnews.via-theme.com/img/parallax-image01.jpg');
@endphp

<!-- Breaking News Section -->
<section class="relative bg-cover bg-center h-[370px]" 
         style="background-image: url('{{ $heroImage }}');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
            {{ $heroSlider?->headline ?? 'Get the latest breaking news and top news headlines' }}
        </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
            {{ $heroSlider?->title ?? 'HAPPENING NOW ON 24H NEWS CHANNEL' }}
        </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
            {{ $heroSlider?->title_description ?? 'No one hurt in North Side blaze' }}
        </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
            {{ \Illuminate\Support\Str::limit($heroSlider?->description ?? 'A fire that broke out Tuesday afternoon in the Park West, forcing residents to evacuate, is under control and no one was hurt.', 210) }}
        </p>
    </div>
</section>
<br><br>
<!-- Breaking News Bar -->
<section class="bg-gray-900 text-white text-sm py-2 px-6 flex justify-between items-center">
<div class="bg-red-600 font-bold px-3 py-1 mr-3">BREAKING NEWS</div>
<div class="flex-1 overflow-hidden">
    <marquee behavior="scroll" direction="left" scrollamount="5">
        @if ($breakings->isNotEmpty())
            @foreach ($breakings as $breaking)
                <span class="text-gray-300 mx-4">{{ $breaking->name }}</span>
            @endforeach
        @else
            <span class="text-gray-300">
                Health: Evanston doctor gives up license after cancer drug probe.
            </span>
        @endif
    </marquee>
</div>
<div class="flex space-x-2">
<button class="bg-gray-800 p-1 rounded hover:bg-gray-700"><i class="fa-solid fa-chevron-left"></i></button>
<button class="bg-gray-800 p-1 rounded hover:bg-gray-700"><i class="fa-solid fa-chevron-right"></i></button>
</div>
</section>

<!-- Featured News Section -->
@php
    $featuredWorld = $worldNews->values();
    $mainFeature = $featuredWorld->get(0);
    $cardOne = $featuredWorld->get(1);
    $cardTwo = $featuredWorld->get(2);
@endphp
<section class="grid grid-cols-1 lg:grid-cols-3 gap-4 p-6 bg-white">

<!-- Main Large News (Left side) -->
<div class="relative lg:col-span-2 h-[400px] rounded overflow-hidden group">
<img src="{{ $imageFrom($mainFeature, 'https://images.unsplash.com/photo-1527529482837-4698179dc6ce?auto=format&fit=crop&w=900&q=80') }}" 
     alt="{{ $mainFeature?->title ?? 'Main News' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
<div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-end p-6">
  <span class="bg-red-600 text-white text-xs font-semibold px-2 py-1 w-fit mb-2">{{ strtoupper($mainFeature?->heading ?? 'AROUND THE WORLD') }}</span>
  <h2 class="text-xl font-bold text-white mb-1">
      @if($mainFeature)
          <a href="{{ route('details', $mainFeature->slug ?? $mainFeature->id) }}" class="hover:text-gray-200">
              {{ $mainFeature->title }}
          </a>
      @else
          NEW GLOBAL RULES ON FIRMS’ TAX DISCLOSURE URGED BY...
      @endif
  </h2>
  <p class="text-gray-300 text-sm">{{ $excerpt($mainFeature?->description ?? 'Tax transparency becomes the next major global reform target...', 140) }}</p>
</div>
</div>

<!-- Right Side Small Cards Column -->
<div class="flex flex-col gap-4">

<!-- Card 1 -->
<div class="relative h-[200px] rounded overflow-hidden group">
  <img src="{{ $imageFrom($cardOne, 'https://images.unsplash.com/photo-1554189097-ffe88e998a2b?auto=format&fit=crop&w=500&q=80') }}" 
       alt="{{ $cardOne?->title ?? 'Politics' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
  <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-end p-4">
    <span class="bg-yellow-500 text-white text-xs font-semibold px-2 py-1 w-fit mb-1">{{ strtoupper($cardOne?->heading ?? 'POLITICS') }}</span>
    <p class="text-white font-semibold text-sm">
        @if($cardOne)
            <a href="{{ route('details', $cardOne->slug ?? $cardOne->id) }}" class="hover:text-gray-200">
                {{ $cardOne->title }}
            </a>
        @else
            How EU referendum has changed migration trends...
        @endif
    </p>
  </div>
</div>

<!-- Card 2 -->
<div class="relative h-[180px] rounded overflow-hidden group">
  <img src="{{ $imageFrom($cardTwo, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=500&q=80') }}" 
       alt="{{ $cardTwo?->title ?? 'Sport News' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
  <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-end p-4">
    <span class="bg-green-600 text-white text-xs font-semibold px-2 py-1 w-fit mb-1">{{ strtoupper($cardTwo?->heading ?? 'SPORT NEWS') }}</span>
    <p class="text-white font-semibold text-sm">
        @if($cardTwo)
            <a href="{{ route('details', $cardTwo->slug ?? $cardTwo->id) }}" class="hover:text-gray-200">
                {{ $cardTwo->title }}
            </a>
        @else
            Tour de France countdown: race preview
        @endif
    </p>
  </div>
</div>

<!-- Card 3
<div class="relative h-[180px] rounded overflow-hidden group">
  <img src="https://images.unsplash.com/photo-1505843513577-22bb7d21e455?auto=format&fit=crop&w=500&q=80" 
       alt="Travel" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
  <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-end p-4">
    <span class="bg-sky-500 text-white text-xs font-semibold px-2 py-1 w-fit mb-1">TRAVEL</span>
    <p class="text-white font-semibold text-sm">Get the latest travel news and train times</p>
  </div>
</div> -->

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
@forelse ($worldNews->take(4) as $worldItem)
<div class="flex bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition">
  <div class="relative w-1/2">
    <img src="{{ $imageFrom($worldItem, 'https://24hnews.via-theme.com/img/index_800x400-image01.jpg') }}" alt="{{ $worldItem->title }}" class="h-full w-full object-cover">
    <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs px-2 py-1 uppercase">{{ strtoupper($worldItem->heading ?? 'News') }}</span>
  </div>
  <div class="p-4 w-1/2">
    <a href="{{ route('details', $worldItem->slug ?? $worldItem->id) }}" class="hover:text-red-600">
        <h3 class="text-lg font-semibold text-gray-900 hover:text-red-600 transition border-b-2 border-red-600 inline-block">{{ $worldItem->title }}</h3>
    </a>
    <p class="text-sm text-gray-600 mt-2">{{ \Illuminate\Support\Str::limit($worldItem->description, 160) }}</p>
  </div>
</div>
@empty
<div class="flex bg-white shadow-sm rounded-lg overflow-hidden">
  <div class="relative w-1/2">
    <img src="https://24hnews.via-theme.com/img/index_800x400-image01.jpg" alt="Migrant Crisis" class="h-full w-full object-cover">
    <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs px-2 py-1 uppercase">News</span>
  </div>
  <div class="p-4 w-1/2">
    <h3 class="text-lg font-semibold text-gray-900 hover:text-red-600 cursor-pointer border-b-2 border-red-600 inline-block">Migrant Crisis</h3>
    <p class="text-sm text-gray-600 mt-2">The proposal involves resettling one Syrian refugee in Europe for each...<br><br>The U.N. says the mass return of refugees to a third country would...</p>
  </div>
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
        @forelse ($nationalNews->take(3) as $national)
        <div class="flex flex-col md:flex-row gap-4 hover:shadow-md transition p-2 rounded">
            <img src="{{ $imageFrom($national, 'https://24hnews.via-theme.com/img/index_800x400-image05.jpg') }}" alt="{{ $national->title }}" class="w-full md:w-1/3 object-cover">
            <div>
                <span class="bg-blue-700 text-white px-2 py-1 text-xs rounded mb-2 inline-block">{{ strtoupper($national->heading ?? 'POLITICS') }}</span>
                <a href="{{ route('details', $national->slug ?? $national->id) }}" class="hover:text-red-600">
                    <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2 hover:border-red-600 transition">{{ $national->title }}</h2>
                </a>
                <p class="text-gray-700 text-sm">{{ $excerpt($national->description, 140) }}</p>
                <p class="text-gray-500 text-sm">{{ optional($national->created_at)->format('M d, Y') }}</p>
            </div>
        </div>
        @empty
        <div class="flex flex-col md:flex-row gap-4">
            <img src="https://24hnews.via-theme.com/img/index_800x400-image05.jpg" alt="News Image" class="w-full md:w-1/3 object-cover">
            <div>
                <span class="bg-blue-700 text-white px-2 py-1 text-xs rounded mb-2 inline-block">POLITICS</span>
                <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2">Woman in Mission Hills</h2>
                <p class="text-gray-700 text-sm">A man and a woman were arrested after he allegedly fired off several rounds from a moving car.</p>
                <p class="text-gray-500 text-sm">The male passenger was arrested for firing the gun and one of the women.</p>
            </div>
        </div>
        @endforelse
    </div>
    

    <!-- Right Side - Sidebar -->
    <div class="space-y-6">
        <!-- Ad Banner -->
        <div class="bg-black text-white h-[270px] flex items-center justify-center text-center text-sm relative">
            <div>
                <div class="text-xl font-bold">{{ $settings->site_name ?? 'Asmita Tv news' }}</div>
                <p>NEWS | SPORT | TV SCHEDULE<br>POLITICS | TRAVEL | HEALTH AND MORE</p>
                <button class="mt-4 px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white text-xs">BUY NOW</button>
            </div>
        </div>

        <!-- News Feed -->
        <div class="bg-white shadow-md border border-gray-200">
            <div class="bg-red-600 text-white px-4 py-2 font-bold text-lg">24H NEWS FEED</div>
            <div class="p-4 space-y-4">
                @php $feedItems = $latestNews->take(2); @endphp
                @forelse ($feedItems as $feedItem)
                <div class="flex gap-4">
                    <img src="{{ $imageFrom($feedItem, 'https://via.placeholder.com/64x64') }}" alt="{{ $feedItem->title }}" class="w-16 h-16 object-cover rounded">
                    <div>
                        <h4 class="font-semibold">{{ $feedItem->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $excerpt($feedItem->description, 60) }}</p>
                    </div>
                </div>
                @empty
                <!-- Default Feed Items -->
                <div class="flex gap-4">
                    <img src="https://via.placeholder.com/64x64" alt="News" class="w-16 h-16 object-cover rounded">
                    <div>
                        <h4 class="font-semibold">Latest News Update</h4>
                        <p class="text-sm text-gray-600">Stay updated with the latest news and headlines...</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
</section>


@php $scheduleHero = $tvSchedules->first(); @endphp
<!-- TV Schedule Section -->
<section class="bg-[#111113] text-white py-8 px-4 md:px-12">
<div class="flex flex-col md:flex-row justify-between items-center">
    <!-- Left Content -->
    <div class="mb-6 md:mb-0 md:w-2/3">
        <span class="bg-red-600 text-white text-xs px-3 py-1 inline-block mb-3">TV SCHEDULE</span>
        <h2 class="text-3xl font-semibold">{{ $scheduleHero->title ?? 'NEWS INSIGHT' }}</h2>
        <p class="text-gray-400 text-lg mb-4">{{ $scheduleHero?->description ?? 'Hosted by Neal Bailey' }}</p>
        <span class="bg-red-600 text-white text-sm px-4 py-2 inline-block">
            @if ($scheduleHero)
                Watch {{ $scheduleHero->title }} on {{ $scheduleHero->date }} at {{ $scheduleHero->time }}
            @else
                Watch the final presidential debate, moderated by Neal Bailey, Tonight at 10
            @endif
        </span>
    </div>

    <!-- Host Image -->
    <div class="md:w-1/3 flex justify-center md:justify-end">
        <img src="https://24hnews.via-theme.com/img/schedule_figure.png" alt="Neal Bailey" class="h-48 w-auto object-cover grayscale">
    </div>
</div>
</section>

<section class="bg-gray-50 py-10 px-4 md:px-12">
<div class="container mx-auto grid grid-cols-1 lg:grid-cols-4 gap-10">

<!-- LEFT SIDEBAR -->
<aside class="space-y-4">
  <h2 class="text-lg font-semibold text-white bg-red-600 px-4 py-2 rounded-md inline-block shadow-md">
    LOCAL NEWS
  </h2>

  <ul class="space-y-2 text-gray-700 font-medium">
    @foreach (['Home', 'Watch Live 24/7', '24 TV & Radio', 'Web Shows', 'Politics | Business', 'Tech-Science', 'Lifestyle', 'Sport'] as $item)
      <li>
        <a href="#" class="block hover:text-red-600 transition">{{ $item }}</a>
      </li>
    @endforeach
  </ul>
</aside>

<!-- MAIN NEWS CONTENT -->
<main class="lg:col-span-2 space-y-10">
  <h2 class="text-2xl font-bold border-b border-gray-300 pb-2 text-gray-800">
    Latest News in Details
  </h2>

  <!-- Breaking News -->

  @php $latestHighlights = $latestNews->take(2); @endphp
  @forelse ($latestHighlights as $latestHighlight)
   <div class="flex flex-col md:flex-row gap-4">
            <img src="{{ $imageFrom($latestHighlight, 'https://24hnews.via-theme.com/img/index_800x400-image09.jpg') }}" alt="{{ $latestHighlight->title }}" class="w-full md:w-1/3 object-cover">
            <div>
                <a href="{{ route('details', $latestHighlight->slug ?? $latestHighlight->id) }}" class="hover:text-red-600">
                    <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2">{{ $latestHighlight->title }}</h2>
                </a>
                <p class="text-gray-700 text-sm">{{ $excerpt($latestHighlight->description, 160) }}</p>
                <p class="text-gray-500 text-sm">{{ optional($latestHighlight->created_at)->format('M d, Y') }}</p>
            </div>
        </div>
  @empty
   <div class="flex flex-col md:flex-row gap-4">
            <img src="https://24hnews.via-theme.com/img/index_800x400-image09.jpg" alt="News Image" class="w-full md:w-1/3 object-cover">
            <div>
                <h2 class="text-xl font-semibold border-b-2 border-red-500 inline-block mb-2">Explosion</h2>
                <p class="text-gray-700 text-sm">At least nine firefighters were injured when a massive natural gas explosion...</p>
            </div>
        </div>
  @endforelse

  <!-- <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
    <div class="relative">
      <img src="https://24hnews.via-theme.com/img/index_800x400-image09.jpg" alt="Explosion" class="w-full h-60 object-cover">
      <span class="absolute top-4 left-4 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
        BREAKING NEWS
      </span>
    </div>
    <div class="p-6">
      <h3 class="text-xl font-semibold text-gray-800 hover:text-red-600 transition">Explosion</h3>
      <p class="text-gray-600 mt-2">
        At least nine firefighters were injured when a massive natural gas explosion...
      </p>
    </div>
  </article> -->

  <!-- Sports -->
  <!-- <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
    <div class="relative">
      <img src="{{ asset('images/soccer.jpg') }}" alt="Sport" class="w-full h-60 object-cover">
      <span class="absolute top-4 left-4 bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
        SPORT
      </span>
    </div>
    <div class="p-6">
      <h3 class="text-xl font-semibold text-gray-800 hover:text-green-600 transition">Report’s Guide</h3>
      <p class="text-gray-600 mt-2">
        Welcome to this glorious time of unfiltered optimism. Welcome to the latest installment of spring football.
      </p>
    </div>
  </article> -->

  <!-- Lifestyle -->
  <!-- <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
    <div class="relative">
      <img src="{{ asset('images/lifestyle.jpg') }}" alt="Lifestyle" class="w-full h-60 object-cover">
      <span class="absolute top-4 left-4 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
        LIFESTYLE
      </span>
    </div>
    <div class="p-6">
      <h3 class="text-xl font-semibold text-gray-800 hover:text-blue-600 transition">Lifestyle News</h3>
      <p class="text-gray-600 mt-2">
        Divorce negotiations have intensified: Will do whatever it takes to be healthy...
      </p>
    </div>
  </article> -->
</main>

<!-- RECENT POSTS -->
<aside class="space-y-6">
  <h2 class="text-lg font-semibold text-white bg-gray-900 px-4 py-2 rounded-md inline-block shadow-md">
    RECENT POSTS
  </h2>

  @php $recentPosts = $latestNews->skip(2)->take(2); @endphp
  @forelse ($recentPosts as $post)
  <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
    <img src="{{ $imageFrom($post, 'https://24hnews.via-theme.com/img/index_800x400-image02.jpg') }}" alt="{{ $post->title }}" class="w-full h-40 object-cover">
    <div class="p-5">
      <a href="{{ route('details', $post->slug ?? $post->id) }}" class="hover:text-red-600">
        <h3 class="font-semibold text-gray-800 hover:text-red-600 transition">
          {{ $post->title }}
        </h3>
      </a>
      <p class="text-xs text-gray-500 mt-2">
        <span class="text-red-600 font-medium">{{ optional($post->created_at)->diffForHumans() }}</span> — {{ $excerpt($post->description, 100) }}
      </p>
    </div>
  </div>
  @empty
  <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
    <img src="https://24hnews.via-theme.com/img/index_800x400-image02.jpg" alt="Protest" class="w-full h-40 object-cover">
    <div class="p-5">
      <h3 class="font-semibold text-gray-800 hover:text-red-600 transition">
        Tens of thousands of people have demonstrated against the governing.
      </h3>
      <p class="text-xs text-gray-500 mt-2">
        <span class="text-red-600 font-medium">1 min ago</span> — The River Seine is at its highest level for more than 30 years.
      </p>
    </div>
  </div>
  @endforelse
</aside>

</div>
</section>


<section class="grid md:grid-cols-3 gap-6">

<!-- 🛩️ Column 1 -->
<section class="relative rounded-lg overflow-hidden ml-10">
    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb"
         alt="Florida International Air Show"
         class="w-full h-[450px] object-cover">
    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-end p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">FLORIDA INTERNATIONAL AIR SHOW</h2>
        <p class="text-sm leading-relaxed">
            One of the top 15 air show events and festivals in the USA, Florida International Air Show has been a popular event for nearly 40 years.
        </p>
    </div>
</section>

<!-- 🌍 Column 2 -->
<section class="space-y-5">
    @php $featuredArticles = $latestNews->take(4); @endphp
    @forelse ($featuredArticles as $index => $article)
    <article class="hover:shadow-md transition p-2 rounded">
        @if($index === 0)
        <div class="rounded-lg mb-2 overflow-hidden">
            @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-48 md:h-40 lg:h-48 object-cover" alt="{{ $article->title }}">
            @else
            <iframe title="vimeo-player" src="https://player.vimeo.com/video/97744717?h=6855a65523" class="w-full h-48 md:h-40 lg:h-48" frameborder="0" referrerpolicy="strict-origin-when-cross-origin"allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            @endif
        </div>
        @endif

        <span class="bg-red-600 text-white text-xs uppercase px-2 py-1 font-semibold rounded">{{ strtoupper($article->heading ?? 'News') }}</span>
        <a href="{{ route('details', $article->slug ?? $article->id) }}" class="hover:text-red-600">
            <p class="mt-2 text-sm text-gray-700 hover:text-red-600 transition">{{ $excerpt($article->description, 80) }}</p>
        </a>
    </article>
    @empty
    <!-- Default Articles -->
    <article>
    <div class="rounded-lg mb-2 overflow-hidden">
        <iframe title="vimeo-player" src="https://player.vimeo.com/video/97744717?h=6855a65523" class="w-full h-48 md:h-40 lg:h-48" frameborder="0" referrerpolicy="strict-origin-when-cross-origin"allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>

    <span class="bg-red-600 text-white text-xs uppercase px-2 py-1 font-semibold rounded">World News</span>
    <p class="mt-2 text-sm text-gray-700">
        People have demonstrated against the policies...
    </p>
    </article>

    <article>
        <span class="bg-red-500 text-white text-xs uppercase px-2 py-1 font-semibold rounded">News</span>
        <p class="mt-2 text-sm text-gray-700">Police are hunting a group of men believed to be responsible for...</p>
    </article>

    <article>
        <span class="bg-blue-500 text-white text-xs uppercase px-2 py-1 font-semibold rounded">Business</span>
        <p class="mt-2 text-sm text-gray-700">The sale creates further uncertainty for British steelworkers...</p>
    </article>
     <article>
        <span class="bg-green-600 text-white text-xs uppercase px-2 py-1 font-semibold rounded">Politics</span>
        <p class="mt-2 text-sm text-gray-700">Do referendums lead to better outcomes?</p>
    </article>
    @endforelse
</section>

<!-- 🏛️ Column 3 -->
<aside class="space-y-5">
   

    <article class="relative rounded-lg overflow-hidden">
        <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d"
             alt="Ad banner"
             class="w-full h-100 object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-70 flex flex-col justify-center items-center text-white text-center p-4">
            <h3 class="text-xl font-bold mb-2">{{ $settings->site_name ?? 'Asmita Tv news' }}</h3>
            <p class="text-sm">NEWS | SPORT | POLITICS | HEALTH AND MORE</p>
            <button class="mt-3 bg-white text-black px-4 py-1 rounded text-sm font-semibold">BUY NOW</button>
        </div>
    </article>
</aside>

</section>

<!-- 🔴 Team Introduction Banner -->
<section class="relative mt-10 rounded-lg overflow-hidden">
<img src="https://images.unsplash.com/photo-1493238792000-8113da705763" 
     alt="24h News Team" 
     class="w-full h-64 object-cover">

<!-- Overlay Content -->
<div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center text-white p-6">
    <h2 class="text-xl md:text-2xl font-light mb-2">
        We introduce you our <span class="font-bold">{{ $settings->site_name ?? 'Asmita Tv news' }} Team!</span>
        Get more information about us here!
    </h2>
    <button class="bg-red-600 hover:bg-red-700 transition text-white px-4 py-2 rounded font-semibold mt-2">
        About Us
    </button>
</div>
</section>

<!-- ⚫ Ad Banner Section -->
<section class="relative mt-8 mx-auto w-full md:w-3/4 rounded-lg overflow-hidden">
<img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d" 
     alt="Ad Banner" 
     class="w-full h-28 object-cover">

<div class="absolute inset-0 bg-black bg-opacity-70 flex items-center justify-between px-6 text-white text-sm">
    <!-- Left -->
    <div class="flex items-center space-x-2">
        <span class="text-lg font-bold">{{ $settings->site_name ?? 'Asmita Tv news' }}</span>
        <div class="flex space-x-2 text-xs md:text-sm">
            <span class="bg-black bg-opacity-50 px-2 py-1 rounded">NEWS</span>
            <span class="bg-black bg-opacity-50 px-2 py-1 rounded">SPORT</span>
            <span class="bg-black bg-opacity-50 px-2 py-1 rounded">TV SCHEDULE</span>
            <span class="bg-black bg-opacity-50 px-2 py-1 rounded">POLITICS</span>
            <span class="bg-black bg-opacity-50 px-2 py-1 rounded">TRAVEL</span>
            <span class="bg-black bg-opacity-50 px-2 py-1 rounded">HEALTH AND MORE</span>
        </div>
    </div>

    <!-- Right -->
    <button class="bg-white text-black text-xs md:text-sm px-3 py-1 rounded font-semibold hover:bg-gray-200">
        BUY NOW
    </button>
</div>
</section>

<!-- 🔴 More Headlines Section -->
<section class="text-center mt-16">
<h2 class="text-xl md:text-2xl font-semibold text-gray-800">
    MORE HEADLINES IN OUR <span class="text-gray-500">ITEM SECTIONS</span>
</h2>
<div class="border-b-2 border-red-600 w-32 mx-auto mt-2"></div>

<button class="mt-6 bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded font-semibold">
    LATEST # NEWS
</button>
</section>

<!-- 🖼️ Home Gallery Section -->
<!-- Header -->
<div class="text-center text-white py-3 m-4  font-semibold uppercase tracking-wide bg-gray-900">
    Home Gallery
</div>
<section class="m-4 bg-white-900 text-white rounded-t-md p-2">
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4  p-3 rounded-md">
    
    @forelse ($homeGalleries as $gallery)
    <div class="relative group overflow-hidden rounded-lg shadow-lg">
        <div class="aspect-w-16 aspect-h-9">
            <iframe 
                class="w-full h-full rounded-lg"
                src="{{ $gallery->link }}"
                title="{{ $gallery->name }}"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div>
    @empty
    <!-- 🎥 Video Item 1 -->
    <div class="relative group overflow-hidden rounded-lg shadow-lg">
        <div class="aspect-w-16 aspect-h-9">
            <iframe 
                class="w-full h-full rounded-lg"
                src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                title="Video 1"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div>
    @endforelse
</div>
</section>

<section class="bg-gray-100 py-8 px-6">
<div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-6">
    
    <!-- Left Content -->
    <div class="md:col-span-2">
        <div class="flex items-center gap-2 mb-6">
            <h2 class="text-lg font-bold bg-gray-800 text-white px-4 py-2">WORLDWIDE 24H NEWS</h2>
            <span class="text-gray-600 font-semibold">› NEWS IN OTHER LANGUAGES</span>
        </div>

           
            @forelse ($worldWides as $worldWide)
            <div class="grid md:grid-cols-2 gap-4 bg-white shadow-md rounded-lg overflow-hidden mb-6 hover:shadow-lg transition">
                <img src="{{ $imageFrom($worldWide, 'https://24hnews.via-theme.com/img/index_800x400-image14.jpg') }}" class="w-full h-48 object-cover" alt="{{ $worldWide->name }}">
                <div class="p-4">
                    <a href="{{ route('details', $worldWide->slug ?? $worldWide->id) }}" class="hover:text-red-600">
                        <h3 class="text-lg font-semibold hover:text-red-600 transition">
                            {{ $worldWide->name }}
                        </h3>
                    </a>
                    <p class="text-sm text-red-600 mt-1 flex items-center gap-1">
                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-8V6a.75.75 0 00-1.5 0v4.25a.75.75 0 00.22.53l2.25 2.25a.75.75 0 001.06-1.06L10.75 10z" clip-rule="evenodd" />
                        </svg>
                        {{ $worldWide->date ?? '5 October 2016' }}
                    </p>
                    <p class="text-gray-600 text-sm mt-2">
                        {{ $excerpt($worldWide->desciption ?? 'Des signaux transmis par l\'engin spatial ont confirmé que la manœuvre de freinage s\'était déroulée comme prévu...', 200) }}
                    </p>
                </div>
            </div>
            @empty
            <!-- First News Item -->
            <div class="grid md:grid-cols-2 gap-4 bg-white shadow-md rounded-lg overflow-hidden mb-6">
                <img src="https://24hnews.via-theme.com/img/index_800x400-image14.jpg" class="w-full h-48 object-cover" alt="">
                <div class="p-4">
                    <h3 class="text-lg font-semibold hover:underline cursor-pointer">
                        Nouvelle sonde autour de Jupiter.
                    </h3>
                    <p class="text-sm text-red-600 mt-1 flex items-center gap-1">
                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-8V6a.75.75 0 00-1.5 0v4.25a.75.75 0 00.22.53l2.25 2.25a.75.75 0 001.06-1.06L10.75 10z" clip-rule="evenodd" />
                        </svg>
                        5 October 2016
                    </p>
                    <p class="text-gray-600 text-sm mt-2">
                        Des signaux transmis par l'engin spatial ont confirmé que la manœuvre de freinage s'était déroulée comme prévu...
                    </p>
                </div>
            </div>
            @endforelse
    </div>

    <!-- Right Sidebar -->
    <div>
   

   


        <!-- Video News -->
        <div class="mt-6">
<h3 class="text-xl font-semibold border-b-2 border-red-600 inline-block mb-3">
    Video News
</h3>

<!-- 🎥 Responsive YouTube Video -->
<div class="aspect-w-16 aspect-h-9 rounded-lg shadow-md overflow-hidden">
    @if($videoNews && $videoNews->link)
    <iframe
        class="w-full h-full rounded-lg"
        src="{{ $videoNews->link }}"
        title="{{ $videoNews->name ?? 'Video News' }}"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
    </iframe>
    @else
    <iframe
        class="w-full h-full rounded-lg"
        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
        title="Video News"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
    </iframe>
    @endif
</div>

<!-- 📜 Description Text -->
<p class="mt-3 text-gray-700 dark:text-gray-300 text-sm leading-relaxed">
    @if($videoNews)
        {{ $videoNews->description ?? 'Watch our latest video content and stay updated with current events.' }}
    @else
        {{ $settings->site_name ?? 'Asmita Tv news' }} Films and Digital Studios present original short films directed by established and rising filmmakers.
    @endif
</p>
</div>

</div>

    </div>
</div>
</section>

<!-- ================= VIDEO SECTION ================= -->
<section class="bg-gray-900 text-white py-10">
<div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-6 px-6">

    <!-- Main Video Player -->
    <div class="md:col-span-3 bg-black rounded-lg overflow-hidden shadow-lg">
        @if($mainVideo && $mainVideo->link)
        <iframe
            class="w-full h-[450px]"
            src="{{ $mainVideo->link }}"
            frameborder="0"
            allow="autoplay; fullscreen; picture-in-picture"
            allowfullscreen>
        </iframe>
        @else
        <iframe
            class="w-full h-[450px]"
            src="https://player.vimeo.com/video/76979871?h=8272103f6e"
            frameborder="0"
            allow="autoplay; fullscreen; picture-in-picture"
            allowfullscreen>
        </iframe>
        @endif

        <!-- Video interaction icons -->
        <div class="flex flex-col md:flex-row md:justify-end items-center gap-4 p-4 text-gray-400 text-sm">
            <div class="flex items-center gap-2 hover:text-red-500 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.239-4.5-5-4.5s-5 2.015-5 4.5v7.5c0 2.485 2.239 4.5 5 4.5s5-2.015 5-4.5v-7.5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25c0-2.485 2.239-4.5 5-4.5s5 2.015 5 4.5v7.5c0 2.485-2.239 4.5-5 4.5s-5-2.015-5-4.5v-7.5z" />
                </svg>
                <span>Like</span>
            </div>
            <div class="flex items-center gap-2 hover:text-blue-400 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.556 0 8.25-3.694 8.25-8.25S16.556 3.75 12 3.75 3.75 7.444 3.75 12 7.444 20.25 12 20.25z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75h.008v.008H9.75V9.75zm4.5 0h.008v.008h-.008V9.75zM8.25 14.25c.621.621 1.471 1.002 2.4 1.002s1.779-.381 2.4-1.002" />
                </svg>
                <span>Comment</span>
            </div>
            <div class="flex items-center gap-2 hover:text-green-400 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 12H3m0 0l3.75-3.75M3 12l3.75 3.75M16.5 12h4.5m0 0l-3.75-3.75M21 12l-3.75 3.75M12 6v12" />
                </svg>
                <span>Share</span>
            </div>
        </div>
    </div>

    <!-- Related Videos -->
    <div>
        <h3 class="text-gray-300 text-lg font-semibold mb-3 border-b border-gray-700 pb-1">
            Related Videos
        </h3>

        <div class="space-y-4">
            @forelse ($relatedVideos as $relatedVideo)
                <div class="relative cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200" alt="{{ $relatedVideo->name ?? 'Related Video' }}"
                          class="rounded-lg group-hover:opacity-75 transition duration-200">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <svg class="w-10 h-10 text-red-500 opacity-90" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>
                </div>
                @empty
                <!-- Default Related Videos -->
                <div class="relative cursor-pointer group">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/4f/Talk_show_discussion.jpg"
                          class="rounded-lg group-hover:opacity-75 transition duration-200">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <svg class="w-10 h-10 text-red-500 opacity-90" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>
                </div>
                @endforelse
        </div>
    </div>
</div>
</section>


<!-- ================= RETHINKING SECTION ================= -->
<section class="bg-gray-100 py-10 px-6">
<div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-6">
    
    <!-- Left Content -->
    <div class="md:col-span-2">
        <!-- Title Bar -->
        <div class="flex items-center gap-2 mb-6">
            <h2 class="text-lg font-bold bg-red-600 text-white px-4 py-2 uppercase">RETHINKING</h2>
            <span class="text-gray-700 font-semibold">› THE 24H NEWS EXPERIENCE</span>
        </div>

        
       

        <!-- Small News Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse ($reThinkings as $rethinkingCard)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <img src="{{ $imageFrom($rethinkingCard, 'https://24hnews.via-theme.com/img/index_800x400-image21.jpg') }}" class="w-full h-28 object-cover">
                <div class="p-2">
                    <p class="text-xs text-red-600 font-medium">{{ optional($rethinkingCard->created_at)->format('D, M d, Y') }}</p>
                    <a href="{{ route('details', $rethinkingCard->slug ?? $rethinkingCard->id) }}" class="hover:text-red-600">
                        <h4 class="text-sm text-gray-700 hover:text-red-600 transition">{{ $rethinkingCard->title }}</h4>
                    </a>
                </div>
            </div>
            @empty
            <!-- Card 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://24hnews.via-theme.com/img/index_800x400-image21.jpg" class="w-full h-28 object-cover">
                <div class="p-2">
                    <p class="text-xs text-red-600 font-medium">Thu, Dec 12, 2016</p>
                    <h4 class="text-sm text-gray-700 hover:underline cursor-pointer">The energy choices</h4>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://24hnews.via-theme.com/img/index_800x400-image22.jpg" class="w-full h-28 object-cover">
                <div class="p-2">
                    <p class="text-xs text-red-600 font-medium">Thu, Dec 12, 2016</p>
                    <h4 class="text-sm text-gray-700 hover:underline cursor-pointer">Food/Agriculture</h4>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://24hnews.via-theme.com/img/index_800x400-image23.jpg" class="w-full h-28 object-cover">
                <div class="p-2">
                    <p class="text-xs text-red-600 font-medium">Thu, Dec 12, 2016</p>
                    <h4 class="text-sm text-gray-700 hover:underline cursor-pointer">Healthcare</h4>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://24hnews.via-theme.com/img/index_800x400-image24.jpg" class="w-full h-28 object-cover">
                <div class="p-2">
                    <p class="text-xs text-red-600 font-medium">Thu, Dec 12, 2016</p>
                    <h4 class="text-sm text-gray-700 hover:underline cursor-pointer">Housing/Construction</h4>
                </div>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Right Sidebar -->
    <div>
        <div class="bg-gray-900 text-white font-semibold px-4 py-2 uppercase border-b-2 border-red-600">
            Headlines
        </div>

        <div class="divide-y divide-gray-800 bg-gray-800">
            @php $headlines = $headlines->take(4); @endphp
            @forelse ($headlines as $index => $headline)
            <a href="{{ route('details', $headline->slug ?? $headline->id) }}" class="block hover:bg-gray-700 transition">
                <div class="flex gap-3 p-3 cursor-pointer">
                    <img src="{{ $imageFrom($headline, 'https://24hnews.via-theme.com/img/index_370x185-image07.jpg') }}" class="w-16 h-16 object-cover rounded" alt="{{ $headline->title }}">
                    <div>
                        <p class="text-sm font-semibold text-white">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} <br> {{ $headline->title }}</p>
                    </div>
                </div>
            </a>
            @empty
            <!-- Default Headlines -->
            <div class="flex gap-3 p-3 hover:bg-gray-700 transition cursor-pointer">
                <img src="https://24hnews.via-theme.com/img/index_370x185-image07.jpg" class="w-16 h-16 object-cover rounded">
                <div>
                    <p class="text-sm font-semibold text-white">01 <br> Breaking news headlines</p>
                </div>
            </div>
            <div class="flex gap-3 p-3 hover:bg-gray-700 transition cursor-pointer">
                <img src="https://24hnews.via-theme.com/img/index_370x185-image08.jpg" class="w-16 h-16 object-cover rounded">
                <div>
                    <p class="text-sm font-semibold text-white">02 Latest updates</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>


      <div class="md:col-span-2">
        <!-- Title Bar -->
        <div class="flex items-center gap-2 mb-6">
            <h2 class="text-lg font-bold bg-green-600 text-white px-4 py-2 uppercase">SPORT NEWS</h2>
            <span class="text-gray-700 font-semibold">› Watch the latest sport news</span>
        </div>

          
            <!-- Small News Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse ($sportNews as $sportCard)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <img src="{{ $imageFrom($sportCard, 'https://24hnews.via-theme.com/img/index_800x400-image21.jpg') }}" class="w-full h-28 object-cover">
                    <div class="p-2">
                        <p class="text-xs text-red-600 font-medium">{{ optional($sportCard->created_at)->format('D, M d, Y') }}</p>
                        <a href="{{ route('details', $sportCard->slug ?? $sportCard->id) }}" class="hover:text-red-600">
                            <h4 class="text-sm text-gray-700 hover:text-red-600 transition">{{ $sportCard->title }}</h4>
                        </a>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="https://24hnews.via-theme.com/img/index_800x400-image21.jpg" class="w-full h-28 object-cover">
                    <div class="p-2">
                        <p class="text-xs text-red-600 font-medium">Thu, Dec 12, 2016</p>
                        <h4 class="text-sm text-gray-700 hover:underline cursor-pointer">The energy choices</h4>
                    </div>
                </div>
                @endforelse
            </div>
    </div>
</div>
</section>

<section class="bg-white py-8">
<div class="container mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Left Section: Health News -->
    <div class="lg:col-span-2">
        <div class="flex items-center border-b pb-2 mb-4">
            <h2 class="text-xl font-semibold text-white bg-blue-700 px-3 py-1 rounded">HEALTH NEWS</h2>
            <span class="mx-2">›</span>
            <p class="text-gray-700">WATCH THE LATEST HEALTH NEWS</p>
        </div>

       

        <!-- Sub Articles -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            @forelse ($healthNews as $healthItem)
            <div class="text-center hover:shadow-lg transition p-2 rounded">
                <img src="{{ $imageFrom($healthItem, 'https://24hnews.via-theme.com/img/index_800x400-image32.jpg') }}" class="w-full rounded-lg shadow-md" alt="{{ $healthItem->title }}">
                <p class="text-red-600 text-sm mt-2">{{ optional($healthItem->created_at)->format('d M') }}</p>
                <a href="{{ route('details', $healthItem->slug ?? $healthItem->id) }}" class="hover:text-red-600">
                    <p class="font-medium text-gray-800 hover:text-red-600 transition">{{ $healthItem->title }}</p>
                </a>
            </div>
            @empty
            <div class="text-center">
                <img src="https://24hnews.via-theme.com/img/index_800x400-image32.jpg" class="w-full rounded-lg shadow-md" alt="">
                <p class="text-red-600 text-sm mt-2">20 Dec</p>
                <p class="font-medium text-gray-800">Health Daily Politics</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Right Section: Exchange Rates + Converter -->
    <aside class="space-y-6">
        <!-- Exchange Rates -->
        <div class="bg-gray-100 border rounded-lg shadow-sm">
            <div class="bg-gray-800 text-white text-center py-2 font-semibold">EXCHANGE RATES</div>
            <div class="p-4 text-center">
                <p class="font-medium text-gray-600">Date</p>
                <p class="text-sm text-gray-500 mb-3">Base USD</p>
                <div class="grid grid-cols-2 gap-2 text-red-600 font-semibold">
                    <p>EUR</p><p>CAD</p>
                    <p>GBP</p><p>AUD</p>
                    <p>JPY</p><p>RON</p>
                    <p>CHF</p><p>RUB</p>
                </div>
            </div>
        </div>

        <!-- Currency Converter -->
        <div class="bg-gray-100 border rounded-lg shadow-sm">
            <div class="bg-gray-800 text-white text-center py-2 font-semibold">CURRENCY CONVERTER</div>
            <div class="p-4">
                <form id="homeCurrencyConverter" class="space-y-3">
                    <div>
                        <label class="block text-gray-700 font-medium text-sm mb-1">Amount:</label>
                        <input type="number" id="convertAmount" value="1" step="0.01" min="0"
                               class="w-full border rounded px-3 py-2 text-sm focus:ring focus:ring-blue-300"
                               placeholder="Enter amount" required>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-gray-700 text-xs mb-1">From:</label>
                            <select id="convertFrom" class="w-full border rounded px-2 py-2 text-sm">
                                <option value="USD" selected>USD</option>
                                <option value="EUR">EUR</option>
                                <option value="GBP">GBP</option>
                                <option value="INR">INR</option>
                                <option value="JPY">JPY</option>
                                <option value="CAD">CAD</option>
                                <option value="AUD">AUD</option>
                                <option value="CHF">CHF</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-xs mb-1">To:</label>
                            <select id="convertTo" class="w-full border rounded px-2 py-2 text-sm">
                                <option value="INR" selected>INR</option>
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                                <option value="GBP">GBP</option>
                                <option value="JPY">JPY</option>
                                <option value="CAD">CAD</option>
                                <option value="AUD">AUD</option>
                                <option value="CHF">CHF</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" id="convertBtn" 
                            class="w-full bg-red-600 text-white py-2 rounded text-sm hover:bg-red-700">
                        CONVERT
                    </button>
                    
                    <!-- Conversion Result Display -->
                    <div id="conversionResult" class="hidden mt-3 p-3 bg-green-50 border border-green-200 rounded text-sm">
                        <div class="font-semibold text-green-800">Result:</div>
                        <div id="resultText" class="text-green-700 mt-1"></div>
                        <div id="exchangeRate" class="text-green-600 text-xs mt-1"></div>
                    </div>
                    
                    <div class="text-center">
                        <a href="{{ route('currency') }}" class="text-blue-600 hover:text-blue-800 text-xs">
                            Full Converter
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <script>
        document.getElementById('convertBtn').addEventListener('click', function() {
            const amount = document.getElementById('convertAmount').value;
            const from = document.getElementById('convertFrom').value;
            const to = document.getElementById('convertTo').value;
            
            if (!amount || amount <= 0) {
                alert('Please enter a valid amount');
                return;
            }

            // Fetch exchange rates and convert
            fetch('https://api.exchangerate-api.com/v4/latest/USD')
                .then(response => response.json())
                .then(data => {
                    const usdToFrom = data.rates[from];
                    const usdToTo = data.rates[to];
                    
                    if (usdToFrom && usdToTo) {
                        // Convert amount to USD first, then to target currency
                        const amountInUSD = amount / usdToFrom;
                        const converted = amountInUSD * usdToTo;
                        const rate = converted / amount;
                        
                        // Display result
                        document.getElementById('resultText').textContent = 
                            `${amount} ${from} = ${converted.toFixed(2)} ${to}`;
                        document.getElementById('exchangeRate').textContent = 
                            `Exchange rate: 1 ${from} = ${rate.toFixed(4)} ${to}`;
                        document.getElementById('conversionResult').classList.remove('hidden');
                    } else {
                        alert('Exchange rate not available for selected currencies.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Unable to fetch exchange rates. Please try again later.');
                });
        });
        
        // Convert on Enter key press
        document.getElementById('convertAmount').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('convertBtn').click();
            }
        });
        </script>
    </aside>
</div>
</section>


<section class="bg-white py-8">
<div class="container mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Left Section: School Report -->
    <div class="lg:col-span-2">
        <div class="flex items-center border-b pb-2 mb-4">
            <h2 class="text-xl font-semibold text-white bg-pink-600 px-3 py-1 rounded">SCHOOL REPORT</h2>
            <span class="mx-2">›</span>
            <p class="text-gray-700">WATCH THE LATEST REPORT NEWS</p>
        </div>

      

        <!-- Sub Articles -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            @forelse ($schoolReports as $schoolItem)
            <div class="text-center hover:shadow-lg transition p-2 rounded">
                <img src="{{ $imageFrom($schoolItem, 'https://24hnews.via-theme.com/img/index_800x400-image36.jpg') }}" class="w-full rounded-lg shadow-md" alt="{{ $schoolItem->title }}">
                <p class="text-red-600 text-sm mt-2 flex justify-center items-center gap-1">
                    <i class="fa-regular fa-clock"></i> {{ optional($schoolItem->created_at)->format('d M') }}
                </p>
                <a href="{{ route('details', $schoolItem->slug ?? $schoolItem->id) }}" class="hover:text-red-600">
                    <p class="font-medium text-gray-800 hover:text-red-600 transition">{{ $schoolItem->title }}</p>
                </a>
            </div>
            @empty
            <div class="text-center">
                <img src="https://24hnews.via-theme.com/img/index_800x400-image36.jpg" class="w-full rounded-lg shadow-md" alt="">
                <p class="text-red-600 text-sm mt-2 flex justify-center items-center gap-1">
                    <i class="fa-regular fa-clock"></i> 16 Dec
                </p>
                <p class="font-medium text-gray-800">Our school bans energy</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-8">
            <ul class="flex border rounded overflow-hidden">
                <li><a href="#" class="bg-pink-600 text-white px-3 py-2">1</a></li>
                <li><a href="#" class="px-3 py-2 border-l">2</a></li>
                <li><a href="#" class="px-3 py-2 border-l">3</a></li>
                <li><a href="#" class="px-3 py-2 border-l">4</a></li>
                <li><a href="#" class="px-3 py-2 border-l">5</a></li>
                <li><a href="#" class="px-3 py-2 border-l">›</a></li>
            </ul>
        </div>
    </div>

    <!-- Right Section: Calendar + Newsletter -->
    <aside class="space-y-6">
        <!-- Dynamic Calendar -->
        <div class="bg-gray-100 border rounded-lg shadow-sm">
            <div class="bg-red-600 text-white text-center py-2 font-semibold flex justify-between items-center px-3">
                <button id="prevMonth" class="text-white text-lg hover:bg-red-700 rounded px-2">&lt;</button>
                <span id="currentMonth">Loading...</span>
                <button id="nextMonth" class="text-white text-lg hover:bg-red-700 rounded px-2">&gt;</button>
            </div>
            <div class="p-4 text-center">
                <div class="grid grid-cols-7 text-xs font-semibold text-gray-600 mb-2">
                    <span>SU</span><span>MO</span><span>TU</span><span>WE</span><span>TH</span><span>FR</span><span>SA</span>
                </div>
                <div id="calendarDays" class="grid grid-cols-7 gap-1 text-sm">
                    <!-- Calendar days will be generated by JavaScript -->
                </div>
            </div>
        </div>

        <script>
        class DynamicCalendar {
            constructor() {
                this.currentDate = new Date();
                this.today = new Date();
                this.render();
                this.bindEvents();
            }

            bindEvents() {
                document.getElementById('prevMonth').addEventListener('click', () => {
                    this.currentDate.setMonth(this.currentDate.getMonth() - 1);
                    this.render();
                });

                document.getElementById('nextMonth').addEventListener('click', () => {
                    this.currentDate.setMonth(this.currentDate.getMonth() + 1);
                    this.render();
                });
            }

            render() {
                const year = this.currentDate.getFullYear();
                const month = this.currentDate.getMonth();
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const today = this.today;

                // Update month header
                const monthNames = ["January", "February", "March", "April", "May", "June",
                    "July", "August", "September", "October", "November", "December"];
                document.getElementById('currentMonth').textContent = `${monthNames[month]} ${year}`;

                // Generate calendar days
                const calendarContainer = document.getElementById('calendarDays');
                calendarContainer.innerHTML = '';

                // Add previous month's trailing days
                const prevMonthDays = new Date(year, month, 0).getDate();
                for (let i = firstDay - 1; i >= 0; i--) {
                    const daySpan = document.createElement('span');
                    daySpan.className = 'text-gray-400';
                    daySpan.textContent = prevMonthDays - i;
                    calendarContainer.appendChild(daySpan);
                }

                // Add current month's days
                for (let day = 1; day <= daysInMonth; day++) {
                    const daySpan = document.createElement('span');
                    
                    // Check if this is today
                    if (year === today.getFullYear() && 
                        month === today.getMonth() && 
                        day === today.getDate()) {
                        daySpan.className = 'bg-red-600 text-white rounded cursor-pointer hover:bg-red-700';
                    } else {
                        daySpan.className = 'hover:bg-gray-200 cursor-pointer rounded';
                    }
                    
                    daySpan.textContent = day;
                    daySpan.title = `${day} ${monthNames[month]} ${year}`;
                    
                    // Add click event for date selection
                    daySpan.addEventListener('click', () => {
                        this.selectDate(day, month, year);
                    });
                    
                    calendarContainer.appendChild(daySpan);
                }

                // Add next month's leading days
                const totalCells = firstDay + daysInMonth;
                const remainingCells = totalCells % 7;
                if (remainingCells !== 0) {
                    for (let day = 1; day <= 7 - remainingCells; day++) {
                        const daySpan = document.createElement('span');
                        daySpan.className = 'text-gray-400';
                        daySpan.textContent = day;
                        calendarContainer.appendChild(daySpan);
                    }
                }
            }

            selectDate(day, month, year) {
                const monthNames = ["January", "February", "March", "April", "May", "June",
                    "July", "August", "September", "October", "November", "December"];
                
                // Remove previous selection
                const allDays = document.querySelectorAll('#calendarDays span');
                allDays.forEach(span => {
                    if (span.classList.contains('bg-blue-500')) {
                        span.classList.remove('bg-blue-500', 'text-white');
                    }
                });

                // Highlight selected date
                const selectedSpan = Array.from(allDays).find(span => 
                    span.textContent == day && !span.classList.contains('text-gray-400')
                );
                if (selectedSpan) {
                    selectedSpan.classList.add('bg-blue-500', 'text-white');
                }

                // You can add additional functionality here, like showing events for the selected date
                console.log(`Selected: ${day} ${monthNames[month]} ${year}`);
            }
        }

        // Initialize calendar when page loads
        document.addEventListener('DOMContentLoaded', function() {
            new DynamicCalendar();
        });
        </script>

        <!-- Newsletter -->
        <div class="bg-gray-100 border rounded-lg shadow-sm p-4">
            <h4 class="font-semibold border-b border-red-600 pb-1 mb-3">Newsletter</h4>
            <div class="flex">
                <input type="email" placeholder="Enter Your Email Address" class="w-full border px-3 py-2 rounded-l">
                <button class="bg-red-600 text-white px-4 py-2 rounded-r">Subscribe</button>
            </div>
        </div>

        <!-- Stay Connected -->
        <div class="bg-gray-100 border rounded-lg shadow-sm p-4">
            <h4 class="font-semibold border-b border-red-600 pb-1 mb-3">Stay Connected</h4>
            <div class="flex gap-2">
                <a href="#" class="bg-blue-800 text-white p-2 rounded"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="bg-blue-400 text-white p-2 rounded"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="bg-red-600 text-white p-2 rounded"><i class="fa-brands fa-youtube"></i></a>
                <a href="#" class="bg-pink-500 text-white p-2 rounded"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="bg-orange-600 text-white p-2 rounded"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#" class="bg-gray-800 text-white p-2 rounded"><i class="fa-brands fa-tumblr"></i></a>
            </div>
        </div>
    </aside>
</div>
</section>

<section class="bg-gray-100 py-8">
<div class="container mx-auto">
    <!-- Header -->
    <div class="bg-red-600 text-white text-center py-2 text-lg font-semibold uppercase tracking-wider rounded-t">
        Home Carousel
    </div>

    <!-- Carousel Container -->
    <div class="bg-white border-t-0 rounded-b shadow-sm relative overflow-hidden">
        <!-- Carousel Wrapper -->
        <div id="carousel-wrapper" class="flex transition-transform duration-500 ease-in-out">
            @php($carouselItems = $homeCarousels->take(6)) <!-- Take more items for carousel -->
            @forelse ($carouselItems as $index => $carousel)
            <div class="flex-shrink-0 w-full md:w-1/3 flex flex-col sm:flex-row items-center p-4 {{ $index < 2 ? 'border-r' : '' }} {{ $index % 3 !== 2 ? 'border-r' : '' }}">
                <img src="{{ $imageFrom($carousel, asset('images/livewatch.jpg')) }}" alt="{{ $carousel->title }}" class="w-28 h-20 object-cover rounded-md shadow-md">
                <div class="sm:ml-4 mt-2 sm:mt-0">
                    <h4 class="text-gray-500 text-xs uppercase font-semibold">{{ $carousel->title }}</h4>
                    <p class="text-gray-800 text-sm">{{ $excerpt($carousel->description, 80) }}</p>
                    <p class="text-red-600 text-xs flex items-center mt-1">
                        <i class="fa-regular fa-clock mr-1"></i> {{ optional($carousel->created_at)->format('D, d M, Y') }}
                    </p>
                </div>
            </div>
            @empty
            <!-- Default Items -->
            @for ($i = 0; $i < 3; $i++)
            <div class="flex flex-col sm:flex-row items-center p-4 {{ $i < 2 ? 'border-r' : '' }}">
                <img src="{{ asset('images/livewatch.jpg') }}" alt="Watch Live" class="w-28 h-20 object-cover rounded-md shadow-md">
                <div class="sm:ml-4 mt-2 sm:mt-0">
                    <h4 class="text-gray-500 text-xs uppercase font-semibold">Watch Live 24/7</h4>
                    <p class="text-gray-800 text-sm">What this generation's watching.</p>
                    <p class="text-red-600 text-xs flex items-center mt-1">
                        <i class="fa-regular fa-clock mr-1"></i> Fri, 23 Dec, 2016
                    </p>
                </div>
            </div>
            @endfor
            @endforelse
        </div>

        <!-- Navigation Buttons -->
        <button id="prev-btn" class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-red-600 text-white p-2 rounded-full hover:bg-red-700 transition-colors z-10">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button id="next-btn" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-red-600 text-white p-2 rounded-full hover:bg-red-700 transition-colors z-10">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Dots Indicator -->
        <div class="flex justify-center space-x-2 py-4 bg-gray-50">
            <span class="carousel-dot w-3 h-3 bg-red-600 rounded-full cursor-pointer active"></span>
            <span class="carousel-dot w-3 h-3 bg-gray-300 rounded-full cursor-pointer"></span>
            <span class="carousel-dot w-3 h-3 bg-gray-300 rounded-full cursor-pointer"></span>
        </div>
    </div>
</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carouselWrapper = document.getElementById('carousel-wrapper');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const dots = document.querySelectorAll('.carousel-dot');

    let currentIndex = 0;
    const totalSlides = Math.ceil(carouselWrapper.children.length / 3); // 3 items per slide

    function updateCarousel() {
        const translateX = -currentIndex * 100;
        carouselWrapper.style.transform = `translateX(${translateX}%)`;

        // Update dots
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
            dot.classList.toggle('bg-red-600', index === currentIndex);
            dot.classList.toggle('bg-gray-300', index !== currentIndex);
        });
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % totalSlides;
        updateCarousel();
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        updateCarousel();
    }

    function goToSlide(index) {
        currentIndex = index;
        updateCarousel();
    }

    // Event listeners
    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => goToSlide(index));
    });

    // Auto-play (optional)
    setInterval(nextSlide, 5000); // Change slide every 5 seconds
});
</script>

@include('layouts.footer')

<!-- Font Awesome Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>
