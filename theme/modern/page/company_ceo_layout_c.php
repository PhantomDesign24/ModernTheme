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

.layout_c {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 60px 40px;
}

/* 큰 타이틀 섹션 */
.mega_title {
    margin-bottom: 60px;
    border-bottom: 2px solid #111;
    padding-bottom: 20px;
}

.mega_title h1 {
    font-size: 64px;
    font-weight: 700;
    color: #111;
    line-height: 1.2;
    margin-bottom: 12px;
}

.mega_title p {
    font-size: 20px;
    color: #666;
    font-weight: 300;
}

/* 3단 그리드 */
.three_col {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 40px;
    margin-bottom: 60px;
}

.col_profile {
    grid-column: 1;
}

.profile_photo {
    width: 100%;
    height: 400px;
    background: #e0e0e0;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile_photo i { font-size: 60px; color: #bbb; }

.profile_info {
    text-align: center;
    padding: 20px;
    background: #fafafa;
}

.profile_info .name {
    font-size: 24px;
    font-weight: 700;
    color: #111;
    margin-bottom: 8px;
}

.profile_info .title {
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
}

.profile_info .desc {
    font-size: 13px;
    color: #888;
    line-height: 1.6;
}

.col_message {
    grid-column: 2 / 4;
    columns: 2;
    column-gap: 40px;
}

.col_message p {
    font-size: 15px;
    line-height: 1.9;
    color: #333;
    margin-bottom: 16px;
    break-inside: avoid;
}

.signature_box {
    margin-top: 40px;
    padding: 20px;
    background: #111;
    color: #fff;
    text-align: center;
}

.signature_box .name {
    font-size: 20px;
    font-weight: 700;
}

.signature_box .position {
    font-size: 13px;
    color: #ccc;
    margin-top: 4px;
}

/* 하단 정보 바 */
.info_bar {
    display: flex;
    background: #111;
    color: #fff;
}

.info_bar_item {
    flex: 1;
    padding: 24px 20px;
    text-align: center;
    border-right: 1px solid #333;
}

.info_bar_item:last-child { border-right: none; }

.info_bar_item .label {
    font-size: 12px;
    color: #999;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.info_bar_item .value {
    font-size: 18px;
    font-weight: 700;
    color: #fff;
}

@media (max-width: 1024px) {
    .three_col { grid-template-columns: 1fr; }
    .col_profile { grid-column: 1; }
    .col_message { grid-column: 1; columns: 1; }
    .info_bar { flex-wrap: wrap; }
    .info_bar_item { flex: 1 1 50%; border-bottom: 1px solid #333; }
}

@media (max-width: 768px) {
    .layout_c { padding: 40px 20px; }
    .mega_title h1 { font-size: 36px; }
    .mega_title p { font-size: 16px; }
    .profile_photo { height: 300px; }
    .info_bar_item { flex: 1 1 100%; }
}
</style>

<div class="layout_c">
    <!-- 메가 타이틀 -->
    <div class="mega_title">
        <h1><?php echo htmlspecialchars($page['tp_title']); ?></h1>
        <p>고객을 가장 먼저 생각하는 기업</p>
    </div>

    <!-- 3단 그리드 -->
    <div class="three_col">
        <div class="col_profile">
            <div class="profile_photo">
                <i class="fa fa-user"></i>
            </div>
            <div class="profile_info">
                <div class="name">홍길동</div>
                <div class="title">대표이사</div>
                <div class="desc">고객과 함께 성장하는 기업을 만들어갑니다</div>
            </div>
        </div>

        <div class="col_message">
            <p>안녕하십니까. 저희 회사를 찾아주신 고객 여러분께 진심으로 감사드립니다.</p>
            <p>저희는 2015년 설립 이래 끊임없는 혁신과 도전정신으로 업계 최고의 서비스를 제공하기 위해 노력해왔습니다.</p>
            <p>우리는 단순히 제품과 서비스를 제공하는 것을 넘어, 고객의 성공 파트너가 되고자 합니다.</p>
            <p>앞으로도 저희는 초심을 잃지 않고 고객 중심의 경영철학을 바탕으로 더 나은 가치를 창출하겠습니다.</p>
            <p>감사합니다.</p>
        </div>
    </div>

    <!-- 서명 박스 -->
    <div class="signature_box">
        <div class="name">홍 길 동</div>
        <div class="position">CEO / 대표이사</div>
    </div>

    <!-- 정보 바 -->
    <div class="info_bar">
        <div class="info_bar_item">
            <div class="label">Company</div>
            <div class="value">회사명</div>
        </div>
        <div class="info_bar_item">
            <div class="label">Founded</div>
            <div class="value">2015</div>
        </div>
        <div class="info_bar_item">
            <div class="label">Employees</div>
            <div class="value">50명</div>
        </div>
        <div class="info_bar_item">
            <div class="label">Contact</div>
            <div class="value">02-1234-5678</div>
        </div>
    </div>
</div>

<?php include_once(G5_THEME_PATH.'/tail.php'); ?>
