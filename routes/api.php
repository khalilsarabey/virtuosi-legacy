<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Connections\Api\ApiBookingController;
use App\Http\Controllers\Connections\Api\ApiSearchController;
use Illuminate\Support\Facades\Route;

//use App\Http\Controllers\Api\V1\Admin\UserApiController;

Route::post('/login', [AuthController::class, 'login']);

Route::group(['prefix' => 'v1', 'as' => 'api.', 'middleware' => ['auth:sanctum']], function () {
    Route::get('heartbeat', function () { return ['status' => 'ok']; });
    Route::get('search/locations', [ApiSearchController::class, 'locations']);
    //Flights
    Route::get('search/flights', [ApiSearchController::class, 'flights']);
    Route::get('flights', [ApiSearchController::class, 'getFlights']);
    Route::get('search/flexible', [ApiSearchController::class, 'flexible']);
    Route::get('search/grid', [ApiSearchController::class, 'grid']);
    //Hotels
    Route::get('search/hotels', [ApiSearchController::class, 'hotels']);
    Route::get('hotel', [ApiSearchController::class, 'getHotelDetails']);
    Route::get('hotel/rooms', [ApiSearchController::class, 'getHotelRooms']);
    //Booking
    Route::get('book', [ApiBookingController::class, 'makeBooking']);
    Route::get('get_booking_update', [ApiBookingController::class, 'getUpdates']);
});
