<?php

namespace Database\Seeders;

use App\Models\ArtEntertaiment;
use App\Models\Breaking;
use App\Models\ExtraNews;
use App\Models\Headline;
use App\Models\HealthNew;
use App\Models\HomeCarousel;
use App\Models\HomeGallery;
use App\Models\LatestNew;
use App\Models\Navbar;
use App\Models\NavbarCategory;
use App\Models\NationalNew;
use App\Models\ReThinking;
use App\Models\SchoolReport;
use App\Models\Slider;
use App\Models\SportNews;
use App\Models\Travel;
use App\Models\TvSchedule;
use App\Models\User;
use App\Models\WorldNew;
use App\Models\WorldWide24;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TestDataSeeder extends Seeder
{
    /**
     * Seed every public-facing table with randomized content for testing.
     */
    public function run(): void
    {
        $faker = Faker::create();

        Schema::disableForeignKeyConstraints();
        $this->truncateTables();
        Schema::enableForeignKeyConstraints();

        // Always keep the default admin and add a few demo users.
        $this->call(AdminUserSeeder::class);
        User::factory()->count(5)->create();

        $navbars = Navbar::all();
        $navbarCategories = NavbarCategory::all();

        $this->seedSliders($faker);
        $this->seedBreakings($faker);
        $this->seedHeadlines($faker);
        $this->seedWorldNews($faker);
        $this->seedNationalNews($faker);
        $this->seedLatestNews($faker);
        $this->seedHomeGalleries($faker);
        $this->seedWorldWide($faker);
        $this->seedReThinking($faker);
        $this->seedSportNews($faker);
        $this->seedHealthNews($faker);
        $this->seedSchoolReports($faker);
        $this->seedArtEntertainment($faker);
        $this->seedTvSchedules($faker);
        $this->seedExtraNews($faker, $navbars, $navbarCategories);
        $this->seedTravel($faker);
        $this->seedHomeCarousels($faker);
    }

    private function truncateTables(): void
    {
        ExtraNews::truncate();
        TvSchedule::truncate();
        ArtEntertaiment::truncate();
        SchoolReport::truncate();
        HealthNew::truncate();
        SportNews::truncate();
        ReThinking::truncate();
        WorldWide24::truncate();
        HomeGallery::truncate();
        LatestNew::truncate();
        NationalNew::truncate();
        WorldNew::truncate();
        Headline::truncate();
        Breaking::truncate();
        Slider::truncate();
        Travel::truncate();
        HomeCarousel::truncate();
        User::truncate();
    }

    private function seedSliders(\Faker\Generator $faker): void
    {
        $priorityColumn = Schema::hasColumn('sliders', 'priority') ? 'priority' : 'proiority';

        foreach (range(1, 4) as $i) {
            $data = [
                'headline' => strtoupper($faker->words(2, true)),
                'title' => $faker->sentence(4),
                'title_description' => $faker->sentence(8),
                'description' => $faker->paragraph(),
                'image' => $this->placeholder("slider-{$i}", 1200, 600),
                'status' => $faker->boolean(),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $data[$priorityColumn] = (string) $i;

            DB::table('sliders')->insert($data);
        }
    }

    private function seedBreakings(\Faker\Generator $faker): void
    {
        foreach (range(1, 5) as $priority) {
            Breaking::create([
                'name' => $faker->sentence(3),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedHeadlines(\Faker\Generator $faker): void
    {
        foreach (range(1, 5) as $priority) {
            $title = $faker->sentence(6);
            Headline::create([
                'heading' => $faker->sentence(3),
                'title' => $title,
                'slug' => $this->slugify($title),
                'title_description' => $faker->sentence(10),
                'description' => $faker->paragraphs(2, true),
                'image' => $this->placeholder("headline-{$priority}", 1200, 800),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedWorldNews(\Faker\Generator $faker): void
    {
        foreach (range(1, 6) as $priority) {
            $title = $faker->sentence(5);
            WorldNew::create([
                'heading' => $faker->sentence(3),
                'title' => $title,
                'slug' => $this->slugify($title),
                'description' => $faker->paragraph(),
                'image' => $this->placeholder("world-{$priority}"),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedNationalNews(\Faker\Generator $faker): void
    {
        foreach (range(1, 6) as $priority) {
            $title = $faker->sentence(5);
            NationalNew::create([
                'heading' => $faker->sentence(3),
                'title' => $title,
                'slug' => $this->slugify($title),
                'description' => $faker->paragraph(),
                'image' => $this->placeholder("national-{$priority}"),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedLatestNews(\Faker\Generator $faker): void
    {
        foreach (range(1, 6) as $priority) {
            $title = $faker->sentence(5);
            LatestNew::create([
                'title' => $title,
                'slug' => $this->slugify($title),
                'description' => $faker->paragraph(),
                'image' => $this->placeholder("latest-{$priority}", 900, 600),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedHomeGalleries(\Faker\Generator $faker): void
    {
        foreach (range(1, 5) as $priority) {
            HomeGallery::create([
                'name' => $faker->sentence(2),
                'link' => $faker->url(),
                'status' => $faker->randomElement(['active', 'inactive']),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedWorldWide(\Faker\Generator $faker): void
    {
        foreach (range(1, 4) as $priority) {
            $name = $faker->sentence(4);
            WorldWide24::create([
                'name' => $name,
                'slug' => $this->slugify($name),
                'image' => $this->placeholder("worldwide-{$priority}", 1024, 640),
                'date' => $faker->date('Y-m-d'),
                'desciption' => $faker->paragraphs(2, true),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedReThinking(\Faker\Generator $faker): void
    {
        foreach (range(1, 4) as $priority) {
            $title = $faker->sentence(6);
            ReThinking::create([
                'title' => $title,
                'slug' => $this->slugify($title),
                'by' => $faker->name(),
                'description' => $faker->paragraphs(3, true),
                'image' => $this->placeholder("rethinking-{$priority}", 900, 550),
                'status' => $faker->boolean(),
                'priority' => $faker->randomElement(['top', 'high', 'medium']),
            ]);
        }
    }

    private function seedSportNews(\Faker\Generator $faker): void
    {
        foreach (range(1, 5) as $priority) {
            $title = $faker->sentence(5);
            SportNews::create([
                'title' => $title,
                'slug' => $this->slugify($title),
                'by' => $faker->name(),
                'description' => $faker->paragraphs(2, true),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedHealthNews(\Faker\Generator $faker): void
    {
        foreach (range(1, 5) as $priority) {
            HealthNew::create([
                'title' => $faker->sentence(4),
                'by' => $faker->name(),
                'description' => $faker->paragraphs(2, true),
                'image' => $this->placeholder("health-{$priority}", 900, 600),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedSchoolReports(\Faker\Generator $faker): void
    {
        foreach (range(1, 4) as $priority) {
            $title = $faker->sentence(5);
            SchoolReport::create([
                'title' => $title,
                'slug' => $this->slugify($title),
                'by' => $faker->name(),
                'description' => $faker->paragraphs(2, true),
                'image' => $this->placeholder("school-{$priority}", 900, 600),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedArtEntertainment(\Faker\Generator $faker): void
    {
        foreach (range(1, 4) as $priority) {
            $title = $faker->sentence(4);
            ArtEntertaiment::create([
                'title' => $title,
                'heading' => $faker->sentence(3),
                'slug' => $this->slugify($title),
                'by' => $faker->name(),
                'description' => $faker->paragraphs(2, true),
                'image' => $this->placeholder("art-{$priority}", 900, 600),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedTvSchedules(\Faker\Generator $faker): void
    {
        foreach (range(1, 4) as $priority) {
            $title = 'Program ' . $faker->word();
            TvSchedule::create([
                'title' => $title,
                'slug' => $this->slugify($title),
                'link' => $faker->url(),
                'time' => $faker->time('H:i'),
                'date' => $faker->date('Y-m-d'),
                'description' => $faker->paragraph(),
                'image' => $this->placeholder("tv-{$priority}", 800, 450),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedExtraNews(\Faker\Generator $faker, Collection $navbars, Collection $navbarCategories): void
    {
        if ($navbars->isEmpty() || $navbarCategories->isEmpty()) {
            return;
        }

        foreach (range(1, 6) as $priority) {
            $navbar = $navbars->random();
            $categoryOptions = $navbarCategories->where('navbar_id', $navbar->id);

            if ($categoryOptions->isEmpty()) {
                continue;
            }

            $category = $categoryOptions->random();
            $title = $faker->sentence(6);

            ExtraNews::create([
                'navbar_id' => $navbar->id,
                'navbar_sub_id' => $category->id,
                'title' => $title,
                'heading' => $faker->sentence(4),
                'slug' => $this->slugify($title),
                'by' => $faker->name(),
                'description' => $faker->paragraphs(2, true),
                'image' => $this->placeholder("extra-{$priority}", 1024, 640),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedTravel(\Faker\Generator $faker): void
    {
        foreach (range(1, 4) as $priority) {
            $title = $faker->sentence(4);
            Travel::create([
                'title' => $title,
                'heading' => $faker->sentence(3),
                'slug' => $this->slugify($title),
                'description' => $faker->paragraphs(3, true),
                'image' => $this->placeholder("travel-{$priority}", 1024, 640),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function seedHomeCarousels(\Faker\Generator $faker): void
    {
        foreach (range(1, 5) as $priority) {
            $title = $faker->sentence(4);
            HomeCarousel::create([
                'title' => $title,
                'slug' => $this->slugify($title),
                'description' => $faker->paragraphs(2, true),
                'image' => $this->placeholder("carousel-{$priority}", 1200, 700),
                'status' => $faker->boolean(),
                'priority' => (string) $priority,
            ]);
        }
    }

    private function slugify(string $value): string
    {
        return Str::slug($value) . '-' . Str::lower(Str::random(6));
    }

    private function placeholder(string $seed, int $width = 800, int $height = 600): string
    {
        return "https://picsum.photos/seed/{$seed}-" . Str::lower(Str::random(6)) . "/{$width}/{$height}";
    }
}

