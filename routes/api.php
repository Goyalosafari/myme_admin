<?php
use App\Http\Controllers\Auth\AuthApiController;
use App\Http\Controllers\Auth\RegisterApiController;
use App\Http\Controllers\Auth\OtpApiController;

use App\Http\Controllers\Api\BannerApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CoupenApiController;
use App\Http\Controllers\Api\FavoritesApiController;
use App\Http\Controllers\Api\FoodApiController;
use App\Http\Controllers\PincodeController;
use App\Http\Controllers\Api\RatingsApiController;
use App\Http\Controllers\Api\RecipeApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\OrderBookApiController;
use App\Http\Controllers\Api\TimeslotApiController;
use App\Http\Controllers\Api\WalletApiController;
use App\Http\Controllers\Api\PincodeApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\PaymentApiController;
use App\Http\Controllers\Api\AddressApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('/test-sms', [OrderBookApiController::class, 'smstest'])->middleware('throttle:otp');
Route::post('/order-sms', [OrderBookApiController::class, 'smsorder'])->middleware('throttle:otp');
Route::post('/cancel-sms', [OrderBookApiController::class, 'smscancel'])->middleware('throttle:otp');
///Route::post('/send-otp', [OrderBookApiController::class, 'sendOtp']);

Route::post('/deactivate-user', [UserApiController::class, 'deactivateUser']);


Route::post('/send-otp', [OtpApiController::class, 'sendOtp'])->middleware('throttle:otp');
Route::post('/verify-otp', [OtpApiController::class, 'verifyOtp']);
Route::post('/verify-mobile-otp-token', [OtpApiController::class, 'verifyMobileWidgetOtp']);
Route::post('/send-register-otp', [OtpApiController::class, 'sendRegisterOtp'])->middleware('throttle:otp');
Route::post('/verify-register-otp', [OtpApiController::class, 'verifyRegisterOtp']);
Route::post('/send-login-otp', [OtpApiController::class, 'sendLoginOtp'])->middleware('throttle:otp');
Route::post('/forgot-password-otp', [OtpApiController::class, 'forgotPasswordOtp'])->middleware('throttle:otp');
Route::post('/user/send-email-otp', [OtpApiController::class, 'sendEmailOtp'])->middleware('throttle:otp');
Route::post('/check-user-by-mobile', [UserApiController::class, 'checkUserByMobile']);

Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/forgot-password', [AuthApiController::class, 'forgot'])->name('password.reset');
Route::post('/logout', [AuthApiController::class, 'destroy']);
Route::post('/register', [RegisterApiController::class, 'store']);


///Route::post('/otp-sms', [RegisterApiController::class, 'smsOtp']);

Route::get('/categoryList/{type}', [CategoryApiController::class, 'index']);
Route::get('/bannerList', [BannerApiController::class, 'index']);

//special image link
Route::get('/bannerHome', [BannerApiController::class, 'Banner']);
Route::get('/homeCategory1', [BannerApiController::class, 'CategoryOne']);
Route::get('/homeCategory2', [BannerApiController::class, 'CategoryTwo']);
Route::get('/homeAd', [BannerApiController::class, 'AdOne']);
Route::get('/homeAd1', [BannerApiController::class, 'AdTwo']);

Route::get('/bannerFood1', [BannerApiController::class, 'AdOne']);
Route::get('/bannerFood2', [BannerApiController::class, 'AdTwo']);
Route::get('/bannerGrocery1', [BannerApiController::class, 'AdThree']);
Route::get('/bannerGrocery2', [BannerApiController::class, 'AdFour']);

Route::get('/offerfood1', [FoodApiController::class, 'Homefood1']);
Route::get('/offerfood2', [FoodApiController::class, 'Homefood2']);
Route::get('/offergrocery1', [FoodApiController::class, 'Homefood3']);
Route::get('/offergrocery2', [FoodApiController::class, 'Homefood4']);


Route::get('/coupenList', [CoupenApiController::class, 'index']);
Route::post('/coupenList', [CoupenApiController::class, 'filterCoupen']);

Route::get('/foodList/{type}', [FoodApiController::class, 'index']);
Route::get('/foodListByCategory/{category_id}', [FoodApiController::class, 'foodByCategory']);
Route::get('/foodListByCategoryId/{category_id}', [FoodApiController::class, 'foodByCategoryId']);


#Route::get('/foodListByCategory/{category_id}', [FoodApiController::class, 'foodByCategory']);   // for single category 
#Route::get('/foodListByCategoryId/{category_id}', [FoodApiController::class, 'foodByCategoryId']); //for multiple categoryy

Route::get('/coupenCheck', [CoupenApiController::class, 'checkCoupon']);
Route::get('/coupenUsageCheck', [CoupenApiController::class, 'checkCouponUsage']);
Route::post('/coupenRelease', [CoupenApiController::class, 'releaseCoupon']);

Route::get('/food/{food}', [FoodApiController::class, 'foodDetails']);
Route::get('/timeslots', [TimeslotApiController ::class, 'index']);
Route::post('/timeslotsDate', [TimeslotApiController ::class, 'getTimeSlotByDate']);
// Alias for callers using the hyphenated spelling (e.g. manual/Postman testing) —
// same handler as /timeslots above, kept as the canonical route the app uses.
Route::get('/time-slots', [TimeslotApiController ::class, 'index']);

 Route::post('/cancelOrder', [OrderBookApiController::class, 'cancelOrder']);

 Route::post('/orderBookList', [OrderBookApiController::class, 'orderBookList']);


Route::get('/recipeList', [RecipeApiController::class, 'index']);
Route::get('/recipeList/{food_id}', [RecipeApiController::class, 'recipeByFood']);
Route::get('/recipe/{recipe}', [RecipeApiController::class, 'recipeDetails']);

Route::post('/addToCart', [OrderApiController::class, 'addToCart']);
       Route::post('/updateOrder', [OrderApiController::class, 'updateOrder']);
       
       Route::get('/ordersByUserId', [OrderApiController::class, 'ordersByUserId']);
       
        Route::get('/usercartsum', [OrderApiController::class, 'userCartSum']);
       
        Route::get('/ordersByTimeslot', [OrderApiController::class, 'ordersByTimeslot']); ///for timeslot testing
       
         Route::get('/ordersByOrderId', [OrderApiController::class, 'ordersByOrderId']); ///order details new api
       
    Route::get('/ordersListByUserId', [OrderApiController::class, 'ordersByListUserId']);
        Route::get('/ordersGroupByUserId', [OrderApiController::class, 'ordersByGroupUserId']);
        
    Route::get('/OrderHistory', [OrderBookApiController::class, 'ordersHistory']); //ordersHistoryDetails
        Route::get('/OrdersHistoryDetails', [OrderApiController::class, 'ordersHistoryDetails']);
        
        Route::get('/UserWallet', [OrderBookApiController::class, 'userWallet']); ///wallet sum
    
    Route::post('/createOrderBook', [OrderBookApiController::class, 'createOrderBook']);


    
    Route::post('/cancelOrder', [OrderBookApiController::class, 'cancelOrder']);
        
    Route::get('/cartSumByUserId', [OrderApiController::class, 'cartSumByUserId']);
    Route::get('/gstSumByUserId', [OrderApiController::class, 'gstSumByUserId']);
    
      Route::get('/Userprofile', [UserApiController::class,'userInfo']);
    Route::post('/update-profile', [UserApiController::class,'update']);
    Route::post('/apply-reward-points', [UserApiController::class,'applyRewardPoints']);
    Route::post('/convert-loyalty-points', [UserApiController::class,'convertLoyaltyPoints']);
    Route::post('/redeem-coins', [UserApiController::class, 'redeemCoins']);
    Route::get('/active-conversions', [UserApiController::class, 'activeConversions']);
    Route::post('/user/update-name', [UserApiController::class, 'updateName']);
    Route::post('/user/update-email', [UserApiController::class, 'updateEmail']);
    Route::post('/user/update-password', [UserApiController::class, 'updatePasswordByEmail']);
    // PUT is what the app uses; POST/PATCH accepted too so the add/edit screen can't 405.
    Route::match(['put', 'post', 'patch'], '/user/address', [AddressApiController::class, 'update']);
    Route::delete('/users/address', [AddressApiController::class, 'destroy']);
    Route::post('/rate_food', [RatingsApiController::class, 'rateFood']);

    Route::get('/pincode', [PincodeApiController ::class, 'index']);
Route::post('/pincodeValidation', [PincodeApiController ::class, 'pincodeValidation']);

Route::get('/notifications', [NotificationApiController::class, 'index']);
    Route::get('/filterNotification', [NotificationApiController::class, 'filterNotification']);
    Route::post('/filterNotificationByOrder', [NotificationApiController::class, 'filterNotificationByOrder']);
      Route::post('/ratings', [RatingsApiController::class, 'rate']);
      

    Route::post('/delete-user', [UserApiController::class, 'deactivateUser']);
    
        // Disabled: it set a new password for any mobile number with no login or OTP check.
// Route::post('/pass-user', [UserApiController::class, 'newPassword']);
    
  // Route::post('/createOrderBook', [OrderBookApiController::class, 'createOrderBook']);
//Route::get('/ordersByUserId', [OrderApiController::class, 'ordersByUserId']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/profile', [UserApiController::class,'index']);
   // Route::post('/update-profile', [UserApiController::class,'update']);
    
    Route::post('/addTofavorites', [FavoritesApiController::class, 'addTofavorites']);
    Route::get('/favoritesList', [FavoritesApiController::class, 'favoritesList']);
    Route::delete('/favorites/{favorite_id}', [FavoritesApiController::class, 'remove']);




   // Route::post('/addToCart', [OrderApiController::class, 'addToCart']);
    //Route::post('/createOrderBook', [OrderBookApiController::class, 'createOrderBook']);
    Route::post('/orderBookList', [OrderBookApiController::class, 'orderBookList']);
   // Route::get('/ordersByUserId', [OrderApiController::class, 'ordersByUserId']);
   // Route::get('/ordersListByUserId', [OrderApiController::class, 'ordersByListUserId']);
    Route::put('/updateTimeslot/{orderId}', [OrderApiController::class, 'updateTimeSlot']);
});
Route::get('razorpay-payment', [PaymentApiController::class, 'index'])->name('payment');
Route::post('razorpay-payment', [PaymentApiController::class, 'store'])->name('razorpay.payment.store');

