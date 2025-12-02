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
    <div class="bg-gray-200 flex items-center px-4 py-2 mb-6 shadow-sm">
        <span class="bg-blue-500 text-white font-bold px-3 py-1 mr-3">BREAKING NEWS</span>
        <p class="text-gray-800 font-medium">
            <span class="text-black font-semibold">Politics:</span> We see momentous or informative events that are relevant to a wide audience.
        </p>
    </div>

    <!-- Asia Section -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-4">

        <!-- Left Large Image -->
        <div class="relative md:col-span-1">
            <img src="https://24hnews.via-theme.com/img/health_slider-image05.jpg" alt="Asia Landscape" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute bottom-3 left-3 bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">HOUSING AND PHYSICAL DISABILITY</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                ASIA: TOKYO, JAPAN (37,126,000) (2012)
            </div>
        </div>

        <!-- Middle Image -->
        <div class="relative md:col-span-1">
            <img src="https://24hnews.via-theme.com/img/health_slider-image02.jpg" alt="Asia People" class="w-full h-80 object-cover rounded-lg shadow-md">
            <span class="absolute top-3 left-3 bg-blue-500 text-white text-xs font-semibold px-3 py-1 rounded">DENTISTRY</span>
            <div class="absolute bottom-0 left-0 w-full bg-black/60 text-white px-4 py-2 text-sm font-semibold rounded-b-lg">
                JAPAN'S FEUDAL OF A RULING CLASS
            </div>
        </div>

        <!-- Right Side Small Grid -->
        <div class="grid grid-rows-2 gap-6">
            <!-- Top Right -->
            <div class="relative">
                <img src="https://24hnews.via-theme.com/img/health_slider-image07.jpg" alt="Asia Animals" class="w-full h-36 object-cover rounded-lg shadow-md">
                <span class="absolute top-3 left-3 bg-orange-600 text-white text-xs font-semibold px-3 py-1 rounded">DIABITIS</span>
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
            <!-- Left Top -->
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

            <!-- Right Top -->
            <div class="grid grid-cols-2 gap-4 bg-white shadow rounded overflow-hidden">
                <div class="relative">
                    <img src="https://24hnews.via-theme.com/img/health_800x400-image04.jpg" alt="" class="h-full w-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">CHILDREN'S HEALTH</span>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold mb-2">Our Services</h3>
                    <ul class="space-y-1 text-gray-600 text-sm">
                        <li><a href="#" class="hover:text-blue-600">Emergency Services</a></li>
                        <li><a href="#" class="hover:text-blue-600">Women & Children’s Center</a></li>
                        <li><a href="#" class="hover:text-blue-600">Heart and Vascular Center</a></li>
                        <li><a href="#" class="hover:text-blue-600">Digestive & Gastroenterology</a></li>
                    </ul>
                </div>
            </div>

            <!-- Left Bottom -->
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

            <!-- Right Bottom -->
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
        </div>
    </div>
</section>
    @include('layouts.footer')