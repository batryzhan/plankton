<?php
// includes/gemini.php

class GeminiService
{
    // Your API Key
    private $encKey = "QUl6YVN5Q001cTZnaURUR0F2emF6U19oOURaUzlBWDVrTVdlMzlF";
    // Using 1.5-flash (stable) to avoid 404. 2.0 is still in preview.
    private $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent";
    private $timeout = 40;

    private function getSecret()
    {
        return base64_decode($this->encKey);
    }

    public function analyzeCandidate($name, $city, $essay)
    {
        $prompt = "### ROLE: Admissions Forensic AI.
        Analyze application consistency and potential.
        
        ### SCHEMA:
        {
          \"consistency_pass\": boolean,
          \"score\": float (0.0-10.0),
          \"authenticity\": integer (0-100),
          \"trajectory\": \"string\",
          \"social_impact\": \"string\",
          \"tag\": \"string\",
          \"xai\": [\"step1\", \"step2\"],
          \"report\": \"Detailed 200-word analysis text\"
        }

        NAME: $name
        CITY: $city
        ESSAY: $essay";

        $payload = [
            "contents" => [["parts" => [["text" => $prompt]]]],
            "generationConfig" => ["response_mime_type" => "application/json"],
        ];

        $ch = curl_init("{$this->apiUrl}?key=" . $this->getSecret());
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => $this->timeout
        ]);

        $res = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200)
            throw new Exception("AI Engine Error (HTTP $httpCode)");

        $data = json_decode($res, true);
        $jsonRaw = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
        return json_decode($jsonRaw, true);
    }
}