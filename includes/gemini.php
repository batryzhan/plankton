<?php
// includes/gemini.php

class GeminiService
{
    private $apiKey = "AIzaSyCM5q6giDTGAvzazS_h9DZS9AX5kMWe39E";
    private $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent";

    public function analyzeCandidate($name, $city, $essay, $videoPath = '')
    {
        // 1. Prepare the Prompt
        $prompt = "You are the Plankton Core AI. Evaluate this Invision U applicant.
        NAME: $name
        CITY: $city
        ESSAY: $essay
        
        TASK:
        - Analyze the Essay for vision and growth.
        - If a video is provided, analyze the candidate's energy, communication skills, and authenticity.
        - Detect if the essay sounds like generic ChatGPT output.
        
        Return JSON ONLY:
        {
          \"score\": decimal,
          \"trajectory\": \"string\",
          \"authenticity\": 0-100,
          \"social_impact\": \"string\",
          \"tag\": \"High Potential|Solid Match|GPT_RISK\",
          \"xai\": [\"log 1\", \"log 2\", \"log 3\", \"log 4\", \"log 5\"],
          \"report\": \"2-3 sentence summary\"
        }";

        // 2. Build the Payload
        $parts = [
            ["text" => $prompt]
        ];

        // 3. Add Video to the request if it exists
        if ($videoPath && file_exists($videoPath)) {
            $videoData = base64_encode(file_get_contents($videoPath));
            $mimeType = mime_content_type($videoPath);
            
            // Add the video as a part of the content
            $parts[] = [
                "inline_data" => [
                    "mime_type" => $mimeType,
                    "data" => $videoData
                ]
            ];
        }

        $payload = [
            "contents" => [
                ["parts" => $parts]
            ],
            "generationConfig" => [
                "response_mime_type" => "application/json"
            ]
        ];

        // 4. Send to Gemini
        $ch = curl_init($this->apiUrl . "?key=" . $this->apiKey);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        
        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception('AI Error: ' . ($data['error']['message'] ?? 'Invalid Response'));
        }

        return json_decode($data['candidates'][0]['content']['parts'][0]['text'], true);
    }
}