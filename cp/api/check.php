<?php
/*
 * 파일명: check.php
 * 위치: /api/check.php
 * 기능: 상품 최대 구매 수량 확인
 * 작성일: 2025-01-29
 */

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
$url = $input['url'] ?? '';

if (empty($url)) {
    echo json_encode([
        'success' => false,
        'message' => '상품 URL을 입력해주세요'
    ]);
    exit;
}

// URL 유효성 검사
if (!filter_var($url, FILTER_VALIDATE_URL) || strpos($url, 'coupang.com') === false) {
    echo json_encode([
        'success' => false,
        'message' => '올바른 쿠팡 상품 URL을 입력해주세요'
    ]);
    exit;
}

// ===================================
// Python 스크립트 실행
// ===================================
// 상위 디렉토리의 Python 스크립트 경로
$pythonPath = dirname(__DIR__) . '/coupang_manager.py';

$command = sprintf(
    'cd %s && python3 %s check %s 2>&1',
    dirname($pythonPath),
    basename($pythonPath),
    escapeshellarg($url)
);

$output = shell_exec($command);

// ===================================
// 결과 파싱
// ===================================
// 성공 패턴 매칭
if (preg_match('/상품명: (.+)/', $output, $nameMatch) &&
    preg_match('/가격: (.+)/', $output, $priceMatch) &&
    preg_match('/최대 구매 가능 수량: (\d+)개/', $output, $qtyMatch)) {
    
    echo json_encode([
        'success' => true,
        'product_name' => trim($nameMatch[1]),
        'price' => trim($priceMatch[1]),
        'max_quantity' => intval($qtyMatch[1])
    ]);
    exit;
}

// 오류 메시지 확인
if (strpos($output, '오류:') !== false) {
    preg_match('/오류: (.+)/', $output, $errorMatch);
    $errorMessage = $errorMatch[1] ?? '알 수 없는 오류';
    
    echo json_encode([
        'success' => false,
        'message' => $errorMessage
    ]);
    exit;
}

// 기본 오류 응답
echo json_encode([
    'success' => false,
    'message' => '상품 정보를 가져올 수 없습니다',
    'debug' => $output
]);
?>