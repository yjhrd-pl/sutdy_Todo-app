<?php

use App\Models\Post;
use Inertia\Inertia;

Route::get('/', function () {
    $posts = Post::all();
    return Inertia::render('Welcome', [
        'posts' => $posts,
    ]);
});



Route::get(
        '/post/{post}',
        [PostController::class, 'Detail']
)->name('post.Detail');



use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\OpenaiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostImageController;
use App\Models\User;

/*
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redis;
*/

/*
Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello World!';
});


Route::get('/user/{id}',User::class.'@getUserById');
*/

    Route::get('/posts', // http://localhost:81/posts
    [PostController::class, 'index']
    )->name('posts.index');

    Route::get('/post/create',
        [PostController::class, 'create']
    );

    Route::post('/post/create',
        [PostController::class, 'store']
    )->name('post.store');

    Route::get(
        '/post/{post}',
        [PostController::class, 'show']
    )->name('post.show');

    Route::get(
        '/post/edit/{post}',
        [PostController::class, 'edit']
    )->name('post.edit');

    Route::post(
        '/post/update',
        [PostController::class, 'update']
    )->name('post.update');

    Route::post(
        '/post/delete/{post}',
        [PostController::class, 'destroy']
    )->name('post.delete');    



    
//  Route::get('/posts/redirect', 
//    [PostController::class, 'indexRedirect']);
//   
//  Route::get('/posts2', // http://localhost:81/posts2
//  RoutePostController::class, 'index2']);
//  Route::get('/posts3',
//  Route[PostController::class, 'indexNormalSql']);
//  Route::post('/posts',
//  RoutePostController::class, 'store']);
//  Route::post('/posts/create/bulk',  [PostController::class, 'createBulkPostWithNormalSql']);
//  Route::post('/posts/create/normalsql',  [PostController::class, 'createPostWithNormalSql']);
//  Route::post('/posts/update/normalsql',  [PostController::class, 'updatePostWithNormalSql']);
//  Route::post('/posts/delete/normalsql',  [PostController::class, 'deletePostWithNormalSql']);
//  Route::get('/posts/show/querybuilder',  [PostController::class, 'getPostWithQueryBuilder']);
//  Route::post('/posts/update/querybuilder',  [PostController::class, 'updatePostWithQueryBuilder']);
//  Route::post('/posts/delete/querybuilder',  [PostController::class, 'deletePostWithquerybuilder']);
//  Route::get('/posts/show/querybuilder/filter',  [PostController::class, 'getPostWithQueryBuilderByFilter']);
//  Route::get('/posts/show/querybuilder/count',  [PostController::class, 'getCountPosts']);
//  Route::get('/posts/show/querybuilder/join',  [PostController::class, 'getPostAndUserWithQueryBuilder']);
//  Route::get('/posts/show/querybuilder/where',  [PostController::class, 'getPostWithQueryBuilderBySubQuery']);
//  Route::get('/posts/show/eloquent',  [PostController::class, 'getPostWithEloquent']);
//  Route::get('/posts/show/eloquent/{id}',  [PostController::class, 'getPostWithEloquentById']);
//  Route::post('/posts/create/eloquent',  [PostController::class, 'createPostWithEloquent']);
//  Rout::post('/posts/update/eloquent',  [PostController::class, 'updatePostWithEloquent']);
//  Rout::post('/posts/delete/eloquent/{id}',  [PostController::class, 'deletePostWithEloquent']);
//  Route::get('/posts/trashed',  [PostController::class, 'getPostWithEloquentTrashed']);
//  

