<?php
// Groq Chat API proxy for English Teacher Chatbot
header('Content-Type: application/json');
$api_key = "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";
$data = json_decode(file_get_contents('php://input'), true);

function trim_history($messages, $max_chars = 4300) {
  $sys = $messages[0];
  $hist = array_slice($messages, 1);
  $result = [$sys];
  $counter = strlen(json_encode($sys));
  for ($i = count($hist)-1; $i >= 0; $i--) {
    $msg = $hist[$i];
    $len = strlen(json_encode($msg));
    if ($counter + $len < $max_chars) {
      array_unshift($result, $msg);
      $counter += $len;
    } else break;
  }
  return $result;
}

// --- STRIP UNSUPPORTED PROPERTIES (like ttsUrl) ---
function clean_messages($messages) {
  $clean = [];
  foreach ($messages as $m) {
    $c = [];
    if (isset($m['role'])) $c['role'] = $m['role'];
    if (isset($m['content'])) $c['content'] = $m['content'];
    $clean[] = $c;
  }
  return $clean;
}

if (isset($data['messages']) && is_array($data['messages'])) {
  $messages = $data['messages'];
  $messages = trim_history($messages, 4300);
  $messages = clean_messages($messages); // <-- STRIP ttsUrl etc
} elseif (isset($data['prompt']) && $data['prompt']) {
  $messages = [
    ['role'=>'system','content'=>
      "You are a professional, friendly English teacher. Answer all English learning and correction questions."],
    ['role'=>'user','content'=>$data['prompt']]
  ];
} else {
  echo json_encode(['error'=>'Missing prompt or messages']); exit;
}

// Use the requested Groq 70B model
$postdata = [
  'model' => 'llama-3.3-70b-versatile',
  'messages' => $messages,
  'max_tokens' => 1024,
  'temperature' => 0.8
];

$ch = curl_init("https://api.groq.com/openai/v1/chat/completions");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Authorization: Bearer $api_key",
  "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$res = curl_exec($ch);
$err = curl_error($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($err) {
  echo json_encode(['error'=>"API error: $err"]); exit;
}
if ($code == 413) {
  echo json_encode(['error'=>"Your conversation is too long. Please clear chat to continue."]); exit;
}
if ($code !== 200) {
  $errMsg = '';
  $j = json_decode($res, true);
  if (isset($j['error']['message'])) $errMsg = $j['error']['message'];
  echo json_encode(['error'=>"API HTTP error: $code $errMsg"]); exit;
}
$j = json_decode($res, true);
$ai = $j['choices'][0]['message']['content'] ?? '';
if (!$ai) { echo json_encode(['error'=>'No AI output']); exit; }

echo json_encode(['message' => trim($ai)]);
?>