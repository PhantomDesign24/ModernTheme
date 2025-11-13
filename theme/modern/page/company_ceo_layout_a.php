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

.layout_a {
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 16px;
    display: grid;
    grid-template-columns: 400px 1fr 400px;
    grid-template-rows: auto auto auto;
    gap: 16px;
}

.hero_image {
    grid-column: 1 / 3;
    grid-row: 1 / 3;
    height: 600px;
    background: #333;
    position: relative;
}

.hero_text {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(255,255,255,0.95);
    padding: 24px;
    border-left: 4px solid #ff0000;
    max-width: 400px;
}

.hero_text h2 { font-size: 24px; font-weight: 700; color: #111; margin-bottom: 8px; }
.hero_text p { font-size: 14px; color: #555; line-height: 1.6; }

.profile_card {
    grid-column: 3;
    grid-row: 1;
    background: #fafafa;
    padding: 20px;
    border: 1px solid #e5e5e5;
}

.profile_img {
    width: 100%;
    height: 280px;
    background: #ddd;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile_img i { font-size: 48px; color: #aaa; }
.profile_name { font-size: 20px; font-weight: 700; color: #111; margin-bottom: 4px; }
.profile_position { font-size: 14px; color: #666; }

.info_card {
    grid-column: 3;
    grid-row: 2;
    background: #fff;
    padding: 20px;
    border: 1px solid #e5e5e5;
}

.info_title { font-size: 18px; font-weight: 700; color: #111; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #e5e5e5; }
.info_row { display: flex; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
.info_label { width: 80px; font-size: 13px; font-weight: 600; color: #888; }
.info_value { flex: 1; font-size: 14px; color: #333; }

.message_section {
    grid-column: 1 / 4;
    grid-row: 3;
    background: #fff;
    padding: 24px;
    border: 1px solid #e5e5e5;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
}

.message_col p { font-size: 15px; line-height: 1.8; color: #333; margin-bottom: 16px; }
.signature { grid-column: 1 / 3; text-align: right; margin-top: 16px; padding-top: 16px; border-top: 1px solid #f0f0f0; }
.signature span { font-size: 18px; font-weight: 700; color: #111; }

@media (max-width: 1024px) {
    .layout_a { grid-template-columns: 1fr; }
    .hero_image, .profile_card, .info_card, .message_section { grid-column: 1; }
    .message_section { grid-template-columns: 1fr; }
}
</style>

<div class="layout_a">
    <div class="hero_image">
        <div class="hero_text">
            <h2><?php echo htmlspecialchars($page['tp_title']); ?></h2>
            <p>고객을 가장 먼저 생각하는 기업</p>
        </div>
    </div>

    <div class="profile_card">
        <div class="profile_img"><i class="fa fa-user"></i></div>
        <div class="profile_name">홍길동</div>
        <div class="profile_position">대표이사 / CEO</div>
    </div>

    <div class="info_card">
        <div class="info_title">회사 정보</div>
        <div class="info_row"><div class="info_label">회사명</div><div class="info_value">회사명</div></div>
        <div class="info_row"><div class="info_label">설립</div><div class="info_value">2015년</div></div>
        <div class="info_row"><div class="info_label">연락처</div><div class="info_value">02-1234-5678</div></div>
    </div>

    <div class="message_section">
        <div class="message_col">
            <p>안녕하십니까. 저희 회사를 방문해주셔서 감사드립니다.</p>
            <p>고객 만족을 최우선으로 하는 기업이 되겠습니다.</p>
        </div>
        <div class="message_col">
            <p>끊임없는 혁신과 도전으로 최고의 서비스를 제공합니다.</p>
            <p>앞으로도 변함없는 관심 부탁드립니다.</p>
        </div>
        <div class="signature">대표이사 <span>홍길동</span></div>
    </div>
</div>

<?php include_once(G5_THEME_PATH.'/tail.php'); ?>
