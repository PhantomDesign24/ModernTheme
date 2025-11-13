<?php
include_once('../../../common.php');
$page_sql = "SELECT * FROM g5_theme_pages WHERE tp_id = 'company_ceo' AND tp_use = 1 LIMIT 1";
$page_result = sql_query($page_sql);
$page = sql_fetch_array($page_result);
if (!$page) { alert('페이지를 찾을 수 없습니다.', G5_URL); exit; }
$g5['title'] = $page['tp_title'];
include_once(G5_THEME_PATH.'/head.php');
?>

<style>
#phantom_content_title { display: none !important; }

.layout_b { width: 100%; margin: 0; padding: 0; }

/* 섹션 1: 히어로 */
.section_hero {
    width: 100%;
    height: 70vh;
    min-height: 500px;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.hero_content {
    text-align: center;
    max-width: 800px;
    padding: 40px;
}

.hero_label {
    font-size: 14px;
    font-weight: 600;
    color: #ff0000;
    letter-spacing: 2px;
    margin-bottom: 20px;
}

.hero_title {
    font-size: 48px;
    font-weight: 700;
    color: #111;
    margin-bottom: 16px;
    line-height: 1.3;
}

.hero_subtitle {
    font-size: 18px;
    color: #555;
    line-height: 1.7;
}

/* 섹션 2: 메시지 */
.section_message {
    width: 100%;
    background: #fff;
    padding: 100px 40px;
}

.message_inner {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 80px;
}

.message_label {
    font-size: 80px;
    font-weight: 700;
    color: #f0f0f0;
    line-height: 1;
}

.message_content p {
    font-size: 16px;
    line-height: 2;
    color: #333;
    margin-bottom: 20px;
}

.message_sign {
    text-align: right;
    margin-top: 40px;
    font-size: 18px;
    font-weight: 700;
    color: #111;
}

/* 섹션 3: 정보 카드 */
.section_info {
    width: 100%;
    background: #fafafa;
    padding: 80px 40px;
}

.info_grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.info_item {
    background: #fff;
    padding: 32px 20px;
    text-align: center;
    border-top: 3px solid #ff0000;
}

.info_item .icon {
    font-size: 32px;
    color: #111;
    margin-bottom: 16px;
}

.info_item .label {
    font-size: 13px;
    color: #888;
    margin-bottom: 8px;
}

.info_item .value {
    font-size: 20px;
    font-weight: 700;
    color: #111;
}

@media (max-width: 1024px) {
    .message_inner { grid-template-columns: 1fr; gap: 40px; }
    .message_label { font-size: 60px; }
    .info_grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .section_hero { height: 50vh; min-height: 400px; }
    .hero_title { font-size: 32px; }
    .hero_subtitle { font-size: 16px; }
    .section_message, .section_info { padding: 60px 20px; }
    .info_grid { grid-template-columns: 1fr; }
}
</style>

<div class="layout_b">
    <div class="section_hero">
        <div class="hero_content">
            <div class="hero_label">CEO MESSAGE</div>
            <h2 class="hero_title"><?php echo htmlspecialchars($page['tp_title']); ?></h2>
            <p class="hero_subtitle">고객을 가장 먼저 생각하는 기업, 고객이 먼저 자랑하는 기업이 되겠습니다.</p>
        </div>
    </div>

    <div class="section_message">
        <div class="message_inner">
            <div class="message_label">CEO</div>
            <div class="message_content">
                <p>안녕하십니까. 저희 회사를 찾아주신 고객 여러분께 진심으로 감사드립니다.</p>
                <p>저희는 끊임없는 혁신과 도전정신으로 업계 최고의 서비스를 제공하기 위해 노력하고 있습니다.</p>
                <p>앞으로도 변함없는 관심과 성원을 부탁드립니다.</p>
                <div class="message_sign">대표이사 홍길동</div>
            </div>
        </div>
    </div>

    <div class="section_info">
        <div class="info_grid">
            <div class="info_item">
                <div class="icon"><i class="fa fa-building"></i></div>
                <div class="label">회사명</div>
                <div class="value">회사명</div>
            </div>
            <div class="info_item">
                <div class="icon"><i class="fa fa-calendar"></i></div>
                <div class="label">설립</div>
                <div class="value">2015년</div>
            </div>
            <div class="info_item">
                <div class="icon"><i class="fa fa-users"></i></div>
                <div class="label">임직원</div>
                <div class="value">50명</div>
            </div>
            <div class="info_item">
                <div class="icon"><i class="fa fa-phone"></i></div>
                <div class="label">연락처</div>
                <div class="value">02-1234-5678</div>
            </div>
        </div>
    </div>
</div>

<?php include_once(G5_THEME_PATH.'/tail.php'); ?>
