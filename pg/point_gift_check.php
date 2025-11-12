<?php
include_once('../common.php');

header('Content-Type: application/json; charset=utf-8');

// 로그인 체크
if (!$is_member) {
    echo json_encode([
        'success' => false,
        'message' => '로그인이 필요합니다.'
    ]);
    exit;
}

$mb_id = isset($_GET['mb_id']) ? trim($_GET['mb_id']) : '';

if (!$mb_id) {
    echo json_encode([
        'success' => false,
        'message' => '회원아이디를 입력하세요.'
    ]);
    exit;
}

// 자기 자신 체크
if ($mb_id === $member['mb_id']) {
    echo json_encode([
        'success' => false,
        'message' => '자기 자신에게는 선물할 수 없습니다.'
    ]);
    exit;
}

// 회원 정보 조회
$mb_id = sql_real_escape_string($mb_id);
$sql = "SELECT mb_id, mb_name, mb_nick, mb_leave_date, mb_intercept_date FROM {$g5['member_table']} WHERE mb_id = '{$mb_id}'";
$result = sql_query($sql);
$row = sql_fetch_array($result);

if (!$row) {
    echo json_encode([
        'success' => false,
        'message' => '존재하지 않는 회원입니다.'
    ]);
    exit;
}

// 회원 상태 체크 (탈퇴, 차단 등)
if (isset($row['mb_leave_date']) && $row['mb_leave_date']) {
    echo json_encode([
        'success' => false,
        'message' => '탈퇴한 회원입니다.'
    ]);
    exit;
}

if (isset($row['mb_intercept_date']) && $row['mb_intercept_date']) {
    echo json_encode([
        'success' => false,
        'message' => '차단된 회원입니다.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'mb_id' => $row['mb_id'],
    'mb_name' => $row['mb_name'],
    'mb_nick' => $row['mb_nick']
]);
?>
