<?php

namespace App\Http\Controllers\Api\Google_Map;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;

class GoogleMapController extends Controller
{
    public function search(Request $request)
    {


        $request->validate([
            'input' => 'required|string|max:255',
        ]);

        $query = $request->input;
        $apiKey = env('GMAPS_API_KEY'); // Add your API key in .env

        $client = new Client();
        $url = "https://maps.googleapis.com/maps/api/place/textsearch/json?query=" . urlencode($query) . "&key=" . $apiKey;

        try {
            $response = $client->get($url);
            $data = json_decode($response->getBody(), true);

            // dd($data);
            if (isset($data['results']) && count($data['results']) > 0) {

                for ($i = 0; $i < count($data['results']); $i++) {
                    if (isset($data['results'][$i])) {
                        $lat_0 = $data['results'][$i]['geometry']['location']['lat'];
                        $lon_0 = $data['results'][$i]['geometry']['location']['lng'];
                        $link_0 = "https://www.google.com/maps?q=" . $lat_0 . "," . $lon_0;
                        $name_0 = $data['results'][$i]['formatted_address'];
                    }
                    return response()->json([
                        'name' => $name_0,
                        'lat' => $lat_0,
                        'lon' => $lon_0,
                        'link' => $link_0,
                        'status' => 'success',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No results found',
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }
}
