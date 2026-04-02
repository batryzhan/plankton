<?php
// includes/gemini.php

class GeminiService {
    private $encKey  = "QUl6YVN5Q001cTZnaURUR0F2emF6U19oOURaUzlBWDVrTVdlMzlF";
    private $apiUrl  = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";
    private $timeout = 40;

    private function getSecret() {
        return base64_decode($this->encKey);
    }

    public function analyzeCandidate($name, $city, $essay) {
        $prompt = "### ROLE: 
        You are 'PLANKTON-Forensic-V8', an Admissions Audit AI.

        ### MANDATORY IDENTITY & CONSISTENCY AUDIT:
        1. Check if the NAME ($name) or CITY ($city) looks like random letters or gibberish (e.g., 'erg', 'asdf', 'test').
        2. Compare the Name/City with the Essay content. If the name is gibberish but the essay is professional, this is a FRAUD ATTEMPT.
        3. If gibberish is detected or metadata doesn't match the essay story, set 'consistency_pass' to FALSE.

        ### EVALUATION CRITERIA:
        - AUTHENTICITY (0-100): Human friction vs AI smoothness.
        - GROWTH SLOPE (1-10): Career trajectory.
        - SOCIAL IMPACT: Community value.

        ### OUTPUT SCHEMA (JSON only):
        {
          \"consistency_pass\": boolean,
          \"rejection_reason\": \"string (explain why rejected)\",
          \"score\": 0.0-10.0,
          \"authenticity\": 0-100,
          \"trajectory\": \"string\",
          \"social_impact\": \"string\",
          \"tag\": \"[High Potential | GPT_RISK | FRAUD]\",
          \"xai\": [\"logic_step_1\", \"logic_log_2\"],
          \"report\": \"Detailed forensic analysis of the essay and potential.\"
        }

        DATA TO ANALYZE:
        NAME: $name
        CITY: $city
        ESSAY: $essay";

        $payload = [
            "contents" => [["parts" => [["text" => $prompt]]]],
            "generationConfig" => ["response_mime_type" => "application/json"],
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
        curl_close($ch);

        $data = json_decode($res, true);
        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception("AI Core Error: No response from Gemini.");
        }

        return json_decode($data['candidates'][0]['content']['parts'][0]['text'], true);
    }
}