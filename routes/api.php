<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;

Route::middleware(['web'])->group(function (){	
	Route::post('/trading-league-login', [LoginController::class, 'tradingLeagueLoginFunc']);
	Route::post('/trading-league-logout', [LoginController::class, 'tradingLeagueLogoutFunc']);
	Route::get('/trading-league-user-session', [LoginController::class, 'tradingLeagueUserSessionFunc']);
});
