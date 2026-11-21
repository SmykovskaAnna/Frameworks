
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExhibitController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ExhibitionExhibitController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['jwt'])->group(function () {
    foreach (['exhibits' => ExhibitController::class, 'exhibitions' => ExhibitionController::class,
        'visitors' => VisitorController::class, 'tickets' => TicketController::class,
        'exhibition-exhibits' => ExhibitionExhibitController::class] as $uri => $controller) {
        Route::resource($uri, $controller)->only(['index', 'show']);
        Route::resource($uri, $controller)->only(['create', 'store', 'edit', 'update'])->middleware('role:Manager');
        Route::resource($uri, $controller)->only(['destroy'])->middleware('role:Admin');
    }
});
