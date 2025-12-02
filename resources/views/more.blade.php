   

       @include('layouts.header')
 <!-- Breaking News Section -->
 @php
     $heroNews = $news->first();
     $heroImage = $heroNews ? asset('storage/' . $heroNews->image) : 'https://24hnews.via-theme.com/img/parallax-image01.jpg';
 @endphp
 <section class="relative bg-cover bg-center h-[370px]"
          style="background-image: url('{{ $heroImage }}');">
     <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
         <p class="text-gray-100 text-3xl mb-2">
            {{ $title ?? 'Get the latest breaking news and top news headlines' }}
     </p>
         <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
            {{ $heroNews ? $heroNews->title : 'News headlines on 24h News Channel' }}
     </h1>
         <h3 class="text-3xl text-gray-100 mb-4">
          {{ $heroNews ? $heroNews->heading : 'No one hurt in North Side blaze' }}
     </h3>
         <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
           {{ $heroNews ? Str::limit($heroNews->description, 210) : 'A fire that broke out Tuesday afternoon in the Park West, forcing residents to evacuate, is under control and no one was hurt.' }}
         </p>
     </div>
 </section>
<br><br> 
<section class="bg-gray-100 py-6">
    <!-- Breaking News Bar -->
    <div class="bg-gray-900 text-white flex items-center px-4 py-2 mb-6 shadow">
        <span class="bg-red-600 text-white font-bold px-3 py-1 mr-3">BREAKING NEWS</span>
        <p class="text-sm font-medium">
            <span class="text-yellow-400 font-semibold">Finance:</span>
            Credit rating hit, another big tax hike possible as clock ticks on pension overhaul.
        </p>
    </div>

    <!-- News Grid -->
    <div class="max-w-7xl mx-auto px-4">
        @if($news->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($news->take(4) as $index => $item)
            @if($index == 0)
                <!-- Left Card -->
                <div class="relative">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://24hnews.via-theme.com/img/news_slider-image05.jpg' }}"
                         alt="{{ $item->title }}" class="w-full h-72 object-cover rounded-lg shadow-md">
                    <span class="absolute top-3 left-3 bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded">{{ strtoupper($item->heading ?? 'LATEST NEWS') }}</span>
                    <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                        {{ $item->title }}
                    </div>
                </div>
            @elseif($index == 1)
                <!-- Middle Card -->
                <div class="relative">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://24hnews.via-theme.com/img/news_slider-image10.jpg' }}"
                         alt="{{ $item->title }}" class="w-full h-72 object-cover rounded-lg shadow-md">
                    <span class="absolute top-3 left-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded">{{ strtoupper($item->heading ?? 'AROUND THE WORLD') }}</span>
                    <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                        {{ $item->title }}
                    </div>
                </div>
            @else
                @if($index == 2)
                    <!-- Right Column (2 stacked small cards) -->
                    <div class="grid grid-rows-2 gap-6">
                @endif
                <!-- Top/Bottom Right -->
                <div class="relative">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://cdn.pixabay.com/photo/2016/11/29/13/01/store-1869562_1280.jpg' }}"
                         alt="{{ $item->title }}" class="w-full h-36 object-cover rounded-lg shadow-md">
                    <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">{{ strtoupper($item->heading ?? 'HEADLINES') }}</span>
                    <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                        {{ $item->title }}
                    </div>
                </div>
                    @if($index == 3)
                        </div>
                    @endif
                @endif
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <h2 class="text-2xl font-bold text-gray-800">No Content Found</h2>
                <p class="text-gray-600 mt-2">There is no content available for "{{ $title }}" at the moment.</p>
            </div>
        @endif
    </div>
</section>

<section class="bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="flex items-center mb-6">
            <span class="bg-black text-white text-xs font-bold px-3 py-1 rounded">LATEST</span>
            <span class="mx-2 text-gray-400">&gt;</span>
            <h2 class="text-gray-800 text-lg font-semibold uppercase">News</h2>
        </div>

        @if($news->isNotEmpty())
            <!-- News Grid -->
            <div class="grid md:grid-cols-2 gap-8">
                @foreach($news->skip(4)->take(4) as $item)
                <div class="flex bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                    <div class="w-1/3 relative">
                        <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://24hnews.via-theme.com/img/news_800x400-image01.jpg' }}"
                             alt="{{ $item->title }}" class="h-full w-full object-cover">
                        <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded">{{ strtoupper($item->heading ?? 'NEWS') }}</span>
                    </div>
                    <div class="p-4 w-2/3">
                        <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-red-500 inline-block mb-2">{{ $item->title }}</h3>
                        <p class="text-sm text-gray-600">
                            {{ \Illuminate\Support\Str::limit($item->description ?? '', 150) }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
   
    @include('layouts.footer')