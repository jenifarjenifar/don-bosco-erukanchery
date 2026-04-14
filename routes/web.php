<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\API\ImageProxyController;

use Illuminate\Support\Facades\Route;

define('FRONTEND_ROUTES_PATH', realpath(__DIR__) . DIRECTORY_SEPARATOR . 'subroutes' . DIRECTORY_SEPARATOR);

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home Page
Route::get('/', [HomeController::class, 'index']);

// Backend routes
include_once(FRONTEND_ROUTES_PATH . 'subroute.php');

// Pages routes
include_once(FRONTEND_ROUTES_PATH . 'page.php');

// Subpages
Route::get('gallery/photo-gallery', [HomeController::class, 'gallery'])->name('frontend.pages.gallery');
Route::get('/gallery/{id}', [HomeController::class, 'show'])->name('frontend.gallery.show');
Route::get('/gallery/{album}/{sub}', [HomeController::class, 'showSub'])->name('frontend.gallery.showSub');
Route::get('/gallery/{year}', [HomeController::class, 'showYearGallery'])->name('gallery.year');
Route::get('/gallery/folder/{slug}', [HomeController::class, 'showGallery'])->name('gallery.show');
Route::get('contact', [HomeController::class, 'contactUs'])->name('frontend.pages.contactUs');

Route::get('all-news', [HomeController::class, 'allNews'])->name('frontend.pages.allNews');
Route::get('video-gallery', [HomeController::class, 'videoGallery'])->name('frontend.pages.videoGallery');

// Single FlashNews
Route::get('flash-news/{slug}', [HomeController::class, 'singleFlashNews'])->name('frontend.flash-news');

// Single News
Route::get('news/{slug}', [HomeController::class, 'singleNews'])->name('frontend.news');

// Upcoming Events
Route::get('upcoming-events/{slug}', [HomeController::class, 'singleUpcomingEvent'])->name('frontend.upcoming-events');

// Single Flash News
Route::get('flash-news/{slug}', [HomeController::class, 'singleFlashNews'])->name('frontend.flash-news');

// Principal Message
Route::get('principal-message/{id}', [HomeController::class, 'principalShow'])->name('frontend.principals.show');

// Correspondence Message
Route::get('correspondence-message/{id}', [HomeController::class, 'correspondenceShow'])->name('frontend.correspondence.show');

// Management Council Page
Route::get('/management-council', [HomeController::class, 'managementCouncil'])->name('frontend.managementscouncil');

// Contact Us
Route::post('store-contact-us', [HomeController::class, 'storeContactUs'])->name('frontend.pages.contact-us-details');

// Newsletter Subscription
Route::post('newsletter-subscribe', [HomeController::class, 'storeNewsletter'])->name('frontend.newsletter.subscribe');

// Quote Page
Route::post('/submit-quote', [HomeController::class, 'storeQuote'])->name('frontend.submit.quote');

// All Correspondence Message
Route::get('/all-correspondence-message', [HomeController::class, 'allCorrespondenceMessage'])->name('frontend.pages.all-correspondence-message');

// All Principal Message
Route::get('/all-principal-message', [HomeController::class, 'allPrincipalMessage'])->name('frontend.pages.all-principal-message');

Route::get('/proxy-image', [ImageProxyController::class, 'fetch'])->name('proxy.image');


// Full Custom Routes

Route::get('/about-school', [HomeController::class, 'aboutSchool'])->name('frontend.pages.about-school');

Route::get('/administration', [HomeController::class, 'administration'])->name('frontend.pages.administration');

Route::get('/staff', [HomeController::class, 'staff'])->name('frontend.pages.staff');

Route::get('/facility', [HomeController::class, 'facility'])->name('frontend.pages.facility');

Route::get('/handbook', [HomeController::class, 'handbook'])->name('frontend.pages.handbook');

Route::get('/rules', [HomeController::class, 'rules'])->name('frontend.pages.rules');

Route::get('/toppers', [HomeController::class, 'toppers'])->name('frontend.pages.toppers');

Route::get('/books', [HomeController::class, 'books'])->name('frontend.pages.books');