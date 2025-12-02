    @include('layouts.header')

 <!-- Breaking News Section -->
@php
    use Illuminate\Support\Str;
    $isDynamicTravels = isset($travels) && $travels instanceof Illuminate\Support\Collection && $travels->isNotEmpty();
    $heroImage = $isDynamicTravels && $travels->first()->image_url ? $travels->first()->image_url : 'https://24hnews.via-theme.com/img/parallax-image13.jpg';
@endphp
<section class="relative bg-cover bg-center h-[370px]" 
         style="background-image: url('{{ $heroImage }}');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
        {{ $isDynamicTravels && $travels->first()->heading ? $travels->first()->heading : 'View the latest travel news, travel tips and world travel headlines' }}
    </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
        {{ $isDynamicTravels && $travels->first()->title ? $travels->first()->title : 'Travel news, tips and deals' }}
        </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
        {{ $isDynamicTravels && $travels->first()->description ? Str::limit($travels->first()->description, 110) : 'The latest air, train and cruise travel news' }}
        </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
         Finally, a direct flight from Europe to Australia. Just 17 hours.
        </p>
    </div>
</section>
<br><br> 
 <!-- Header -->
        <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center space-x-4">
            <button class="bg-blue-700 text-white font-semibold px-4 py-2 rounded">TRAVEL</button>
            <span class="text-gray-700 font-medium text-lg">OF THE WORLD</span>
        </div>
    </header>
  <!-- Main content -->
    <main class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 mt-8 px-6">
        <!-- Left Section -->
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Card -->
                @if ($isDynamicTravels)
                    @foreach ($travels->take(6) as $item)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-0">
                        <img src="{{ $item->image_url ?? ($item->image ? asset('storage/' . $item->image) : 'https://24hnews.via-theme.com/img/travel_800x400-image01.jpg') }}" alt="{{ $item->title }}" class="rounded-t-lg w-full h-48 object-cover" loading="lazy">
                        <div class="p-4">
                            <a href="{{ route('details', $item->slug ?? $item->id) }}" class="hover:text-red-600">
                                <h2 class="text-lg font-semibold text-red-600 hover:underline transition">{{ $item->title }}</h2>
                            </a>
                            <p class="text-gray-700 text-sm mt-2">{{ Str::limit($item->description, 140) }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    @foreach ([
                        ['img' => 'https://24hnews.via-theme.com/img/travel_800x400-image01.jpg', 'title' => 'Destinations', 'desc' => 'Scientists have staked out locations Otherworldly travel destinations here on Earth...'],
                        ['img' => 'https://24hnews.via-theme.com/img/travel_800x400-image04.jpg', 'title' => 'Hotels', 'desc' => 'Search hundreds of travel flight, the perfect hotel, and even manage your itinerary...'],
                        ['img' => 'https://24hnews.via-theme.com/img/travel_800x400-image02.jpg', 'title' => 'Types Of Trip', 'desc' => 'The independent explorations, organized touring or an all-inclusive vacation...'],
                        ['img' => 'https://24hnews.via-theme.com/img/travel_800x400-image05.jpg', 'title' => 'Food & Drinks', 'desc' => 'Michel R. presents a series that highlights food as well as current trends, nostalgic classics...'],
                        ['img' => 'https://24hnews.via-theme.com/img/travel_800x400-image03.jpg', 'title' => 'National Parks', 'desc' => 'National parks can...'],
                        ['img' => 'https://24hnews.via-theme.com/img/travel_800x400-image06.jpg', 'title' => 'Travel Guides', 'desc' => 'Travel guides are...']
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

        <!-- Right Sidebar -->
        <aside class="bg-gray-900 text-white rounded-lg overflow-hidden">
            <div class="bg-orange-600 px-4 py-3 font-bold uppercase text-sm">Travel News Feed</div>
            <div class="divide-y divide-gray-700">
                @if ($isDynamicTravels)
                    @foreach ($travels->skip(6)->take(5) as $feed)
                    <div class="flex items-start gap-3 p-4 hover:bg-gray-800 transition">
                        <img src="{{ $feed->image_url ?? ($feed->image ? asset('storage/' . $feed->image) : 'https://via.placeholder.com/100x70?text=Image') }}" alt="{{ $feed->title }}" class="w-20 h-16 rounded object-cover" loading="lazy">
                        <div>
                            <h3 class="font-semibold text-sm">{{ $feed->title }}</h3>
                            <p class="text-xs text-gray-300 mt-1">{{ Str::limit($feed->description, 80) }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    @foreach ([
                        ['img' => 'https://via.placeholder.com/100x70?text=Tiger', 'title' => 'Wildlife and Nature Holidays', 'desc' => 'Wildlife and nature holidays are a large part of the type of holidays.'],
                        ['img' => 'https://via.placeholder.com/100x70?text=Beach', 'title' => 'Honeymoons', 'desc' => 'Perhaps a romantic tree house? Decbe a beautiful beach villa?'],
                        ['img' => 'https://via.placeholder.com/100x70?text=Family', 'title' => 'Family Holidays', 'desc' => 'Take an adventure with teenagers, show your kids wildlife, escape...'],
                        ['img' => 'https://via.placeholder.com/100x70?text=Elephant', 'title' => 'Safari Holidays', 'desc' => 'You’re staying in a luxury lodge in the Serengeti or camping in Botswana.'],
                        ['img' => 'https://via.placeholder.com/100x70?text=Country', 'title' => 'Country Holidays', 'desc' => 'Nature holidays are a large part of the type of holidays.']
                    ] as $feed)
                    <div class="flex items-start gap-3 p-4 hover:bg-gray-800 transition">
                        <img src="{{ $feed['img'] }}" alt="{{ $feed['title'] }}" class="w-20 h-16 rounded object-cover">
                        <div>
                            <h3 class="font-semibold text-sm">{{ $feed['title'] }}</h3>
                            <p class="text-xs text-gray-300 mt-1">{{ $feed['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </aside>
    </main>
    @include('layouts.footer')