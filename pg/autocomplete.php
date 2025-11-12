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

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if (strlen($keyword) < 2) {
    echo json_encode([
        'success' => false,
        'message' => '최소 2자 이상 입력하세요.'
    ]);
    exit;
}

// 닉네임 또는 아이디로 검색 (자기 자신 제외)
$search_keyword = sql_real_escape_string($keyword);
$my_id = sql_real_escape_string($member['mb_id']);

$sql = "SELECT mb_id, mb_nick, mb_name
        FROM {$g5['member_table']}
        WHERE (mb_nick LIKE '%{$search_keyword}%' OR mb_id LIKE '%{$search_keyword}%')
        AND mb_id != '{$my_id}'
        AND (mb_leave_date = '' OR mb_leave_date IS NULL)
        AND (mb_intercept_date = '' OR mb_intercept_date IS NULL)
        ORDER BY mb_nick ASC
        LIMIT 10";

$result = sql_query($sql);

$members = [];
while ($row = sql_fetch_array($result)) {
    $members[] = [
        'mb_id' => $row['mb_id'],
        'mb_nick' => $row['mb_nick'],
        'mb_name' => $row['mb_name']
    ];
}

echo json_encode([
    'success' => true,
    'members' => $members
]);
?>
