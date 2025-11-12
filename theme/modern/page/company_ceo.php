<?php
include_once('../../../common.php');

// 페이지 데이터 가져오기
$page_sql = "SELECT * FROM g5_theme_pages WHERE tp_id = 'company_ceo' AND tp_use = 1 LIMIT 1";
$page_result = sql_query($page_sql);
$page = sql_fetch_array($page_result);

if (!$page) {
    alert('페이지를 찾을 수 없습니다.', G5_URL);
    exit;
}

$g5['title'] = $page['tp_title'];

include_once(G5_THEME_PATH.'/head.php');
?>

<style>
.page_container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 80px 40px;
}

.page_header {
    text-align: center;
    margin-bottom: 80px;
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

.ceo_content {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 80px;
    align-items: start;
    margin-bottom: 80px;
}

.ceo_image {
    text-align: center;
}

.ceo_image .image_box {
    width: 100%;
    aspect-ratio: 3/4;
    background: #F5F5F5;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #D4D4D4;
    font-size: 80px;
    margin-bottom: 24px;
    border: 1px solid #E0E0E0;
}

.ceo_image .ceo_name {
    font-size: 20px;
    font-weight: 700;
    color: #000;
    margin-bottom: 8px;
    letter-spacing: -0.02em;
}

.ceo_image .ceo_position {
    font-size: 14px;
    color: #737373;
}

.ceo_message {
    background: #fff;
}

.ceo_message h3 {
    font-size: 32px;
    color: #000;
    margin-bottom: 32px;
    font-weight: 700;
    line-height: 1.4;
    letter-spacing: -0.03em;
}

.ceo_message p {
    font-size: 17px;
    line-height: 1.8;
    color: #404040;
    margin-bottom: 24px;
}

.ceo_message .signature {
    margin-top: 48px;
    text-align: right;
    font-size: 16px;
    color: #737373;
}

.ceo_message .signature strong {
    color: #000;
    font-size: 20px;
    font-weight: 700;
}

.ceo_values {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
    margin-top: 80px;
}

.value_card {
    background: #FAFAFA;
    padding: 48px 32px;
    border-radius: 4px;
    text-align: center;
    border: 1px solid #E0E0E0;
    transition: all 0.2s;
}

.value_card:hover {
    background: #fff;
    border-color: #000;
}

.value_card i {
    font-size: 48px;
    color: #000;
    margin-bottom: 24px;
}

.value_card h4 {
    font-size: 20px;
    color: #000;
    margin-bottom: 16px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.value_card p {
    font-size: 15px;
    color: #737373;
    line-height: 1.6;
}

@media (max-width: 1024px) {
    .page_container {
        padding: 60px 24px;
    }

    .page_header h2 {
        font-size: 36px;
    }

    .ceo_content {
        grid-template-columns: 1fr;
        gap: 48px;
    }

    .ceo_image .image_box {
        max-width: 240px;
        margin: 0 auto 24px;
    }

    .ceo_values {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .ceo_message h3 {
        font-size: 24px;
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

    <div class="ceo_content">
        <div class="ceo_image">
            <div class="image_box">
                <i class="fa fa-user"></i>
            </div>
            <div class="ceo_name">홍길동</div>
            <div class="ceo_position">대표이사</div>
        </div>

        <div class="ceo_message">
            <?php echo $page['tp_content']; ?>
        </div>
    </div>

    <div class="ceo_values">
        <div class="value_card">
            <i class="fa fa-users"></i>
            <h4>고객 중심</h4>
            <p>고객의 성공이 곧 우리의 성공입니다.<br>고객 만족을 최우선으로 생각합니다.</p>
        </div>
        <div class="value_card">
            <i class="fa fa-lightbulb-o"></i>
            <h4>혁신</h4>
            <p>끊임없는 연구와 혁신을 통해<br>최고의 솔루션을 제공합니다.</p>
        </div>
        <div class="value_card">
            <i class="fa fa-trophy"></i>
            <h4>품질</h4>
            <p>최고의 품질과 완벽한 서비스로<br>고객의 신뢰를 얻습니다.</p>
        </div>
    </div>
</div>

<?php
include_once(G5_THEME_PATH.'/tail.php');
?>
