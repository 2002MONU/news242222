    @include('layouts.header')
 <!-- Breaking News Section -->
@php
    use Illuminate\Support\Str;
    $isDynamicSports = isset($sportNews) && $sportNews instanceof Illuminate\Support\Collection && $sportNews->isNotEmpty();
    $heroItem = $isDynamicSports ? $sportNews->first() : null;
    $heroImage = $heroItem?->image_url ?? 'https://24hnews.via-theme.com/img/parallax-image06.jpg';
@endphp
<section class="relative bg-cover bg-center h-[370px]" 
         style="background-image: url('{{ $heroImage }}');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
                <p class="text-gray-100 text-3xl mb-2">
                    {{ $heroItem?->heading ?? 'Get the latest breaking news and top sport headlines' }}
                </p>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
                    {{ $heroItem?->title ?? 'Latest sports news' }}
                </h1>
                <h3 class="text-3xl text-gray-100 mb-4">
                {{ $heroItem?->description ? Str::limit($heroItem->description, 110) : 'Get all of the latest local and international sports news' }}
                </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
          Visit 24 News for up-to-the-minute news, breaking news, video, audio and feature stories
        </p>
    </div>
</section>
<br><br> 
<section class="bg-gray-100 py-6">
    <!-- Breaking News Bar -->
    <div class="bg-gray-900 text-white flex items-center px-4 py-2 mb-6 shadow">
        <span class="bg-green-600 text-white font-bold px-3 py-1 mr-3">SPORT NEWS</span>
        <p class="text-sm font-medium">
            <span class="text-yellow-400 font-semibold">Finance:</span>
            Credit rating hit, another big tax hike possible as clock ticks on pension overhaul.
        </p>
    </div>

    <!-- News Grid -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">

        <!-- Card -->
            @if ($isDynamicSports)
                @foreach ($sportNews->take(6) as $item)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-0">
                        <img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://24hnews.via-theme.com/img/sport_800x400-image01.jpg') }}" alt="{{ $item->title }}" class="rounded-t-lg w-full h-48 object-cover" loading="lazy">
                        <div class="p-4">
                            <a href="{{ route('details', $item->slug ?? $item->id) }}" class="hover:text-red-600">
                                <h2 class="text-lg font-semibold text-red-600 hover:underline transition">{{ $item->title }}</h2>
                            </a>
                            <p class="text-gray-700 text-sm mt-2">{{ Str::limit($item->description, 140) }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- fallback statics -->
                @foreach ([
                    ['img' => 'https://24hnews.via-theme.com/img/sport_800x400-image01.jpg', 'title' => 'Destinations', 'desc' => 'Scientists have staked out locations Otherworldly travel destinations here on Earth...'],
                    ['img' => 'https://24hnews.via-theme.com/img/sport_800x400-image05.jpg', 'title' => 'Hotels', 'desc' => 'Search hundreds of travel flight, the perfect hotel, and even manage your itinerary...'],
                    ['img' => 'https://24hnews.via-theme.com/img/sport_800x400-image02.jpg', 'title' => 'Types Of Trip', 'desc' => 'The independent explorations, organized touring or an all-inclusive vacation...'],
                    ['img' => 'https://24hnews.via-theme.com/img/sport_800x400-image07.jpg', 'title' => 'Food & Drinks', 'desc' => 'Michel R. presents a series that highlights food as well as current trends, nostalgic classics...'],
                    ['img' => 'https://24hnews.via-theme.com/img/sport_800x400-image03.jpg', 'title' => 'National Parks', 'desc' => 'National parks can...'],
                    ['img' => 'https://24hnews.via-theme.com/img/sport_800x400-image06.jpg', 'title' => 'Travel Guides', 'desc' => 'Travel guides are...']
                ] as $card)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-0">
                    <img src="{{ $card['img'] }}" alt="{{ $card['title'] }}" class="rounded-t-lg w-full h-48 object-cover" loading="lazy">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold text-red-600 hover:underline">{{ $card['title'] }}</h2>
                        <p class="text-gray-700 text-sm mt-2">{{ $card['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            @endif
            </div>
        </div>

        <!-- Right Column (2 stacked small cards) -->
        <div class="grid grid-rows-2 gap-6">
            <!-- Top Right -->
            <div class="relative">
                <img src="https://24hnews.via-theme.com/img/sport_slider-image03.jpg"
                     alt="Headlines" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">SOCCER</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    GET BREAKING NEWS FOR BLACK FRIDAY 2016 AROUND THE WORLD
                </div>
            </div>

            <!-- Bottom Right -->
            <div class="relative">
                <img src="https://24hnews.via-theme.com/img/sport_slider-image08.jpg"
                     alt="Environment" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">MOTORSPORT</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    THE HUMAN RACE HAVE NEVER BEEN UNDER SUCH PRESSURE
                </div>
            </div>
        </div>
    </div>
</section>
<section>
<div class="min-h-screen bg-gray-100 p-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Left Side - Standings -->
        <div class="md:col-span-2 bg-white shadow rounded">
            <div class="flex items-center justify-between border-b p-4">
                <h2 class="text-lg font-bold  bg-black text-white px-4 py-2 rounded">AMERICAN FOOTBALL</h2>
                <span class="text-gray-600 font-medium">STANDINGS</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-left">
                    <thead class="bg-red-600 text-white">
                        <tr>
                            <th class="p-3">#</th>
                            <th class="p-3">Team</th>
                            <th class="p-3">Won</th>
                            <th class="p-3">Lost</th>
                            <th class="p-3">Tied</th>
                            <th class="p-3">Pts For</th>
                            <th class="p-3">Pts Ag</th>
                            <th class="p-3">Win%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">1</td>
                            <td class="p-3">Team 1</td>
                            <td class="p-3">12</td>
                            <td class="p-3">4</td>
                            <td class="p-3">0</td>
                            <td class="p-3">419</td>
                            <td class="p-3">279</td>
                            <td class="p-3">75%</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">2</td>
                            <td class="p-3">Team 2</td>
                            <td class="p-3">10</td>
                            <td class="p-3">6</td>
                            <td class="p-3">0</td>
                            <td class="p-3">423</td>
                            <td class="p-3">319</td>
                            <td class="p-3">62%</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">3</td>
                            <td class="p-3">Team 3</td>
                            <td class="p-3">5</td>
                            <td class="p-3">11</td>
                            <td class="p-3">0</td>
                            <td class="p-3">328</td>
                            <td class="p-3">401</td>
                            <td class="p-3">31.3%</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">4</td>
                            <td class="p-3">Team 4</td>
                            <td class="p-3">3</td>
                            <td class="p-3">13</td>
                            <td class="p-3">0</td>
                            <td class="p-3">278</td>
                            <td class="p-3">432</td>
                            <td class="p-3">18.8%</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="text-gray-500 text-sm p-3">
                Last updated: Dec 5, 2016 1:09pm
            </div>
        </div>

        <!-- Right Side - Football Live -->
        <div class="bg-white shadow rounded">
            <div class="bg-green-600 text-white font-bold text-center py-2 rounded-t">
                FOOTBALL LIVE ON 24H SPORT
            </div>

            <div class="divide-y">
                <div class="p-4 hover:bg-gray-50">
                    <p class="text-sm text-green-600">12:30am - MLS</p>
                    <p class="text-gray-800 font-semibold">Toronto FC vs Seattle</p>
                </div>

                <div class="p-4 hover:bg-gray-50">
                    <p class="text-sm text-green-600">5:25pm - MLS</p>
                    <p class="text-gray-800 font-semibold">New York City vs NY Gre...</p>
                </div>

                <div class="p-4 text-sm text-blue-600 space-x-4">
                    <a href="#" class="hover:underline">Watch live</a>
                    <a href="#" class="hover:underline">All Matches</a>
                </div>

                <div class="text-gray-500 text-xs p-3">
                    Last updated: Dec 5, 2016 1:09pm
                </div>
            </div>
        </div>
    </div>


        <div class="bg-gray-100 min-h-screen p-2 ">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- LEFT SECTION -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <h2 class="bg-black text-white font-bold px-4 py-2 rounded">GRAND SPORTS</h2>
                <h3 class="text-gray-700 font-semibold">LATEST NEWS</h3>
            </div>

            <!-- Grid of sports cards -->
            <div class="grid md:grid-cols-2 gap-6">
                @php
                    $isDynamicGrandSports = isset($grandSports) && $grandSports instanceof Illuminate\Support\Collection && $grandSports->isNotEmpty();
                @endphp
                
                @if ($isDynamicGrandSports)
                    @foreach ($grandSports->take(6) as $index => $item)
                    <div class="bg-white shadow rounded overflow-hidden">
                        <img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://24hnews.via-theme.com/img/sport_800x400-image01.jpg') }}" alt="{{ $item->title }}" class="w-full h-40 object-cover">
                        <div class="p-4">
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">{{ strtoupper($item->heading ?? 'GRAND SPORT') }}</span>
                            <a href="{{ route('details', $item->slug ?? $item->id) }}" class="hover:text-red-600">
                                <h3 class="mt-3 text-lg font-bold hover:text-red-600 transition">{{ $item->title }}</h3>
                            </a>
                            <p class="text-gray-600 text-sm mt-2">{{ Str::limit($item->description, 120) }}</p>
                        </div>
                    </div>
                    @endforeach
                @elseif ($isDynamicSports)
                    @foreach ($sportNews->skip(6)->take(6) as $index => $item)
                    <div class="bg-white shadow rounded overflow-hidden">
                        <img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://24hnews.via-theme.com/img/sport_800x400-image01.jpg') }}" alt="{{ $item->title }}" class="w-full h-40 object-cover">
                        <div class="p-4">
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">{{ strtoupper($item->heading ?? 'SPORT') }}</span>
                            <a href="{{ route('details', $item->slug ?? $item->id) }}" class="hover:text-red-600">
                                <h3 class="mt-3 text-lg font-bold hover:text-red-600 transition">{{ $item->title }}</h3>
                            </a>
                            <p class="text-gray-600 text-sm mt-2">{{ Str::limit($item->description, 120) }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                <!-- Card 1 -->
                <div class="bg-white shadow rounded overflow-hidden">
                    <img src="https://24hnews.via-theme.com/img/sport_800x400-image01.jpg" alt="" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">AMERICAN FOOTBALL</span>
                        <h3 class="mt-3 text-lg font-bold">Football</h3>
                        <p class="text-gray-600 text-sm mt-2">A high incidence of brain disease in former American football players...</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white shadow rounded overflow-hidden">
                    <img src="https://24hnews.via-theme.com/img/sport_800x400-image05.jpg" alt="" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">TENNIS</span>
                        <h3 class="mt-3 text-lg font-bold">Tennis</h3>
                        <p class="text-gray-600 text-sm mt-2">Roger F has revealed he will miss next month’s - and the rest of this season...</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white shadow rounded overflow-hidden">
                    <img src="https://24hnews.via-theme.com/img/sport_800x400-image02.jpg" alt="" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">SOCCER</span>
                        <h3 class="mt-3 text-lg font-bold">Soccer</h3>
                        <p class="text-gray-600 text-sm mt-2">From working as a mechanic to writing to clubs across England asking for a trial...</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-white shadow rounded overflow-hidden">
                    <img src="https://24hnews.via-theme.com/img/sport_800x400-image07.jpg" alt="" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">CRICKET</span>
                        <h3 class="mt-3 text-lg font-bold">Cricket</h3>
                        <p class="text-gray-600 text-sm mt-2">Indian cricket team hit the nets at Sabina Park on the Wed morning...</p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="bg-white shadow rounded overflow-hidden">
                    <img src="https://24hnews.via-theme.com/img/sport_800x400-image03.jpg" alt="" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">BASKETBALL</span>
                        <h3 class="mt-3 text-lg font-bold">Basketball</h3>
                        <p class="text-gray-600 text-sm mt-2">The mixture of running, pivoting and jumping makes basketball...</p>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="bg-white shadow rounded overflow-hidden">
                    <img src="https://24hnews.via-theme.com/img/sport_800x400-image06.jpg" alt="" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <span class="bg-green-600 text-white text-xs px-2 py-1 rounded">GOLF</span>
                        <h3 class="mt-3 text-lg font-bold">Golf</h3>
                        <p class="text-gray-600 text-sm mt-2">One minute they were slugging it out in one of the most exciting finishes...</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- RIGHT SECTION -->
        <div class="bg-white rounded shadow">
            <div class="bg-green-600 text-white font-bold text-center py-2 rounded-t">
                FOOTBALL FIXTURES & RESULTS
            </div>

            <div class="divide-y text-sm">
                <div class="bg-gray-100 text-gray-700 text-center font-semibold py-2">Mon 4th Dec</div>
                <div class="flex justify-between px-4 py-2">
                    <span>MLS</span><span>Sport KC <span class="bg-red-600 text-white px-2 py-0.5 rounded text-xs">3 - 2</span> Columbu</span><span>FT</span>
                </div>

                <div class="bg-gray-100 text-gray-700 text-center font-semibold py-2">Tue 5th Dec</div>
                <div class="flex justify-between px-4 py-2"><span>MLS</span><span>Colorado <span class="bg-red-600 text-white px-2 py-0.5 rounded text-xs">0 - 0</span> Portland</span><span>FT</span></div>
                <div class="flex justify-between px-4 py-2"><span>MLS</span><span>FC D <span class="bg-red-600 text-white px-2 py-0.5 rounded text-xs">4 - 0</span> Orlando City</span><span>FT</span></div>
                <div class="flex justify-between px-4 py-2"><span>MLS</span><span>Galaxy <span class="bg-red-600 text-white px-2 py-0.5 rounded text-xs">2 - 0</span> Vancouver</span><span>FT</span></div>
                <div class="flex justify-between px-4 py-2"><span>UCLQ</span><span>Torshavn <span class="text-green-600 font-semibold">18:00</span> Valletta</span><span>SS1</span></div>
                <div class="flex justify-between px-4 py-2"><span>UCLQ</span><span>Tre Penne <span class="text-green-600 font-semibold">19:30</span> TNS</span><span>SS1</span></div>
                <div class="flex justify-between px-4 py-2"><span>MLS</span><span>Colorado <span class="bg-red-600 text-white px-2 py-0.5 rounded text-xs">0 - 0</span> Portland</span><span>FT</span></div>
                <div class="flex justify-between px-4 py-2"><span>MLS</span><span>FC D <span class="bg-red-600 text-white px-2 py-0.5 rounded text-xs">4 - 0</span> Orlando City</span><span>FT</span></div>

                <div class="bg-gray-100 text-gray-700 text-center font-semibold py-2">Wed 6th Dec</div>
                <div class="flex justify-between px-4 py-2"><span>ELQ</span><span>FC Infonet <span class="text-green-600 font-semibold">16:45</span> Bearts</span><span>SS1</span></div>
                <div class="flex justify-between px-4 py-2"><span>UCLQ</span><span>Lincoln Imps <span class="text-green-600 font-semibold">18:00</span> Flora Tall</span><span>SS1</span></div>
            </div>
        </div>
    </div>
</div>
</div>
</section>

<section>

</section>
    <!-- <h1>Sport Page</h1> -->
    @include('layouts.footer')