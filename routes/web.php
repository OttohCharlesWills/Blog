<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Blogger\BloggerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\Blogger\BloggerDashboardController;
use App\Http\Controllers\Admin\Activity;
use App\Http\Controllers\PublicBlogController;
use App\Http\Controllers\BlogCommentController;
use App\Http\Controllers\Blogger\BloggerGuidelinesController;
use App\Http\Controllers\CommentController;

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

Route::get('/', [BlogsController::class, 'blogsforwelcome'])->name('welcome');
// Route::get('/', [BlogsController::class, 'categoriesForWelcome'])->name('welcome');

Auth::routes(['verify' => true]);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/home', [BloggerDashboardController::class, 'dashboard'])->name('home');
});

Route::get('/blog', [PublicBlogController::class, 'index'])->name('blog.index');


// ROUTES FOR GOOGLE CONTROLLER

Route::get('login/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('login/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::post('/editor/upload', [\App\Http\Controllers\EditorImageController::class, 'store'])
    ->middleware(['auth', 'throttle:30,1'])
    ->name('editor.upload');

// ROUTE FOR SUBSCRIBE AND AUTOSAVE
Route::post('/subscribe', function (\Illuminate\Http\Request $request) {
    $data = $request->validate(['email' => 'required|email|max:255']);
    $s = \App\Models\Subscriber::firstOrCreate($data);
    if (!$s->confirmed_at) {
        rescue(fn () => \Illuminate\Support\Facades\Mail::to($s->email)->send(new \App\Mail\NoticeMail(
            'Confirm your subscription', 'Click below to get new guides by email.',
            \Illuminate\Support\Facades\URL::signedRoute('subscribe.confirm', $s->id), 'Confirm')));
    }
    return back()->with('subscribed', 'Check your email to confirm.');
})->middleware('throttle:3,1')->name('subscribe');

Route::get('/subscribe/confirm/{subscriber}', function (\App\Models\Subscriber $subscriber) {
    $subscriber->update(['confirmed_at' => now()]);
    return 'Subscribed. Thank you!';
})->middleware('signed')->name('subscribe.confirm');

Route::get('/unsubscribe/{subscriber}', function (\App\Models\Subscriber $subscriber) {
    $subscriber->delete();
    return 'You have been unsubscribed.';
})->middleware('signed')->name('unsubscribe'); 

//ROUTE FOR ADMIN DASHBOARD

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');
    });

Route::get('/about', function () {
    return view('about', [
        'topic' => '',
        'q' => '',
        'topics' => '',
        'blogs' => '',
        'popular' => '',
    ]);
})->name('about');

Route::get('/topics', function () {
    $topics = \App\Models\Blog::with('user')
        ->where('status', 'published')
        ->latest('published_at')
        ->get(['id', 'user_id', 'title', 'slug', 'focus', 'cover_image', 'time_read', 'published_at'])
        ->groupBy(fn ($blog) => $blog->topic)
        ->sortKeys();

    return view('topic', compact('topics'));
})->name('topics');



// ROUTE FOR ADMIN BLOG

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
        Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
        Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
        Route::get('/blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
        Route::put('/blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
        Route::get('/blogs/pending', [AdminBlogController::class, 'pending'])->name('blogs.pending');
        Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');
        Route::post('/blogs/{blog}/approve', [AdminBlogController::class, 'approve'])->name('blogs.approve');

        Route::get('/blogs/{blog}/revoke', [AdminBlogController::class, 'revokeForm'])->name('blogs.revoke');
        Route::post('/blogs/{blog}/revoke', [AdminBlogController::class, 'revokeSend'])->name('blogs.revoke.send');
        Route::put('/blogs/{blog}/pending', [AdminBlogController::class, 'moveToPending'])->name('blogs.move-pending');

        Route::patch('/{blog}/feature', [AdminBlogController::class, 'feature'])->name('blogs.feature');
        Route::patch('/{blog}/unfeature', [AdminBlogController::class, 'unfeature'])->name('blogs.unfeature');
        Route::get('/view/{blog}', [AdminBlogController::class, 'show'])->name('blogs.show');
    });

Route::prefix('blogger')->name('blogger.')->group(function () {
    Route::get('/blog', [BloggerController::class, 'index'])->name('bloggers.index');
    Route::get('/blog/create', [BloggerController::class, 'create'])->name('bloggers.create');
    Route::post('/blogs', [BloggerController::class, 'store'])->name('bloggers.store');
    Route::get('/blogs/{blog}/edit', [BloggerController::class, 'edit'])->name('bloggers.edit');
    Route::put('/blogs/{blog}', [BloggerController::class, 'update'])->name('bloggers.update');
    Route::delete('/blogs/{blog}', [BloggerController::class, 'destroy'])->name('bloggers.destroy');
    Route::get('blogs/pending', [BloggerController::class, 'pending'])->name('bloggers.pending');
});



// ROUTES FOR VIEW BLOGGERS ACCOUNTS
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])
            ->name('users.toggle');

        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('users.destroy');
});


// ROUTES FOR ADMIN BLOGS

// Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {


//         Route::post('/blogs/{blog}/approve', [AdminBlogController::class, 'approve'])->name('blogs.approve');

//         Route::post('/blogs/{blog}/revoke', [AdminBlogController::class, 'revoke'])->name('blogs.revoke');
// });

// ROUTES FOR ADMIN DASHBOARD

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
        Route::get('/activities/latest', [AdminDashboardController::class, 'latestActivities'])
            ->name('activities.latest');
    });




    // ROUTES FOR PROFILE PICTURE AND CHANGE OF NAME

    Route::middleware(['auth'])->group(function () {

        // BLOGGER
        Route::view('/blogger/profile', 'bloggers.profile.account')->name('bloggers.profile.account');
        Route::post('/blogger/profile/account', [ProfileController::class, 'updateAccount'])->name('blogger.profile.account');
        Route::post('/blogger/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('blogger.profile.avatar');
        Route::delete('/profile/delete', [ProfileController::class, 'deleteProfile'])->name('profile.delete');

        // ADMIN
        Route::view('/admin/profile', 'admin.profile.account')->name('admin.profile.account');
        Route::view('/admin/password', 'admin.changeofpassword.dob')->name('admin.changeofpassword.dob');
        Route::view('/blogger/password', 'bloggers.changeofpassword.dob')->name('bloggers.changeofpassword.dob');
        
        Route::post('/admin/profile/account', [ProfileController::class, 'updateAccount'])->name('admin.profile.update');
        Route::post('/admin/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('admin.profile.avatar');

    });

    // ROUTES FOR SETTINGS

    Route::view('admin/settings', 'admin.settings.settings')->name('admin.settings.settings');
    Route::view('blogger/settings', 'bloggers.settings.settings')->name('bloggers.settings.settings');

Route::post('/profile/focus', [ProfileController::class, 'updateFocus'])
    ->name('blogger.profile.focus');

// BLOGGERS GUIDELINES

Route::get('/blogger/guidelines', [BloggerGuidelinesController::class, 'index'])->name('blogger.guidelines.guidelines');


// Public single-blog page (uses the blog's slug in the URL)
Route::get('/blog/{blog:slug}', [PublicBlogController::class, 'show'])->name('blog.show');

// Comments: only logged-in users can post or delete
Route::middleware('auth')->group(function () {
    Route::post('/blog/{blog:slug}/comments', [BlogCommentController::class, 'store'])
        ->middleware('throttle:10,1')   // max 10 comments per minute per user
        ->name('blog.comments.store');

    Route::delete('/comments/{comment}', [BlogCommentController::class, 'destroy'])
        ->name('comments.destroy');
});


Route::get('/comments/{blog}/google', [CommentController::class, 'login'])->name('comments.login');
Route::get('/auth/google/callback', [CommentController::class, 'callback']);
Route::post('/comments/{blog}', [CommentController::class, 'store'])
    ->middleware('throttle:5,1')->name('comments.store');
Route::post('/comments-signout', [CommentController::class, 'forget'])->name('comments.forget');

// Admin
Route::middleware('auth')->prefix('admin/comments')->group(function () {
    Route::get('/', [CommentController::class, 'adminIndex'])->name('admin.comments');
    Route::post('/all', [CommentController::class, 'adminToggleAll'])->name('admin.comments.all');
    Route::post('/{blog}/toggle', [CommentController::class, 'adminToggle'])->name('admin.comments.toggle');
    Route::delete('/{comment}', [CommentController::class, 'adminDestroy'])->name('admin.comments.remove');
});

// Blogger
Route::middleware('auth')->prefix('blogger/comments')->group(function () {
    Route::get('/', [CommentController::class, 'bloggerIndex'])->name('blogger.comments');
    Route::post('/all', [CommentController::class, 'bloggerToggleAll'])->name('blogger.comments.all');
    Route::post('/{blog}/toggle', [CommentController::class, 'bloggerToggle'])->name('blogger.comments.toggle');
    Route::delete('/{comment}', [CommentController::class, 'bloggerDestroy'])->name('blogger.comments.remove');
});