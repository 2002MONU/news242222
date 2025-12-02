<?php

namespace App\Http\Controllers;

use App\Models\ArtEntertaiment;
use App\Models\Breaking;
use App\Models\ExtraNews;
use App\Models\Headline;
use App\Models\HealthNew;
use App\Models\HomeCarousel;
use App\Models\HomeGallery;
use App\Models\LatestNew;
use App\Models\NationalNew;
use App\Models\Navbar;
use App\Models\NavbarCategory;
use App\Models\ReThinking;
use App\Models\SchoolReport;
use App\Models\Slider;
use App\Models\SportNews;
use App\Models\Travel;
use App\Models\TvSchedule;
use App\Models\WorldNew;
use App\Models\WorldWide24;
use Illuminate\Support\Facades\Schema;

class NewsController extends Controller
{
    public function index()
    {
        return view('home', [
            'sliders' => $this->orderedSliders()->take(5)->get(),
            'breakings' => Breaking::orderBy('priority')->take(10)->get(),
            'headlines' => Headline::latest()->take(5)->get(),
            'worldNews' => WorldNew::orderBy('priority')->take(6)->get(),
            'nationalNews' => NationalNew::orderBy('priority')->take(6)->get(),
            'latestNews' => LatestNew::orderBy('priority')->take(6)->get(),
            'homeGalleries' => HomeGallery::orderBy('priority')->take(5)->get(),
            'worldWides' => WorldWide24::orderBy('priority')->take(4)->get(),
            'reThinkings' => ReThinking::latest()->take(5)->get(),
            'sportNews' => SportNews::orderBy('priority')->take(5)->get(),
            'healthNews' => HealthNew::orderBy('priority')->take(5)->get(),
            'schoolReports' => SchoolReport::orderBy('priority')->take(5)->get(),
            'artEntertainments' => ArtEntertaiment::orderBy('priority')->take(4)->get(),
            'tvSchedules' => TvSchedule::orderBy('priority')->take(4)->get(),
            'extraNews' => ExtraNews::latest()->take(6)->get(),
            'travels' => Travel::orderBy('priority')->take(4)->get(),
            'homeCarousels' => HomeCarousel::orderBy('priority')->take(5)->get(),
        ]);
    }

    public function art()
    {
        $artEntertainments = ArtEntertaiment::orderBy('priority')->get();

        return view('art', compact('artEntertainments'));
    }

    public function travel()
    {
        $travels = Travel::orderBy('priority')->get();

        return view('travel', compact('travels'));
    }

    public function sport()
    {
        $sportNews = SportNews::orderBy('priority')->get();
        return view('sport', compact('sportNews'));
    }

    public function more($slug)
    {
        $category = NavbarCategory::where('name', $slug)->orWhere('id', $slug)->first();

        if ($category) {
            // It's a subcategory
            $news = ExtraNews::where('navbar_sub_id', $category->id)->orderBy('priority')->get();
            $title = $category->name;
        } else {
            $nav = Navbar::where('name', $slug)->orWhere('id', $slug)->first();
            if ($nav) {
                // It's a category
                $news = ExtraNews::where('navbar_id', $nav->id)->whereNull('navbar_sub_id')->orderBy('priority')->get();
                $title = $nav->name;
            } else {
                abort(404);
            }
        }

        return view('more', compact('news', 'title'));
    }

    private function orderedSliders()
    {
        $query = Slider::query();

        $column = match (true) {
            Schema::hasColumn('sliders', 'priority') => 'priority',
            Schema::hasColumn('sliders', 'proiority') => 'proiority',
            default => null,
        };

        return $column ? $query->orderBy($column) : $query->latest();
    }


    public function world()
    {
        $worldNews = \App\Models\WorldNew::orderBy('priority')->get();
        return view('world', compact('worldNews'));
    }

    public function news()
    {
        $nationalNews = \App\Models\NationalNew::orderBy('priority')->get();
        return view('news', compact('nationalNews'));
    }

    public function health()
    {
        $healthNews = \App\Models\HealthNew::orderBy('priority')->get();
        return view('health', compact('healthNews'));
    }

    public function tv()
    {
        $tvSchedules = \App\Models\TvSchedule::orderBy('priority')->get();
        return view('tv', compact('tvSchedules'));
    }

    public function details($slug)
    {
        // Define all news models to search through
        $models = [
            ExtraNews::class,
            WorldNew::class,
            NationalNew::class,
            LatestNew::class,
            ReThinking::class,
            SportNews::class,
            HealthNew::class,
            SchoolReport::class,
            Headline::class,
            WorldWide24::class,
            HomeCarousel::class,
            ArtEntertaiment::class,
            Travel::class,
            TvSchedule::class,
            Breaking::class,
            Slider::class,
        ];

        $news = null;

        // Search through all models for the news item by slug or ID
        foreach ($models as $model) {
            $news = $model::where('slug', $slug)->orWhere('id', $slug)->first();
            if ($news) {
                break;
            }
        }

        if (!$news) {
            abort(404, 'News article not found');
        }

        return view('pages', compact('news'));
    }
}
