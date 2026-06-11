<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\FaceSearchController;
use App\Models\Event;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {

    $events = Event::latest()
        ->take(6)
        ->get();

    return view('home', compact('events'));

})->name('home');


// Halaman Find Your Photos untuk peserta
Route::get('/find-photos', function () {

    $events = Event::query()
        ->when(request('search'), function ($query) {

            $query->where('name', 'LIKE', '%' . request('search') . '%')
                  ->orWhere('location', 'LIKE', '%' . request('search') . '%');

        })
        ->latest()
        ->get();

    return view('find-photos', compact('events'));

})->name('find.photos');


// Detail event untuk peserta
// Peserta tidak perlu login
// Bisa cari foto berdasarkan nomor bib
Route::get('/public-event/{event}', function (Event $event) {

    $photos = $event->photos()
        ->when(request('bib'), function ($query) {

            $query->where(
                'bib_number',
                'LIKE',
                '%' . request('bib') . '%'
            );

        })
        ->latest()
        ->get();

    return view(
        'event-show',
        compact('event', 'photos')
    );

})->name('public.event.show');


// Face Search untuk peserta
Route::post(
    '/public-event/{event}/face-search',
    [FaceSearchController::class, 'search']
)->name('face.search');


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // CRUD Event Admin
    Route::resource('events', EventController::class);

    // Upload banyak foto ke event
    Route::post(
        '/events/{event}/upload',
        [PhotoController::class, 'upload']
    )->name('photos.upload');

    // Update nomor bib foto
    Route::patch(
        '/photos/{photo}',
        [PhotoController::class, 'update']
    )->name('photos.update');

    // Hapus foto
    Route::delete(
        '/photos/{photo}',
        [PhotoController::class, 'destroy']
    )->name('photos.destroy');

});


/*
|--------------------------------------------------------------------------
| PROFILE USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';