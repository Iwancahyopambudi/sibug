<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Projects\ProjectController;
use App\Http\Controllers\Projects\ProjectInvitationController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }

    return response()->noContent();
})->name('locale.switch');


/*
|--------------------------------------------------------------------------
| Project Invitation (PUBLIC)
|--------------------------------------------------------------------------
| Link dari email dapat diakses tanpa login
*/

Route::get(
    '/projects/invite/{token}',
    [ProjectInvitationController::class, 'accept']
)->name('projects.invitations.accept');

Route::get(
    '/projects/reject/{token}',
    [ProjectInvitationController::class, 'reject']
)->name('projects.invitations.reject');


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::prefix('profile')
        ->name('profile.')
        ->group(function () {

            Route::get('/', [ProfileController::class, 'edit'])
                ->name('edit');

            Route::patch('/', [ProfileController::class, 'update'])
                ->name('update');

            Route::delete('/', [ProfileController::class, 'destroy'])
                ->name('destroy');
        });


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::view('/admin/users', 'admin.users.index')
            ->name('admin.users.index');

        Route::view('/admin/users/create', 'admin.users.create')
            ->name('admin.users.create');

        Route::view('/settings', 'admin.settings')
            ->name('settings.index');
    });


    /*
    |--------------------------------------------------------------------------
    | PROJECT MANAGER
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:pm')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Projects
        |--------------------------------------------------------------------------
        */

        Route::controller(ProjectController::class)
            ->prefix('projects')
            ->name('projects.')
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/create', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('/{project}', 'show')
                    ->name('show');

                Route::get('/{project}/edit', 'edit')
                    ->name('edit');

                Route::put('/{project}', 'update')
                    ->name('update');

                Route::delete('/{project}', 'destroy')
                    ->name('destroy');
            });


        /*
        |--------------------------------------------------------------------------
        | Send Invitation
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/projects/{project}/send-invitations',
            [ProjectInvitationController::class, 'store']
        )->name('projects.invitations.store');


        /*
        |--------------------------------------------------------------------------
        | Teams
        |--------------------------------------------------------------------------
        */

        Route::view('/teams', 'pm.teams.index')
            ->name('teams.index');

        Route::view('/teams/{team}', 'pm.teams.show')
            ->name('teams.show');


        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::view('/reports', 'pm.reports.index')
            ->name('reports.index');


        /*
        |--------------------------------------------------------------------------
        | Notifications
        |--------------------------------------------------------------------------
        */

        Route::view('/notifications', 'notifications.index')
            ->name('notifications.index');
    });


    /*
    |--------------------------------------------------------------------------
    | Developer
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:dev')->group(function () {

        Route::view('/bugs', 'bugs.index')
            ->name('bugs.index');

        Route::view('/notifications', 'notifications.index')
            ->name('notifications.dev');
    });


    /*
    |--------------------------------------------------------------------------
    | Tester / QA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:tester')->group(function () {

        Route::view('/bugs', 'bugs.index')
            ->name('bugs.tester.index');

        Route::view('/bugs/create', 'bugs.create')
            ->name('bugs.tester.create');

        Route::view('/notifications', 'notifications.index')
            ->name('notifications.tester');
    });
});

require __DIR__ . '/auth.php';