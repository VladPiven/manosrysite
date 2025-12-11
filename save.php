<?php
header('Content-Type: application/json');
if($_SERVER['REQUEST_METHOD']==='POST'){
    $input = json_decode(file_get_contents('php://input'), true);
    $data = $input['data'] ?? [];
    $save = ['data'=>$data, 'timestamp'=>time()];
    file_put_contents('masonry_data.json', json_encode($save));
    echo json_encode(['success'=>true, 'timestamp'=>$save['timestamp']]);
} else {
    echo json_encode(['success'=>false]);
}
?>