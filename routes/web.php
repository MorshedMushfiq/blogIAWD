<?php

use App\Http\Controllers\BackendController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;


// frontend routes

Route::get( '/', [ FrontendController::class, 'index' ] )->name( 'front.page.index' );
Route::get( '/blog', [ FrontendController::class, 'blog' ] )->name( 'front.page.blog' );

// backend routes
Route::prefix("/admin")->group(function(){
    Route::get("/", [BackendController::class, "index"])->name('backend.index');
    Route::get("/create", [BackendController::class, "create"])->name('backend.create');
    Route::post("/create/new", [BackendController::class, "store"])->name('backend.store');
    Route::get("/view/{id}", [BackendController::class, "single"])->name('back.single.post');
    Route::get("/trash", [BackendController::class, "trashPage"])->name('back.trash.page');
    Route::get("/trash/{id}", [BackendController::class, "trash"])->name('back.trash.post');
    Route::get("/restore/{id}", [BackendController::class, "restore"])->name('back.restore.post');
    Route::get("/delete/{id}", [BackendController::class, "destroy"])->name('back.delete.post');
    Route::get("/edit/{id}", [BackendController::class, "edit"])->name('back.edit.post');
    Route::post("/update/{id}", [BackendController::class, "update"])->name('backend.update');
    Route::post("/search", [BackendController::class, "search"])->name('back.search.post');

});
