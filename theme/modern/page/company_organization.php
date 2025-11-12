<?php
include_once('../../../common.php');

// 페이지 데이터 가져오기
$page_sql = "SELECT * FROM g5_theme_pages WHERE tp_id = 'company_organization' AND tp_use = 1 LIMIT 1";
$page_result = sql_query($page_sql);
$page = sql_fetch_array($page_result);

if (!$page) {
    alert('페이지를 찾을 수 없습니다.', G5_URL);
    exit;
}

// JSON 데이터 파싱
$org_data = [];
if (!empty($page['tp_data'])) {
    $org_data = json_decode($page['tp_data'], true);
}

// 기본 조직도 데이터
if (empty($org_data)) {
    $org_data = [
        'ceo' => ['title' => '대표이사', 'name' => '홍길동'],
        'departments' => [
            ['title' => '경영지원본부', 'teams' => ['인사팀', '재무팀', '총무팀']],
            ['title' => '기술개발본부', 'teams' => ['개발1팀', '개발2팀', 'QA팀']],
            ['title' => '영업마케팅본부', 'teams' => ['영업팀', '마케팅팀', 'CS팀']],
            ['title' => '디자인본부', 'teams' => ['UX팀', 'UI팀', '기획팀']],
        ]
    ];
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

.org_chart {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.org_ceo {
    margin-bottom: 80px;
    position: relative;
}

.org_ceo::after {
    content: '';
    position: absolute;
    bottom: -40px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 40px;
    background: #E0E0E0;
}

.org_box {
    background: #000;
    color: #fff;
    padding: 32px 56px;
    border-radius: 4px;
    text-align: center;
    transition: all 0.2s;
    min-width: 200px;
}

.org_box:hover {
    background: #171717;
}

.org_box .position {
    font-size: 13px;
    opacity: 0.7;
    margin-bottom: 8px;
}

.org_box .name {
    font-size: 22px;
    font-weight: 700;
}

.org_departments {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 32px;
    width: 100%;
}

.dept_card {
    background: #fff;
    border-radius: 4px;
    overflow: hidden;
    border: 1px solid #E0E0E0;
    transition: all 0.2s;
}

.dept_card:hover {
    border-color: #000;
}

.dept_header {
    background: #FAFAFA;
    border-bottom: 1px solid #E0E0E0;
    padding: 24px;
    text-align: center;
}

.dept_header h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    color: #000;
    letter-spacing: -0.02em;
}

.dept_body {
    padding: 24px;
}

.team_list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.team_list li {
    padding: 12px 16px;
    margin-bottom: 8px;
    background: #FAFAFA;
    border-radius: 2px;
    font-size: 15px;
    color: #000;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.team_list li:last-child {
    margin-bottom: 0;
}

.team_list li::before {
    content: '\f0c0';
    font-family: 'FontAwesome';
    color: #000;
    font-size: 14px;
}

.team_list li:hover {
    background: #000;
    color: #fff;
}

.team_list li:hover::before {
    color: #fff;
}

.org_stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-top: 100px;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
}

.stat_card {
    text-align: center;
    padding: 32px 20px;
    background: #FAFAFA;
    border-radius: 4px;
    border: 1px solid #E0E0E0;
    transition: all 0.2s;
}

.stat_card:hover {
    background: #fff;
    border-color: #000;
}

.stat_card i {
    font-size: 32px;
    color: #000;
    margin-bottom: 16px;
}

.stat_card .number {
    font-size: 32px;
    font-weight: 700;
    color: #000;
    margin-bottom: 8px;
}

.stat_card .label {
    font-size: 13px;
    color: #737373;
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

    .org_departments {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .org_stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-top: 60px;
    }

    .org_box {
        padding: 24px 40px;
        min-width: auto;
    }

    .org_ceo {
        margin-bottom: 60px;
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

    <div class="org_chart">
        <!-- CEO -->
        <div class="org_ceo">
            <div class="org_box">
                <div class="position"><?php echo htmlspecialchars($org_data['ceo']['title']); ?></div>
                <div class="name"><?php echo htmlspecialchars($org_data['ceo']['name']); ?></div>
            </div>
        </div>

        <!-- 부서 -->
        <div class="org_departments">
            <?php foreach ($org_data['departments'] as $dept) { ?>
            <div class="dept_card">
                <div class="dept_header">
                    <h3><?php echo htmlspecialchars($dept['title']); ?></h3>
                </div>
                <div class="dept_body">
                    <ul class="team_list">
                        <?php foreach ($dept['teams'] as $team) { ?>
                        <li><?php echo htmlspecialchars($team); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <!-- 통계 -->
    <div class="org_stats">
        <div class="stat_card">
            <i class="fa fa-building-o"></i>
            <div class="number">4</div>
            <div class="label">본부</div>
        </div>
        <div class="stat_card">
            <i class="fa fa-sitemap"></i>
            <div class="number">12</div>
            <div class="label">팀</div>
        </div>
        <div class="stat_card">
            <i class="fa fa-users"></i>
            <div class="number">150+</div>
            <div class="label">임직원</div>
        </div>
        <div class="stat_card">
            <i class="fa fa-trophy"></i>
            <div class="number">15</div>
            <div class="label">수상 경력</div>
        </div>
    </div>
</div>

<?php
include_once(G5_THEME_PATH.'/tail.php');
?>
