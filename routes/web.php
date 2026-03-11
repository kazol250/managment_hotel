<?php

use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Backend\FloorController;
use  App\Http\Controllers\Frontend\WelcomeCotroller;
use  App\Http\Controllers\Frontend\HomeController;
use  App\Http\Controllers\Backend\RoomController;
use  App\Http\Controllers\Frontend\MainSliderController;
use  App\Http\Controllers\Backend\RoomBookingHistoryController;
use  App\Http\Controllers\Frontend\HelpDeskController;
use  App\Http\Controllers\Frontend\RelaxPlaceController;
use  App\Http\Controllers\Frontend\LuxuryRoomController;



    Auth::routes();

    Route::get('/',[HomeController::class,'homepage'])->name('home');

    Route::controller(PasswordResetController::class)->group(function () {
    Route::get('send-otp', 'sendOtp')->name('send-otp');
    Route::post('verify-otp', 'checkOtp')->name('verify-otp');
    Route::get('verify-token/{token}', 'validateToken')->name('verify-token');
    Route::post('update-password', 'updatePassword')->name('update-password');

    });


    Route::get('booking-now',[HomeController::class, 'bookingpage'])->name('booking-now.bookingpage');
    Route::get('guest-support',[HomeController::class, 'HelpDesk'])->name('guest-support.HelpDesk');
    Route::get('floor/{id}/rooms', [HomeController::class, 'floorRooms']);


    // Route::get('/', function () {
    //     return view('auth.login');
    // })->name('home');
    //     Route::controller(PasswordResetController::class)->group(function () {
    //     Route::get('send-otp', 'sendOtp')->name('send-otp');
    //     Route::post('verify-otp', 'checkOtp')->name('verify-otp');
    //     Route::get('verify-token/{token}', 'validateToken')->name('verify-token');
    //     Route::post('update-password', 'updatePassword')->name('update-password');
    // });



    Route::post('/admin/room-booking-history/store', [RoomBookingHistoryController::class, 'store'])
    ->name('admin.room-booking-history.store');


    Route::get('divisions', [RoomBookingHistoryController::class, 'getDivisions']);
    Route::get('divisions/{division}/districts', [RoomBookingHistoryController::class, 'getDistrictsByDivision']);
    Route::get('districts/{district}/thanas', [RoomBookingHistoryController::class, 'getThanasByDistrict']);


    Route::get('room-booking-history', [RoomBookingHistoryController::class, 'getroombookinghistory']);
    Route::get('get-room-booking', [RoomBookingHistoryController::class, 'getbookinghistory'])->name('get-room-booking.getbookinghistory');



    Route::get('today-room-booking-history', [RoomBookingHistoryController::class, 'todaygetroombookinghistory']);

    Route::get('today-get-room-booking', [RoomBookingHistoryController::class, 'todaygetbookinghistory'])->name('today-get-room-booking.todaygetbookinghistory');

Route::get('/room-booking/find-guest', [RoomBookingHistoryController::class, 'findGuestByPhone'])
    ->name('room.booking.findGuest');


Route::get('/guest/by-phone/{phone}', [RoomBookingHistoryController::class, 'getGuestByPhone']);


    Route::get('floor', [FloorController::class, 'index'])->name('floor.index');
    Route::post('floors-create', [FloorController::class, 'store'])->name('floors.store');
    Route::get('floors-get', [FloorController::class, 'floorget'])->name('floors-get.floorget');
    Route::post('floors-update/{id}', [FloorController::class, 'update']);
    Route::delete('floors-delete/{id}', [FloorController::class, 'destroy'])->name('floors.delete');
    Route::post('/rooms-store-multiple', [FloorController::class, 'storeMultipleRooms']);
    Route::get('/floors/all', [FloorController::class, 'all']); 


    Route::get('room-list', [RoomController::class, 'index'])->name('room-list.index');
    Route::get('/rooms-get', [RoomController::class, 'getRooms']); 
    Route::get('/rooms/by-floor/{floor}', [RoomController::class, 'roomsByFloor'])->name('roomsByFloor'); 
    Route::post('/room-store', [RoomController::class, 'store']);
    Route::post('/room-update/{room}', [RoomController::class, 'update']);
    Route::delete('/room-delete/{room}', [RoomController::class, 'destroy']);


  



    Route::get('main-slider', [MainSliderController::class, 'index'])->name('main-slider.index');
    Route::get('/main-slider-get', [MainSliderController::class, 'get']);
    Route::post('/main-slider-store', [MainSliderController::class, 'store']);
    Route::post('/main-slider-update/{id}', [MainSliderController::class, 'update']);
    Route::delete('/main-slider-delete/{id}', [MainSliderController::class, 'destroy']);





Route::post('/helpdesk-send', [HelpDeskController::class, 'sendHelpDeskEmail'])
      ->name('helpdesk.send');



Route::get('relax-place', [RelaxPlaceController::class, 'index'])->name('relax-place.index');
Route::post('relax-place-create', [RelaxPlaceController::class, 'store']);
Route::get('relax-place-get', [RelaxPlaceController::class, 'getrelaxplace']);
Route::post('/relax-place-update/{id}', [RelaxPlaceController::class, 'update']);
Route::delete('/relax-place-delete/{id}', [RelaxPlaceController::class, 'destroy']);



Route::get('luxury-room', [LuxuryRoomController::class, 'index'])->name('luxury-room.index');
Route::post('luxury-room-store', [LuxuryRoomController::class, 'store']);
Route::get('luxury-room-get', [LuxuryRoomController::class, 'getluxuryroom'])->name('luxury-room-get.getluxuryroom');
Route::post('luxury-room-update/{id}', [LuxuryRoomController::class, 'update']);
Route::delete('luxury-room-delete/{id}', [LuxuryRoomController::class, 'destroy']);

















    
