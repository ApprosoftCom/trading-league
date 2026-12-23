<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TradingLeagueController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RestrictedAccessController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\EventsClassesController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Middleware\Auth\AdminMiddleware;

Route::get('/', [LoginController::class, 'index']);
Route::get('/login', [LoginController::class, 'index']);
Route::get('/trading-league', [TradingLeagueController::class, 'index']);

Route::get('/restricted-access', [RestrictedAccessController::class, 'index']);

Route::prefix('admin')->name('admin.')->middleware([AdminMiddleware::class])->group(function(){
	/* Admin Login/Logout Routes */
	Route::get('/login', [LoginController::class, 'index']);
	Route::get('/logout', [LoginController::class, 'tradingLeagueLogoutFunc']);
	
	Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
	
	/* Admin Users Routes */
	Route::group(['prefix' => 'users'], function(){		
		Route::get('/', [UsersController::class, 'getDashboardUsersFunc']);
		Route::get('/add', [UsersController::class, 'addEditDashboardUsersFunc']);
		Route::match(['get','post'], '/edit/{userID}', [UsersController::class, 'addEditDashboardUsersFunc']);
		Route::match(['get','post'], '/delete/{userID}', [UsersController::class, 'deleteDashboardUsersFunc']);
		Route::post('/add-update-user/{userID?}', [UsersController::class, 'addUpdateDashboardUsersFunc'])->name('users.form.add-update-users');
	});	
	
	/* Admin Pages Routes */
	Route::group(['prefix' => 'pages'], function(){		
		Route::get('/', [PagesController::class, 'getDashboardPagesFunc']);
		Route::get('/add', [PagesController::class, 'addEditDashboardPagesFunc']);
		Route::match(['get','post'], '/edit/{pageID}', [PagesController::class, 'addEditDashboardPagesFunc']);
		Route::match(['get','post'], '/delete/{pageID}', [PagesController::class, 'deleteDashboardPagesFunc']);
		Route::post('/add-update-page/{pageID?}', [PagesController::class, 'addUpdateDashboardPagesFunc'])->name('pages.form.add-update-pages');
	});		
	
	/* Admin Event Classes Routes */
	Route::group(['prefix' => 'classes'], function(){		
		Route::get('/', [EventsClassesController::class, 'getDashboardEventsClassesFunc']);
		Route::get('/add', [EventsClassesController::class, 'addEditDashboardClassesFunc']);
		Route::post('/add-update-page/{classID?}', [EventsClassesController::class, 'addUpdateDashboardClassesFunc'])->name('classes.form.add-update-classes');
		
		/* Admin Event Classes Categories Routes */
		Route::group(['prefix' => 'categories'], function(){		
			Route::get('/', [CategoriesController::class, 'getDashboardCategoriesFunc']);
			Route::get('/add', [CategoriesController::class, 'addEditDashboardCategoriesFunc']);
			Route::match(['get','post'], '/edit/{categoryID}', [CategoriesController::class, 'addEditDashboardCategoriesFunc']);
			Route::match(['get','post'], '/delete/{categoryID}', [CategoriesController::class, 'deleteDashboardCategoriesFunc']);
			Route::post('/add-update-category/{categoryID?}', [CategoriesController::class, 'addUpdateDashboardCategoriesFunc'])->name('categories.form.add-update-categories');
		});		
	});
	
	Route::match(['get','post'], '/clear-cache', function(){
		Artisan::call('cache:clear');
		Artisan::call('config:clear');
		Artisan::call('view:clear');
		Artisan::call('storage:link');
		
		return redirect('/admin/dashboard');
	});	
});