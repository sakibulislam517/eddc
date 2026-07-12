<?php
trait FirebaseNotifier
{
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public function getAccessToken($serviceAccountFile)
    {
        if (!file_exists($serviceAccountFile)) {
            die("Service account file not found: $serviceAccountFile");
        }

        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $header_encoded = $this->base64UrlEncode(json_encode($header));

        $iss = json_decode(file_get_contents($serviceAccountFile), true);
        $private_key = $iss['private_key'];
        $client_email = $iss['client_email'];

        // JWT claim set
        $claims = [
            "iss" => $client_email,
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud" => "https://oauth2.googleapis.com/token",
            "exp" => $now + 3600,
            "iat" => $now
        ];

        $claims_encoded = $this->base64UrlEncode(json_encode($claims));

        $signature_input = $header_encoded . '.' . $claims_encoded;
        openssl_sign($signature_input, $signature, $private_key, 'sha256WithRSAEncryption');
        $jwt = $signature_input . '.' . $this->base64UrlEncode($signature);

        // Get access token
        $response = file_get_contents('https://oauth2.googleapis.com/token', false, stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query([
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion'  => $jwt
                ])
            ]
        ]));

        $data = json_decode($response, true);

        if (empty($data['access_token'])) {
            die("Error fetching access token:\n" . $response);
        }

        return $data['access_token'];
    }

    public function sendFCM($token, $title, $body, $url = '')
    {
        $serviceAccount = __DIR__ . '/../firebase-service.json';
        $accessToken = $this->getAccessToken($serviceAccount);
    
        // Read project ID directly from JSON
        $json = json_decode(file_get_contents($serviceAccount), true);
        $projectId = $json['project_id'];
    
        $endpoint = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
    
        $message = [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body'  => $body
                ],
                'data' => [
                    'url' => $url,
                    'type' => 'notice'
                ],
                'android' => [
                    'priority' => 'high'
                ]
            ]
        ];

    
        $headers = [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ];
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
        $response = curl_exec($ch);
        curl_close($ch);
    
        echo $response;
    }
    
    public function sendTopicNotification($topic, $title, $body, $url = '')
    {
        $serviceAccount = __DIR__ . '/../firebase-service.json';
        $accessToken = $this->getAccessToken($serviceAccount);
    
        $json = json_decode(file_get_contents($serviceAccount), true);
        $projectId = $json['project_id'];
        $endpoint = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
    
        $headers = [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ];
    
        $message = [
            'message' => [
                'topic' => $topic, // 🔹 instead of token
                'notification' => [
                    'title' => $title,
                    'body'  => $body
                ],
                'data' => [
                    'url' => $url,
                    'type' => 'notice'
                ],
                'android' => [
                    'priority' => 'high'
                ]
            ]
        ];
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
        $response = curl_exec($ch);
        curl_close($ch);
    
        echo $response;
    }


}
