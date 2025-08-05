<?php

namespace App\Http\Controllers\Downloader;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Models\DownloaderAnalyzer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\Crypt;


class VideoDownloader extends Controller
{
    public function VideoState($user_ip, $platform_name, $video_url, $is_success)
    {

        $downloaderAnalyzer = new DownloaderAnalyzer();
        $downloaderAnalyzer->user_ip = $user_ip ?? null;
        $downloaderAnalyzer->platform_name = $platform_name ?? null;
        $downloaderAnalyzer->video_url = $video_url ?? null;
        $downloaderAnalyzer->is_success = $is_success ?? null;
        $downloaderAnalyzer->save();
    }

    public function checkToken($token)
    {
        try {
            $payload = json_decode(Crypt::decryptString($token), true);

            // Optional: Check expiry
            if (now()->timestamp - $payload['timestamp'] > 60) {
                return 403;
            }

            return 200;
        } catch (\Exception $e) {
            return 403;
        }
    }


    public function platform_finder($url)
    {
        if (strpos($url, 'https://www.facebook.com/') !== false || strpos($url, 'https://m.facebook.com') !== false  || strpos($url, 'https://fb.watch') !== false) {
            return 'fb';
        } elseif (strpos($url, 'https://www.tiktok.com/') !== false || strpos($url, 'https://vt.tiktok.com/') !== false) {
            return 'tiktok';
        } elseif (strpos($url, 'https://www.instagram.com/') !== false) {
            return 'insta';
        } else {
            return 'fb';
        }

        return null;
    }

    public function VideoDownloader(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'secure_token' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validation failed: secure_token is required'], 422);
        }

        $tokenCheck = $this->checkToken($request->secure_token);

        if ($tokenCheck !== 200) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired secure token'], 403);
        }

        if (!$request->has('url')) {
            return response()->json(['status' => 'error', 'message' => 'No URL provided'], 400);
        }
        $platform = $this->platform_finder($request->url);

        if ($platform === null) {
            return response()->json(['status' => 'error', 'message' => 'Invalid Facebook URL'], 400);
        }

        $client = new Client();

        try {

            $response = $client->post('https://downloaderapi.appsqueezechatbot.site/api/download', [
                'form_params' => [
                    'url' => $request->url,
                    'platform' => $platform,
                ],
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);
            if ($responseBody['data']['media'] == null) {
                $this->VideoState(
                    $request->ip(),
                    $platform,
                    $request->url,
                    false
                );
            } else {
                $this->VideoState(
                    $request->ip(),
                    $platform,
                    $request->url,
                    true
                );
            }

            return response()->json(['status' => 'success', 'message' => 'URL received', 'data' => $responseBody], 200);
        } catch (\Exception $e) {
            $this->VideoState(
                $request->ip(),
                $platform,
                $request->url,
                false
            );
            return response()->json(['status' => 'error', 'message' => $e->getMessage(), 'platform' => $platform], 500);
        }
    }
}
