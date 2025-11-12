<?php
include_once('../../../common.php');

// 페이지 데이터 가져오기
$page_sql = "SELECT * FROM g5_theme_pages WHERE tp_id = 'company_history' AND tp_use = 1 LIMIT 1";
$page_result = sql_query($page_sql);
$page = sql_fetch_array($page_result);

if (!$page) {
    alert('페이지를 찾을 수 없습니다.', G5_URL);
    exit;
}

// JSON 데이터 파싱 (연혁 데이터)
$history_data = [];
if (!empty($page['tp_data'])) {
    $history_data = json_decode($page['tp_data'], true);
}

// 기본 연혁 데이터 (JSON이 없을 경우)
if (empty($history_data)) {
    $history_data = [
        ['year' => '2025', 'items' => [
            ['month' => '01', 'content' => '신규 서비스 런칭'],
        ]],
        ['year' => '2024', 'items' => [
            ['month' => '06', 'content' => '매출 100억 달성'],
            ['month' => '03', 'content' => '글로벌 시장 진출'],
        ]],
        ['year' => '2023', 'items' => [
            ['month' => '11', 'content' => '우수 기업 대상 수상'],
            ['month' => '08', 'content' => '본사 이전'],
        ]],
        ['year' => '2020', 'items' => [
            ['month' => '12', 'content' => '기술 특허 등록'],
            ['month' => '05', 'content' => 'ISO 인증 획득'],
        ]],
        ['year' => '2015', 'items' => [
            ['month' => '09', 'content' => '직원 100명 돌파'],
        ]],
        ['year' => '2010', 'items' => [
            ['month' => '03', 'content' => '회사 설립'],
        ]],
    ];
}

$g5['title'] = $page['tp_title'];

include_once(G5_THEME_PATH.'/head.php');
?>

<style>
.page_container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 80px 40px;
}

.page_header {
    text-align: center;
    margin-bottom: 100px;
}

.page_header h2 {
    font-size: 48px;
    color: #000;
    margin-bottom: 16px;
    font-weight: 700;
    letter-spacing: -0.03em;
}

.page_header .subtitle {
    font-size: 16px;
    color: #737373;
    font-weight: 400;
}

.history_timeline {
    position: relative;
    padding: 40px 0;
}

.history_timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #E0E0E0;
    transform: translateX(-50%);
}

.history_year {
    margin-bottom: 80px;
    position: relative;
}

.year_marker {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    background: #000;
    color: #fff;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 700;
    z-index: 2;
}

.history_items {
    padding-top: 60px;
}

.history_item {
    position: relative;
    margin-bottom: 48px;
    display: flex;
    align-items: center;
}

.history_item:nth-child(odd) {
    justify-content: flex-start;
}

.history_item:nth-child(even) {
    justify-content: flex-end;
}

.item_content {
    width: 45%;
    background: #FAFAFA;
    padding: 32px;
    border-radius: 4px;
    border: 1px solid #E0E0E0;
    position: relative;
    transition: all 0.2s;
}

.item_content:hover {
    background: #fff;
    border-color: #000;
}

.history_item:nth-child(odd) .item_content {
    margin-right: auto;
    text-align: left;
}

.history_item:nth-child(even) .item_content {
    margin-left: auto;
    text-align: right;
}

.item_content::before {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    background: #000;
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
}

.history_item:nth-child(odd) .item_content::before {
    right: -49px;
}

.history_item:nth-child(even) .item_content::before {
    left: -49px;
}

.item_month {
    display: inline-block;
    background: #000;
    color: #fff;
    padding: 4px 14px;
    border-radius: 2px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 12px;
}

.item_text {
    font-size: 17px;
    color: #000;
    line-height: 1.6;
    font-weight: 600;
    letter-spacing: -0.02em;
}

@media (max-width: 1024px) {
    .page_container {
        padding: 60px 24px;
    }

    .page_header h2 {
        font-size: 36px;
    }

    .page_header {
        margin-bottom: 60px;
    }

    .history_timeline::before {
        left: 20px;
    }

    .year_marker {
        left: 20px;
        transform: none;
        width: 70px;
        height: 70px;
        font-size: 20px;
    }

    .history_items {
        padding-left: 90px;
        padding-top: 20px;
    }

    .history_item {
        justify-content: flex-start !important;
        margin-bottom: 32px;
    }

    .item_content {
        width: 100% !important;
        text-align: left !important;
        margin: 0 !important;
    }

    .item_content::before {
        left: -50px !important;
        right: auto !important;
    }
}
</style>

<div class="page_container">
    <div class="page_header">
        <h2><?php echo htmlspecialchars($page['tp_title']); ?></h2>
        <?php if ($page['tp_subtitle']) { ?>
        <p class="subtitle"><?php echo htmlspecialchars($page['tp_subtitle']); ?></p>
        <?php } ?>
    </div>

    <div class="history_timeline">
        <?php foreach ($history_data as $year_data) { ?>
        <div class="history_year">
            <div class="year_marker"><?php echo htmlspecialchars($year_data['year']); ?></div>

            <div class="history_items">
                <?php foreach ($year_data['items'] as $item) { ?>
                <div class="history_item">
                    <div class="item_content">
                        <div class="item_month"><?php echo htmlspecialchars($item['month']); ?>월</div>
                        <div class="item_text"><?php echo htmlspecialchars($item['content']); ?></div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<?php
include_once(G5_THEME_PATH.'/tail.php');
?>
