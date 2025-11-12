<?php
include_once('../common.php');

// 로그인 및 권한 체크
if (!$is_member) {
    alert('로그인이 필요합니다.', G5_BBS_URL.'/login.php?url='.urlencode($_SERVER['REQUEST_URI']));
}

if ($member['mb_level'] < 10) {
    alert('관리자만 접근할 수 있습니다.');
}

$g5['title'] = '포인트 선물 관리';
include_once(G5_PATH.'/_head.php');

// 공통 스타일
include_once(G5_PATH.'/pg/style.php');

// 페이징 설정 로드
$config_file = G5_DATA_PATH . '/point_gift_config.json';
$per_page = 30;
if (file_exists($config_file)) {
    $pg_config = json_decode(file_get_contents($config_file), true);
    $per_page = isset($pg_config['per_page']) ? (int)$pg_config['per_page'] : 30;
}

// 페이징
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// 검색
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

// 전체 내역 수
$sql_count = "SELECT COUNT(*) as cnt FROM {$g5['point_table']} {$where}";
$count_result = sql_query($sql_count);
$count_row = sql_fetch_array($count_result);
$total_count = $count_row['cnt'];
$total_pages = ceil($total_count / $per_page);

// 선물 내역 조회
$sql = "SELECT * FROM {$g5['point_table']} {$where} ORDER BY po_datetime DESC LIMIT {$offset}, {$per_page}";
$result = sql_query($sql);

// 검색 결과 통계
$sql_search_stats = "SELECT
                COUNT(*) as total_count,
                SUM(CASE WHEN po_point > 0 THEN po_point ELSE 0 END) as plus_points,
                SUM(CASE WHEN po_point < 0 THEN po_point ELSE 0 END) as minus_points,
                COUNT(DISTINCT mb_id) as total_users
              FROM {$g5['point_table']}
              {$where}";
$search_stats_result = sql_query($sql_search_stats);
$search_stats = sql_fetch_array($search_stats_result);

// 전체 통계
$sql_stats = "SELECT
                COUNT(*) as total_count,
                SUM(CASE WHEN po_point > 0 THEN po_point ELSE 0 END) as total_points,
                COUNT(DISTINCT mb_id) as total_users,
                COUNT(DISTINCT DATE(po_datetime)) as active_days
              FROM {$g5['point_table']}
              WHERE po_rel_table = '@pointgift'";
$stats_result = sql_query($sql_stats);
$stats = sql_fetch_array($stats_result);
?>

<style>
/* 관리자 페이지 전용 스타일 */
.search-box {
    background: #fafafa;
    padding: 16px;
    border-radius: 4px;
    margin-bottom: 16px;
    border: 1px solid #e5e5e5;
}
.search-form {
    display: grid;
    grid-template-columns: 120px 1fr auto;
    gap: 6px;
    margin-bottom: 8px;
}
.search-form-date {
    display: flex;
    gap: 6px;
    align-items: center;
}
.date-separator {
    color: #999;
    font-size: 12px;
}
.search-select {
    padding: 7px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 12px;
    background: #fff;
}
.search-input {
    flex: 1;
    padding: 7px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 12px;
    box-sizing: border-box;
}
.search-btn {
    padding: 7px 16px;
    background: #000;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    white-space: nowrap;
}
.search-btn:hover {
    background: #333;
}
.btn-excel {
    padding: 6px 12px;
    background: #16a34a;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 11px;
    text-decoration: none;
    display: inline-block;
}
.btn-excel:hover {
    background: #15803d;
}
.action-buttons {
    display: flex;
    gap: 6px;
    justify-content: flex-end;
    margin-top: 8px;
}
.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
}
.data-table th {
    background: #fafafa;
    padding: 8px 10px;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    color: #666;
    border-bottom: 1px solid #e5e5e5;
    border-top: 1px solid #e5e5e5;
}
.data-table td {
    padding: 8px 10px;
    border-bottom: 1px solid #f5f5f5;
    font-size: 12px;
    color: #333;
}
.data-table tr:hover {
    background: #fafafa;
}
.point-plus {
    color: #16a34a;
    font-weight: 600;
}
.point-minus {
    color: #dc2626;
    font-weight: 600;
}
.pagination {
    display: flex;
    justify-content: center;
    gap: 4px;
    margin-top: 20px;
}
.pagination a, .pagination span {
    padding: 6px 10px;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    text-decoration: none;
    color: #666;
    font-size: 12px;
    min-width: 32px;
    text-align: center;
    transition: all 0.2s;
}
.pagination a:hover {
    background: #fafafa;
    border-color: #000;
}
.pagination .current {
    background: #000;
    color: #fff;
    border-color: #000;
}
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #999;
    font-size: 13px;
}
</style>

<div class="pg-layout">
    <aside class="pg-sidebar">
        <nav class="pg-nav">
            <div class="pg-nav-title">포인트 선물</div>
            <a href="<?php echo G5_URL; ?>/pg/">선물하기</a>
            <a href="<?php echo G5_URL; ?>/pg/history.php">선물내역</a>
            <a href="<?php echo G5_URL; ?>/pg/admin.php" class="active">관리자</a>
            <a href="<?php echo G5_URL; ?>/pg/config.php">설정</a>
        </nav>

    </aside>

    <main class="pg-main">
        <?php include_once(G5_PATH.'/pg/live_status.php'); ?>

        <div class="pg-container">
    <div class="page-title">포인트 선물 관리</div>

    <div class="stats-grid col-4">
        <div class="stat-card">
            <div class="stat-label">전체 거래</div>
            <div class="stat-value"><?php echo number_format($stats['total_count'] / 2); ?>건</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">전체 포인트</div>
            <div class="stat-value"><?php echo number_format($stats['total_points']); ?>P</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">참여 회원</div>
            <div class="stat-value"><?php echo number_format($stats['total_users']); ?>명</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">활동 일수</div>
            <div class="stat-value"><?php echo number_format($stats['active_days']); ?>일</div>
        </div>
    </div>

    <div class="search-box">
        <form method="get" action="">
            <div class="search-form">
                <select name="search_type" class="search-select">
                    <option value="mb_id" <?php echo $search_type == 'mb_id' ? 'selected' : ''; ?>>회원아이디</option>
                    <option value="po_rel_id" <?php echo $search_type == 'po_rel_id' ? 'selected' : ''; ?>>상대방아이디</option>
                    <option value="po_content" <?php echo $search_type == 'po_content' ? 'selected' : ''; ?>>내용</option>
                </select>
                <input type="text" name="search_keyword" class="search-input" placeholder="검색어 입력" value="<?php echo htmlspecialchars($search_keyword); ?>">
                <button type="submit" class="search-btn">검색</button>
            </div>
            <div class="search-form-date">
                <input type="date" name="start_date" class="search-input" value="<?php echo htmlspecialchars($start_date); ?>">
                <span class="date-separator">~</span>
                <input type="date" name="end_date" class="search-input" value="<?php echo htmlspecialchars($end_date); ?>">
            </div>
        </form>

        <div class="action-buttons">
            <?php
            $excel_params = "search_type={$search_type}&search_keyword=" . urlencode($search_keyword);
            $excel_params .= "&start_date={$start_date}&end_date={$end_date}";
            ?>
            <a href="<?php echo G5_URL; ?>/pg/admin_excel.php?<?php echo $excel_params; ?>" class="btn-excel">엑셀 다운로드</a>
        </div>
    </div>

    <?php if ($total_count > 0) { ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>번호</th>
                <th>회원아이디</th>
                <th>포인트</th>
                <th>내용</th>
                <th>상대방</th>
                <th>일시</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $num = $total_count - $offset;
            while ($row = sql_fetch_array($result)) {
                $point_class = $row['po_point'] > 0 ? 'point-plus' : 'point-minus';
                $point_prefix = $row['po_point'] > 0 ? '+' : '';
            ?>
            <tr>
                <td><?php echo $num--; ?></td>
                <td><?php echo htmlspecialchars($row['mb_id']); ?></td>
                <td class="<?php echo $point_class; ?>">
                    <?php echo $point_prefix . number_format($row['po_point']); ?>P
                </td>
                <td><?php echo htmlspecialchars($row['po_content']); ?></td>
                <td><?php echo htmlspecialchars($row['po_rel_id']); ?></td>
                <td><?php echo $row['po_datetime']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <?php
            $total_sum = $search_stats['plus_points'] + $search_stats['minus_points'];
            $bg_color = $total_sum >= 0 ? '#f0fdf4' : '#fef2f2';
            $border_color = $total_sum >= 0 ? '#86efac' : '#fca5a5';
            ?>
            <tr style="background: <?php echo $bg_color; ?>; font-weight: 600; border-top: 2px solid <?php echo $border_color; ?>;">
                <td colspan="2" style="text-align: right; padding-right: 20px; color: #666; font-size: 12px;">검색 결과 합계</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="point-plus" style="font-size: 12px;">+<?php echo number_format($search_stats['plus_points']); ?>P</span>
                        <span style="color: #ccc;">|</span>
                        <span class="point-minus" style="font-size: 12px;"><?php echo number_format($search_stats['minus_points']); ?>P</span>
                        <span style="color: #ccc;">|</span>
                        <span class="<?php echo $total_sum >= 0 ? 'point-plus' : 'point-minus'; ?>" style="font-size: 14px; font-weight: 700;">
                            = <?php echo ($total_sum >= 0 ? '+' : '') . number_format($total_sum); ?>P
                        </span>
                    </div>
                </td>
                <td colspan="3" style="color: #666; font-size: 11px;">
                    총 <?php echo number_format($search_stats['total_count']); ?>건 (참여 <?php echo number_format($search_stats['total_users']); ?>명)
                </td>
            </tr>
        </tfoot>
    </table>

    <?php if ($total_pages > 1) { ?>
    <div class="pagination">
        <?php
        $query_string = "search_type={$search_type}&search_keyword=" . urlencode($search_keyword);
        $query_string .= "&start_date={$start_date}&end_date={$end_date}";
        $start_page = max(1, $page - 2);
        $end_page = min($total_pages, $page + 2);

        if ($page > 1) {
            echo '<a href="?page=1&' . $query_string . '">처음</a>';
            echo '<a href="?page=' . ($page - 1) . '&' . $query_string . '">이전</a>';
        }

        for ($i = $start_page; $i <= $end_page; $i++) {
            if ($i == $page) {
                echo '<span class="current">' . $i . '</span>';
            } else {
                echo '<a href="?page=' . $i . '&' . $query_string . '">' . $i . '</a>';
            }
        }

        if ($page < $total_pages) {
            echo '<a href="?page=' . ($page + 1) . '&' . $query_string . '">다음</a>';
            echo '<a href="?page=' . $total_pages . '&' . $query_string . '">끝</a>';
        }
        ?>
    </div>
    <?php } ?>

    <?php } else { ?>
    <div class="empty-state">
        검색 결과가 없습니다
    </div>
    <?php } ?>
        </div>
    </main>
</div>

<?php
include_once(G5_PATH.'/_tail.php');
?>