    @include('layouts.header')

 <!-- Breaking News Section -->
<section class="relative bg-cover bg-center h-[370px]" 
         style="background-image: url('https://24hnews.via-theme.com/img/parallax-image11.jpg');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
         Essential News and Views in Global Health
    </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
         Happening now on 24h News Channel
        </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
        Medical news and health news headlines
        </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
         Find the right international health insurance for you.
        </p>
    </div>
</section>
<br><br> 
<section class="bg-gray-100 py-6">
    <!-- Breaking News Banner -->
    @if(isset($breakings) && $breakings->count() > 0)
    <div class="bg-gray-200 flex items-center px-4 py-2 mb-6 shadow-sm">
        <span class="bg-blue-500 text-white font-bold px-3 py-1 mr-3">BREAKING NEWS</span>
        <p class="text-gray-800 font-medium">
            <span class="text-black font-semibold">{{ $breakings->first()->title ?? 'Breaking' }}:</span> {{ $breakings->first()->description ?? 'Latest breaking news updates' }}
        </p>
    </div>
    @endif

    <!-- Health News Section -->
    @if(isset($healthNews) && $healthNews->count() > 0)
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">
        @foreach($healthNews->take(4) as $index => $news)
        @if($index == 0)
        <!-- Left Large Image -->
        <div class="relative md:col-span-1">
            <a href="{{ route('details', $news->slug ?? $news->id) }}">
                <img src="{{ $news->image ? asset('storage/' . $news->image) : 'https://24hnews.via-theme.com/img/health_slider-image05.jpg' }}" 
                     alt="{{ $news->title }}" class="w-full h-80 object-cover rounded-lg shadow-md hover:opacity-90 transition-opacity">
                <!-- <span class="absolute bottom-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">{{ $news->priority ?? 'HEALTH' }}</span> -->
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    {{ Str::limit($news->title, 50) }}
                </div>
            </a>
        </div>
        @elseif($index == 1)
        <!-- Middle Image -->
        <div class="relative md:col-span-1">
            <a href="{{ route('details', $news->slug ?? $news->id) }}">
                <img src="{{ $news->image ? asset('storage/' . $news->image) : 'https://24hnews.via-theme.com/img/health_slider-image02.jpg' }}" 
                     alt="{{ $news->title }}" class="w-full h-80 object-cover rounded-lg shadow-md hover:opacity-90 transition-opacity">
                <!-- <span class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded">{{ $news->priority ?? 'HEALTH' }}</span> -->
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    {{ Str::limit($news->title, 50) }}
                </div>
            </a>
        </div>
        @else
        <!-- Right Side Small Grid -->
        @if($index == 2)
        <div class="grid grid-rows-2 gap-6">
        @endif
            <!-- Top/Right Items -->
            <div class="relative">
                <a href="{{ route('details', $news->slug ?? $news->id) }}">
                    <img src="{{ $news->image ? asset('storage/' . $news->image) : 'https://24hnews.via-theme.com/img/health_slider-image07.jpg' }}" 
                         alt="{{ $news->title }}" class="w-full h-36 object-cover rounded-lg shadow-md hover:opacity-90 transition-opacity">
                    <!-- <span class="absolute top-3 left-3 bg-orange-600 text-white text-xs font-semibold px-3 py-1 rounded">{{ $news->priority ?? 'HEALTH' }}</span> -->
                    <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                        {{ Str::limit($news->title, 40) }}
                    </div>
                </a>
            </div>
        @if($loop->last)
        </div>
        @endif
        @endif
        @endforeach
    </div>
    @else
    <!-- Fallback content when no news available -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">
        <div class="relative md:col-span-1">
            <img src="https://24hnews.via-theme.com/img/health_slider-image05.jpg" alt="Health News" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute bottom-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">HEALTH NEWS</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                Latest Health Updates Coming Soon
            </div>
        </div>
        <div class="relative md:col-span-1">
            <img src="https://24hnews.via-theme.com/img/health_slider-image02.jpg" alt="Health News" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded">HEALTH</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                Medical News Updates
            </div>
        </div>
        <div class="grid grid-rows-2 gap-6">
            <div class="relative">
                <img src="https://24hnews.via-theme.com/img/health_slider-image07.jpg" alt="Health" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-orange-600 text-white text-xs font-semibold px-3 py-1 rounded">DIABETES</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    Health Information Hub
                </div>
            </div>
            <div class="relative">
                <img src="https://24hnews.via-theme.com/img/index_slider-image12.jpg" alt="Nutrition" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded">NUTRITION</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    Nutrition and Wellness
                </div>
            </div>
        </div>
    </div>
    @endif
</section>

<section class="bg-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-6">
            <h2 class="bg-red-600 text-white font-semibold px-4 py-2 rounded flex items-center gap-2">
                <span>🚑</span> INTERACTIVE
            </h2>
            <span class="text-gray-700 font-medium">HEALTH TOOLS</span>
        </div>

        <!-- Grid Section -->
        <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-8">
            @forelse($healthTools as $tool)
            <div class="grid grid-cols-2 gap-4 bg-white shadow rounded overflow-hidden">
                <div class="relative">
                    <img src="{{ $tool->image ? asset('storage/' . $tool->image) : 'https://24hnews.via-theme.com/img/health_800x400-image01.jpg' }}" 
                         alt="{{ $tool->title }}" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">
                        {{ $tool->category ?? 'HEALTH' }}
                    </span>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">{{ $tool->title }}</h3>
                    @if($tool->links && count($tool->links) > 0)
                        <ul class="space-y-1 text-gray-600 text-sm">
                            @foreach($tool->links as $link)
                                <li><a href="{{ $link['url'] }}" class="hover:text-blue-600">{{ $link['name'] }}</a></li>
                            @endforeach
                        </ul>
                    @else
                        <ul class="space-y-1 text-gray-600 text-sm">
                            <li>No links available</li>
                        </ul>
                    @endif
                </div>
            </div>
            @empty
            <!-- Fallback content when no tools are available -->
            <div class="grid grid-cols-2 gap-4 bg-white shadow rounded overflow-hidden">
                <div class="relative">
                    <img src="https://24hnews.via-theme.com/img/health_800x400-image01.jpg" alt="" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">HEALTH HOME</span>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">Find a Doctor</h3>
                    <ul class="space-y-1 text-gray-600 text-sm">
                        <li><a href="#" class="hover:text-blue-600">Medical staff affiliation</a></li>
                        <li><a href="#" class="hover:text-blue-600">Primary care specialties</a></li>
                        <li><a href="#" class="hover:text-blue-600">All specialties</a></li>
                        <li><a href="#" class="hover:text-blue-600">Physician Specialties</a></li>
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 bg-white shadow rounded overflow-hidden">
                <div class="relative">
                    <img src="https://24hnews.via-theme.com/img/health_800x400-image04.jpg" alt="" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">CHILDREN'S HEALTH</span>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">Our Services</h3>
                    <ul class="space-y-1 text-gray-600 text-sm">
                        <li><a href="#" class="hover:text-blue-600">Emergency Services</a></li>
                        <li><a href="#" class="hover:text-blue-600">Women & Children's Center</a></li>
                        <li><a href="#" class="hover:text-blue-600">Heart and Vascular Center</a></li>
                        <li><a href="#" class="hover:text-blue-600">Digestive & Gastroenterology</a></li>
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 bg-white shadow rounded overflow-hidden">
                <div class="relative">
                    <img src="https://24hnews.via-theme.com/img/health_800x400-image02.jpg" alt="" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-blue-800 text-white text-xs font-semibold px-3 py-1 rounded">MEN'S HEALTH</span>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">Health Information.</h3>
                    <ul class="space-y-1 text-gray-600 text-sm">
                        <li><a href="#" class="hover:text-blue-600">Find a Clinical Trial</a></li>
                        <li><a href="#" class="hover:text-blue-600">Lab Tests / Patient Handouts</a></li>
                        <li><a href="#" class="hover:text-blue-600">Health & Wellness Resources</a></li>
                        <li><a href="#" class="hover:text-blue-600">Doctor Relationship</a></li>
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 bg-white shadow rounded overflow-hidden">
                <div class="relative">
                    <img src="https://24hnews.via-theme.com/img/health_800x400-image05.jpg" alt="" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-pink-600 text-white text-xs font-semibold px-3 py-1 rounded">NUTRITION & FITNESS</span>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">Nutrition</h3>
                    <ul class="space-y-1 text-gray-600 text-sm">
                        <li><a href="#" class="hover:text-blue-600">Nutrition Essentials</a></li>
                        <li><a href="#" class="hover:text-blue-600">Diet Tips</a></li>
                        <li><a href="#" class="hover:text-blue-600">Nutritionists</a></li>
                        <li><a href="#" class="hover:text-blue-600">Diet Cleanses</a></li>
                    </ul>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
    @include('layouts.footer')