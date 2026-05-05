<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\SlideController;

// Home - list all presentations
Route::get('/', [PresentationController::class, 'index'])->name('home');

// Presentations
Route::post('/presentations/upload', [PresentationController::class, 'upload'])->name('presentations.upload');
Route::get('/presentations/{presentation}', [PresentationController::class, 'view'])->name('slides.view');
Route::delete('/presentations/{presentation}', [PresentationController::class, 'destroy'])->name('presentations.destroy');
Route::post('/presentations/{presentation}/slide-count', [PresentationController::class, 'updateSlideCount'])->name('presentations.slide-count');

// Notes (AJAX)
Route::post('/presentations/{presentation}/notes', [NoteController::class, 'save'])->name('notes.save');
Route::get('/presentations/{presentation}/notes/{slideNumber}', [NoteController::class, 'get'])->name('notes.get');
Route::get('/presentations/{presentation}/notes/search', [NoteController::class, 'search'])->name('notes.search');
Route::get('/presentations/{presentation}/export-notes', [NoteController::class, 'exportPdf'])->name('notes.export');

// Slides (AJAX)
Route::post('/presentations/{presentation}/slides/{slideNumber}/bookmark', [SlideController::class, 'toggleBookmark'])->name('slides.bookmark');
Route::post('/presentations/{presentation}/slides/{slideNumber}/label', [SlideController::class, 'addLabel'])->name('slides.label');
Route::delete('/labels/{label}', [SlideController::class, 'removeLabel'])->name('slides.label.remove');
Route::get('/presentations/{presentation}/slides/{slideNumber}', [SlideController::class, 'getSlideData'])->name('slides.data');
Route::post('/presentations/{presentation}/reorder', [SlideController::class, 'reorder'])->name('slides.reorder');
