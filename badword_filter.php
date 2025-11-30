<?php
class BadWordFilter {
    private static $apiKey = "d1a454e7e7mshc40fe09d18d2472p1efabfjsn503d4dceda54";
    private static $apiHost = "neutrinoapi-bad-word-filter.p.rapidapi.com";

    public static function containsBadWords($text): bool {
        $response = self::callAPI($text);
        return isset($response['bad-words']) && count($response['bad-words']) > 0;
    }

    public static function filterBadWords($text): string {
        $response = self::callAPI($text);
        return $response['censored-content'] ?? $text;
    }

    private static function callAPI($text): ?array {
        $url = "https://neutrinoapi-bad-word-filter.p.rapidapi.com/bad-word-filter";

        $data = "content=" . urlencode($text) . "&censor-character=*";

        $headers = [
            "Content-Type: application/x-www-form-urlencoded",
            "x-rapidapi-key: " . self::$apiKey,
            "x-rapidapi-host: " . self::$apiHost
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => $headers
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            error_log("Erreur cURL : " . curl_error($ch));
            curl_close($ch);
            return null;
        }

        curl_close($ch);
        return json_decode($response, true);
    }
}
?>
