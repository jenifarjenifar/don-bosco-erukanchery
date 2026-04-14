<?php

namespace App\Http\Controllers;

use App\Models\Activities;
use App\Models\AlbumGallery;
use App\Models\Birthday;
use App\Models\Category;
use App\Models\ContactForm;
use App\Models\FloatingMenu;
use App\Models\Newsletters;
use App\Models\NewsletterSubscription;
use App\Models\OurActivities;
use App\Models\DailyThoughts;
use App\Models\AcademyYear;
use App\Models\News;
use App\Models\PhotoGallery;
use App\Models\Toppers;
use App\Models\Quotes;
use App\Models\Staffs;
use App\Models\Handbooks;
use App\Models\Books;
use App\Models\GalleryActivity;
use App\Models\Popup;
use App\Models\Pages;
use App\Models\Posts;
use App\Models\Sliders;
use App\Models\Testimonials;
use App\Models\ToppersX;
use App\Models\ToppersXII;
use App\Models\VideoGallery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Sliders::where('status', 1)->latest()->get();

        $popups = Popup::where('status', 1)->latest()->get();

        $floatingMenus = FloatingMenu::where('status', true)
            ->orderBy('order_by', 'asc')
            ->get();

        $flashNewsHome = News::where('category_id', 6)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $correspondenceMessage = News::where('category_id',7)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->first();

        $principalMessage = News::where('category_id', 8)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->first();

        // Prepare management messages for the view
        $managementMessages = collect();
        if ($correspondenceMessage) {
            $managementMessages->push([
                'id' => $correspondenceMessage->id,
                'title' => $correspondenceMessage->title ?? 'Correspondent Message',
                'description' => $correspondenceMessage->description ?? '',
                'author' => $correspondenceMessage->author ?? '',
                'designation' => $correspondenceMessage->designation ?? 'Correspondent',
                'image' => $correspondenceMessage->image 
                    ? asset('storage/' . $correspondenceMessage->image) 
                    : asset('frontend/img/image1.png'),
                'route' => route('frontend.correspondence.show', $correspondenceMessage->id),
            ]);
        }
        if ($principalMessage) {
            $managementMessages->push([
                'id' => $principalMessage->id,
                'title' => $principalMessage->title ?? 'Principal Message',
                'description' => $principalMessage->description ?? '',
                'author' => $principalMessage->author ?? '',
                'designation' => $principalMessage->designation ?? 'Principal',
                'image' => $principalMessage->image 
                    ? asset('storage/' . $principalMessage->image) 
                    : asset('frontend/img/image2.png'),
                'route' => route('frontend.principals.show', $principalMessage->id),
            ]);
        }

        $latestNewsRaw = News::where('category_id', 9)
            ->where('status', 1)
            ->orderBy('date', 'desc')
            ->take(4)
            ->get();

        // Prepare latest news for the view
        $latestNews = $latestNewsRaw->map(function ($news) {
            $newsDate = $news->date 
                ? \Carbon\Carbon::parse($news->date)->format('M d, Y')
                : ($news->created_at 
                    ? $news->created_at->format('M d, Y')
                    : '');
            
            return [
                'title' => $news->title ?? 'News Title',
                'description' => $news->description ?? '',
                'date' => $newsDate,
                'time' => $news->time ?? 'Time TBA',
                'location' => $news->location ?? 'Location TBA',
                'url' => route('frontend.news', $news->slug),
            ];
        });

        // Get today's daily thought
        $dailyThought = DailyThoughts::where('status', true)
            ->whereDate('date', Carbon::today())
            ->first();
        
        // If no thought for today, get the latest one
        if (!$dailyThought) {
            $dailyThought = DailyThoughts::where('status', true)
                ->orderBy('date', 'desc')
                ->first();
        }

        $upcomingEventsRaw = News::where('category_id', 10)
            ->where('status', 1)
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // Prepare upcoming events for the view
        $upcomingEvents = $upcomingEventsRaw->map(function ($event, $index) {
            $eventDate = $event->date 
                ? \Carbon\Carbon::parse($event->date)->format('M d, Y')
                : ($event->created_at 
                    ? $event->created_at->format('M d, Y')
                    : '');
            
            $eventImage = $event->image 
                ? asset('storage/' . $event->image) 
                : asset('frontend/img/blog/blog-' . (($index % 4) + 1) . '.jpg');
            
            // Get category name or use a default
            $categoryName = $event->category->name ?? 'Event';
            
            return [
                'title' => $event->title ?? 'Event Title',
                'description' => $event->description ?? '',
                'date' => $eventDate,
                'image' => $eventImage,
                'time' => $event->time ?? 'Time TBA',
                'location' => $event->location ?? 'Location TBA',
                'category' => $categoryName,
                'url' => route('frontend.upcoming-events', $event->slug),
            ];
        });

        // Get About Us content for home welcome section
        $aboutUsPage = Pages::where(function($query) {
                $query->where('slug', 'about-us')
                      ->orWhere('slug', 'home-welcome');
            })
            ->where('status', true)
            ->first();
        
        $aboutUsContent = null;
        if ($aboutUsPage) {
            $aboutUsImage = $aboutUsPage->feature_image 
                ? asset('storage/' . $aboutUsPage->feature_image) 
                : asset('frontend/img/about.jpeg');
            
            $aboutUsContent = [
                'title' => $aboutUsPage->title ?? 'About Us',
                'excerpt' => $aboutUsPage->excerpt ?? '',
                'image' => $aboutUsImage,
                'url' => $aboutUsPage->slug_url ?? route('frontend.pages.about-school'),
            ];
        }

        $galleries = PhotoGallery::latest()->limit(8)->get();
        $galleryImagesRaw = $galleries->flatMap(function ($gallery) {
            return $gallery->images()->get();
        })->take(6);

        // Prepare gallery images for the view
        $galleryImages = $galleryImagesRaw->map(function ($image, $index) {
            $imagePath = $image->path ?? '';
            $imageUrl = $imagePath 
                ? asset('storage/' . $imagePath) 
                : asset('frontend/img/gallery/gallery-' . (($index % 6) + 1) . '.jpg');
            
            return [
                'url' => $imageUrl,
                'alt' => $image->alt ?? $image->name ?? 'Gallery Image',
                'index' => $index,
            ];
        });

        $totalGalleries = PhotoGallery::count();

        $homeGallery = AlbumGallery::latest()->limit(6)->get();

        $latestVideo = VideoGallery::latest()->first();
        $videoLinks = [];

        if ($latestVideo && $latestVideo->link) {
            $links = is_string($latestVideo->link)
                ? json_decode($latestVideo->link, true)
                : $latestVideo->link;

            if (is_array($links)) {
                foreach ($links as $linkItem) {
                    $url = $linkItem['url'] ?? null;
                    if ($url) {
                        $embedUrl = $this->convertToEmbedUrl($url);
                        if ($embedUrl) {
                            $videoLinks[] = $embedUrl;
                        }
                    }
                }
            }
        }

        $videoLinks = array_slice($videoLinks, 0, 4);


        /* =======================
        | BIRTHDAY API
        =======================*/
        $birthdayCelebrants = collect();
        $data = ['Student' => [], 'Staff' => []];

        $apiUrl = config('app.birthday_api_url');
        $schoolCode = config('app.school_code');

        try {
            if ($apiUrl) {
                $response = Http::withoutVerifying()
                    ->timeout(10)
                    ->get($apiUrl, ['SchoolCode' => $schoolCode]);
        
                if ($response->successful()) {
        
                    $data = $this->parseApiResponse(trim($response->body()));
        
                    $today = Carbon::today();
                    $day = (int) $today->format('d');
                    $month = (int) $today->format('m');
        
                    $filter = function ($person) use ($day, $month) {
                        if (empty($person['DOB'])) return false;
        
                        try {
                            $dob = Carbon::createFromFormat('d/m/Y', trim($person['DOB']));
                            return $dob->day === $day && $dob->month === $month;
                        } catch (\Exception $e) {
                            return false;
                        }
                    };
        
                    $data['Student'] = isset($data['Student'])
                        ? array_filter($data['Student'], $filter)
                        : [];
        
                    $data['Staff'] = isset($data['Staff'])
                        ? array_filter($data['Staff'], $filter)
                        : [];
        
                    /* =========================
                     | STUDENTS (FIXED)
                     =========================*/
                    foreach ($data['Student'] as $student) {
                        $birthdayCelebrants->push([
                            'name'  => trim($student['NAME'] ?? 'Student'),
                            'class' => trim($student['CLASS'] ?? ''),
                            'image' => !empty($student['PhotoPath'])
                                ? $student['PhotoPath']
                                : asset('frontend/img/default-student.png'),
                        ]);
                    }
        
                    /* =========================
                     | STAFF (FIXED)
                     =========================*/
                    foreach ($data['Staff'] as $staff) {
                        $birthdayCelebrants->push([
                            'name'  => trim($staff['NAME'] ?? 'Staff'),
                            'class' => trim($staff['DESIGNATION'] ?? ''),
                            'image' => !empty($staff['PhotoPath'])
                                ? $staff['PhotoPath']
                                : asset('frontend/img/default-staff.png'),
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Birthday API error', ['error' => $e->getMessage()]);
        }

        // Get toppers data
        $toppers = Toppers::where('status', true)
            ->orderBy('order_by', 'asc')
            ->orderBy('percentage', 'desc')
            ->take(5)
            ->get();

        // Prepare toppers data for the view
        $toppersData = $toppers->map(function ($topper, $index) {
            $topperImage = is_array($topper->image) 
                ? (isset($topper->image[0]) ? asset('storage/' . $topper->image[0]) : asset('frontend/img/insta-1.jpg'))
                : ($topper->image ? asset('storage/' . $topper->image) : asset('frontend/img/insta-1.jpg'));
            
            return [
                'name' => $topper->name ?? 'Topper Name',
                'class' => $topper->class ?? 'N/A',
                'percentage' => $topper->percentage ?? '0',
                'rank' => $index + 1,
                'image' => $topperImage,
            ];
        });

        return view('frontend.layouts.home', compact(
            'sliders',
            'popups',
            'floatingMenus',
            'correspondenceMessage',
            'principalMessage',
            'managementMessages',
            'flashNewsHome',
            'data',
            'videoLinks',
            'galleryImages',
            'totalGalleries',
            'homeGallery',
            'latestNews',
            'dailyThought',
            'upcomingEvents',
            'birthdayCelebrants',
            'toppersData',
            'aboutUsContent',
        ))->with(['birthdays' => $data]);
    }

     private function parseApiResponse($body)
    {
        if ($this->isJson($body)) {
            return json_decode($body, true);
        }

        if ($this->isXml($body)) {
            $xml = simplexml_load_string($body);
            $jsonString = $xml->string ?? null;
            return $jsonString ? json_decode($jsonString, true) : json_decode(json_encode($xml), true);
        }

        return null;
    }

    private function isJson($string)
    {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    private function isXml($string)
    {
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($string);
        $valid = $xml !== false;
        libxml_clear_errors();
        return $valid;
    }

    private function extractYoutubeVideoId($url)
    {
        if (is_array($url)) {
            $url = reset($url);
        }

        if (!is_string($url) || empty($url)) {
            return null;
        }

        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $url, $matches);
        return $matches[1] ?? null;
    }
    private function convertToEmbedUrl($url)
    {
        if (strpos($url, 'youtu.be') !== false) {
            $videoId = substr(parse_url($url, PHP_URL_PATH), 1);
            return "https://www.youtube.com/embed/$videoId";
        }

        if (strpos($url, 'youtube.com/watch') !== false) {
            parse_str(parse_url($url, PHP_URL_QUERY), $queryParams);
            return isset($queryParams['v'])
                ? "https://www.youtube.com/embed/{$queryParams['v']}"
                : $url;
        }

        return $url;
    }
    public function gallery()
    {
        $albums = \App\Models\AlbumGallery::where('status', 1)->get();

        return view('frontend.pages.gallery', compact('albums'));
    }

    public function show($id)
    {
        $album = \App\Models\AlbumGallery::findOrFail($id);

        $subAlbums = collect(is_string($album->sub_images) ? json_decode($album->sub_images, true) : $album->sub_images);

        return view('frontend.pages.show', compact('album', 'subAlbums'));
    }

    public function showSub($albumId, $subIndex)
    {
        $album = \App\Models\AlbumGallery::findOrFail($albumId);
        $subAlbums = is_string($album->sub_images) ? json_decode($album->sub_images, true) : $album->sub_images;

        if (!isset($subAlbums[$subIndex])) {
            abort(404, 'Sub album not found');
        }

        $subAlbum = $subAlbums[$subIndex];

        return view('frontend.pages.gallerySub', compact('album', 'subAlbum'));
    }

    public function videoGallery()
    {
        $apiKey = env('YOUTUBE_API_KEY');
        $channelId = env('YOUTUBE_CHANNEL_ID');
        $videos = null;

        try {
            $response = Http::withoutVerifying()->get('https://www.googleapis.com/youtube/v3/search', [
                'key' => $apiKey,
                'channelId' => $channelId,
                'part' => 'snippet',
                'order' => 'date',
                'maxResults' => 6,
                'type' => 'video',
            ]);

            if ($response->successful()) {
                $json = $response->json();
                if (isset($json['items'])) {
                    $videos = $json['items'];
                } else {
                    Log::warning('YouTube API returned no items', $json);
                }
            } else {
                Log::error('YouTube API response error: ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('YouTube API exception: ' . $e->getMessage());
        }

        return view('frontend.pages.videoGallery', compact('videos'));
    }
    public function contactUs()
    {
        return view('frontend.pages.contact');
    }

    public function storeContactUs(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:100',
                'subject' => 'required|string|max:200',
                'phone' => 'nullable|string|max:10',
                'message' => 'required|string|max:1000',
            ]);

            ContactForm::create($validatedData);

            return response()->json([
                'status' => true,
                'message' => 'Thank you for contacting us. We will get back to you shortly'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function storeNewsletter(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'email' => 'required|email|max:255|unique:newsletter_subscriptions,email',
            ], [
                'email.required' => 'Please enter your email address',
                'email.email' => 'Please enter a valid email address',
                'email.unique' => 'This email is already subscribed to our newsletter',
            ]);

            NewsletterSubscription::create([
                'email' => $validatedData['email'],
                'is_active' => true,
                'subscribed_at' => now(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Thank you for subscribing to our newsletter!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }
    }
    public function singleNews($slug)
    {
        $news = News::where('slug', $slug)
            ->whereIn('category_id', [9])
            ->where('status', 1)
            ->first();

        if (!$news) {
            abort(404, 'News not found');
        }

        return view('frontend.news', compact('news'));
    }

    public function singleUpcomingEvent($slug)
    {
        $events = News::where('slug', $slug)
            ->whereIn('category_id', [10])
            ->where('status', 1)
            ->first();

        if (!$events) {
            abort(404, 'Event not found');
        }

        return view('frontend.singleevent', compact('events'));
    }

    public function singleFlashNews($slug)
    {
        $flashNews = News::where('slug', $slug)
            ->where('status', 1)
            ->where('category_id', 6)
            ->first();

        return view('frontend.pages.singleflashnews', compact('flashNews'));
    }

    public function allNews(Request $request)
    {
        $latestNews = News::whereIn('category_id', [9])
            ->where('status', 1)
            ->orderBy('date', 'desc')
            ->paginate(9);

        return view('frontend.pages.allNews', compact('latestNews'));
    }

    public function principalShow($id)
    {
        $principal = News::where('category_id', 8)->where('id', $id)->first();
        $breadcrumbs = [
            [
                'name' => 'Principal Messages',
                'url' => route('frontend.pages.all-principal-message'),
            ],
        ];
        return view('frontend.pages.principalShow', compact('principal', 'breadcrumbs'));
    }

    public function correspondenceShow($id)
    {
        $correspondence = News::where('category_id', 7)->where('id', $id)->first();

        $breadcrumbs = [
            [
                'name' => 'Correspondence Messages',
                'url' => route('frontend.pages.all-correspondence-message'),
            ],
        ];
        return view('frontend.pages.corresPondentShow', compact('correspondence', 'breadcrumbs'));
    }
    public function allPrincipalMessage()
    {
        $allPrincipals = News::where('category_id', 8)->orderBy('created_at', 'desc')->get();

        $breadcrumbs = [
            [
                'name' => 'Principal Messages',
                'url' => route('frontend.pages.all-principal-message'),
            ],
        ];
        return view('frontend.pages.allPrincipalMessage', compact('allPrincipals', 'breadcrumbs'));
    }

    public function allCorrespondenceMessage()
    {
        $allCorrespondence = News::where('category_id', 7)->orderBy('created_at', 'desc')->get();

        $breadcrumbs = [
            [
                'name' => 'Correspondence Messages',
                'url' => route('frontend.pages.all-correspondence-message'),
            ],
        ];
        return view('frontend.pages.allCorrespondenceMessage', compact('allCorrespondence', 'breadcrumbs'));
    }

    // Full Custom Routes
    public function aboutSchool()
    {
        return view('frontend.pages.about');
    }

    public function administration()
    {
        return view('frontend.pages.administration');
    }

    public function staff()
    {
        $staffs = Staffs::where('status', true)
            ->orderBy('order_by', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        // Group staff by staff_type
        $kindergartenStaff = $staffs->where('staff_type', 'kindergarten');
        $schoolSectionStaff = $staffs->where('staff_type', 'school-section');
        $officeStaff = $staffs->where('staff_type', 'office');
        $helpingStaff = $staffs->where('staff_type', 'helping');

        return view('frontend.pages.staff', compact(
            'kindergartenStaff',
            'schoolSectionStaff',
            'officeStaff',
            'helpingStaff'
        ));
    }

    public function facility()
    {
        return view('frontend.pages.facility');
    }

    public function handbook()
    {
        $handbooks = Handbooks::where('status', true)
            ->orderBy('order_by', 'asc')
            ->orderBy('title', 'asc')
            ->get();

        return view('frontend.pages.handbook', compact('handbooks'));
    }

    public function rules()
    {
        return view('frontend.pages.rules');
    }

    public function toppers()
    {
        $toppers = Toppers::where('status', true)
            ->orderBy('order_by', 'asc')
            ->orderBy('name', 'asc')
            ->get();
        return view('frontend.pages.toppers', compact('toppers'));
    }

    public function books()
    {
        $books = Books::where('status', true)
            ->orderBy('order_by', 'asc')
            ->orderBy('title', 'asc')
            ->get();

        return view('frontend.pages.books', compact('books'));
    }
}