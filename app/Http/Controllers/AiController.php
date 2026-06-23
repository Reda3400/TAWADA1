<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    private function callNvidiaApi($systemPrompt, $userMessage)
    {
        $apiKey = env('AI_API_KEY');
        
        if (!$apiKey) {
            return null;
        }

        try {
            $response = Http::timeout(30)->withToken($apiKey)
                ->post('https://integrate.api.nvidia.com/v1/chat/completions', [
                    'model' => 'meta/llama3-70b-instruct',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 2048,
                    'response_format' => ['type' => 'json_object']
                ]);

            if ($response->successful()) {
                return json_decode($response->json('choices.0.message.content'), true);
            }
        } catch (\Exception $e) {
            // API call failed, will use fallback
        }

        return null;
    }

    public function generateQuestions(Request $request)
    {
        $profile = $request->input('profile');
        
        $systemPrompt = "You are TAWADA, an expert AI travel agent for Morocco ONLY. Generate 5-6 dynamic, personalized multiple-choice questions to refine the traveler's Morocco itinerary. Questions MUST be based on their specific choices: origin, destination, travel intents, budget, and traveler type. Each question must help narrow down the perfect Moroccan route. Cover: pace, accommodation style, transport, dining preferences, activity level, and must-see experiences. Output MUST be valid JSON: {\"questions\": [{\"id\": \"q1\", \"text\": \"Question?\", \"options\": [\"A\", \"B\", \"C\", \"D\"]}]}";
        
        $userMessage = "Traveler profile (generate 5-6 personalized questions based on these exact details): " . json_encode($profile);

        $result = $this->callNvidiaApi($systemPrompt, $userMessage);

        if ($result && isset($result['questions']) && count($result['questions']) >= 2) {
            return response()->json($result['questions']);
        }

        // Smart fallback using traveler's actual data
        $from = $profile['from'] ?? 'your starting point';
        $to = $profile['to'] ?? 'your destination';
        return response()->json([
            [
                'id' => 'pace',
                'text' => 'For your ' . ($profile['type'] ?? '') . ' trip from ' . $from . ' to ' . $to . ', what pace feels right?',
                'options' => ['Fast — pack in as many sights as possible', 'Balanced — mix of activities and downtime', 'Relaxed — slow and immersive', 'Luxury — premium, unhurried experiences']
            ],
            [
                'id' => 'accommodation',
                'text' => 'What style of accommodation matches your ' . (isset($profile['budget']) ? number_format($profile['budget']) . ' MAD' : '') . ' budget?',
                'options' => ['Modern Hotels & Resorts', 'Traditional Moroccan Riads', 'Desert Camps & Eco-Lodges', 'Luxury Villas & Palaces']
            ],
            [
                'id' => 'transport',
                'text' => 'How would you like to travel through Morocco?',
                'options' => ['Private Driver — most comfortable', 'Rental Car — explore freely', 'Train — scenic & efficient', 'Guided Tour — everything handled']
            ],
            [
                'id' => 'dining',
                'text' => 'What type of dining experiences interest you?',
                'options' => ['Street Food & Local Markets', 'Traditional Moroccan Restaurants', 'Fine Dining & Rooftops', 'Cooking Classes & Food Tours']
            ],
            [
                'id' => 'activities',
                'text' => 'What activities excite you most in Morocco?',
                'options' => ['Historical Sites & Museums', 'Desert Safaris & Camel Trekking', 'Hiking & Outdoor Adventures', 'Shopping in Souks & Medinas']
            ]
        ]);
    }

    public function generateItinerary(Request $request)
    {
        $profile = $request->input('profile');
        
        $systemPrompt = "You are TAWADA, an expert AI travel agent exclusively for Morocco. Generate a personalized JSON itinerary based EXACTLY on the traveler's choices. The route MUST start at their origin city and end at their destination, passing through relevant Moroccan cities based on their intents. Include REAL accurate GPS coordinates for each city. Output MUST be valid JSON: {\"budget\": 8000, \"type\": \"family\", \"cities\": [\"Origin\", \"City2\", \"Destination\"], \"route_coords\": [[lat,lng], [lat,lng]], \"summary\": \"Personalized summary.\"}";
        
        $userMessage = "Build the ENTIRE route based on these exact traveler choices (do NOT default to Casablanca if they chose somewhere else): " . json_encode($profile);

        $result = $this->callNvidiaApi($systemPrompt, $userMessage);

        if ($result && isset($result['cities']) && count($result['cities']) >= 2) {
            return response()->json($result);
        }

        // Build route from the traveler's ACTUAL choices, not hardcoded Casablanca
        $from = trim($profile['from'] ?? 'Casablanca');
        $to = trim($profile['to'] ?? 'Marrakech');
        $intents = $profile['intents'] ?? [];
        
        $cities = [$from];
        $coords = [];
        
        // Add cities based on intents, between from and to
        if (in_array('desert', $intents) || in_array('nature', $intents)) {
            if (!in_array('Merzouga', $cities)) $cities[] = 'Merzouga';
            if (!in_array('Ouarzazate', $cities)) $cities[] = 'Ouarzazate';
        }
        if (in_array('beach', $intents) && !in_array('Essaouira', $cities)) {
            $cities[] = 'Essaouira';
        }
        if (in_array('culture', $intents) || in_array('photography', $intents)) {
            if (!in_array('Fes', $cities)) $cities[] = 'Fes';
            if (!in_array('Chefchaouen', $cities)) $cities[] = 'Chefchaouen';
        }
        if (in_array('mountains', $intents) || in_array('adventure', $intents)) {
            if (!in_array('Imlil', $cities)) $cities[] = 'Imlil';
        }
        if (in_array('luxury', $intents) && !in_array('Rabat', $cities)) {
            $cities[] = 'Rabat';
        }
        
        if ($to !== $from && !in_array($to, $cities)) {
            $cities[] = $to;
        }
        $cities = array_unique(array_values($cities));

        // Generate route_coords based on actual cities
        $cityCoords = [
            'Casablanca' => [33.5731, -7.5898],
            'Marrakech' => [31.6295, -7.9811],
            'Fes' => [34.0181, -5.0196],
            'Merzouga' => [31.0969, -4.0125],
            'Chefchaouen' => [35.1688, -5.2636],
            'Essaouira' => [31.5085, -9.7595],
            'Ouarzazate' => [30.9203, -6.8935],
            'Rabat' => [34.0209, -6.8416],
            'Tangier' => [35.7673, -5.7998],
            'Imlil' => [31.1367, -7.9197],
            'Agadir' => [30.4278, -9.5981],
            'Meknes' => [33.8935, -5.5473],
            'Ifrane' => [33.5228, -5.1109],
            'Tetouan' => [35.5785, -5.3683],
            'El Jadida' => [33.2316, -8.5008],
            'Safi' => [32.3094, -9.2366],
            'Asilah' => [35.4653, -6.0348],
            'Dakhla' => [23.7061, -15.9435],
            'Laayoune' => [27.1500, -13.1990],
            'Oujda' => [34.6767, -1.9127],
        ];

        foreach ($cities as $city) {
            if (isset($cityCoords[$city])) {
                $coords[] = $cityCoords[$city];
            }
        }

        // If we have no valid coords, use the from city lookup or default
        if (empty($coords)) {
            $coords = [[33.5731, -7.5898], [31.6295, -7.9811]];
        }

        return response()->json([
            'budget' => $profile['budget'] ?? 8000,
            'type' => $profile['type'] ?? 'Traveler',
            'cities' => array_values($cities),
            'route_coords' => $coords,
            'summary' => 'A personalized ' . ($profile['type'] ?? 'amazing') . ' journey through Morocco, from ' . $from . ' to ' . $to . '.'
        ]);
    }
}
