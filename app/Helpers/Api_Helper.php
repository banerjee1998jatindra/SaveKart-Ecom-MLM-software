<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

/**
 * Global API call helper
 */
if (!function_exists('callExternalApi')) {
    function callExternalApi($endPoint, $method, $data=[])
    {
        
        $username = config('app.shipway_username');
        $password = config('app.shipway_password');

        $basicAuth = base64_encode($username . ':' . $password);

        $headers = [
            "Authorization: Basic $basicAuth",
            'Content-Type: application/json',
        ];

        $apiUrl = config('app.shipway_base_url') . $endPoint;
        $body = json_encode($data);
        
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method, // GET, POST, PUT, DELETE
            CURLOPT_HTTPHEADER => $headers,
        ]);

        // Only set body if method is POST, PUT, PATCH
        if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);

        return $response; 

    }
}