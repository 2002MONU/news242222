    @include('layouts.header')

@php
    $imageFrom = static function ($record, string $fallback) {
        // Prefer model accessor if available, otherwise fallback to raw DB image path
        return $record?->image_url ?? ($record?->image ? asset('storage/' . $record->image) : $fallback);
    };
    $excerpt = static function ($text, int $limit = 150) {
        return \Illuminate\Support\Str::limit($text ?? '', $limit);
    };

    $featuredArt = $artEntertainments->first();
    $topCards = $artEntertainments->skip(1)->take(4)->values();
    $musicStory = $artEntertainments->skip(5)->first();
    $designStory = $artEntertainments->skip(6)->first();
    $feedItems = $artEntertainments->skip(7)->take(5);
@endphp

<section class="relative bg-cover bg-center h-[370px]" 
         style="background-image: url('{{ $featuredArt && $featuredArt->image_url ? $featuredArt->image_url : 'https://24hnews.via-theme.com/img/parallax-image15.jpg' }}');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
           {{ $featuredArt->heading ?? 'Your #1 source for entertainment news, celebrities and celebrity gossip' }}
        </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
            {{ $featuredArt->title ?? '24h News Channel' }}
        </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
            {{ $excerpt($featuredArt->description ?? 'Check out our breaking stories on Hollywood\'s hottest stars!', 110) }}
        </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
            Visit us for up-to-the-minute Entertainment news, headlines, stories, photos, and video
        </p>
    </div>
</section>
<br><br> 
<section class="bg-gray-100 py-6">
    <!-- Breaking News Bar -->
    <div class="bg-gray-900 text-white flex items-center px-4 py-2 mb-6 shadow">
        <span class="bg-violet-600 text-white font-bold px-3 py-1 mr-3">BREAKING NEWS</span>
        <p class="text-sm font-medium">
            <span class="text-yellow-400 font-semibold">{{ $featuredArt->by ?? 'Finance:' }}</span>
            {{ $excerpt($featuredArt->description ?? 'Credit rating hit, another big tax hike possible as clock ticks on pension overhaul.', 160) }}
        </p>
    </div>

    <!-- News Grid -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">

        <!-- Left Card -->
        @php($card1 = $topCards->get(0))
        @if($card1)
        <div class="relative">
            <a href="{{ route('details', $card1->slug ?? $card1->id) }}" class="block hover:opacity-90 transition-opacity">
                <img src="{{ $imageFrom($card1, 'https://24hnews.via-theme.com/img/art-entertainment_slider-image05.jpg') }}"
                    alt="{{ $card1->title ?? 'Latest News' }}" class="w-full h-72 object-cover rounded-lg shadow-md" loading="lazy">
                <span class="absolute top-3 left-3 bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded">
                    {{ strtoupper($card1->heading ?? 'THEATER NEWS') }}
                </span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    {{ $card1->title ?? 'NATIONALLY, POOLS ARE EXPECTED TO REOPEN BY SUMMER' }}
                </div>
            </a>
        </div>
        @endif

        <!-- Middle Card -->
        @php($card2 = $topCards->get(1))
        @if($card2)
        <div class="relative">
            <a href="{{ route('details', $card2->slug ?? $card2->id) }}" class="block hover:opacity-90 transition-opacity">
                <img src="{{ $imageFrom($card2, 'https://24hnews.via-theme.com/img/art-entertainment_slider-image06.jpg') }}"
                    alt="{{ $card2->title ?? 'Around The World' }}" class="w-full h-72 object-cover rounded-lg shadow-md" loading="lazy">
                <span class="absolute top-3 left-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded">
                    {{ strtoupper($card2->heading ?? 'BALLET NEWS') }}
                </span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    {{ $card2->title ?? 'LATEST FIREFIGHTING NEWS AND HEADLINES FROM AROUND THE WORLD' }}
                </div>
            </a>
        </div>
        @endif

        <!-- Right Column (2 stacked small cards) -->
        <div class="grid grid-rows-2 gap-6">
            <!-- Top Right -->
            @php($card3 = $topCards->get(2))
            @if($card3)
            <div class="relative">
                <a href="{{ route('details', $card3->slug ?? $card3->id) }}" class="block hover:opacity-90 transition-opacity">
                    <img src="{{ $imageFrom($card3, 'https://24hnews.via-theme.com/img/art-entertainment_slider-image07.jpg') }}"
                        alt="{{ $card3->title ?? 'Headlines' }}" class="w-full h-36 object-cover rounded-lg shadow-md" loading="lazy">
                    <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">
                        {{ strtoupper($card3->heading ?? 'OPERA NEWS') }}
                    </span>
                    <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                        {{ $card3->title ?? 'GET BREAKING NEWS FOR BLACK FRIDAY 2016 AROUND THE WORLD' }}
                    </div>
                </a>
            </div>
            @endif

            <!-- Bottom Right -->
            @php($card4 = $topCards->get(3))
            @if($card4)
            <div class="relative">
                <a href="{{ route('details', $card4->slug ?? $card4->id) }}" class="block hover:opacity-90 transition-opacity">
                    <img src="{{ $imageFrom($card4, 'https://24hnews.via-theme.com/img/art-entertainment_slider-image04.jpg') }}"
                        alt="{{ $card4->title ?? 'Environment' }}" class="w-full h-36 object-cover rounded-lg shadow-md" loading="lazy">
                    <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                        {{ strtoupper($card4->heading ?? 'STREET PERFORMANCE') }}
                    </span>
                    <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                        {{ $card4->title ?? 'THE HUMAN RACE HAVE NEVER BEEN UNDER SUCH PRESSURE' }}
                    </div>
                </a>
            </div>
            @endif
        </div>
    </div>
</section>
   <!-- HEADER SECTION -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center space-x-4">
            <button class="bg-orange-500 text-white font-semibold px-4 py-2 rounded">
                ART & ENTERTAINMENT
            </button>
            <span class="text-gray-700 font-medium text-lg">JURNAL</span>
        </div>
    </header>

    <!-- MAIN SECTION -->
    <main class="max-w-7xl mx-auto mt-8 px-6 grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- NEWS SECTION -->
        <section class="md:col-span-2 space-y-6">

            <!-- MUSIC NEWS -->
            <section class="grid grid-cols-1 sm:grid-cols-2 bg-white rounded-lg shadow overflow-hidden">
                @php($music = $musicStory ?? $artEntertainments->first())
                <figure>
                    <img src="{{ $imageFrom($music, 'https://24hnews.via-theme.com/img/art-entertainment_800x400-image01.jpg') }}" alt="{{ $music->title ?? 'Music News' }}" class="w-full h-full object-cover" loading="lazy">
                </figure>
                <article class="p-5">
                    <a href="{{ route('details', $music->slug ?? $music->id) }}" class="hover:text-red-600">
                        <h2 class="text-lg font-semibold text-gray-900 hover:underline transition">{{ $music->title ?? 'Music & Opera News' }}</h2>
                    </a>
                    <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                        <span class="text-blue-600">📅 {{ optional($music->created_at)->format('M d, Y') ?? 'Dec 27, 2016' }}</span>
                        <span class="text-gray-600">{{ $music->heading ?? 'Music News LIVE: Summary' }}</span>
                    </p>
                    <p class="mt-3 text-sm text-gray-700 border-t border-gray-200 pt-3">
                        {{ $excerpt($music->description ?? 'Coldplay bring weekend of music at Glastonbury to a close.', 220) }}
                    </p>
                </article>
            </section>

            <!-- ART & DESIGN NEWS -->
            <section class="grid grid-cols-1 sm:grid-cols-2 bg-white rounded-lg shadow overflow-hidden">
                @php($design = $designStory ?? $artEntertainments->skip(1)->first())
                <figure>
                    <img src="{{ $imageFrom($design, 'https://24hnews.via-theme.com/img/art-entertainment_800x400-image02.jpg') }}" alt="{{ $design->title ?? 'Art & Design' }}" class="w-full h-full object-cover" loading="lazy">
                </figure>
                <article class="p-5">
                    <a href="{{ route('details', $design->slug ?? $design->id) }}" class="hover:text-red-600">
                        <h2 class="text-lg font-semibold text-gray-900 hover:underline transition">{{ $design->title ?? 'Art & Design News' }}</h2>
                    </a>
                    <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                        <span class="text-blue-600">📅 {{ optional($design->created_at)->format('M d, Y') ?? 'Dec 27, 2016' }}</span>
                        <span class="text-gray-600">{{ $design->heading ?? 'Brexit Casts Uncertainty on Art Market' }}</span>
                    </p>
                    <p class="mt-3 text-sm text-gray-700">
                        {{ $excerpt($design->description ?? 'Until now London has been regarded as the capital of the European art market.', 260) }}
                    </p>
                </article>
            </section>

        </section>

        <!-- SIDEBAR SECTION -->
        <aside class="bg-gray-900 text-white rounded-lg overflow-hidden">
            <header class="bg-gray-800 px-4 py-3 font-bold uppercase text-sm border-l-4 border-purple-500">
                Art & Entertainment Feed
            </header>
            <section class="divide-y divide-gray-800">
                @php($feedItems = $feedItems->isNotEmpty() ? $feedItems : $artEntertainments->take(5))
                @forelse ($feedItems as $feed)
                <a href="{{ route('details', $feed->slug ?? $feed->id) }}" class="block hover:bg-gray-800 transition">
                    <article class="flex items-start gap-3 p-4">
                        <figure>
                            <img src="{{ $imageFrom($feed, 'https://24hnews.via-theme.com/img/art-entertainment_800x400-image01.jpg') }}" alt="{{ $feed->title }}" class="w-20 h-16 rounded object-cover" loading="lazy">
                        </figure>
                        <div>
                            <h3 class="font-semibold text-sm hover:underline">{{ $feed->title }}</h3>
                            <p class="text-xs text-gray-300 mt-1">{{ $excerpt($feed->description, 80) }}</p>
                        </div>
                    </article>
                </a>
                @empty
                @foreach ([
                    ['img'=>'https://24hnews.via-theme.com/img/art-entertainment_800x400-image01.jpg','title'=>'Opera','desc'=>'A stylish reinterpretation of the classic Wagner opera.','link'=>'#'],
                    ['img'=>'https://via.placeholder.com/100x70?text=Pop+Music','title'=>'Pop Music','desc'=>'Like the TV show this is your Life.','link'=>'#'],
                    ['img'=>'https://via.placeholder.com/100x70?text=Treasures','title'=>'National Treasures','desc'=>'Exhibition featuring nationally renowned artists.','link'=>'#'],
                    ['img'=>'https://via.placeholder.com/100x70?text=Flowers','title'=>'The Exhibition Flowers','desc'=>'Displays a selection of East Asian artists\' works.','link'=>'#'],
                    ['img'=>'https://via.placeholder.com/100x70?text=Traviata','title'=>'La Traviata','desc'=>'The famous Verdi opera performed live.','link'=>'#']
                ] as $fallback)
                <a href="{{ $fallback['link'] }}" class="block hover:bg-gray-800 transition">
                    <article class="flex items-start gap-3 p-4">
                        <figure>
                            <img src="{{ $fallback['img'] }}" alt="{{ $fallback['title'] }}" class="w-20 h-16 rounded object-cover">
                        </figure>
                        <div>
                            <h3 class="font-semibold text-sm hover:underline">{{ $fallback['title'] }}</h3>
                            <p class="text-xs text-gray-300 mt-1">{{ $fallback['desc'] }}</p>
                        </div>
                    </article>
                </a>
                @endforeach
                @endforelse
            </section>
        </aside>

    </main>
    @include('layouts.footer')