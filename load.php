<?php
header('Content-Type: application/json');
if(file_exists('masonry_data.json')){
    $content = file_get_contents('masonry_data.json');
    $json = json_decode($content, true);
    echo json_encode([
        'success' => true,
        'data' => $json['data'] ?? [],
        'timestamp' => $json['timestamp'] ?? 0
    ]);
} else {
    echo json_encode(['success'=>true, 'data'=>[], 'timestamp'=>0]);
}
?>