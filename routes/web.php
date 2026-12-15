<?php

use App\Http\Controllers\Admin\ChunkedVideoUploadController;
use App\Http\Controllers\TvPortalController;
use Illuminate\Support\Facades\Route;

// Chunked Video Upload (Mendukung hingga 1 GB tanpa terkendala batas 2MB/8MB php.ini)
Route::post('/admin/upload-video-chunk', [ChunkedVideoUploadController::class, 'upload'])
    ->middleware(['auth'])
    ->name('admin.upload-video-chunk');

Route::get('/', [TvPortalController::class, 'home'])->name('home');
Route::get('/live', [TvPortalController::class, 'live'])->name('live');

// Detik News & Categories
Route::get('/berita', [TvPortalController::class, 'newsIndex'])->name('news.index');
Route::get('/kategori/{categorySlug}', [TvPortalController::class, 'newsIndex'])->name('news.category');
Route::get('/berita/{slug}', [TvPortalController::class, 'newsShow'])->name('news.show');

// Program TV & Jadwal Siaran 24 Jam (WIT)
Route::get('/program-tv', [TvPortalController::class, 'programsIndex'])->name('programs.index');
Route::get('/program/{slug}', [TvPortalController::class, 'programShow'])->name('programs.show');
Route::get('/ruang-produksi', [TvPortalController::class, 'productionRoom'])->name('production.room');
Route::post('/ruang-produksi/login', [TvPortalController::class, 'productionLogin'])->middleware('throttle:10,1')->name('production.login');
Route::post('/ruang-produksi/logout', [TvPortalController::class, 'productionLogout'])->name('production.logout');
Route::get('/ruang-produksi/tts', [TvPortalController::class, 'productionTts'])->name('production.tts');
Route::post('/ruang-produksi/voice-clone', [TvPortalController::class, 'productionVoiceCloneStore'])->middleware('throttle:15,1')->name('production.voice-clone.store');
Route::delete('/ruang-produksi/voice-clone/{voiceId}', [TvPortalController::class, 'productionVoiceCloneDestroy'])->name('production.voice-clone.destroy');
Route::post('/ruang-produksi/ai/generate', [TvPortalController::class, 'productionAiGenerate'])->middleware('throttle:12,1')->name('production.ai.generate');
Route::get('/ruang-produksi/ai/status', [TvPortalController::class, 'productionAiStatus'])->name('production.ai.status');
Route::get('/jadwal-siaran', [TvPortalController::class, 'schedule'])->name('schedule');

// Video Tayangan Ulang (VOD)
Route::get('/video', [TvPortalController::class, 'videosIndex'])->name('videos.index');
Route::get('/video/{slug}', [TvPortalController::class, 'videoShow'])->name('videos.show');

// Tentang Kami & Kontak Redaksi
Route::get('/tentang-kami', [TvPortalController::class, 'about'])->name('about');
Route::get('/kontak', [TvPortalController::class, 'contact'])->name('contact');
Route::post('/kontak', [TvPortalController::class, 'storeContact'])->name('contact.store');
