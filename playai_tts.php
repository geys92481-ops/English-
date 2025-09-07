<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Only POST allowed']); exit;
}
$data = json_decode(file_get_contents('php://input'), true);
$text = trim($data['text'] ?? '');
$voice = trim($data['voice'] ?? 'Fritz-PlayAI');
if (!$text || !$voice) {
    echo json_encode(['error' => 'Missing text or voice']); exit;
}
$api_key = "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";
$payload = [
    "model" => "playai-tts",
    "input" => $text,
    "voice" => $voice,
    "response_format" => "wav"
];
$ch = curl_init("https://api.groq.com/openai/v1/audio/speech");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $api_key",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
$body = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code !== 200) {
    echo json_encode(['error'=>'TTS API error', 'status'=>$code, 'body'=>substr($body,0,400)]); exit;
}
$base64 = base64_encode($body);
echo json_encode(['url'=>"data:audio/wav;base64,$base64"]);
exit;
?>