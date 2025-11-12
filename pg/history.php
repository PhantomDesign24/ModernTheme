<?php
include_once('../common.php');

// 로그인 체크
if (!$is_member) {
    alert('회원만 이용하실 수 있습니다.', G5_BBS_URL.'/login.php?url='.urlencode($_SERVER['REQUEST_URI']));
}

$g5['title'] = '포인트 선물 내역';
include_once(G5_PATH.'/_head.php');

// 공통 스타일
include_once(G5_PATH.'/pg/style.php');

// 필터
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// 페이징 설정 로드
$config_file = G5_DATA_PATH . '/point_gift_config.json';
$per_page = 20;
if (file_exists($config_file)) {
    $pg_config = json_decode(file_get_contents($config_file), true);
    $per_page = isset($pg_config['per_page']) ? (int)$pg_config['per_page'] : 20;
}

// 페이징
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// WHERE 조건 생성
$my_id = sql_real_escape_string($member['mb_id']);
$where = "WHERE (mb_id = '{$my_id}' OR po_rel_id = '{$my_id}')";

if ($filter == 'sent') {
    $where .= " AND mb_id = '{$my_id}' AND po_point < 0 AND po_rel_table = '@pointgift'";
} elseif ($filter == 'received') {
    $where .= " AND mb_id = '{$my_id}' AND po_point > 0 AND po_rel_table = '@pointgift'";
} elseif ($filter == 'fee') {
    $where .= " AND po_rel_table = '@pointgift_fee'";
} else {
    $where .= " AND po_rel_table IN ('@pointgift', '@pointgift_fee')";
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
?>

<style>
/* 선물내역 페이지 전용 스타일 */
.filter-btn {
    padding: 6px 14px;
    background: #fff;
    color: #666;
    text-decoration: none;
    border-radius: 4px;
    font-size: 12px;
    border: 1px solid #e5e5e5;
    transition: all 0.2s;
}
.filter-btn:hover {
    border-color: #000;
    color: #000;
}
.filter-btn.active {
    background: #111;
    color: #fff;
    border-color: #111;
}
.history-list {
    border-top: 1px solid #e5e5e5;
}
.history-item {
    padding: 14px 0;
    border-bottom: 1px solid #f5f5f5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}
.history-item:last-child {
    border-bottom: none;
}
.history-info {
    flex: 1;
    min-width: 0;
}
.history-type {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: 600;
    margin-bottom: 6px;
}
.history-type.sent {
    background: #fef2f2;
    color: #dc2626;
}
.history-type.received {
    background: #f0fdf4;
    color: #16a34a;
}
.history-desc {
    font-size: 13px;
    color: #333;
    margin-bottom: 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.history-date {
    font-size: 11px;
    color: #999;
}
.history-point {
    font-size: 16px;
    font-weight: 700;
    white-space: nowrap;
}
.history-point.sent {
    color: #dc2626;
}
.history-point.received {
    color: #16a34a;
}
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #999;
}
.empty-state-icon {
    font-size: 36px;
    margin-bottom: 12px;
}
.empty-state-text {
    font-size: 13px;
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
</style>

<div class="pg-layout">
    <aside class="pg-sidebar">
        <nav class="pg-nav">
            <div class="pg-nav-title">포인트 선물</div>
            <a href="<?php echo G5_URL; ?>/pg/">선물하기</a>
            <a href="<?php echo G5_URL; ?>/pg/history.php" class="active">선물내역</a>
            <?php if ($member['mb_level'] >= 10) { ?>
            <a href="<?php echo G5_URL; ?>/pg/admin.php">관리자</a>
            <a href="<?php echo G5_URL; ?>/pg/config.php">설정</a>
            <?php } ?>
        </nav>

    </aside>

    <main class="pg-main">
        <?php include_once(G5_PATH.'/pg/live_status.php'); ?>

        <div class="pg-container">
    <div class="page-title">선물 내역</div>

    <div style="display: flex; gap: 6px; margin-bottom: 16px;">
        <a href="?filter=all" class="filter-btn <?php echo $filter == 'all' ? 'active' : ''; ?>">전체</a>
        <a href="?filter=sent" class="filter-btn <?php echo $filter == 'sent' ? 'active' : ''; ?>">보낸선물</a>
        <a href="?filter=received" class="filter-btn <?php echo $filter == 'received' ? 'active' : ''; ?>">받은선물</a>
        <?php
        // 수수료 설정 확인
        $config_file = G5_DATA_PATH . '/point_gift_config.json';
        $show_fee = false;
        if (file_exists($config_file)) {
            $pg_config = json_decode(file_get_contents($config_file), true);
            $show_fee = !empty($pg_config['use_commission']);
        }
        if ($show_fee) {
        ?>
        <a href="?filter=fee" class="filter-btn <?php echo $filter == 'fee' ? 'active' : ''; ?>">수수료</a>
        <?php } ?>
    </div>

    <?php
    // 통계 계산
    $sql_stats = "SELECT
                    SUM(CASE WHEN mb_id = '{$my_id}' AND po_point < 0 THEN ABS(po_point) ELSE 0 END) as total_sent,
                    SUM(CASE WHEN mb_id = '{$my_id}' AND po_point > 0 THEN po_point ELSE 0 END) as total_received,
                    COUNT(CASE WHEN mb_id = '{$my_id}' AND po_point < 0 THEN 1 END) as count_sent,
                    COUNT(CASE WHEN mb_id = '{$my_id}' AND po_point > 0 THEN 1 END) as count_received
                  FROM {$g5['point_table']}
                  WHERE mb_id = '{$my_id}' AND po_rel_table IN ('@pointgift', '@pointgift_fee')";
    $stats_result = sql_query($sql_stats);
    $stats = sql_fetch_array($stats_result);
    ?>

    <div class="stats-grid col-3">
        <div class="stat-card">
            <div class="stat-label">전체 내역</div>
            <div class="stat-value"><?php echo number_format($total_count); ?>건</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">보낸 선물</div>
            <div class="stat-value sent">-<?php echo number_format($stats['total_sent']); ?>P</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">받은 선물</div>
            <div class="stat-value received">+<?php echo number_format($stats['total_received']); ?>P</div>
        </div>
    </div>

    <div class="history-list">
        <?php
        if ($total_count > 0) {
            while ($row = sql_fetch_array($result)) {
                $is_sent = $row['po_point'] < 0;
                $type_class = $is_sent ? 'sent' : 'received';
                $type_text = $is_sent ? '보냄' : '받음';
                $point_prefix = $is_sent ? '-' : '+';
                $point_value = abs($row['po_point']);
        ?>
        <div class="history-item">
            <div class="history-info">
                <span class="history-type <?php echo $type_class; ?>"><?php echo $type_text; ?></span>
                <div class="history-desc"><?php echo htmlspecialchars($row['po_content']); ?></div>
                <div class="history-date"><?php echo $row['po_datetime']; ?></div>
            </div>
            <div class="history-point <?php echo $type_class; ?>">
                <?php echo $point_prefix . number_format($point_value); ?>P
            </div>
        </div>
        <?php
            }
        } else {
        ?>
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <div class="empty-state-text">아직 선물 내역이 없습니다</div>
        </div>
        <?php
        }
        ?>
    </div>

    <?php if ($total_pages > 1) { ?>
    <div class="pagination">
        <?php
        $start_page = max(1, $page - 2);
        $end_page = min($total_pages, $page + 2);

        $query_string = 'filter=' . $filter;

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
        </div>
    </main>
</div>

<?php
include_once(G5_PATH.'/_tail.php');
?>