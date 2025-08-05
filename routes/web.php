<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Middleware\cacheClear;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\LoggedInCheck;
use App\Http\Controllers\PagePermisson;
use App\Http\Controllers\Admin\AdminManage;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Middleware\PagePermissionMiddleware;
use App\Http\Controllers\Downloader\VideoDownloader;
use App\Http\Middleware\CloudflareCaptchaMiddleware;
use App\Http\Controllers\Downloader\TiktokDownloader;
use App\Http\Controllers\Downloader\FacebookDonwloader;
use App\Http\Controllers\Downloader\InstagramDonwloader;
use App\Http\Controllers\StateManeger\VisitorAnalyzer as VisitorAnalyzerController;



Route::post('/get-secure-token', function () {
    $data = [
        'ip' => request()->ip(),
        'timestamp' => now()->timestamp,
    ];
    $token = Crypt::encryptString(json_encode($data));
    return response()->json(['token' => $token]);
});


Route::post('/verify-secure-token', function (Request $request) {
    try {
        $payload = json_decode(Crypt::decryptString($request->token), true);
        // Optional: Check expiry
        if (now()->timestamp - $payload['timestamp'] > 6) {
            return response()->json(['error' => 'Token expired'], 403);
        }

        // Process URL
        $url = $request->url;
        return response()->json(['status' => 'OK', 'original_url' => $url]);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Invalid token'], 403);
    }
});

Route::post('/verify-captcha', function (Illuminate\Http\Request $request) {
    $response = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
        'secret' => env('CF_TURNSTILE_SECRET_KEY'),
        'response' => $request->input('cf-turnstile-response'),
        'remoteip' => $request->ip(),
    ]);

    if ($response->json('success')) {
        session(['captcha_passed' => true]);
        return redirect()->to($request->input('endpoint'))->with('success', 'CAPTCHA verification successful.');
    }

    return back()->withErrors(['captcha' => 'CAPTCHA verification failed.']);
})->name('captcha.verify');




Route::get('ad_reg', function () {
    $email  = "admin@gmail.com";
    $first_name = "admin";
    $last_name = "admin";
    $pass = "admin123";
    $pass = Hash::make($pass);
    $ad = new \App\Models\User();
    $ad->email = $email;
    $ad->first_name = $first_name;
    $ad->last_name = $last_name;
    $ad->phone = "1234567890";
    $ad->country = "Pakistan";
    $ad->city = "Multan";
    $ad->address = "Model Town B Block H#215 Multan";
    $ad->postal_code = "60000";
    $ad->password = $pass;
    $ad->save();
    return "Admin Created";
});
Route::get('/testing', function () {
    session()->forget('captcha_passed');
    return "Session cleared for testing.";
});
// Route::fallback(function () {
//     return redirect('/');
// });





//Route::middleware([CloudflareCaptchaMiddleware::class])->group((function () {}));

Route::get('/', [VisitorAnalyzerController::class, 'index']);
Route::middleware([PagePermissionMiddleware::class])->group((function () {
    Route::prefix('downloader')->group(function () {

        // Universal Downloader
        Route::post('universal-downloader', [VideoDownloader::class, 'VideoDownloader']);

        // Tiktok Downloader
        Route::post('tiktok-downloader', [TiktokDownloader::class, 'TiktokVideoDownloader']);

        // Instagram Downloader
        Route::post('instagram-downloader', [InstagramDonwloader::class, 'InstagramVideoDownloader']);

        // Facebook Downloader
        Route::post('facebook-downloader', [FacebookDonwloader::class, 'FacebookVideoDownloader']);

        Route::get('instagram', function () {
            return view('main.instagram');
        });

        Route::get('youtube', function () {
            return view('main.youtube');
        });

        Route::get('facebook', function () {
            return view('main.facebook');
        });

        Route::get('tiktok', function () {
            return view('main.tiktok');
        });


        Route::get('term-condition', function () {
            return view('main.conditon');
        });

        Route::get('privacy-policy', function () {
            return view('main.privacy');
        });

        Route::get('twitter', function () {
            return view('main.twitter');
        });
        Route::get('contact-us', function () {
            return view('main.contact');
        });
    });
}));


Route::get('admin/login', [AuthController::class, 'index']);
Route::post('admin/admin-login', [AuthController::class, 'login']);

//Admin Routes
Route::middleware([cacheClear::class])->group(function () {
    Route::middleware([LoggedInCheck::class])->group(function () {
        Route::prefix('admin')->group(function () {
            Route::get('dashboard', [AdminManage::class, 'index']);

            //Admin Settings
            Route::get('admin-settings', [AdminManage::class, 'adminSettings']);
            Route::post('account-avatar', [AdminManage::class, 'accountAvatar']);
            Route::post('account-info', [AdminManage::class, 'accountSettings']);
            Route::post('account-password-update', [AdminManage::class, 'accountPassword']);

            //Page Permission
            Route::get('page-permission', [PagePermisson::class, 'index']);

            //Logout Route
            Route::get('logout', [AuthController::class, 'logout']);
        });
    });
});


// Website Down message api
Route::get('website-down', function () {

    $data = DB::table('website_down_message')->first('message');
    if ($data) {
        $message = $data->message;
    } else {
        $message = 'This website has been temporarily suspended due to outstanding payments.';
    }

    return response()->json([
        'status' => 'Website Down',
        'code' => 503,
        'message' =>  $message
    ])->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
});
