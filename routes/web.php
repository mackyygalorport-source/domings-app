<?php
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\EmailOtpController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsController;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\ComposeController;

// Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login',    fn() => view('pages.auth.login'))->name('view.login');
    Route::get('/register', fn() => view('pages.auth.register'))->name('view.register');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login',    [AuthController::class, 'login'])->name('login');
});

// Google Auth (outside guest middleware)
    Route::get('/auth/redirect', [GoogleController::class, 'googleRedirect'])->name('auth.redirect');
    Route::get('/auth/callback', [GoogleController::class, 'googleCallback'])->name('auth.callback');
    Route::get('/mailbox/mail/{composeId}', [ComposeController::class, 'show'])->name('show.mail');
    Route::put('/mailbox/update', [InboxController::class, 'update'])->name('update.mail');
    Route::post('/mailbox/compose', [ComposeController::class, 'store'])->name('compose.mail');


// OTP
Route::get('/otp',          fn() => view('pages.otp.otp'))->name('view.otp');
Route::post('/otp/verify',  [AuthController::class, 'verifyOTP'])->name('otp.verify');
Route::post('/otp/resend',  [AuthController::class, 'resendOTP'])->name('otp.resend');

// OTP Email
Route::post('/otp/email/send',   [EmailOtpController::class, 'send']);
Route::post('/otp/email/verify', [EmailOtpController::class, 'verify']);


// Root redirect
Route::get('/', fn() => redirect()->route('view.login'));

// routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/mailbox/{section?}', [InboxController::class, 'index'])->name('view.mailbox');
    Route::get('/mail/{composeId}', [ComposeController::class, 'show'])->name('show.mail');
    Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

    Route::patch('/mailbox/update', [InboxController::class, 'update'])->name('update.mail');

    // Chatbot route
    Route::get('/chatbot',  fn() => view('pages.mailbox.chatbot'))->name('view.chatbot');
    Route::post('/chatbot', [ChatbotController::class, 'message'])
         ->name('chatbot.send')
         ->middleware('throttle:10,1');
    
    Route::post('/compose', [ComposeController::class, 'store'])->name('compose.mail');

    Route::post('/otp/phone/verify', [SmsController::class, 'verifyPhone'])->name('otp.phone.verify');
    Route::post('/otp/phone/send', [SmsController::class, 'sendSms'])->name('otp.phone.send');
    Route::get('/otp/phone/cancel', function () {
        session()->forget(['otp_target', 'otp:'.session('otp_target')]);
        return redirect()->route('view.mailbox')->with('success', 'Phone verification cancelled.');
    })->name('otp.phone.cancel');
  });



