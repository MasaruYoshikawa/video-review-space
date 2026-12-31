<?php

use App\Models\User;
use App\Mail\SendToGroup;
use Illuminate\Http\Request;
use App\Http\Middleware\SetLocale;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\Password;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Http\Middleware\SongReadable;
use App\Livewire\Settings\Appearance;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TnsController;
use App\Http\Middleware\SongAccessible;
use Illuminate\Support\Facades\Session;
use App\Http\Middleware\AdminAccessible;
use App\Http\Middleware\GroupAccessible;
use Stevebauman\Location\Facades\Location;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\VideoUploadController;

Route::get('/', function () {
    return view('livewire.welcome');
})->name('home')->middleware('setlocale');

Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('google-auth');
Route::get('auth/google/callback', [GoogleAuthController::class, 'callbackGoogle']);

Route::middleware(['auth', 'verified', 'setlocale', 'tns'])->group(function () {
    Route::get('dashboard', \App\Livewire\Dashboard\Index::class)
        ->name('dashboard');
});

Route::middleware(['auth', 'verified', 'setlocale', 'tns'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

// Route::resource('songs', SongController::class);

Route::middleware(['auth', 'verified', 'setlocale', 'tns'])->group(function() {
    Route::get('/cuts', \App\Livewire\Demos\Index::class)->name('demos.index');
    Route::get('/cuts/create/{songid}', \App\Livewire\Demos\Create::class)->name('demos.create');
    Route::get('/cuts/show/{demo}', \App\Livewire\Demos\Show::class)->name('demos.show');
    Route::get('/cuts/update/{demo}', \App\Livewire\Demos\Edit::class)->name('demos.edit');
    Route::get('/cuts/listener/show/{demo}', \App\Livewire\Demos\ShowListener::class)->name('demos.listener.show');
});

Route::middleware(['auth', 'verified', 'setlocale', 'tns'])->group(function() {
    Route::get('/project', \App\Livewire\Songs\Index::class)->name('songs.index');
    Route::get('/project/create', \App\Livewire\Songs\Create::class)->name('songs.create');
    Route::get('/project/show/{song}', \App\Livewire\Songs\Show::class)->name('songs.show')->middleware(SongAccessible::class);
    Route::get('/project/update/{song}', \App\Livewire\Songs\Edit::class)->name('songs.edit')->middleware(SongAccessible::class);
    Route::get('/project/listener', \App\Livewire\Songs\IndexListener::class)->name('songs.listener.index');
    Route::get('/project/listener/show/{song}', \App\Livewire\Songs\ShowListener::class)->name('songs.listener.show')->middleware(SongReadable::class);
});

Route::middleware(['auth', 'verified', 'setlocale', 'tns'])->group(function() {
    Route::get('/groups', \App\Livewire\Groups\Index::class)->name('groups.index');
    Route::get('/groups/create', \App\Livewire\Groups\Create::class)->name('groups.create');
    Route::get('/groups/show/{group}', \App\Livewire\Groups\Show::class)->name('groups.show')->middleware(GroupAccessible::class);
    Route::get('/groups/update/{group}', \App\Livewire\Groups\Edit::class)->name('groups.edit')->middleware(GroupAccessible::class);
    Route::get('/groups/listener', \App\Livewire\Groups\Index::class)->name('groups.listener.index');
});

// Start Full Calender=================================================================
Route::middleware(['auth', 'verified', 'setlocale', 'tns'])->group(function() {
    Route::get('schedule', \App\Livewire\Schedule\Index::class)->name('schedule.index');
    Route::get('schedule/show', \App\Livewire\Schedule\Show::class)->name('schedule.show');
    Route::get('schedule/create', \App\Livewire\Schedule\Create::class)->name('schedule.create');
    // Route::get('fullcalender', [ScheduleController::class, 'index']);
    Route::get('/events', [ScheduleController::class, 'getEvents']);
    Route::delete('/schedule/delete/{id}', [ScheduleController::class, 'deleteEvent']);
    Route::post('/schedule/{id}', [ScheduleController::class, 'update']);
    Route::post('/schedule/{id}/resize', [ScheduleController::class, 'resize']);
    Route::get('/events/search', [ScheduleController::class, 'search']);

    // Route::post('add-schedule', [ScheduleController::class, 'add'])->name('schedule.add');
    // Route::view('add-schedule', 'livewire.schedule.add');
    // Route::post('create-schedule', [ScheduleController::class, 'create']);
});
// End Full Calender=================================================================


Route::middleware(['auth', 'verified', 'setlocale'])->group(function() {
    Route::get('/tns', [TnsController::class, 'index'])->name('tns.index');
    Route::post('/tnsconsent', [TnsController::class, 'consent'])->name('tns.consent');
});

Route::middleware(['auth', 'verified', 'setlocale', 'tns'])->group(function() {
    Route::get('/inquiry', \App\Livewire\Inquiry\Index::class)->name('inquiry.index');
    Route::get('/cuts/{demo}/play', [DemoController::class, 'play'])->name('demos.play');
    Route::get('/cuts/{demo}/thumbnail', [DemoController::class, 'thumbnail'])->name('demos.thumbnail');
    Route::get('/cuts/{demo}/markers', [DemoController::class, 'exportMarkers'])->name('demos.markers');
    Route::post('/project/{song}/cuts/presign', [VideoUploadController::class, 'presign'])->name('demos.presign');
    Route::post('/project/{song}/cuts/chunk', [VideoUploadController::class, 'chunk'])->name('demos.chunk');
    Route::post('/project/{song}/cuts/complete', [VideoUploadController::class, 'complete'])->name('demos.complete');
});

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index')->middleware('setlocale');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show')->middleware('setlocale');
Route::get('/about', fn () => view('about'))->name('about')->middleware('setlocale');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/tnsshow', [TnsController::class, 'show'])->name('tns.show');

Route::get('/instruction', function () {

    if(session('applocale') == 'en')
    {
        return view('livewire.instruction_en');
    }else{
        return view('livewire.instruction');
    }
})->name('instruction');

Route::get('/privacypolicy', function () {
    return view('livewire.privacypolicy');
})->name('privacypolicy');

$sendPublicInquiry = function (Request $request, string $redirectRoute) {
    $validated = $request->validate([
        'email' => ['required', 'email', 'max:255'],
        'subject' => ['required', 'string', 'max:255'],
        'body' => ['required', 'string', 'max:5000'],
    ]);

    $body = $validated['email'] . ' - ' . $validated['body'];
    Mail::to(config('app.admin_email'))->queue(new SendToGroup($body, $validated['subject']));

    return redirect()->route($redirectRoute)->with('message', '送信が完了しました。');
};

Route::post('/privacypolicysendmail', fn (Request $request) => $sendPublicInquiry($request, 'privacypolicy'))
    ->name('privacypolicy.sendmail')
    ->middleware('throttle:5,1');

Route::get('/inquiryNoAuth', function() {
        return view('livewire.inquiryNoAuth');
})->name('inquiryNoAuth')->middleware('setlocale');

Route::post('/inquiryNoAuthsendmail', fn (Request $request) => $sendPublicInquiry($request, 'inquiryNoAuth'))
    ->name('inquiryNoAuth.sendmail')
    ->middleware('throttle:5,1');

Route::get('/adminuserlist', function(){
    $users = User::get();
    // dd($users);
    return view('livewire.admin.userList', compact('users'));
})->name('admin')->middleware(['auth', 'verified', 'tns', AdminAccessible::class]);

Route::get('/changeToEN', function (\Illuminate\Http\Request $request) {
    App::setLocale('en');
    Session::put('applocale', 'en');
    if ($request->boolean('back')) {
        return redirect()->back(fallback: route('home'));
    }

    return redirect()->route('home');
})->name('changeToEN');

Route::get('/changeToJA', function (\Illuminate\Http\Request $request) {
    App::setLocale('ja');
    Session::put('applocale', 'ja');
    if ($request->boolean('back')) {
        return redirect()->back(fallback: route('home'));
    }

    return redirect()->route('home');
})->name('changeToJA');

require __DIR__.'/auth.php';
