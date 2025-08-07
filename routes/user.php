
<?php

use illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\ProfileController;

Route::group(['prefix'=>'user','middleware'=>'userMiddleware'],function(){

 Route::get('home',[UserController::class,'home'])->name('user#homePage');

     Route::group(['prefix'=>'profile'],function(){
        Route::get('edit',[ProfileController::class,'editProfile'])->name('userProfile#edit');
        Route::post('update',[ProfileController::class,'updateProfile'])->name('userProfile#update');

       Route::get('change/password',[ProfileController::class,'changePasswordPage'])->name('userProfile#changePasswordPage');
       Route::post('change/password',[ProfileController::class,'changePassword'])->name('userProfile#changePassword');

      });

    Route::get('product/details/{id}',[UserController::class,'productDetails'])->name('user#productDetails');

    Route::post('comment',[UserController::class,'comment'])->name('user#comment');
    Route::get('comment/delete/{id}',[UserController::class,'commentDelete'])->name('user#commentDelete');

    Route::post('rating',[UserController::class,'rating'])->name('user#rating');

    Route::get('contactPage',[UserController::class,'contactPage'])->name('user#contactPage');
    Route::post('contactPage',[UserController::class,'contact'])->name('user#contact');

    Route::get('cart',[UserController::class,'cart'])->name('user#cart');
    Route::post('addToCart',[UserController::class,'addToCart'])->name('user#addToCart');
     Route::get('cartDelete',[UserController::class,'cartDelete'])->name('user#cartDelete');
     Route::get('paymentPage',[UserController::class,'paymentPage'])->name('user#paymentPage');
     Route::get('tempStorage',[UserController::class,'tempStorage'])->name('user#tempStorage');

     Route::post('order',[UserController::class,'order'])->name('user#order');

     Route::get('orderList',[UserController::class,'orderList'])->name('user#orderList');


});



