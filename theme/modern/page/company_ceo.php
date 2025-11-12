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
/* 전체 컨테이너 */
.page_container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 100px 40px;
    background: #fff;
}

/* 페이지 헤더 */
.page_header {
    text-align: center;
    margin-bottom: 100px;
    padding-bottom: 40px;
    border-bottom: 1px solid #e5e5e5;
}

.page_header h2 {
    font-size: 42px;
    color: #1a1a1a;
    margin-bottom: 20px;
    font-weight: 700;
    letter-spacing: -0.04em;
    line-height: 1.3;
}

.page_header .subtitle {
    font-size: 18px;
    color: #666;
    font-weight: 400;
    line-height: 1.6;
}

/* CEO 컨텐츠 */
.ceo_content {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 100px;
    align-items: start;
    margin-bottom: 120px;
}

/* CEO 이미지 */
.ceo_image {
    text-align: center;
    position: sticky;
    top: 40px;
}

.ceo_image .image_box {
    width: 100%;
    aspect-ratio: 3/4;
    background: #fff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #e0e0e0;
    font-size: 72px;
    margin-bottom: 28px;
    border: 2px solid #f0f0f0;
    overflow: hidden;
}

.ceo_image .image_box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.ceo_image .ceo_name {
    font-size: 22px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 6px;
    letter-spacing: -0.02em;
}

.ceo_image .ceo_position {
    font-size: 15px;
    color: #666;
    font-weight: 500;
}

/* CEO 메시지 */
.ceo_message {
    background: #fff;
    padding: 20px 0;
}

.ceo_message h3 {
    font-size: 28px;
    color: #1a1a1a;
    margin-bottom: 40px;
    font-weight: 700;
    line-height: 1.5;
    letter-spacing: -0.03em;
    padding-bottom: 20px;
    border-bottom: 2px solid #1a1a1a;
}

.ceo_message p {
    font-size: 18px;
    line-height: 2;
    color: #333;
    margin-bottom: 28px;
    word-break: keep-all;
}

.ceo_message .signature {
    margin-top: 60px;
    padding-top: 30px;
    border-top: 1px solid #e5e5e5;
    text-align: right;
    font-size: 17px;
    color: #666;
}

.ceo_message .signature strong {
    display: block;
    color: #1a1a1a;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 8px;
}

/* 핵심 가치 */
.ceo_values {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
    margin-top: 100px;
    padding-top: 60px;
    border-top: 1px solid #e5e5e5;
}

.value_card {
    background: #fff;
    padding: 56px 40px;
    border-radius: 8px;
    text-align: center;
    border: 2px solid #f0f0f0;
    transition: all 0.3s ease;
}

.value_card:hover {
    border-color: #1a1a1a;
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.value_card i {
    font-size: 52px;
    color: #1a1a1a;
    margin-bottom: 28px;
    display: block;
}

.value_card h4 {
    font-size: 22px;
    color: #1a1a1a;
    margin-bottom: 20px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.value_card p {
    font-size: 16px;
    color: #666;
    line-height: 1.8;
    word-break: keep-all;
}

/* 반응형 디자인 */
@media (max-width: 1024px) {
    .page_container {
        padding: 80px 32px;
    }

    .page_header {
        margin-bottom: 80px;
        padding-bottom: 30px;
    }

    .page_header h2 {
        font-size: 36px;
    }

    .page_header .subtitle {
        font-size: 16px;
    }

    .ceo_content {
        grid-template-columns: 1fr;
        gap: 60px;
        margin-bottom: 80px;
    }

    .ceo_image {
        position: static;
    }

    .ceo_image .image_box {
        max-width: 280px;
        margin: 0 auto 24px;
    }

    .ceo_message h3 {
        font-size: 24px;
        margin-bottom: 32px;
    }

    .ceo_message p {
        font-size: 17px;
        line-height: 1.9;
    }

    .ceo_values {
        grid-template-columns: 1fr;
        gap: 28px;
        margin-top: 80px;
        padding-top: 50px;
    }

    .value_card {
        padding: 44px 32px;
    }
}

@media (max-width: 768px) {
    .page_container {
        padding: 60px 20px;
    }

    .page_header h2 {
        font-size: 32px;
    }

    .ceo_message p {
        font-size: 16px;
    }

    .value_card {
        padding: 36px 24px;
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
