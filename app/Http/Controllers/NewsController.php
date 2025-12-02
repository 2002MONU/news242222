<?php

namespace App\Http\Controllers;

use App\Models\ArtEntertaiment;
use App\Models\Breaking;
use App\Models\ExtraNews;
use App\Models\GrandSport;
use App\Models\Headline;
use App\Models\HealthNew;
use App\Models\HealthTool;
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
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        return view('home', [
            'sliders' => $this->orderedSliders()->where('status', 1)->take(5)->get(),
            'breakings' => Breaking::where('status', 1)->orderBy('priority')->take(10)->get(),
            'headlines' => Headline::where('status', 1)->latest()->take(5)->get(),
            'worldNews' => WorldNew::where('status', 1)->orderBy('priority')->take(6)->get(),
            'nationalNews' => NationalNew::where('status', 1)->orderBy('priority')->take(6)->get(),
            'latestNews' => LatestNew::where('status', 1)->orderBy('priority')->take(6)->get(),
            'homeGalleries' => HomeGallery::where('status', 1)->orderBy('priority')->take(5)->get(),
            'worldWides' => WorldWide24::where('status', 1)->orderBy('priority')->take(4)->get(),
            'reThinkings' => ReThinking::where('status', 1)->latest()->take(5)->get(),
            'sportNews' => SportNews::where('status', 1)->orderBy('priority')->take(5)->get(),
            'healthNews' => HealthNew::where('status', 1)->orderBy('priority')->take(5)->get(),
            'schoolReports' => SchoolReport::where('status', 1)->orderBy('priority')->take(5)->get(),
            'artEntertainments' => ArtEntertaiment::where('status', 1)->orderBy('priority')->take(4)->get(),
            'tvSchedules' => TvSchedule::where('status', 1)->orderBy('priority')->take(4)->get(),
            'extraNews' => ExtraNews::where('status', 1)->latest()->take(6)->get(),
            'travels' => Travel::where('status', 1)->orderBy('priority')->take(4)->get(),
            'homeCarousels' => HomeCarousel::where('status', 1)->orderBy('priority')->take(5)->get(),
        ]);
    }

    public function art()
    {
        $artEntertainments = ArtEntertaiment::where('status', 1)->orderBy('priority')->get();

        return view('art', compact('artEntertainments'));
    }

    public function travel()
    {
        $travels = Travel::where('status', 1)->orderBy('priority')->get();

        return view('travel', compact('travels'));
    }

    public function sport()
    {
        $sportNews = SportNews::where('status', 1)->orderBy('priority')->get();
        $grandSports = GrandSport::where('status', 1)->orderBy('priority')->get();
        return view('sport', compact('sportNews', 'grandSports'));
    }

    public function more($slug)
    {
        $category = NavbarCategory::where('name', $slug)->orWhere('id', $slug)->first();

        if ($category) {
            // It's a subcategory
            $news = ExtraNews::where('status', 1)->where('navbar_sub_id', $category->id)->orderBy('priority')->get();
            $title = $category->name;
        } else {
            $nav = Navbar::where('name', $slug)->orWhere('id', $slug)->first();
            if ($nav) {
                // It's a category
                $news = ExtraNews::where('status', 1)->where('navbar_id', $nav->id)->whereNull('navbar_sub_id')->orderBy('priority')->get();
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
        $worldNews = \App\Models\WorldNew::where('status', 1)->orderBy('priority')->get();
        $nationalNews = \App\Models\NationalNew::where('status', 1)->orderBy('priority')->get();
        $breakingNews = \App\Models\Breaking::where('status', 1)->orderBy('priority')->take(1)->first();
        return view('world', compact('worldNews', 'nationalNews', 'breakingNews'));
    }

    public function news()
    {
        $nationalNews = \App\Models\NationalNew::where('status', 1)->orderBy('priority')->get();
        return view('news', compact('nationalNews'));
    }

    public function health()
    {
        $healthNews = \App\Models\HealthNew::where('status', 1)->orderBy('priority')->get();
        $healthTools = \App\Models\HealthTool::where('status', true)->orderBy('order')->orderBy('id')->take(4)->get();
        $breakings = \App\Models\Breaking::where('status', 1)->orderBy('priority')->take(1)->get();
        return view('health', compact('healthNews', 'healthTools', 'breakings'));
    }

    public function tv()
    {
        $tvSchedules = \App\Models\TvSchedule::where('status', 1)->orderBy('priority')->get();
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
            GrandSport::class,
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

        // Search through all models for the news item by slug or ID (only active items)
        foreach ($models as $model) {
            $news = $model::where('status', 1)->where(function($query) use ($slug) {
                $query->where('slug', $slug)->orWhere('id', $slug);
            })->first();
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
