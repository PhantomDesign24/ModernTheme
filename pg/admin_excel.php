<?php
include_once('../common.php');

// 로그인 및 권한 체크
if (!$is_member) {
    die('로그인이 필요합니다.');
}

if ($member['mb_level'] < 10) {
    die('관리자만 접근할 수 있습니다.');
}

// 검색 조건
$search_type = isset($_GET['search_type']) ? $_GET['search_type'] : '';
$search_keyword = isset($_GET['search_keyword']) ? trim($_GET['search_keyword']) : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$where = "WHERE po_rel_table = '@pointgift'";
if ($search_keyword) {
    $search_keyword_escaped = sql_real_escape_string($search_keyword);
    if ($search_type == 'mb_id') {
        $where .= " AND mb_id LIKE '%{$search_keyword_escaped}%'";
    } elseif ($search_type == 'po_content') {
        $where .= " AND po_content LIKE '%{$search_keyword_escaped}%'";
    } elseif ($search_type == 'po_rel_id') {
        $where .= " AND po_rel_id LIKE '%{$search_keyword_escaped}%'";
    }
}

if ($start_date) {
    $start_date_escaped = sql_real_escape_string($start_date);
    $where .= " AND po_datetime >= '{$start_date_escaped} 00:00:00'";
}
if ($end_date) {
    $end_date_escaped = sql_real_escape_string($end_date);
    $where .= " AND po_datetime <= '{$end_date_escaped} 23:59:59'";
}

// 데이터 조회
$sql = "SELECT * FROM {$g5['point_table']} {$where} ORDER BY po_datetime DESC";
$result = sql_query($sql);

// CSV 헤더 설정
$filename = 'point_gift_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// BOM 추가 (엑셀에서 한글 깨짐 방지)
echo "\xEF\xBB\xBF";

// CSV 출력
$output = fopen('php://output', 'w');

// 헤더 행
fputcsv($output, ['번호', '회원아이디', '포인트', '내용', '연관아이디', '일시']);

// 데이터 행
$num = 1;
while ($row = sql_fetch_array($result)) {
    fputcsv($output, [
        $num++,
        $row['mb_id'],
        $row['po_point'],
        $row['po_content'],
        $row['po_rel_id'],
        $row['po_datetime']
    ]);
}

fclose($output);
?>
