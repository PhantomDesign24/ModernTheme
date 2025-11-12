<?php
/*
 * 파일명: auth.php
 * 위치: /api/auth.php
 * 기능: 인증번호 처리
 * 작성일: 2025-01-29
 */

// ===================================
// 초기 설정
// ===================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// ===================================
// 세션 시작
// ===================================
session_start();

// ===================================
// 입력 데이터 처리
// ===================================
$input = json_decode(file_get_contents('php://input'), true);
$authCode = $input['authCode'] ?? '';

if (empty($authCode)) {
    echo json_encode([
        'success' => false,
        'message' => '인증번호를 입력해주세요'
    ]);
    exit;
}

// 인증번호 형식 확인 (보통 6자리 숫자)
if (!preg_match('/^\d{4,6}$/', $authCode)) {
    echo json_encode([
        'success' => false,
        'message' => '올바른 인증번호 형식이 아닙니다'
    ]);
    exit;
}

// ===================================
// Python 스크립트 실행
// ===================================
$pythonPath = dirname(__DIR__) . '/coupang_manager.py';

$command = sprintf(
    'cd %s && python3 %s auth %s 2>&1',
    dirname($pythonPath),
    basename($pythonPath),
    escapeshellarg($authCode)
);

$output = shell_exec($command);

// ===================================
// 결과 처리
// ===================================
// JSON 결과 파싱
$jsonStart = strpos($output, '{');
if ($jsonStart !== false) {
    $jsonData = substr($output, $jsonStart);
    $result = json_decode($jsonData, true);
    
    if ($result && isset($result['success'])) {
        // 성공 시 세션 정리
        if ($result['success']) {
            unset($_SESSION['login_pending']);
        }
        
        echo json_encode($result);
        exit;
    }
}

// 기본 오류 응답
echo json_encode([
    'success' => false,
    'message' => '인증 처리 중 오류가 발생했습니다',
    'debug' => $output
]);
?>