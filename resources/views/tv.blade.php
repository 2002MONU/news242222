    @include('layouts.header')

@php
    $isDynamicTvSchedules = isset($tvSchedules) && $tvSchedules instanceof Illuminate\Support\Collection && $tvSchedules->isNotEmpty();
    $heroItem = $isDynamicTvSchedules ? $tvSchedules->first() : null;
    $heroImage = $heroItem?->image_url ?? 'https://24hnews.via-theme.com/img/parallax-image02.jpg';
@endphp

<section class="relative bg-cover bg-center h-[370px]" 
         style="background-image: url('{{ $heroImage }}');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
       Get the latest breaking news and top news headlines
    </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
        {{ $heroItem?->title ?? 'TV Schedule - Tonight at 11 PM' }}
        </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
        {{ $heroItem?->description ? Str::limit($heroItem->description, 100) : 'National and international news stories from the 24 News team' }}
        </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
            The most interesting news stories of the day with anchors Mona Cruz and Richard Mclaughlin
        </p>
    </div>
</section>
<br><br> 
 <section class="bg-black text-white text-sm">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-2">
            <div>
                <span class="bg-red-600 text-white px-2 py-1 text-xs font-bold uppercase">TV Schedule</span>
                <span class="ml-2">Latest TV programs and news shows from our schedule.</span>
            </div>
            <div class="text-gray-400 text-lg font-bold">▶</div>
        </div>
    </section>

    <!-- 🔸 Date Tabs -->
    <section class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto flex flex-wrap">
            @foreach ([
                ['date' => 'THU/22 DEC', 'active' => true],
                ['date' => 'FRI/23 DEC'],
                ['date' => 'SAT/24 DEC'],
                ['date' => 'SUN/25 DEC'],
                ['date' => 'MON/26 DEC'],
                ['date' => 'TUE/27 DEC'],
                ['date' => 'WED/28 DEC'],
            ] as $day)
                <button class="px-4 py-2 border-r border-gray-200 text-sm font-medium {{ $day['active'] ?? false ? 'bg-red-600 text-white' : 'hover:bg-gray-100' }}">
                    {{ $day['date'] }}
                </button>
            @endforeach
        </div>
    </section>

    <!-- 📰 Main Content -->
    <main class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 mt-8 px-6">

        <!-- LEFT SECTION: TV Schedule -->
        <section class="md:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold border-b-2 border-red-600 inline-block pb-1">TV Schedule</h2>
            </div>

            <!-- Schedule Items -->
            <div class="divide-y divide-gray-200">
                @if ($isDynamicTvSchedules)
                    @foreach ($tvSchedules as $show)
                    <article class="p-6 flex flex-col sm:flex-row gap-4 items-start">
                        <div class="text-2xl font-semibold text-gray-700 w-16 shrink-0">{{ $show->time ?? 'N/A' }}</div>
                        <figure>
                            <img src="{{ $show->image_url ?? ($show->image ? asset('storage/' . $show->image) : 'https://24hnews.via-theme.com/img/tv-schedule-667x385-image01.jpg') }}" alt="{{ $show->title }}" class="w-64 h-40 object-cover rounded">
                        </figure>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 border-b-2 border-red-600 inline-block pb-0.5">{{ $show->title }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $show->date ?? 'Date TBD' }}</p>
                            <p class="text-sm text-gray-700 mt-2">{{ Str::limit($show->description ?? 'No description available.', 120) }}</p>
                            @if($show->link)
                                <a href="{{ $show->link }}" class="inline-block mt-2 text-red-600 hover:text-red-800 text-sm font-medium">
                                    Watch Now →
                                </a>
                            @endif
                        </div>
                    </article>
                    @endforeach
                @else
                    <!-- Fallback static content -->
                    @foreach ([
                        [
                            'time' => '06:00',
                            'img' => 'https://24hnews.via-theme.com/img/tv-schedule-667x385-image01.jpg',
                            'title' => 'Morning News',
                            'date' => '01/12/2016',
                            'desc' => 'The latest news, sport, business and weather from the 24 News\'s Breakfast.'
                        ],
                        [
                            'time' => '09:00',
                            'img' => 'https://24hnews.via-theme.com/img/tv-schedule-667x385-image02.jpg',
                            'title' => '24h Newsroom',
                            'date' => '01/12/2016',
                            'desc' => 'Hosted by Mona Cruz, Richard Mclaughlin bring you the news that matters to you!'
                        ],
                    ] as $show)
                    <article class="p-6 flex flex-col sm:flex-row gap-4 items-start">
                        <div class="text-2xl font-semibold text-gray-700 w-16 shrink-0">{{ $show['time'] }}</div>
                        <figure>
                            <img src="{{ $show['img'] }}" alt="{{ $show['title'] }}" class="w-64 h-40 object-cover rounded">
                        </figure>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 border-b-2 border-red-600 inline-block pb-0.5">{{ $show['title'] }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $show['date'] }}</p>
                            <p class="text-sm text-gray-700 mt-2">{{ $show['desc'] }}</p>
                        </div>
                    </article>
                    @endforeach
                @endif
            </div>
        </section>

        <!-- RIGHT SIDEBAR: Featured Shows -->
        <aside class="bg-gray-900 text-white rounded-lg overflow-hidden">
            <header class="bg-red-600 px-4 py-3 font-bold uppercase text-sm">
                Featured Shows
            </header>

            <section class="divide-y divide-gray-800">
                @if ($isDynamicTvSchedules && $tvSchedules->count() > 1)
                    @foreach ($tvSchedules->skip(1)->take(4) as $index => $show)
                    <article class="flex items-start gap-3 p-4 hover:bg-gray-800 transition">
                        <figure>
                            <img src="{{ $show->image_url ?? ($show->image ? asset('storage/' . $show->image) : 'https://24hnews.via-theme.com/img/index_370x185-image07.jpg') }}" alt="{{ $show->title }}" class="w-20 h-16 rounded object-cover">
                        </figure>
                        <div>
                            <h3 class="text-sm font-semibold">
                                <span class="text-gray-400 mr-2">{{ sprintf('%02d', $index + 2) }}</span>
                                {{ Str::limit($show->title, 50) }}
                            </h3>
                            @if($show->time)
                                <p class="text-xs text-gray-400 mt-1">{{ $show->time }}</p>
                            @endif
                        </div>
                    </article>
                    @endforeach
                @else
                    <!-- Fallback static content -->
                    @foreach ([
                        ['num'=>'01','img'=>'https://24hnews.via-theme.com/img/index_370x185-image07.jpg','title'=>"Survivor is world's oldest man - Guinness World Records."],
                        ['num'=>'02','img'=>'https://via.placeholder.com/100x70?text=News2','title'=>'East Kilbride: Manager Billy O. to leave post on 20 Dec.'],
                        ['num'=>'03','img'=>'https://via.placeholder.com/100x70?text=News3','title'=>"Nature's way of saying older women aren't attractive?"],
                        ['num'=>'04','img'=>'https://via.placeholder.com/100x70?text=News4','title'=>'Last post for stamp collectors?'],
                    ] as $headline)
                    <article class="flex items-start gap-3 p-4 hover:bg-gray-800 transition">
                        <figure>
                            <img src="{{ $headline['img'] }}" alt="{{ $headline['title'] }}" class="w-20 h-16 rounded object-cover">
                        </figure>
                        <div>
                            <h3 class="text-sm font-semibold">
                                <span class="text-gray-400 mr-2">{{ $headline['num'] }}</span>
                                {{ $headline['title'] }}
                            </h3>
                        </div>
                    </article>
                    @endforeach
                @endif
            </section>
        </aside>
    </main>
    @include('layouts.footer')