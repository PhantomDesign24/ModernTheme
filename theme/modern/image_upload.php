<?php
include_once('./_common.php');

header('Content-Type: application/json');

// 관리자만 접근
if (!$is_admin) {
    echo json_encode(['success' => false, 'message' => '권한이 없습니다']);
    exit;
}

// 업로드 처리
if (!isset($_FILES['image'])) {
    echo json_encode(['success' => false, 'message' => '파일이 없습니다']);
    exit;
}

$file = $_FILES['image'];
$upload_dir = G5_THEME_PATH.'/img/';
$upload_url = G5_THEME_URL.'/img/';

// 디렉토리 생성
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 파일 확장자 확인
$allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($file_ext, $allowed_exts)) {
    echo json_encode(['success' => false, 'message' => '이미지 파일만 업로드 가능합니다']);
    exit;
}

// 파일명 생성 (중복 방지)
$new_filename = 'sub_bg_' . date('YmdHis') . '_' . uniqid() . '.' . $file_ext;
$upload_path = $upload_dir . $new_filename;

// 파일 이동
if (move_uploaded_file($file['tmp_name'], $upload_path)) {
    echo json_encode([
        'success' => true,
        'url' => $upload_url . $new_filename,
        'filename' => $new_filename
    ]);
} else {
    echo json_encode(['success' => false, 'message' => '파일 저장 실패']);
}
?>
