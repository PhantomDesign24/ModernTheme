<?php
/*
 * 파일명: session.php
 * 위치: /api/session.php
 * 기능: 세션 상태 확인
 * 작성일: 2025-01-29
 */

// ===================================
// 초기 설정
// ===================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// ===================================
// 쿠키 파일 확인
// ===================================
// 상위 디렉토리의 쿠키 파일 경로
$cookieFile = dirname(__DIR__) . '/cookies.json';

$sessionValid = false;
$lastModified = null;

if (file_exists($cookieFile)) {
    $lastModified = filemtime($cookieFile);
    $hoursSinceModified = (time() - $lastModified) / 3600;
    
    // 48시간 이내면 유효한 것으로 간주
    if ($hoursSinceModified < 48) {
        $sessionValid = true;
    }
}

// ===================================
// 응답 반환
// ===================================
echo json_encode([
    'valid' => $sessionValid,
    'lastModified' => $lastModified ? date('Y-m-d H:i:s', $lastModified) : null,
    'expiresIn' => $sessionValid ? round(48 - $hoursSinceModified, 1) : 0
]);
?>