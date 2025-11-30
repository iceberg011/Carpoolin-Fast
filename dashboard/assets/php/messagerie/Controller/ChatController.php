<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

class ChatController {
    private string $apiKey = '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'; // Replace with a valid Groq API key

    public function askGroq(string $msg): string {
        error_log("[ChatController] Sending message to Groq API: $msg");

        $ch = curl_init('https://api.groq.com/openai/v1/chat/completions'); // ✅ Correct Groq endpoint
        $payload = json_encode([
            'model'    => 'llama3-70b-8192', // ✅ Use official Groq-supported model slug
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a helpful assistant for GetRider, a carpooling platform. Respond clearly and concisely using only the information provided.

GetRider is a carpooling website where users can:
– Search for and reserve rides
– Apply to become a carpooler
– Ask or answer questions in a dedicated forum
– Find sponsors or apply to become one

Do not invent features or make assumptions. Keep replies brief and to the point.'
                ],
                ['role' => 'user', 'content' => $msg],
            ],
        ]);

        error_log("[ChatController] Payload: $payload");

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey, 
            ],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
        ]);

        $res = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            error_log("[ChatController] cURL error: $error");
            return "⚠️ Network error: $error";
        }

        curl_close($ch);

        error_log("[ChatController] HTTP Code: $httpCode");
        error_log("[ChatController] Raw Response: $res");

        if ($httpCode !== 200) {
            return "⚠️ Groq API returned HTTP $httpCode. Response: $res";
        }

        $data = json_decode($res, true);
        return $data['choices'][0]['message']['content'] 
               ?? '⚠️ Unexpected response format from Groq API.';
    }

    public function handleRequest() {
        error_log("[ChatController] Handling POST request");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $json = file_get_contents('php://input');
            error_log("[ChatController] Raw JSON input: $json");

            $data = json_decode($json, true);
            $message = $data['message'] ?? '';

            if (empty($message)) {
                error_log("[ChatController] Error: Empty message received");
                http_response_code(400);
                echo json_encode(['error' => 'Message is required']);
                return;
            }

            try {
                $reply = $this->askGroq($message);
                error_log("[ChatController] Final reply: $reply");
                echo json_encode(['reply' => $reply]);
            } catch (Exception $e) {
                error_log("[ChatController] Exception: " . $e->getMessage());
                http_response_code(500);
                echo json_encode(['error' => 'Internal server error']);
            }
        } else {
            error_log("[ChatController] Invalid request method: " . $_SERVER['REQUEST_METHOD']);
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
        }
    }
}

$controller = new ChatController();
$controller->handleRequest();
