<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Hall;
use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Watchlist;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    /**
     * Fill the database with rich, demo-friendly data.
     *
     * Safe to run multiple times (idempotent via updateOrCreate/firstOrCreate).
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedHalls();
        $this->seedMovies();
        $this->seedShowtimes();
        $this->seedBookings();
        $this->seedWatchlists();
    }

    private function seedUsers(): void
    {
        $accounts = [
            [
                'name' => 'Admin Demo',
                'email' => 'admin.demo@cineverse.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Staff Demo',
                'email' => 'staff.demo@cineverse.test',
                'role' => 'staff',
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.visitor@cineverse.test',
                'role' => 'visitor',
            ],
            [
                'name' => 'Sara Mostafa',
                'email' => 'sara.visitor@cineverse.test',
                'role' => 'visitor',
            ],
            [
                'name' => 'Omar Fathy',
                'email' => 'omar.visitor@cineverse.test',
                'role' => 'visitor',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    private function seedHalls(): void
    {
        $halls = [
            ['name' => 'IMAX Grand', 'type' => 'IMAX', 'capacity' => 200, 'status' => 'active', 'description' => 'Largest screen with 4K laser projection and Dolby Atmos.'],
            ['name' => '3D Experience', 'type' => '3D', 'capacity' => 140, 'status' => 'active', 'description' => 'Immersive 3D viewing with RealD 3D technology.'],
            ['name' => 'VIP Lounge', 'type' => 'VIP', 'capacity' => 60, 'status' => 'active', 'description' => 'Luxurious recliner seats with in-seat service.'],
            ['name' => 'Premium Hall', 'type' => 'premium', 'capacity' => 110, 'status' => 'active', 'description' => 'Premium leather seats with extra legroom.'],
            ['name' => 'Classic Hall', 'type' => 'standard', 'capacity' => 96, 'status' => 'active', 'description' => 'Standard comfortable seating.'],
        ];

        foreach ($halls as $hall) {
            Hall::updateOrCreate(
                ['name' => $hall['name']],
                $hall
            );
        }
    }

    private function seedMovies(): void
    {
        // Reset all movie data (cascades to showtimes, bookings, tickets, watchlists)
        // so re-running the seeder always yields the exact same demo catalog.
        Movie::query()->delete();

        $movies = [
            // ---------------- International blockbusters ----------------
            [
                'title' => 'Inception',
                'original_title' => 'Inception',
                'release_date' => '2010-07-16',
                'description' => 'Dom Cobb is a skilled thief who steals secrets from deep within the subconscious during the dream state. Given a chance to erase his criminal record, he must perform an impossible last job: inception — planting an idea inside someone\'s mind.',
                'genre' => 'Science Fiction',
                'duration' => 148,
                'language' => 'English',
                'rating' => 8.8,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'Christopher Nolan',
                'cast' => 'Leonardo DiCaprio, Joseph Gordon-Levitt, Elliot Page, Tom Hardy, Marion Cotillard',
                'trailer_url' => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
                'poster' => 'movies/real_inception.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Interstellar',
                'original_title' => 'Interstellar',
                'release_date' => '2014-11-07',
                'description' => 'As Earth becomes uninhabitable, a former NASA pilot joins a team of explorers who travel through a wormhole in a desperate search for humanity\'s new home.',
                'genre' => 'Science Fiction',
                'duration' => 169,
                'language' => 'English',
                'rating' => 8.7,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'Christopher Nolan',
                'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain, Michael Caine',
                'trailer_url' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'poster' => 'movies/real_interstellar.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'The Dark Knight',
                'original_title' => 'The Dark Knight',
                'release_date' => '2008-07-18',
                'description' => 'Batman raises the stakes in his war on crime as the Joker plunges Gotham into anarchy and forces the hero to take on his greatest challenge: solidarity, not victory.',
                'genre' => 'Action',
                'duration' => 152,
                'language' => 'English',
                'rating' => 9.0,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'Christopher Nolan',
                'cast' => 'Christian Bale, Heath Ledger, Aaron Eckhart, Michael Caine',
                'trailer_url' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'poster' => 'movies/real_the_dark_knight.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Titanic',
                'original_title' => 'Titanic',
                'release_date' => '1997-12-19',
                'description' => 'Seventeen-year-old Rose defies her arranged marriage to fall for penniless artist Jack aboard the ill-fated RMS Titanic, the largest and most luxurious ocean liner ever built.',
                'genre' => 'Romance',
                'duration' => 195,
                'language' => 'English',
                'rating' => 7.9,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'James Cameron',
                'cast' => 'Leonardo DiCaprio, Kate Winslet, Billy Zane',
                'trailer_url' => 'https://www.youtube.com/watch?v=2e-eXJ6HgkQ',
                'poster' => 'movies/real_titanic.png',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'The Shawshank Redemption',
                'original_title' => 'The Shawshank Redemption',
                'release_date' => '1994-10-14',
                'description' => 'Wrongly convicted of murder, banker Andy Dufresne endures two decades inside Shawshank prison, building a friendship that transcends the walls while quietly plotting an impossible escape.',
                'genre' => 'Drama',
                'duration' => 142,
                'language' => 'English',
                'rating' => 9.3,
                'age_rating' => 'R',
                'country' => 'USA',
                'director' => 'Frank Darabont',
                'cast' => 'Tim Robbins, Morgan Freeman, Bob Gunton',
                'trailer_url' => 'https://www.youtube.com/watch?v=6hB3S9b_rdo',
                'poster' => 'movies/real_shawshank.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Oppenheimer',
                'original_title' => 'Oppenheimer',
                'release_date' => '2023-07-21',
                'description' => 'The story of physicist J. Robert Oppenheimer and his central role in the Manhattan Project that developed the atomic bomb — and the profound moral toll it takes on him.',
                'genre' => 'Biography',
                'duration' => 180,
                'language' => 'English',
                'rating' => 8.3,
                'age_rating' => 'R',
                'country' => 'USA',
                'director' => 'Christopher Nolan',
                'cast' => 'Cillian Murphy, Emily Blunt, Robert Downey Jr., Matt Damon',
                'trailer_url' => 'https://www.youtube.com/watch?v=uYPbbksJxIg',
                'poster' => 'movies/real_oppenheimer.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Dune: Part Two',
                'original_title' => 'Dune: Part Two',
                'release_date' => '2024-03-01',
                'description' => 'Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed his family — weighing love against the destiny of the known universe.',
                'genre' => 'Science Fiction',
                'duration' => 166,
                'language' => 'English',
                'rating' => 8.5,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'Denis Villeneuve',
                'cast' => 'Timothée Chalamet, Zendaya, Rebecca Ferguson, Austin Butler',
                'trailer_url' => 'https://www.youtube.com/watch?v=Way9Dexny3w',
                'poster' => 'movies/real_dune_part_two.jpeg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Avatar: The Way of Water',
                'original_title' => 'Avatar: The Way of Water',
                'release_date' => '2022-12-16',
                'description' => 'Jake Sully and Neytiri leave the forest to live among the reef-dwelling Metkayina clan, but they soon find themselves battling a returning human threat.',
                'genre' => 'Science Fiction',
                'duration' => 192,
                'language' => 'English',
                'rating' => 7.6,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'James Cameron',
                'cast' => 'Sam Worthington, Zoe Saldana, Sigourney Weaver, Kate Winslet',
                'trailer_url' => 'https://www.youtube.com/watch?v=d9MyW72ELq0',
                'poster' => 'movies/real_avatar_way_of_water.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Avatar: Fire and Ash',
                'original_title' => 'Avatar: Fire and Ash',
                'release_date' => '2025-12-19',
                'description' => 'Jake and Neytiri face new trials in Pandora as a fearsome new enemy — the volcanic Ash People — emerges, testing the Sully family and their Na\'vi allies like never before.',
                'genre' => 'Science Fiction',
                'duration' => 192,
                'language' => 'English',
                'rating' => 7.7,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'James Cameron',
                'cast' => 'Sam Worthington, Zoe Saldana, Sigourney Weaver, Kate Winslet',
                'trailer_url' => 'https://www.youtube.com/watch?v=nb_fFj_0rq8',
                'poster' => 'movies/real_avatar_fire_ash.jpeg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Top Gun: Maverick',
                'original_title' => 'Top Gun: Maverick',
                'release_date' => '2022-05-27',
                'description' => 'After more than 30 years of service as one of the Navy\'s top aviators, Pete "Maverick" Mitchell trains a new squad of graduates for a mission demanding the ultimate sacrifice.',
                'genre' => 'Action',
                'duration' => 130,
                'language' => 'English',
                'rating' => 8.3,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'Joseph Kosinski',
                'cast' => 'Tom Cruise, Miles Teller, Jennifer Connelly, Val Kilmer',
                'trailer_url' => 'https://www.youtube.com/watch?v=giXco2jaZ_4',
                'poster' => 'movies/real_top_gun_maverick.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Spider-Man: No Way Home',
                'original_title' => 'Spider-Man: No Way Home',
                'release_date' => '2021-12-17',
                'description' => 'When Peter Parker\'s identity is revealed, he seeks Doctor Strange\'s help — accidentally unleashing villains from across the multiverse who force him to confront what it truly means to be Spider-Man.',
                'genre' => 'Action',
                'duration' => 148,
                'language' => 'English',
                'rating' => 8.2,
                'age_rating' => 'PG-13',
                'country' => 'USA',
                'director' => 'Jon Watts',
                'cast' => 'Tom Holland, Zendaya, Benedict Cumberbatch, Tobey Maguire',
                'trailer_url' => 'https://www.youtube.com/watch?v=JfVOs4VSpmA',
                'poster' => 'movies/real_spiderman_nwh.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Parasite',
                'original_title' => '기생충 (Parasite)',
                'release_date' => '2019-05-30',
                'description' => 'The penniless Kim family infiltrates the affluent Park household through a series of schemes. Their parasitic relationship spirals into an unexpected and devastating collision of two worlds.',
                'genre' => 'Thriller',
                'duration' => 132,
                'language' => 'Korean',
                'rating' => 8.5,
                'age_rating' => 'R',
                'country' => 'South Korea',
                'director' => 'Bong Joon-ho',
                'cast' => 'Song Kang-ho, Lee Sun-kyun, Cho Yeo-jeong, Park So-dam',
                'trailer_url' => 'https://www.youtube.com/watch?v=5xH0HfJHsaY',
                'poster' => 'movies/real_parasite.png',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Joker',
                'original_title' => 'Joker',
                'release_date' => '2019-10-04',
                'description' => 'In Gotham\'s fractured society, failed comedian Arthur Fleck descends into madness and becomes the criminal mastermind known as the Joker.',
                'genre' => 'Crime',
                'duration' => 122,
                'language' => 'English',
                'rating' => 8.3,
                'age_rating' => 'R',
                'country' => 'USA',
                'director' => 'Todd Phillips',
                'cast' => 'Joaquin Phoenix, Robert De Niro, Zazie Beetz',
                'trailer_url' => 'https://www.youtube.com/watch?v=zAGVQLHvwOY',
                'poster' => 'movies/real_joker.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Spirited Away',
                'original_title' => '千と千尋の神隠し (Spirited Away)',
                'release_date' => '2001-07-20',
                'description' => 'Ten-year-old Chihiro wanders into a spirit world and must work in a bathhouse for spirits to rescue her parents, discovering courage and friendship along the way.',
                'genre' => 'Animation',
                'duration' => 125,
                'language' => 'Japanese',
                'rating' => 8.6,
                'age_rating' => 'PG',
                'country' => 'Japan',
                'director' => 'Hayao Miyazaki',
                'cast' => 'Rumi Hiiragi, Miyu Irino, Mari Natsuki',
                'trailer_url' => 'https://www.youtube.com/watch?v=ByXuk9QqQkk',
                'poster' => 'movies/real_spirited_away.png',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Shrek 5',
                'original_title' => 'Shrek 5',
                'release_date' => '2026-12-23',
                'description' => 'Shrek, Fiona and Donkey return for a brand-new adventure — the long-awaited fifth chapter of the beloved animated saga, arriving in cinemas December 2026.',
                'genre' => 'Animation',
                'duration' => 100,
                'language' => 'English',
                'rating' => 7.5,
                'age_rating' => 'PG',
                'country' => 'USA',
                'director' => 'Walt Dohrn & Conrad Vernon',
                'cast' => 'Mike Myers, Cameron Diaz, Eddie Murphy',
                'trailer_url' => 'https://www.youtube.com/watch?v=vBHhBDUQJLY',
                'poster' => 'movies/real_shrek5_en.jpg',
                'status' => 'coming_soon',
                'is_published' => true,
                'is_featured' => true,
            ],

            // ---------------- Egyptian cinema ----------------
            [
                'title' => 'عسل إسود',
                'original_title' => 'Black Honey',
                'release_date' => '2010-05-25',
                'description' => 'بدر شاب يواجه البطالة بعد إغلاق المنتجع السياحي الذي كان يعمل به، فيُحوّل شقة والده المسنّ إلى ملجأ لكبار السن ليكسب قوته — لتنقلب حياته تمامًا مع دخول شخصيات طريفة لا تنتهي مواقفها.',
                'genre' => 'Comedy',
                'duration' => 130,
                'language' => 'Arabic',
                'rating' => 8.2,
                'age_rating' => 'PG',
                'country' => 'Egypt',
                'director' => 'خالد مرعي',
                'cast' => 'أحمد حلمي، إدوارد، لطفي لبيب، أنعام سالوسة، إيمي سمير غانم، يوسف داوود',
                'trailer_url' => 'https://www.youtube.com/watch?v=UV8sk2pg8BA',
                'poster' => 'movies/BhvAVXqB2rFbQtos0qNRRj9DKeVMKnYCsGn1LiX8.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'صعيدى فى الجامعة الأمريكية',
                'original_title' => 'A Saidi at the American University',
                'release_date' => '1998-04-10',
                'description' => 'صاعدي من الصعيد يلتحق بالجامعة الأمريكية بالقاهرة ليثبت أنه قادر على منافسة أبناء العاصمة، فتتوالى المواقف الكوميدية في صراع بين الأصالة الصعيدية وأسلوب الحياة الغربي الحديث.',
                'genre' => 'Comedy',
                'duration' => 120,
                'language' => 'Arabic',
                'rating' => 8.1,
                'age_rating' => 'PG',
                'country' => 'Egypt',
                'director' => 'سعيد حامد',
                'cast' => 'محمد هنيدي، أحمد عيد، حجاج عبد العظيم، ماجدة زكي',
                'trailer_url' => 'https://www.youtube.com/watch?v=pjHZfYRGQfg',
                'poster' => 'movies/real_saidi_amrican.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'همام فى أمستردام',
                'original_title' => 'Hammam in Amsterdam',
                'release_date' => '1999-02-16',
                'description' => 'همام، الشاب الصعيدي المكافح، يُرسَل إلى أمستردام لتحصيل أموال تعاقد تجاري، لكن رحلته لا تمر كما هو مخطَّط له وتتحول إلى سلسلة مطاردات ومفارقات كوميدية لا تنتهي.',
                'genre' => 'Comedy',
                'duration' => 100,
                'language' => 'Arabic',
                'rating' => 7.9,
                'age_rating' => 'PG',
                'country' => 'Egypt',
                'director' => 'سعيد حامد',
                'cast' => 'محمد هنيدي، رشا مهدي، لطفي لبيب، حسن حسني',
                'trailer_url' => null, // لا يوجد trailer رسمي على يوتيوب
                'poster' => 'movies/real_homam_amsterdam.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'كيرة والجن',
                'original_title' => 'Kira & El Gin',
                'release_date' => '2022-06-30',
                'description' => 'خلال أحداث ثورة 1919، تتحالف مجموعة من المصريين المقاتلين مع خلية سرية لشنّ هجمات على المحتل الإنجليزي، في ملحمة تاريخية مستوحاة من رواية «1919» للكاتب أحمد مراد.',
                'genre' => 'Drama',
                'duration' => 165,
                'language' => 'Arabic',
                'rating' => 8.2,
                'age_rating' => 'PG-13',
                'country' => 'Egypt',
                'director' => 'مروان حامد',
                'cast' => 'كريم عبد العزيز، أحمد عز، هند صبري، سيد رجب، أحمد مالك',
                'trailer_url' => 'https://www.youtube.com/watch?v=KgyMVknHz-4',
                'poster' => 'movies/real_kaira_wa_jinn.jpeg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'الفيل الأزرق',
                'original_title' => 'The Blue Elephant',
                'release_date' => '2014-11-26',
                'description' => 'طبيب نفسي يُعاد تعيينه في مستشفى العباسية للصحة النفسية بعد سنوات من الغياب ليجد «الوحدة 8» حيث يُحتجز أخطر المرضى، ومعها ملف غامض يهدد عقله وحياته.',
                'genre' => 'Thriller',
                'duration' => 150,
                'language' => 'Arabic',
                'rating' => 8.5,
                'age_rating' => 'PG-13',
                'country' => 'Egypt',
                'director' => 'مروان حامد',
                'cast' => 'كريم عبد العزيز، نيللي كريم، خالد الصاوي، محمد ممدوح، هند صبري',
                'trailer_url' => 'https://www.youtube.com/watch?v=I5Bat3GPqGc',
                'poster' => 'movies/real_the_blue_elephant.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'إكس لارج',
                'original_title' => 'X-Large',
                'release_date' => '2011-06-16',
                'description' => 'شاب طموح يحارب نظرة المجتمع إليه بسبب قصر قامته؛ وبين الفشل في الارتباط بفتاة أحلامه والسعي لتحقيق ذاته، تتوالى المواقف الكوميدية والرسائل الإنسانية.',
                'genre' => 'Comedy',
                'duration' => 106,
                'language' => 'Arabic',
                'rating' => 7.7,
                'age_rating' => 'PG',
                'country' => 'Egypt',
                'director' => 'شريف عرفة',
                'cast' => 'أحمد حلمي، دنيا سمير غانم، إدوارد، خالد الصاوي',
                'trailer_url' => 'https://www.youtube.com/watch?v=QAI8PehnCzg',
                'poster' => 'movies/real_x_large.jpg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'الممر',
                'original_title' => 'The Passage',
                'release_date' => '2019-06-20',
                'description' => 'أثناء حرب الاستنزاف في الستينات، يقاتل ضابط في القوات البحرية المصرية مع زملائه في العمليات الخاصة خلف خطوط العدو دفاعًا عن الوطن، في ملحمة وطنية مستوحاة من أحداث حقيقية.',
                'genre' => 'War',
                'duration' => 130,
                'language' => 'Arabic',
                'rating' => 8.6,
                'age_rating' => 'PG-13',
                'country' => 'Egypt',
                'director' => 'شريف عرفة',
                'cast' => 'أحمد عز، إياد نصار، أحمد فلوكس، أروى جودة، أحمد رزق',
                'trailer_url' => 'https://www.youtube.com/watch?v=tEA65DeF360',
                'poster' => 'movies/real_al_mamarr.jpeg',
                'status' => 'showing',
                'is_published' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }

    private function seedShowtimes(): void
    {
        $halls = Hall::where('status', 'active')->pluck('id', 'name')->toArray();
        $movies = Movie::where('status', 'showing')->get();

        if ($movies->isEmpty() || empty($halls)) {
            return;
        }

        $movieCount = $movies->count();

        // Price per hall type (id/name mapping above)
        $pricesByHall = [
            'IMAX Grand' => 350,
            '3D Experience' => 250,
            'VIP Lounge' => 500,
            'Premium Hall' => 300,
            'Classic Hall' => 200,
        ];

        $schedule = [];

        foreach ($movies as $i => $movie) {
            $hallNames = array_keys($halls);
            $hallName = $hallNames[$i % count($hallNames)];

            // Today: a couple of hours from now so it always appears as upcoming
            $schedule[] = [
                'movie' => $movie,
                'hall' => $hallName,
                'date' => Carbon::now()->toDateString(),
                'start_time' => Carbon::now()->addHours(2)->format('H:i:s'),
                'end_time' => Carbon::now()->addHours(2)->addMinutes($movie->duration)->format('H:i:s'),
            ];

            // Spread over the coming days
            $schedule[] = [
                'movie' => $movie,
                'hall' => $hallNames[($i + 1) % count($hallNames)],
                'date' => Carbon::tomorrow()->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => Carbon::parse('16:00:00')->addMinutes($movie->duration)->format('H:i:s'),
            ];

            $schedule[] = [
                'movie' => $movie,
                'hall' => $hallNames[($i + 2) % count($hallNames)],
                'date' => Carbon::now()->addDays(3)->toDateString(),
                'start_time' => '19:30:00',
                'end_time' => Carbon::parse('19:30:00')->addMinutes($movie->duration)->format('H:i:s'),
            ];

            $schedule[] = [
                'movie' => $movie,
                'hall' => $hallNames[($i + 3) % count($hallNames)],
                'date' => Carbon::now()->addDays(6)->toDateString(),
                'start_time' => '21:00:00',
                'end_time' => Carbon::parse('21:00:00')->addMinutes($movie->duration)->format('H:i:s'),
            ];
        }

        foreach ($schedule as $entry) {
            $hallId = $halls[$entry['hall']];
            $price = $pricesByHall[$entry['hall']] ?? 200;

            Showtime::updateOrCreate(
                [
                    'movie_id' => $entry['movie']->id,
                    'hall_id' => $hallId,
                    'date' => $entry['date'],
                    'start_time' => $entry['start_time'],
                ],
                [
                    'end_time' => $entry['end_time'],
                    'ticket_price' => $price,
                ]
            );
        }
    }

    private function seedBookings(): void
    {
        $visitors = User::where('role', 'visitor')->get();
        if ($visitors->isEmpty()) {
            return;
        }

        $showtimes = Showtime::with('movie')->orderBy('date')->get();
        if ($showtimes->isEmpty()) {
            return;
        }

        $seatsByBooking = [
            ['A1', 'A2', 'A3'],
            ['B5'],
            ['C1', 'C2'],
            ['E2', 'E3', 'E4', 'E5'],
            ['D7', 'D8'],
        ];

        foreach ($showtimes->take(5) as $index => $showtime) {
            $visitor = $visitors[$index % $visitors->count()];
            $seats = $seatsByBooking[$index % count($seatsByBooking)];

            $exists = Booking::where('showtime_id', $showtime->id)
                ->where('seat_numbers', implode(',', $seats))
                ->exists();

            if ($exists) {
                continue;
            }

            // Replicate the visitor booking price logic (VIP E seats are 1.5x)
            $total = 0;
            foreach ($seats as $seat) {
                $price = str_starts_with($seat, 'E')
                    ? $showtime->ticket_price * 1.5
                    : $showtime->ticket_price;
                $total += $price;
            }

            $booking = Booking::create([
                'user_id' => $visitor->id,
                'showtime_id' => $showtime->id,
                'seat_numbers' => implode(',', $seats),
                'tickets_count' => count($seats),
                'total_price' => $total,
                'status' => 'confirmed',
                'payment_method' => 'cash_at_counter',
            ]);

            foreach ($seats as $seat) {
                $price = str_starts_with($seat, 'E')
                    ? $showtime->ticket_price * 1.5
                    : $showtime->ticket_price;

                Ticket::create([
                    'booking_id' => $booking->id,
                    'seat_number' => $seat,
                    'price' => $price,
                ]);
            }
        }
    }

    private function seedWatchlists(): void
    {
        $visitors = User::where('role', 'visitor')->get();
        $comingSoon = Movie::where('status', 'coming_soon')->get();

        if ($visitors->isEmpty() || $comingSoon->isEmpty()) {
            return;
        }

        foreach ($visitors->take(2) as $index => $visitor) {
            $movie = $comingSoon[$index % $comingSoon->count()];

            Watchlist::firstOrCreate([
                'user_id' => $visitor->id,
                'movie_id' => $movie->id,
            ], [
                'device_id' => Str::uuid()->toString(),
            ]);
        }
    }

    /**
     * Generate a simple SVG poster for a movie.
     */
    private function makePoster(string $title, string $genre): string
    {
        $dir = storage_path('app/public/movies');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = 'demo_' . substr(md5($title), 0, 14) . '.svg';
        $path = $dir . '/' . $filename;

        if (! file_exists($path)) {
            $escapedTitle = htmlspecialchars($title, ENT_QUOTES);
            $escapedGenre = htmlspecialchars($genre, ENT_QUOTES);

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="600" viewBox="0 0 400 600">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#1a0a0a"/>
      <stop offset="55%" stop-color="#2a0a10"/>
      <stop offset="100%" stop-color="#0a0508"/>
    </linearGradient>
  </defs>
  <rect width="400" height="600" fill="url(#bg)"/>
  <rect x="20" y="20" width="360" height="560" fill="none" stroke="#e50914" stroke-width="2" opacity="0.55"/>
  <rect x="0" y="520" width="400" height="80" fill="#e50914"/>
  <text x="200" y="250" font-family="Arial, Tahoma, sans-serif" font-size="34" font-weight="bold" fill="#ffffff" text-anchor="middle" textLength="330" lengthAdjust="spacingAndGlyphs">{$escapedTitle}</text>
  <text x="200" y="310" font-family="Arial, Tahoma, sans-serif" font-size="18" fill="#f5f5f5" text-anchor="middle">{$escapedGenre}</text>
  <text x="200" y="565" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#ffffff" text-anchor="middle">CINEVERSE</text>
</svg>
SVG;

            file_put_contents($path, $svg);
        }

        return 'movies/' . $filename;
    }
}