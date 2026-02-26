<?php

use App\Http\Controllers\Admin\AboutusController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ContactlistController;
use App\Http\Controllers\Admin\NewsMediaController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SpeakerdataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\changeStatusController;
use App\Http\Controllers\deleteController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Website\AboutController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\NewsmediadataController;
use App\Http\Controllers\Website\SpeakerdetailsController;
use App\Models\Partner;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/index', [HomeController::class, 'index'])->name('index');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/speakers', [HomeController::class, 'speakers'])->name('speakers');
Route::get('/speakerdetails/{speakerid}', [SpeakerdetailsController::class, 'index'])->name('speakers-details');
Route::get('/contact-us', [HomeController::class, 'contact'])->name('contact');
Route::post('/addcontact', [HomeController::class, 'addcontact'])->name('addcontact');
Route::get('/schedule/{scheduleid?}', [HomeController::class, 'schedule'])->name('schedule');
Route::get('/news-media', [NewsmediadataController::class, 'index'])->name('news-media');
Route::get('/partners', [HomeController::class, 'partners'])->name('partners');
Route::post('/send-email', [MailController::class, 'index'])->name('sendmail')
    ->middleware('throttle:send-email');
    
Route::get('/privacy-policy', [HomeController::class, 'privacypolicy'])->name('privacypolicy');
Route::get('/terms-and-conditions', [HomeController::class, 'termsandconditions'])->name('termsandconditions');

Route::fallback(function () {
    return redirect('/');
});



Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('admin.guest')->group(function () {
        Route::get('/', [AuthController::class, 'index'])->name('login');
        Route::post('/', [AuthController::class, 'login'])->name('logindata');
        Route::get('/registration', [AuthController::class, 'registration'])->name('registration');
        Route::post('/registration', [AuthController::class, 'registrationdata'])->name('registrationdata');
    });
    Route::middleware('admin.auth')->group(function () {
        //Admin Section
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/adminprofile', [AdminController::class, 'adminprofile'])->name('adminprofile');
        Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::post('/adminprofile', [AdminController::class, 'adminprofile'])->name('updateProfileImg');
        Route::patch('/adminprofile', [AdminController::class, 'adminprofile'])->name('updateProfile');
        Route::post('/changeStatus', [changeStatusController::class, 'changeStatus'])->name('changeStatus');
        Route::get('/changePassword', [AdminController::class, 'changePasswordShow'])->name('changePassword');
        Route::put('/changePassword', [AdminController::class, 'changePassword'])->name('changePassworddata');
        Route::delete('/deleteData', [deleteController::class, 'destroy'])->name('DeleteData');
        Route::get('/contactlist',[ContactlistController::class,'index'])->name('contactlist');
        #speaker data
        Route::resource('speakerdata', SpeakerdataController::class);

        #About Us
         Route::resource('aboutus', AboutusController::class);

        #Schedule
         Route::resource('schedule', ScheduleController::class);

        #Partners
         Route::resource('partners', PartnerController::class);

        #News & Media
         Route::resource('newsmedia', NewsMediaController::class);


    });
   
});

