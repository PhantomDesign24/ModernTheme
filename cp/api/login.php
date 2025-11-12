<?php
/*
 * 파일명: login.php
 * 위치: /api/login.php
 * 기능: 쿠팡 로그인 처리
 * 작성일: 2025-01-29
 */
// 디버깅용 - 경로 확인
error_log("Current dir: " . __DIR__);
error_log("Parent dir: " . dirname(__DIR__));
error_log("Python path: " . dirname(__DIR__) . '/coupang_manager.py');
error_log("File exists: " . (file_exists(dirname(__DIR__) . '/coupang_manager.py') ? 'YES' : 'NO'));
// ===================================
// 초기 설정
// ===================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// ===================================
// 입력 데이터 처리
// ===================================
$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';
$password = $input['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => '이메일과 비밀번호를 입력해주세요'
    ]);
    exit;
}

// ===================================
// Python 스크립트 실행
// ===================================
// 상위 디렉토리의 Python 스크립트 경로
$pythonPath = dirname(__DIR__) . '/coupang_manager.py';

$command = sprintf(
    'cd %s && python3 %s login %s %s 2>&1',
    dirname($pythonPath),
    basename($pythonPath),
    escapeshellarg($email),
    escapeshellarg($password)
);

$output = shell_exec($command);

// ===================================
// 결과 처리
// ===================================
// 인증번호 필요 여부 확인
if (strpos($output, '인증번호를 입력하세요') !== false) {
    // 세션에 임시 저장
    session_start();
    $_SESSION['login_pending'] = true;
    
    echo json_encode([
        'success' => false,
        'needAuth' => true,
        'message' => '인증번호를 입력해주세요'
    ]);
    exit;
}

// JSON 결과 파싱 시도
$jsonStart = strpos($output, '{');
if ($jsonStart !== false) {
    $jsonData = substr($output, $jsonStart);
    $result = json_decode($jsonData, true);
    
    if ($result && isset($result['success'])) {
        echo json_encode($result);
        exit;
    }
}

// 기본 오류 응답
echo json_encode([
    'success' => false,
    'message' => '로그인 처리 중 오류가 발생했습니다',
    'debug' => $output
]);
?>