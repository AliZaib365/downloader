<?php

namespace App\Http\Controllers\StateManeger;

use Illuminate\Http\Request;
use App\Models\PagePermission;
use App\Http\Controllers\Controller;
use Stevebauman\Location\Facades\Location;
use App\Models\VisitorAnalyzer as VisitorAnalyzerModel;
use Illuminate\Support\Facades\Request as FacadesRequest;

class VisitorAnalyzer extends Controller
{
    public function generateRandomIPv4()
    {
        return implode('.', [
            mt_rand(1, 254),
            mt_rand(0, 255),
            mt_rand(0, 255),
            mt_rand(1, 254),
        ]);
    }


    public function generateRandomPublicIPv4()
    {
        do {
            $ip = $this->generateRandomIPv4();
        } while (
            filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false
        );

        return $ip;
    }


    public function getVisitorInfo()
    {
        $userAgent = FacadesRequest::header('User-Agent');
        $userIp =  FacadesRequest::ip(); // FacadesRequest::ip();
        $location = Location::get($userIp);

        if ($location) {
            $locationInfo = "Country: {$location->countryName} : Region: {$location->regionName} : City: {$location->cityName}";
            $latitude = $location->latitude;
            $longitude = $location->longitude;
            $countryCode = $location->countryCode;
            $regionCode = $location->regionCode;
        } else {
            $locationInfo = 'Location could not be determined.';
            $latitude = null;
            $longitude = null;
            $countryCode = null;
            $regionCode = null;
        }

        // Save visitor information to the database
        $visitor = new VisitorAnalyzerModel();
        $visitor->user_agent = $userAgent;
        $visitor->user_ip = $userIp;
        $visitor->country = $location->countryName ?? null;
        $visitor->region = $location->regionName ?? null;
        $visitor->city = $location->cityName ?? null;
        $visitor->latitude = $latitude;
        $visitor->longitude = $longitude;
        $visitor->country_code = $countryCode;
        $visitor->region_code = $regionCode;
        $visitor->save();

        // Return the visitor information as a JSON response
        return response()->json([
            'userAgent' => $userAgent,
            'userIp' => $userIp,
            'location' => $locationInfo,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'countryCode' => $countryCode,
            'regionCode' => $regionCode,
        ]);
    }


    public function index()
    {
        $this->getVisitorInfo();

        return view('main.main');
    }
}
