<?php
/**
 * FAQ 데이터 API (AJAX용)
 */
include_once('../../../common.php');

// 테이블 자동 생성 (첫 로드시)
$table_check = sql_query("SHOW TABLES LIKE 'g5_theme_faq'");
$table_exists = $table_check && sql_num_rows($table_check) > 0;

if (!$table_exists) {
    $create_sql = "CREATE TABLE IF NOT EXISTS `g5_theme_faq` (
      `faq_id` int(11) NOT NULL AUTO_INCREMENT,
      `faq_category` varchar(50) NOT NULL DEFAULT '' COMMENT '카테고리',
      `faq_question` text NOT NULL COMMENT '질문',
      `faq_answer` text NOT NULL COMMENT '답변',
      `faq_order` int(11) NOT NULL DEFAULT 0 COMMENT '정렬 순서',
      `faq_use` tinyint(1) NOT NULL DEFAULT 1 COMMENT '사용 여부',
      `faq_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '등록일',
      PRIMARY KEY (`faq_id`),
      KEY `faq_order` (`faq_order`),
      KEY `faq_use` (`faq_use`),
      KEY `faq_category` (`faq_category`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    sql_query($create_sql);

    // 기본 샘플 데이터
    $sample_sql = "INSERT INTO `g5_theme_faq` (`faq_category`, `faq_question`, `faq_answer`, `faq_order`, `faq_use`) VALUES
    ('일반', '서비스 이용 방법이 궁금합니다.', '회원가입 후 로그인하시면 모든 서비스를 이용하실 수 있습니다. 자세한 내용은 이용가이드를 참고해주세요.', 1, 1),
    ('일반', '회원가입은 어떻게 하나요?', '상단의 회원가입 버튼을 클릭하신 후 필요한 정보를 입력하시면 됩니다. 이메일 인증 후 서비스를 이용하실 수 있습니다.', 2, 1),
    ('결제', '결제 수단은 어떤 것이 있나요?', '신용카드, 체크카드, 계좌이체, 가상계좌 등 다양한 결제 수단을 지원합니다.', 3, 1),
    ('결제', '환불 정책은 어떻게 되나요?', '구매일로부터 7일 이내 미사용 상품에 한해 전액 환불이 가능합니다.', 4, 1),
    ('기술', '모바일에서도 이용 가능한가요?', '네, 반응형 웹으로 제작되어 PC, 태블릿, 모바일 모든 기기에서 이용 가능합니다.', 5, 1),
    ('기술', '어떤 브라우저를 지원하나요?', 'Chrome, Firefox, Safari, Edge 등 최신 버전의 모든 주요 브라우저를 지원합니다.', 6, 1)";

    sql_query($sample_sql);
}

// FAQ 데이터 가져오기
$faq_sql = "SELECT * FROM g5_theme_faq WHERE faq_use = 1 ORDER BY faq_category ASC, faq_order ASC, faq_id ASC";
$faq_result = sql_query($faq_sql);

// 카테고리별로 그룹화
$faq_by_category = array();
while ($row = sql_fetch_array($faq_result)) {
    $faq_by_category[$row['faq_category']][] = $row;
}

// HTML 출력
ob_start();
?>

<?php if (!empty($faq_by_category)) { ?>
<div class="faq_categories">
    <button class="category_btn active" data-category="all">
        전체
    </button>
    <?php
    foreach (array_keys($faq_by_category) as $category) {
    ?>
    <button class="category_btn" data-category="<?php echo htmlspecialchars($category); ?>">
        <?php echo htmlspecialchars($category); ?>
    </button>
    <?php
    }
    ?>
</div>

<div class="faq_content_wrapper">
    <!-- 전체 카테고리 (모든 FAQ 표시) -->
    <div class="faq_category_group active" data-category="all">
        <?php
        foreach ($faq_by_category as $category => $items) {
            foreach ($items as $item) {
        ?>
        <div class="faq_item">
            <button class="faq_question_btn">
                <span class="faq_icon">Q</span>
                <span class="faq_question_text"><?php echo htmlspecialchars($item['faq_question']); ?></span>
                <i class="fa fa-chevron-down faq_toggle_icon"></i>
            </button>
            <div class="faq_answer">
                <span class="faq_icon">A</span>
                <div class="faq_answer_text"><?php echo $item['faq_answer']; ?></div>
            </div>
        </div>
        <?php
            }
        }
        ?>
    </div>

    <!-- 카테고리별 그룹 -->
    <?php
    foreach ($faq_by_category as $category => $items) {
    ?>
    <div class="faq_category_group" data-category="<?php echo htmlspecialchars($category); ?>">
        <?php foreach ($items as $idx => $item) { ?>
        <div class="faq_item">
            <button class="faq_question_btn">
                <span class="faq_icon">Q</span>
                <span class="faq_question_text"><?php echo htmlspecialchars($item['faq_question']); ?></span>
                <i class="fa fa-chevron-down faq_toggle_icon"></i>
            </button>
            <div class="faq_answer">
                <span class="faq_icon">A</span>
                <div class="faq_answer_text"><?php echo $item['faq_answer']; ?></div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php
    }
    ?>
</div>

<?php if ($is_admin) { ?>
<div class="admin_link_wrap">
    <a href="javascript:void(0);" class="admin_link" onclick="openFaqAdmin()">
        <i class="fa fa-cog"></i> FAQ 관리
    </a>
</div>
<?php } ?>

<?php } else { ?>
<div class="empty_message">
    <i class="fa fa-question-circle"></i>
    <p>등록된 FAQ가 없습니다.</p>
    <?php if ($is_admin) { ?>
    <a href="javascript:void(0);" class="admin_link" onclick="openFaqAdmin()">
        <i class="fa fa-cog"></i> FAQ 관리
    </a>
    <?php } ?>
</div>
<?php } ?>

<?php
$html = ob_get_clean();
echo $html;
?>
