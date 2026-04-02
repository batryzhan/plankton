<?php
// includes/gemini.php

class GeminiService {
    // Encrypted key provided in your original code
    private $encKey  = "QUl6YVN5Q001cTZnaURUR0F2emF6U19oOURaUzlBWDVrTVdlMzlF";
    private $apiUrl  = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent";
    private $timeout = 40;

    private function getSecret() {
        return base64_decode($this->encKey);
    }

    public function analyzeCandidate($name, $city, $essay) {
        $prompt = "### ROLE: 
        You are 'PLANKTON-Forensic-V8', an Admissions Audit AI.

        ### TASK:
        Analyze the candidate's application for authenticity and potential.
        
        ### CRITERIA:
        1. CONSISTENCY: Is the NAME ($name) or CITY ($city) gibberish? Does it match the essay context?
        2. AUTHENTICITY: Score 0-100. High human friction/detail is good. GPT-patterns are bad.
        3. SCORE: Overall potential 0.0 to 10.0 (Float).
        4. REPORT: A professional 2-3 paragraph analysis.

        ### OUTPUT SCHEMA (STRICT JSON ONLY):
        {
          \"consistency_pass\": boolean,
          \"score\": 8.5,
          \"authenticity\": 92,
          \"trajectory\": \"string\",
          \"social_impact\": \"string\",
          \"tag\": \"[High Potential | GPT_RISK | FRAUD]\",
          \"xai\": [\"logic_log_1\", \"logic_log_2\"],
          \"report\": \"Detailed text analysis here\"
        }

        DATA TO ANALYZE:
        NAME: $name
        CITY: $city
        ESSAY: $essay";

        $payload = [
            "contents" => [["parts" => [["text" => $prompt]]]],
            "generationConfig" => [
                "response_mime_type" => "application/json",
                "temperature" => 0.2
            ],
        ];

        $key = $this->getSecret();
        $ch  = curl_init("{$this->apiUrl}?key={$key}");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => $this->timeout,
        ]);

        $res = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new Exception("AI Core HTTP Error: " . $httpCode);
        }

        $data = json_decode($res, true);
        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception("AI Core Error: No response from Gemini.");
        }

        $jsonRaw = $data['candidates'][0]['content']['parts'][0]['text'];
        
        // Clean JSON from potential markdown markers
        $jsonRaw = str_replace(['```json', '```'], '', $jsonRaw);
        $decoded = json_decode(trim($jsonRaw), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("AI returned invalid JSON structure.");
        }

        return $decoded;
    }
}