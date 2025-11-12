<?php
include_once('../../../common.php');

// 페이지 데이터 가져오기
$page_sql = "SELECT * FROM g5_theme_pages WHERE tp_id = 'company_vision' AND tp_use = 1 LIMIT 1";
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

.vision_content {
    background: #000;
    color: #fff;
    padding: 80px 60px;
    border-radius: 4px;
    text-align: center;
    margin-bottom: 80px;
}

.vision_content h3 {
    font-size: 36px;
    margin-bottom: 32px;
    font-weight: 700;
    letter-spacing: -0.03em;
}

.vision_content p {
    font-size: 20px;
    line-height: 1.8;
    opacity: 0.9;
}

.vision_text_content {
    background: #FAFAFA;
    padding: 60px;
    border-radius: 4px;
    margin-bottom: 60px;
    border: 1px solid #E0E0E0;
}

.vision_text_content h3 {
    font-size: 28px;
    color: #000;
    margin-bottom: 24px;
    font-weight: 700;
    letter-spacing: -0.03em;
}

.vision_text_content p {
    font-size: 17px;
    line-height: 1.8;
    color: #404040;
    margin-bottom: 16px;
}

.vision_text_content ul {
    list-style: none;
    padding: 0;
    margin: 24px 0;
}

.vision_text_content ul li {
    padding: 16px 20px;
    margin-bottom: 12px;
    background: #fff;
    border-left: 3px solid #000;
    border-radius: 2px;
    font-size: 16px;
    color: #000;
    transition: all 0.2s;
    font-weight: 600;
}

.vision_text_content ul li:hover {
    background: #000;
    color: #fff;
}

.core_values {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
    margin-top: 60px;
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
    background: #000;
    color: #fff;
    border-color: #000;
}

.value_card:hover i {
    color: #fff;
}

.value_card:hover h4 {
    color: #fff;
}

.value_card:hover p {
    color: rgba(255, 255, 255, 0.8);
}

.value_icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 24px;
    background: #000;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: #fff;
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
    line-height: 1.7;
    color: #737373;
}

.goals_section {
    margin-top: 80px;
    padding: 80px 60px;
    background: #FAFAFA;
    border-radius: 4px;
    border: 1px solid #E0E0E0;
}

.goals_section h3 {
    font-size: 32px;
    color: #000;
    text-align: center;
    margin-bottom: 60px;
    font-weight: 700;
    letter-spacing: -0.03em;
}

.goals_grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.goal_item {
    background: #fff;
    padding: 32px;
    border-radius: 4px;
    display: flex;
    gap: 24px;
    border: 1px solid #E0E0E0;
    transition: all 0.2s;
}

.goal_item:hover {
    border-color: #000;
}

.goal_number {
    font-size: 48px;
    font-weight: 700;
    color: #000;
    line-height: 1;
}

.goal_content h5 {
    font-size: 18px;
    color: #000;
    margin-bottom: 12px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.goal_content p {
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

    .page_header {
        margin-bottom: 60px;
    }

    .vision_content {
        padding: 50px 32px;
    }

    .vision_content h3 {
        font-size: 28px;
    }

    .vision_content p {
        font-size: 16px;
    }

    .vision_text_content {
        padding: 40px 24px;
    }

    .core_values {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .goals_section {
        padding: 50px 24px;
    }

    .goals_grid {
        grid-template-columns: 1fr;
    }

    .goal_item {
        padding: 24px;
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

    <div class="vision_content">
        <h3>Vision</h3>
        <p>고객과 함께 성장하는<br>최고의 디지털 파트너</p>
    </div>

    <?php if ($page['tp_content']) { ?>
    <div class="vision_text_content">
        <?php echo $page['tp_content']; ?>
    </div>
    <?php } ?>

    <div class="core_values">
        <div class="value_card">
            <div class="value_icon">
                <i class="fa fa-heart"></i>
            </div>
            <h4>Passion</h4>
            <p>열정을 가지고 최선을 다하며,<br>끊임없이 도전하고 혁신합니다.</p>
        </div>
        <div class="value_card">
            <div class="value_icon">
                <i class="fa fa-users"></i>
            </div>
            <h4>Teamwork</h4>
            <p>서로 존중하고 협력하여<br>최상의 결과를 만들어냅니다.</p>
        </div>
        <div class="value_card">
            <div class="value_icon">
                <i class="fa fa-star"></i>
            </div>
            <h4>Excellence</h4>
            <p>최고의 품질과 전문성으로<br>고객의 기대를 뛰어넘습니다.</p>
        </div>
    </div>

    <div class="goals_section">
        <h3>2025 핵심 목표</h3>
        <div class="goals_grid">
            <div class="goal_item">
                <div class="goal_number">01</div>
                <div class="goal_content">
                    <h5>고객 만족도 95% 달성</h5>
                    <p>최상의 서비스와 품질로 고객의 신뢰를 얻습니다.</p>
                </div>
            </div>
            <div class="goal_item">
                <div class="goal_number">02</div>
                <div class="goal_content">
                    <h5>시장 점유율 30% 달성</h5>
                    <p>업계 선두주자로서의 입지를 굳건히 다집니다.</p>
                </div>
            </div>
            <div class="goal_item">
                <div class="goal_number">03</div>
                <div class="goal_content">
                    <h5>글로벌 진출 확대</h5>
                    <p>아시아를 넘어 글로벌 시장으로 진출합니다.</p>
                </div>
            </div>
            <div class="goal_item">
                <div class="goal_number">04</div>
                <div class="goal_content">
                    <h5>기술 혁신 투자 확대</h5>
                    <p>AI, 빅데이터 등 미래 기술에 투자합니다.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once(G5_THEME_PATH.'/tail.php');
?>
