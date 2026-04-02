<?php
// includes/gemini.php

/**
 * Plankton Core AI Controller
 * Handles communication with Google Gemini 1.5 Flash
 */

class GeminiService
{
    private $apiKey = "AIzaSyCM5q6giDTGAvzazS_h9DZS9AX5kMWe39E";
    private $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";

    public function analyzeCandidate($name, $city, $essay)
    {
        $prompt = "You are the Plankton Core AI, a highly critical Admissions Analyst for inVision U. 
        Evaluate the following candidate application with EXTREME DEPTH.
        
        NAME: $name
        CITY: $city
        ESSAY: $essay
        
        CRITICAL INSTRUCTIONS:
        1. GPT_DETECTION: Analyze writing fingerprints. If the text uses repetitive transition words (Moreover, Furthermore), too-perfect structure, or lacks specific personal 'friction' or unique weirdness, it is likely AI. If detected, set authenticity < 30 and tag as 'GPT_RISK', and score MUST BE < 4.0.
        2. GROWTH: Look for 'yesterday vs today' trajectory.
        
        Strictly return a JSON object (no markdown, no extra text) with these EXACT keys:
        - score: decimal (0.0 to 10.0)
        - trajectory: string (Extremely short status, e.g. 'Exponential', 'Stagnant', 'Linear', max 3 words)
        - authenticity: integer (0-100 percentage)
        - social_impact: string (Impact assessment)
        - tag: string (One of: 'High Potential', 'Solid Match', 'GPT_RISK')
        - xai: array of 5 clinical-style log strings explaining the analysis (e.g. '[XAI]: Pattern matching complete. High entropy detected.')
        - report: string (Detailed report explain WHY specifically this score was given, analyzing the essay quality, growth potential, and social impact alignment in 2-3 sentences).";

        $payload = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ],
            "generationConfig" => [
                "response_mime_type" => "application/json"
            ]
        ];

        $ch = curl_init($this->apiUrl . "?key=" . $this->apiKey);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            throw new Exception('Curl Error: ' . curl_error($ch));
        }
        curl_close($ch);

        $data = json_decode($response, true);
        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception('Invalid Gemini Response: ' . $response);
        }

        return json_decode($data['candidates'][0]['content']['parts'][0]['text'], true);
    }
}
