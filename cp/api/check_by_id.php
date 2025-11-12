<?php
/*
 * 파일명: check_by_id.php
 * 위치: /api/check_by_id.php
 * 기능: 상품 ID로 최대 구매 수량 확인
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
$productId = $input['productId'] ?? '';

if (empty($productId)) {
    echo json_encode([
        'success' => false,
        'message' => '상품 ID를 입력해주세요'
    ]);
    exit;
}

// 상품 ID 유효성 검사 (숫자만)
if (!preg_match('/^\d+$/', $productId)) {
    echo json_encode([
        'success' => false,
        'message' => '올바른 상품 ID 형식이 아닙니다'
    ]);
    exit;
}

// ===================================
// Python 스크립트 실행
// ===================================
$pythonPath = dirname(__DIR__) . '/coupang_cart_manager.py';

// 스크립트 존재 확인
if (!file_exists($pythonPath)) {
    // 기존 스크립트로 대체
    $pythonPath = dirname(__DIR__) . '/coupang_manager.py';
    $command = sprintf(
        'cd %s && python3 %s check %s 2>&1',
        dirname($pythonPath),
        basename($pythonPath),
        escapeshellarg("https://www.coupang.com/vp/products/" . $productId)
    );
} else {
    $command = sprintf(
        'cd %s && python3 %s check %s 2>&1',
        dirname($pythonPath),
        basename($pythonPath),
        escapeshellarg($productId)
    );
}

$output = shell_exec($command);

// ===================================
// 결과 파싱
// ===================================
// 성공 패턴 매칭
if (preg_match('/상품 ID: (\d+)/', $output, $idMatch) &&
    preg_match('/최대 구매 가능 수량: (\d+)개/', $output, $qtyMatch)) {
    
    // 상품명과 가격도 추출 시도
    preg_match('/상품명: (.+)/', $output, $nameMatch);
    preg_match('/가격: (.+)/', $output, $priceMatch);
    
    echo json_encode([
        'success' => true,
        'product_id' => $productId,
        'product_name' => isset($nameMatch[1]) ? trim($nameMatch[1]) : '정보 없음',
        'price' => isset($priceMatch[1]) ? trim($priceMatch[1]) : '정보 없음',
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