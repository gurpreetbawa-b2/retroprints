<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\FrontendController; 
use App\Http\Controllers\AdminArchiveStatusController;
use Illuminate\Support\Facades\Artisan;
Route::get('/clear-cache', function () {
  Artisan::call('cache:clear');
  Artisan::call('config:clear');
  Artisan::call('route:clear');
  Artisan::call('view:clear');
  Artisan::call('config:cache');
  return "✅ All caches cleared and config cached again!";
});
    // Route::get('/', function () {
    //     return view('frontEnd.index');
    // }); 
    Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
        // BACKEND ROUTES START HERE

    Route::get('/login', [AdminController::class, 'index'])->name('admin.index');
    Route::post('loggedIn', [AdminController::class, 'login'])->name('admin.login');
    Route::get('logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::group(['middleware' => ['checkAdmin']], function () {

    Route::resource('archive-statuses', AdminArchiveStatusController::class); 
      // Archive listing routes
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('archive.dashboard');   
    Route::get('/getAllArchives', [AdminController::class, 'getAllArchives'])->name('listing.getAllArchives'); 
    Route::get('/thumbnail-view', [AdminController::class, 'thumbnailView'])->name('admin.thumbnailView');
    Route::get('/print-view', [AdminController::class, 'printView'])->name('admin.printView');
    Route::post('/bulk-update-archives', [AdminController::class, 'bulkUpdateArchives'])->name('admin.bulkUpdateArchives');
    Route::get('/getAllCategory', [AdminController::class, 'getAllCategory'])->name('listing.getAllCategory'); 
    Route::get('/getAllShow', [AdminController::class, 'getAllShow'])->name('listing.getAllShow'); 

      // Category crud operations
      Route::get('/category/{id}/edit', [AdminController::class, 'editCategory'])->name('admin.editCategory');
      Route::put('/updateCategory/{id}', [AdminController::class, 'updateCategory'])->name('admin.updateCategory');
      Route::delete('/destroyCategory/{id}', [AdminController::class, 'destroyCategory'])->name('listing.destroyCategory'); 

    // Commnets listing Routes
    Route::get('/comments', [AdminController::class, 'comments'])->name('listing.comments');  
    Route::delete('/destroyComment/{id}', [AdminController::class, 'destroyComment'])->name('admin.destroyComment');
    Route::get('/view-comment/{id}', [AdminController::class, 'showComment'])->name('admin.showComment');
Route::put('/update-comment/{id}', [AdminController::class, 'updateComment'])->name('admin.updateComment');  

   // Routes for SEO or Social Media Page

   Route::get('/soeSocialMedia', [AdminController::class, 'create'])->name('settings.create');
   Route::put('/soeSocialMedia/{id}', [AdminController::class, 'store'])->name('settings.update');
   Route::get('/showsoeSocialMedia', [AdminController::class, 'showSEOSocialMedia'])->name('settings.showSEOSocialMedia');

   // Configuration Routes

   Route::get('/configurations', [AdminController::class, 'configurations'])->name('settings.configurations');
   Route::put('/configurations/{id}', [AdminController::class, 'updateConfigurations'])->name('settings.updateConfigurations');
   Route::get('/showConfigurations', [AdminController::class, 'showConfigurations'])->name('settings.showConfigurations');

   // Custom Queries Routes
   Route::get('/queries/public-domain', [AdminController::class, 'publicDomain'])->name('queries.publicDomain');
   Route::get('/queries/books-print-view', [AdminController::class, 'booksPrintView'])->name('queries.booksPrintView');
   Route::get('/queries/titles-with-no-books', [AdminController::class, 'titlesWithNoBooks'])->name('queries.titlesWithNoBooks');
   Route::get('/queries/missing-data', [AdminController::class, 'missingData'])->name('queries.missingData');
   Route::get('/queries/shows-i-need', [AdminController::class, 'showsINeed'])->name('queries.showsINeed');
   Route::get('/queries/replace-pages', [AdminController::class, 'replacePages'])->name('queries.replacePages');

    // Form routes
    Route::get('/view-category-form', [AdminController::class, 'viewCateoryForm'])->name('admin.viewCateoryForm'); 
    Route::post('/add-categories', [AdminController::class, 'addCategory'])->name('categories.addCategory');
    Route::get('/view-archive-form', [AdminController::class, 'viewArchives'])->name('admin.viewArchives');  
    Route::post('/add-archive', [AdminController::class, 'addArchives'])->name('admin.addArchives');
    
  // archives crud operations
    Route::get('/archive/{id}', [AdminController::class, 'show'])->name('admin.show'); 
    Route::get('/archive/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/archive/{id}', [AdminController::class, 'updateArchives'])->name('admin.update');
    Route::delete('/delete/archive/{id}', [AdminController::class, 'destroy'])->name('admin.archives.destroy');


    // crud operation of show

    Route::get('/view-all-show', [AdminController::class, 'viewShowForm'])->name('admin.viewShowForm'); 
    Route::post('/add-show', [AdminController::class, 'addShow'])->name('admin.addShow');
    Route::get('/editShow/{id}/edit', [AdminController::class, 'editShow'])->name('admin.editShow');
    Route::put('/updateShow/{id}', [AdminController::class, 'updateShow'])->name('admin.updateShow');
    Route::delete('/deleteShow/{id}', [AdminController::class, 'destroyShow'])->name('admin.destroyShow');
    

});

     // FRONTEND ROUTES START HERE
     Route::get('/home', [FrontendController::class, 'archiveList'])->name('frontend.archiveList');  
     Route::get('/retro/coloring-pages', [FrontendController::class, 'ownedBookList'])->name('frontend.ownedBookList');  
     Route::get('/category/{id}', [FrontEndController::class, 'categoryArchives'])->name('category.archives'); 
     Route::get('/detailPage/{id}', [FrontendController::class, 'detailPage'])->name('archive.detailPage');
     Route::post('/comments', [FrontendController::class, 'addComments'])->name('comments.addComments'); 
     Route::get('/search', [FrontendController::class, 'frontEndSearch'])->name('frontend.frontEndSearch');  
     Route::get('/getAllBooks/{id}', [FrontendController::class, 'getAllImages'])->name('frontend.getAllImages');  
     Route::get('/archives', [FrontendController::class, 'index'])->name('frontend.index');
     Route::get('/detailPage/{id}', [FrontendController::class, 'detailPage'])->name('archive.detailPage');
     Route::get('/sample/{archive}/{title}/{image}', [App\Http\Controllers\FrontendController::class, 'showSampleImage'])->where('image', '.*')->name('sample.image');
     Route::get('/retro/about-us', [App\Http\Controllers\FrontendController::class, 'showAboutUs'])->name('frontend.aboutUs');
     Route::get('/retro/contact-us', [App\Http\Controllers\FrontendController::class, 'showContactUs'])->name('frontend.contactUs');
     Route::get('/retro/support-us', [App\Http\Controllers\FrontendController::class, 'showSupportUs'])->name('frontend.SupportUs');
     Route::get('/retro/newest-samples', [App\Http\Controllers\FrontendController::class, 'showNewSample'])->name('frontend.NewSample');
     Route::get('/retro/books-with-pages', [App\Http\Controllers\FrontendController::class, 'BooksWithPages'])->name('frontend.BooksWithPages');
     Route::get('/retro/books-owned', [App\Http\Controllers\FrontendController::class, 'BooksOwned'])->name('frontend.BooksOwned');
     Route::get('/retro/download-books', [App\Http\Controllers\FrontendController::class, 'downloadBooks'])->name('frontend.downloadBooks');
     Route::get('/retro/complete-ebooks', [App\Http\Controllers\FrontendController::class, 'completeEbooks'])->name('frontend.completeEbooks');
    //  Route::get('/retro/{pageName}', [App\Http\Controllers\FrontendController::class, 'showStaticPage'])->name('frontend.staticPage');
     Route::get('/print-image/{archive}/{image}', [App\Http\Controllers\FrontendController::class, 'printImage'])->where('image', '.*')->name('frontend.printImage');
     Route::get('/show/{showId}/archives', [App\Http\Controllers\FrontendController::class, 'showArchivesByShow'])->name('frontend.showArchives');
     Route::post('admin/owned-date', [App\Http\Controllers\AdminController::class, 'setOwnedDate'])->name('admin.setOwnedDate');
     Route::get('admin/add-sample-images/{id}', [App\Http\Controllers\AdminController::class, 'addImages'])->name('admin.addImages');
     Route::post('admin/add-sample-images/{id}', [App\Http\Controllers\AdminController::class, 'updateSampleImages'])->name('admin.updateSampleImages');
     Route::get('admin/delete-sample-image/{imageId}', [App\Http\Controllers\AdminController::class, 'deleteSampleImage'])->name('admin.deleteSampleImage');
     Route::post('admin/set-all-status', [App\Http\Controllers\AdminController::class, 'setAllStatus'])->name('admin.setAllStatus');
     Route::get('/widget/random-archives', [FrontendController::class, 'randomArchivesWidget'])->name('widget.randomArchives');
     

