<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BoardMemberController;
use App\Http\Controllers\Admin\MilestoneController;
use App\Http\Controllers\Admin\HighlightController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AboutRefineController;
use App\Http\Controllers\DepartmentPageController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ContactController;

// Public routes
Route::get('/', fn() => view('home'));
Route::get('/admin/login', [AuthController::class,'showLogin']);
Route::post('/admin/login', [AuthController::class,'login']);
Route::post('/admin/logout', fn() => redirect('/admin/login')->with('success','Logged out'))->name('admin.logout');

Route::get('/about', [AboutController::class,'index']);
Route::get('/about/chairperson-message', [AboutController::class,'chairperson']);
Route::get('/about/vision-mission', [AboutController::class,'vision']);
Route::get('/about/board-of-directors', [AboutController::class,'board']);
Route::get('/about/milestones', [AboutController::class,'milestones']);
Route::get('/about/corporate-governance', [AboutController::class,'governance']);
Route::get('/about/quality-policy', [AboutController::class,'quality']);

Route::get('/chairpersons-message', [AboutRefineController::class,'chairperson']);
Route::get('/our-vision-and-mission', [AboutRefineController::class,'vision']);
Route::get('/board-of-directors', [AboutRefineController::class,'board']);
Route::get('/who-we-are', [AboutRefineController::class,'who']);
Route::get('/our-expertise-and-services', [AboutRefineController::class,'expertise']);
Route::get('/milestones-and-achievements', [AboutRefineController::class,'milestones']);
Route::get('/commitment-to-quality-and-society', [AboutRefineController::class,'quality']);

Route::get('/departments', [DepartmentPageController::class,'index']);
Route::get('/departments/{slug}', [DepartmentPageController::class,'show']);
Route::get('/research-development', fn() => view('departments.research-development'));
Route::get('/quality-control', fn() => view('departments.quality-control'));
Route::get('/quality-assurance', fn() => view('departments.quality-assurance'));
Route::get('/production', fn() => view('departments.production'));
Route::get('/sales-marketing', fn() => view('departments.sales-marketing'));

Route::get('/products', [ProductsController::class,'index']);
Route::get('/products/{slug}', [ProductsController::class,'show']);
Route::get('/product-category/{slug}', [ProductsController::class,'category']);
Route::post('/enquiry', fn() => redirect('/products')->with('status','Enquiry received'));

Route::get('/career', fn() => view('career.index'));

Route::get('/contact', [ContactController::class,'index'])->name('contact.index');
Route::post('/contact', [ContactController::class,'store'])->name('contact.store');

Route::get('/investment-relationship', fn() => view('disclosure.index'));
Route::get('/investment-relationship/blog', fn() => view('disclosure.blog'));
Route::get('/investment-relationship/news', fn() => view('disclosure.news'));
Route::get('/investment-relationship/notice', fn() => view('disclosure.notice'));
Route::get('/investment-relationship/gallery', fn() => view('disclosure.gallery'));
Route::get('/investment-relationship/downloads', fn() => view('disclosure.downloads'));

// Admin routes
Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class,'dashboard'])->name('dashboard');

    // Pages (About)
    Route::resource('pages', PageController::class);
    Route::post('pages/reorder', [PageController::class,'reorder'])->name('pages.reorder');

    // Board Members
    Route::resource('board-members', BoardMemberController::class);
    Route::post('board-members/reorder', [BoardMemberController::class,'reorder'])->name('board-members.reorder');

    // Milestones
    Route::resource('milestones', MilestoneController::class);
    Route::post('milestones/reorder', [MilestoneController::class,'reorder'])->name('milestones.reorder');

    // Highlights (Expertise)
    Route::resource('highlights', HighlightController::class);
    Route::post('highlights/reorder', [HighlightController::class,'reorder'])->name('highlights.reorder');

    // Categories
    Route::resource('categories', CategoryController::class);
    Route::post('categories/reorder', [CategoryController::class,'reorder'])->name('categories.reorder');

    // Products
    Route::resource('products', ProductController::class);
    Route::post('products/reorder', [ProductController::class,'reorder'])->name('products.reorder');

    // Departments
    Route::resource('departments', DepartmentController::class);
    Route::post('departments/reorder', [DepartmentController::class,'reorder'])->name('departments.reorder');

    // Jobs
    Route::resource('jobs', JobController::class);
    Route::post('jobs/reorder', [JobController::class,'reorder'])->name('jobs.reorder');

    // Applications
    Route::resource('applications', ApplicationController::class)->only(['index', 'show', 'update', 'destroy']);

    // Posts (Blog/News/Notices)
    Route::resource('posts', PostController::class);
    Route::post('posts/reorder', [PostController::class,'reorder'])->name('posts.reorder');

    // Downloads
    Route::resource('downloads', DownloadController::class);
    Route::post('downloads/reorder', [DownloadController::class,'reorder'])->name('downloads.reorder');

    // Gallery Albums
    Route::resource('gallery-albums', GalleryAlbumController::class);
    Route::post('gallery-albums/reorder', [GalleryAlbumController::class,'reorder'])->name('gallery-albums.reorder');

    // Gallery Items
    Route::resource('gallery-items', GalleryItemController::class);
    Route::post('gallery-items/reorder', [GalleryItemController::class,'reorder'])->name('gallery-items.reorder');

    // Inquiries
    Route::resource('inquiries', InquiryController::class)->only(['index', 'show', 'update', 'destroy']);

    // Settings
    Route::get('settings', [SettingController::class,'index'])->name('settings.index');
    Route::post('settings', [SettingController::class,'update'])->name('settings.update');
});
