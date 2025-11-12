<?php
if (!defined('_GNUBOARD_')) exit;

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');

// 테마 설정 테이블 자동 생성 및 데이터 불러오기
$table_check = sql_query("SHOW TABLES LIKE 'g5_theme_config'");
if (!$table_check || sql_num_rows($table_check) == 0) {
    // 테이블 생성
    $create_sql = "CREATE TABLE `g5_theme_config` (
      `tc_id` int(11) NOT NULL AUTO_INCREMENT,
      `tc_company_name` varchar(100) DEFAULT NULL,
      `tc_company_desc` text DEFAULT NULL COMMENT '회사 설명',
      `tc_ceo_name` varchar(50) DEFAULT NULL,
      `tc_business_number` varchar(20) DEFAULT NULL,
      `tc_phone` varchar(20) DEFAULT NULL,
      `tc_email` varchar(100) DEFAULT NULL,
      `tc_address` varchar(255) DEFAULT NULL,
      `tc_hours_weekday` varchar(50) DEFAULT '평일 09:00 - 18:00',
      `tc_hours_lunch` varchar(50) DEFAULT '점심 12:00 - 13:00',
      `tc_hours_weekend` varchar(50) DEFAULT '주말/공휴일 휴무',
      `tc_blog_url` varchar(255) DEFAULT NULL,
      `tc_blog_show` tinyint(1) DEFAULT 1,
      `tc_kakao_url` varchar(255) DEFAULT NULL,
      `tc_kakao_show` tinyint(1) DEFAULT 1,
      `tc_instagram_url` varchar(255) DEFAULT NULL,
      `tc_instagram_show` tinyint(1) DEFAULT 0,
      `tc_facebook_url` varchar(255) DEFAULT NULL,
      `tc_facebook_show` tinyint(1) DEFAULT 0,
      `tc_youtube_url` varchar(255) DEFAULT NULL,
      `tc_youtube_show` tinyint(1) DEFAULT 0,
      `tc_twitter_url` varchar(255) DEFAULT NULL,
      `tc_twitter_show` tinyint(1) DEFAULT 0,
      `tc_linkedin_url` varchar(255) DEFAULT NULL,
      `tc_linkedin_show` tinyint(1) DEFAULT 0,
      `tc_tiktok_url` varchar(255) DEFAULT NULL,
      `tc_tiktok_show` tinyint(1) DEFAULT 0,
      `tc_copyright` varchar(255) DEFAULT NULL,
      PRIMARY KEY (`tc_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    sql_query($create_sql);

    // 기본 데이터 삽입
    $insert_sql = "INSERT INTO `g5_theme_config`
        (`tc_company_name`, `tc_company_desc`, `tc_ceo_name`, `tc_business_number`, `tc_phone`, `tc_email`, `tc_address`, `tc_hours_weekday`, `tc_hours_lunch`, `tc_hours_weekend`, `tc_blog_url`, `tc_blog_show`, `tc_kakao_url`, `tc_kakao_show`, `tc_copyright`)
        VALUES
        ('Phantom Design', '프로페셔널한 웹 솔루션으로<br>비즈니스의 가치를 높입니다', '홍길동', '123-45-67890', '02-1234-5678', 'contact@phantomdesign.kr', '서울특별시 강남구 테헤란로 123', '평일 09:00 - 18:00', '점심 12:00 - 13:00', '주말/공휴일 휴무', 'https://blog.naver.com', 1, 'https://open.kakao.com', 1, '© 2025 Phantom Design. All rights reserved.')";

    sql_query($insert_sql);
}

$theme_config_sql = "SELECT * FROM g5_theme_config LIMIT 1";
$theme_config_result = sql_query($theme_config_sql);
$theme_config = sql_fetch_array($theme_config_result);

if (!$theme_config) {
    $theme_config = [
        'tc_company_name' => 'Phantom Design',
        'tc_company_desc' => '프로페셔널한 웹 솔루션으로<br>비즈니스의 가치를 높입니다',
        'tc_ceo_name' => '홍길동',
        'tc_business_number' => '123-45-67890',
        'tc_phone' => '02-1234-5678',
        'tc_email' => 'contact@phantomdesign.kr',
        'tc_address' => '서울특별시 강남구 테헤란로 123',
        'tc_hours_weekday' => '평일 09:00 - 18:00',
        'tc_hours_lunch' => '점심 12:00 - 13:00',
        'tc_hours_weekend' => '주말/공휴일 휴무',
        'tc_blog_url' => 'https://blog.naver.com',
        'tc_blog_show' => 1,
        'tc_kakao_url' => 'https://open.kakao.com',
        'tc_kakao_show' => 1,
        'tc_facebook_url' => '',
        'tc_facebook_show' => 0,
        'tc_instagram_url' => '',
        'tc_instagram_show' => 0,
        'tc_youtube_url' => '',
        'tc_youtube_show' => 0,
        'tc_twitter_url' => '',
        'tc_twitter_show' => 0,
        'tc_linkedin_url' => '',
        'tc_linkedin_show' => 0,
        'tc_tiktok_url' => '',
        'tc_tiktok_show' => 0,
        'tc_copyright' => '© 2025 Phantom Design. All rights reserved.'
    ];
}
?>

<!-- Phantom Design Modern Theme - Side Navigation -->
<div id="phantom_wrap">
    <h1 id="phantom_h1"><?php echo $g5['title'] ?></h1>
    <div id="phantom_skip"><a href="#phantom_content">본문 바로가기</a></div>

    <?php
    if(defined('_INDEX_')) {
        include G5_BBS_PATH.'/newwin.inc.php';
    }
    ?>

    <!-- Side Navigation Header -->
    <header id="phantom_header" class="phantom_sidebar">
        <div class="sidebar_container">
            <!-- Logo Area -->
            <div class="sidebar_logo">
                <a href="<?php echo G5_URL ?>">
                    <img src="<?php echo G5_THEME_IMG_URL ?>/logo.png" alt="<?php echo $config['cf_title']; ?>">
                    <span class="logo_text">Phantom<br>Design</span>
                </a>
            </div>

            <!-- Main Navigation -->
            <nav class="sidebar_nav">
                <ul class="nav_menu">
                    <?php
                    $menu_datas = get_menu_db(0, true);
                    $menu_index = 0;
                    $current_url = $_SERVER['REQUEST_URI'];
                    foreach($menu_datas as $row) {
                        if(empty($row)) continue;
                        $has_sub = (isset($row['sub']) && $row['sub']) ? 'has_submenu' : '';

                        // 1차 메뉴 active 체크
                        $is_active = '';
                        if($row['sub']) {
                            // 서브메뉴가 있으면 서브메뉴 링크도 확인
                            foreach((array)$row['sub'] as $row2) {
                                if(!empty($row2) && strpos($current_url, $row2['me_link']) !== false) {
                                    $is_active = 'active';
                                    break;
                                }
                            }
                        }
                        if(strpos($current_url, $row['me_link']) !== false) {
                            $is_active = 'active';
                        }
                    ?>
                    <li class="menu_item <?php echo $has_sub; ?> <?php echo $is_active; ?>">
                        <a href="<?php echo $row['me_link']; ?>" target="_<?php echo $row['me_target']; ?>" class="menu_link">
                            <?php echo $row['me_name'] ?>
                        </a>
                        <?php
                        if($row['sub']) {
                            echo '<ul class="submenu">';
                            foreach((array)$row['sub'] as $row2) {
                                if(empty($row2)) continue;
                                $sub_active = (strpos($current_url, $row2['me_link']) !== false) ? 'active' : '';
                        ?>
                            <li class="<?php echo $sub_active; ?>"><a href="<?php echo $row2['me_link']; ?>" target="_<?php echo $row2['me_target']; ?>"><?php echo $row2['me_name'] ?></a></li>
                        <?php
                            }
                            echo '</ul>';
                        }
                        ?>
                    </li>
                    <?php
                        $menu_index++;
                    }
                    if($menu_index == 0) {
                    ?>
                    <li class="menu_empty">메뉴 준비 중입니다.</li>
                    <?php } ?>
                </ul>
            </nav>

            <!-- Sidebar Notice -->
            <div class="sidebar_notice">
                <div class="notice_content">
                    <div class="notice_slider">
                        <a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=notice">
                            <i class="fa fa-bullhorn"></i>
                            <span>신규 서비스 오픈 안내</span>
                        </a>
                        <a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=notice">
                            <i class="fa fa-bullhorn"></i>
                            <span>2025년 설날 연휴 운영 안내</span>
                        </a>
                        <a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=notice">
                            <i class="fa fa-bullhorn"></i>
                            <span>웹사이트 정기 점검 일정 공지</span>
                        </a>
                        <a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=notice">
                            <i class="fa fa-bullhorn"></i>
                            <span>고객 만족도 조사 진행중</span>
                        </a>
                    </div>
                </div>
                <div class="notice_nav">
                    <button class="notice_prev"><i class="fa fa-angle-left"></i></button>
                    <button class="notice_next"><i class="fa fa-angle-right"></i></button>
                </div>
            </div>

            <!-- User Menu -->
            <div class="sidebar_user">
                <?php if($is_member) { ?>
                    <div class="user_info">
                        <i class="fa fa-user-circle"></i>
                        <span><?php echo $member['mb_nick'] ?></span>
                    </div>
                    <a href="<?php echo G5_BBS_URL ?>/logout.php" class="btn_user">로그아웃</a>
                    <?php if($is_admin) { ?>
                    <a href="<?php echo correct_goto_url(G5_ADMIN_URL); ?>" class="btn_admin">관리자</a>
                    <?php } ?>
                <?php } else { ?>
                    <a href="<?php echo G5_BBS_URL ?>/login.php" class="btn_login"><i class="fa fa-sign-in"></i> 로그인</a>
                    <a href="<?php echo G5_BBS_URL ?>/register.php" class="btn_register"><i class="fa fa-user-plus"></i> 회원가입</a>
                <?php } ?>
            </div>

            <!-- Contact Info -->
            <div class="sidebar_contact">
                <div class="contact_title">CONTACT</div>
                <div class="contact_list">
                    <?php if ($theme_config['tc_phone']) { ?>
                    <a href="tel:<?php echo str_replace('-', '', $theme_config['tc_phone']); ?>" class="contact_item contact_tel">
                        <i class="fa fa-phone"></i>
                        <span><?php echo htmlspecialchars($theme_config['tc_phone']); ?></span>
                    </a>
                    <?php } ?>
                    <?php if ($theme_config['tc_email']) { ?>
                    <a href="mailto:<?php echo $theme_config['tc_email']; ?>" class="contact_item contact_email">
                        <i class="fa fa-envelope-o"></i>
                        <span><?php echo htmlspecialchars($theme_config['tc_email']); ?></span>
                    </a>
                    <?php } ?>
                </div>
                <div class="contact_hours">
                    <?php if ($theme_config['tc_hours_weekday']) { ?>
                    <div class="contact_time">
                        <i class="fa fa-clock-o"></i>
                        <span><?php echo htmlspecialchars($theme_config['tc_hours_weekday']); ?></span>
                    </div>
                    <?php } ?>
                    <?php if ($theme_config['tc_hours_lunch']) { ?>
                    <div class="contact_time">
                        <i class="fa fa-coffee"></i>
                        <span><?php echo htmlspecialchars($theme_config['tc_hours_lunch']); ?></span>
                    </div>
                    <?php } ?>
                    <?php if ($theme_config['tc_hours_weekend']) { ?>
                    <div class="contact_time">
                        <i class="fa fa-ban"></i>
                        <span><?php echo htmlspecialchars($theme_config['tc_hours_weekend']); ?></span>
                    </div>
                    <?php } ?>
                </div>
                <?php if ($is_admin) { ?>
                <a href="javascript:void(0);" class="contact_edit" onclick="openThemeConfig()" title="테마 설정">
                    <i class="fa fa-cog"></i>
                </a>
                <?php } ?>
            </div>

            <!-- Quick Links -->
            <div class="sidebar_quick">
                <a href="javascript:void(0);" class="quick_link" onclick="openFaqPanel()">
                    <i class="fa fa-question-circle-o"></i>
                    <span>자주묻는질문</span>
                </a>
                <a href="<?php echo G5_BBS_URL ?>/qalist.php" class="quick_link">
                    <i class="fa fa-comment-o"></i>
                    <span>질문과답변</span>
                </a>
            </div>

        </div>
    </header>

    <!-- Mobile Header -->
    <header id="mobile_header">
        <div class="mobile_header_inner">
            <div class="mobile_logo">
                <a href="<?php echo G5_URL ?>">
                    <img src="<?php echo G5_THEME_IMG_URL ?>/logo.png" alt="<?php echo $config['cf_title']; ?>">
                </a>
            </div>
            <button class="mobile_menu_toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Main Content Area -->
    <div id="phantom_main">

        <!-- Content Wrapper -->
        <div id="phantom_content_wrap">
            <div id="phantom_content">
                <?php if (!defined("_INDEX_")) { ?>
                <h2 id="phantom_content_title"><?php echo get_head_title($g5['title']); ?></h2>
                <?php } ?>
