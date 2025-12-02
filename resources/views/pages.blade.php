

<!-- @section('content') -->
     @include('layouts.header')
<section class="bg-gray-100 py-8">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- LEFT SIDE : MAIN ARTICLE -->
        <div class="md:col-span-2 bg-white shadow rounded p-4">
            <h2 class="text-xl font-semibold mb-4 border-b pb-2">{{ strtoupper($news->heading ?? 'NEWS ARTICLE') }}</h2>

            <!-- FEATURE IMAGE -->
            <img
                src="{{ $news->image ? asset('storage/' . $news->image) : '/images/default-news.jpg' }}"
                alt="{{ $news->title }}"
                class="rounded w-full h-80 object-cover mb-5"
            >

            <!-- Article Meta -->
            <div class="flex items-center text-sm text-gray-500 mb-4">
                <span class="mr-4"><i class="fas fa-user mr-1"></i>{{ $news->by ?? 'Admin' }}</span>
                <span><i class="fas fa-calendar mr-1"></i>{{ $news->created_at ? $news->created_at->format('M d, Y') : 'N/A' }}</span>
            </div>

            <!-- Content -->
            <h3 class="text-2xl font-bold mb-3">{{ $news->title }}</h3>
            @if($news->heading)
            <h4 class="text-lg text-gray-600 mb-4">{{ $news->heading }}</h4>
            @endif
            <div class="text-gray-700 leading-relaxed prose max-w-none">
                {!! nl2br(e($news->description)) !!}
            </div>

            <!-- Article Footer -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between text-sm text-gray-500">
                    <span>Article ID: {{ $news->id }}</span>
                    @if($news->slug)
                    <span>Slug: {{ $news->slug }}</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE : RELATED NEWS -->
        <aside class="bg-white shadow rounded p-4">
            <h2 class="text-xl bg-red-600 text-white py-2 px-3 rounded">
                RELATED NEWS
            </h2>

            <!-- RELATED NEWS ITEMS -->
            <div class="mt-5 space-y-5">
                @php
                    // Get related news from the same category or recent news
                    $relatedNews = \App\Models\ExtraNews::where('id', '!=', $news->id)
                        ->when($news->navbar_id, function($query) use ($news) {
                            return $query->where('navbar_id', $news->navbar_id);
                        })
                        ->orderBy('created_at', 'desc')
                        ->take(4)
                        ->get();
                @endphp

                @forelse ($relatedNews as $related)
                <div class="flex gap-4 {{ !$loop->last ? 'border-b pb-4' : '' }}">
                    <img src="{{ $related->image ? asset('storage/' . $related->image) : '/images/default-news.jpg' }}"
                         class="w-20 h-20 object-cover rounded"
                         alt="{{ $related->title }}">
                    <div>
                        <p class="text-sm text-red-600 font-semibold">{{ $related->created_at ? $related->created_at->format('M d, Y') : 'N/A' }}</p>
                        <a href="{{ route('details', $related->slug ?? $related->id) }}" class="text-gray-800 hover:text-red-600 text-sm font-medium line-clamp-2">
                            {{ \Illuminate\Support\Str::limit($related->title, 60) }}
                        </a>
                    </div>
                </div>
                @empty
                <!-- Default related news items -->
                <div class="flex gap-4 border-b pb-4">
                    <img src="/images/default-news.jpg" class="w-20 h-20 object-cover rounded">
                    <div>
                        <p class="text-sm text-red-600 font-semibold">Recent News</p>
                        <p class="text-gray-600 text-sm">Check out our latest articles</p>
                    </div>
                </div>
                @endforelse
            </div>
        </aside>

    </div>
</section>

     @include('layouts.footer')