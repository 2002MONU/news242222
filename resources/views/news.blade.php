    @include('layouts.header')
 <!-- Breaking News Section -->
<section class="relative bg-cover bg-center h-[370px]" 
         style="background-image: url('https://24hnews.via-theme.com/img/parallax-image01.jpg');">
    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center px-6">
        <p class="text-gray-100 text-3xl mb-2">
           Get the latest breaking news and top news headlines
    </p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2">
           News headlines on 24h News Channel
        </h1>
        <h3 class="text-3xl text-gray-100 mb-4">
         No one hurt in North Side blaze
        </h3>
        <p class="text-gray-300 text-sm tracking-wide uppercase max-w-3xl">
          A fire that broke out Tuesday afternoon in the Park West, forcing residents to evacuate, is under control and no one was hurt.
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
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">

        <!-- Left Card -->
        <div class="relative">
            <img src="https://24hnews.via-theme.com/img/news_slider-image05.jpg"
                 alt="Latest News" class="w-full h-72 object-cover rounded-lg shadow-md">
            <span class="absolute top-3 left-3 bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded">LATEST NEWS</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                NATIONALLY, POOLS ARE EXPECTED TO REOPEN BY SUMMER
            </div>
        </div>

        <!-- Middle Card -->
        <div class="relative">
            <img src="https://24hnews.via-theme.com/img/news_slider-image10.jpg"
                 alt="Around The World" class="w-full h-72 object-cover rounded-lg shadow-md">
            <span class="absolute top-3 left-3 bg-yellow-500 text-white text-xs font-semibold px-3 py-1 rounded">AROUND THE WORLD</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                LATEST FIREFIGHTING NEWS AND HEADLINES FROM AROUND THE WORLD
            </div>
        </div>

        <!-- Right Column (2 stacked small cards) -->
        <div class="grid grid-rows-2 gap-6">
            <!-- Top Right -->
            <div class="relative">
                <img src="https://cdn.pixabay.com/photo/2016/11/29/13/01/store-1869562_1280.jpg"
                     alt="Headlines" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">HEADLINES</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    GET BREAKING NEWS FOR BLACK FRIDAY 2016 AROUND THE WORLD
                </div>
            </div>

            <!-- Bottom Right -->
            <div class="relative">
                <img src="https://cdn.pixabay.com/photo/2016/03/05/19/02/firefighter-1238039_1280.jpg"
                     alt="Environment" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">ENVIRONMENT</span>
                <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                    THE HUMAN RACE HAVE NEVER BEEN UNDER SUCH PRESSURE
                </div>
            </div>
        </div>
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

        <!-- News Grid -->
        <div class="grid md:grid-cols-2 gap-8">
            
            <!-- Politics -->
            <div class="flex bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                <div class="w-1/3 relative">
                    <img src="https://24hnews.via-theme.com/img/news_800x400-image01.jpg" 
                         alt="Politics" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded">POLITICS</span>
                </div>
                <div class="p-4 w-2/3">
                    <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-red-500 inline-block mb-2">Politics News</h3>
                    <p class="text-sm text-gray-600">
                        Interviews with dozens of women who have worked for presidential candidate or interacted with him socially reveal a pattern...
                    </p>
                </div>
            </div>

            <!-- Lifestyle -->
            <div class="flex bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                <div class="w-1/3 relative">
                    <img src="https://24hnews.via-theme.com/img/index_800x400-image11.jpg" 
                         alt="Lifestyle" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-pink-600 text-white text-xs font-bold px-3 py-1 rounded">LIFESTYLE</span>
                </div>
                <div class="p-4 w-2/3">
                    <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-pink-500 inline-block mb-2">Lifestyle News</h3>
                    <p class="text-sm text-gray-600">
                        Lifestyle section entitled or, sometimes, Life & Style covers a variety of topics, including Fashion | Food | Health...
                    </p>
                </div>
            </div>

            <!-- Business -->
            <div class="flex bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                <div class="w-1/3 relative">
                    <img src="https://24hnews.via-theme.com/img/news_800x400-image02.jpg" 
                         alt="Business" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-blue-800 text-white text-xs font-bold px-3 py-1 rounded">BUSINESS</span>
                </div>
                <div class="p-4 w-2/3">
                    <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-blue-800 inline-block mb-2">Business News</h3>
                    <p class="text-sm text-gray-600">
                        Overall retail sales grew by 1.3% last month compared with Dec and car sales climbed by 3.2%, a sharp reversal from the 3.2%...
                    </p>
                </div>
            </div>

            <!-- Tech-Science -->
            <div class="flex bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                <div class="w-1/3 relative">
                    <img src="https://24hnews.via-theme.com/img/news_800x400-image04.jpg" 
                         alt="Tech Science" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-purple-700 text-white text-xs font-bold px-3 py-1 rounded">TECH-SCIENCE</span>
                </div>
                <div class="p-4 w-2/3">
                    <h3 class="text-lg font-semibold text-gray-800 border-b-2 border-purple-700 inline-block mb-2">Tech-Science News</h3>
                    <p class="text-sm text-gray-600">
                        There appear to be more planets in space than stars, and could be 10 billion of them in our galaxy that are suitable for life...
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
    @include('layouts.footer')