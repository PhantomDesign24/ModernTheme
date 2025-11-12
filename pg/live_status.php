<?php
if (!defined('_GNUBOARD_')) exit;

// 오늘 통계
$today = date('Y-m-d');
$sql_today = "SELECT
                COUNT(*)/2 as today_count,
                SUM(CASE WHEN po_point > 0 THEN po_point ELSE 0 END) as today_point
              FROM {$g5['point_table']}
              WHERE po_rel_table = '@pointgift'
              AND DATE(po_datetime) = '{$today}'";
$today_result = sql_query($sql_today);
$today_stats = sql_fetch_array($today_result);

// 최근 선물 (5건)
$sql_recent = "SELECT po_point, po_content, po_datetime
               FROM {$g5['point_table']}
               WHERE po_rel_table = '@pointgift'
               AND po_point > 0
               ORDER BY po_datetime DESC
               LIMIT 5";
$recent_result = sql_query($sql_recent);
?>

<style>
.live-status {
    background: #111;
    border-radius: 4px;
    padding: 8px 12px;
    margin-bottom: 16px;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 11px;
}
.live-badge {
    background: #dc2626;
    color: #fff;
    font-size: 8px;
    padding: 2px 5px;
    border-radius: 2px;
    font-weight: 700;
    animation: blink 1.5s infinite;
    flex-shrink: 0;
}
@keyframes blink {
    0%, 50%, 100% { opacity: 1; }
    25%, 75% { opacity: 0.5; }
}
.live-stats-inline {
    display: flex;
    gap: 10px;
    color: #fff;
    flex-shrink: 0;
    font-family: 'Courier New', monospace;
    font-weight: 600;
}
.live-stats-inline span {
    color: #22c55e;
}
.live-divider {
    width: 1px;
    height: 12px;
    background: rgba(255,255,255,0.2);
    flex-shrink: 0;
}
.live-marquee {
    flex: 1;
    overflow: hidden;
    position: relative;
}
.live-marquee-content {
    display: flex;
    gap: 20px;
    animation: marquee 30s linear infinite;
    white-space: nowrap;
}
.live-marquee-content:hover {
    animation-play-state: paused;
}
@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.marquee-item {
    color: #ccc;
    font-size: 11px;
}
.marquee-item strong {
    color: #22c55e;
    font-weight: 700;
}
</style>

<div class="live-status">
    <span class="live-badge">LIVE</span>
    <div class="live-stats-inline">
        오늘 <span><?php echo number_format($today_stats['today_count']); ?>건</span>
        <span><?php echo number_format($today_stats['today_point']); ?>P</span>
    </div>
    <div class="live-divider"></div>
    <div class="live-marquee">
        <div class="live-marquee-content">
            <?php
            $items = [];
            while ($row = sql_fetch_array($recent_result)) {
                preg_match('/\[포인트선물\] (.+?)님으로부터/', $row['po_content'], $matches);
                $sender = $matches[1] ?? '회원';
                $items[] = htmlspecialchars($sender) . '님 <strong>+' . number_format($row['po_point']) . 'P</strong>';
            }
            $marquee_text = implode('  •  ', $items);
            // 마퀴 효과를 위해 2번 출력
            echo '<span class="marquee-item">' . $marquee_text . '  •  ' . $marquee_text . '</span>';
            ?>
        </div>
    </div>
</div>
