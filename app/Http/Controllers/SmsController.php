<?php
namespace App\Http\Controllers;
use App\Models\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
class SmsController extends Controller
{
    public function verifyPhone(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $target = Session::get('otp_target');
        $storedOTP = Session::get('otp:'.$target);

        if (! $storedOTP || (string) $request->otp !== (string) $storedOTP) {
            return back()->with(['error' => 'Invalid or expired code.']);
        }

        Phone::firstOrCreate(['phone_number' => $target], [
            'user_id' => Auth::id(),
        ]);

        Session::forget(['otp_target', 'otp:'.$target]);

        return redirect()->route('view.mailbox')->with([
            'success' => 'Phone number verified successfully.',
            'phone_verification' => true,
        ]);
    }

    public function sendSms(Request $request)
    {
        Log::info('[SMS] sendSms() called', [
            'input' => $request->all(),
            'expectsJson' => $request->expectsJson(),
        ]);

        try {
            $validated = $request->validate([
                'phone' => ['required', 'string', 'max:30'],
            ]);

            Log::info('[SMS] Validation passed', ['phone' => $validated['phone']]);

            // Normalize phone number to international format (+639XXXXXXXXX)
            $phone = preg_replace('/[\s\-\(\)]/', '', $validated['phone']);
            if (str_starts_with($phone, '09')) {
                $phone = '+63' . substr($phone, 1);
            } elseif (str_starts_with($phone, '639')) {
                $phone = '+' . $phone;
            }

            Log::info('[SMS] Normalized phone', ['original' => $validated['phone'], 'normalized' => $phone]);

            $otp = random_int(100000, 999999);
            $url = rtrim(config('services.repohive_sms.base_url'), '/') . '/messages';
            $token = config('services.repohive_sms.token');

            Log::info('[SMS] Sending request to SMS API', [
                'url' => $url,
                'token_set' => !empty($token),
                'phone' => $phone,
            ]);

            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(30)
                ->post($url, [
                    'phone' => $phone,
                    'message' => "Your code is {$otp}",
                ]);

            Log::info('[SMS] API response received', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body' => $response->json(),
            ]);

            if ($response->successful()) {
                Session::put('otp_target', $phone);
                Session::put('otp:' . $phone, $otp);
                return back();
            }

            Log::warning('[SMS] API returned non-success status', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send SMS.',
                    'error' => $response->json(),
                ], 500);
            }

            return back()->withInput()->with('sms_error', 'Failed to send OTP. Please try again.');

        } catch (\Throwable $th) {
            Log::error('[SMS] Exception thrown', [
                'message' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine(),
                'trace' => $th->getTraceAsString(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred: ' . $th->getMessage(),
                ], 500);
            }

            return back()->with('error', 'An error occurred while sending OTP: ' . $th->getMessage());
        }
    }
}