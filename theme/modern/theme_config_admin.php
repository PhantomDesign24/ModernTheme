<?php
/**
 * 테마 설정 관리 페이지
 */
include_once('../../common.php');

if (!$is_admin) {
    alert('관리자만 접근 가능합니다.', G5_URL);
    exit;
}

// 테이블 자동 생성
$table_check = sql_query("SHOW TABLES LIKE 'g5_theme_config'");
$table_exists = $table_check && sql_num_rows($table_check) > 0;

if (!$table_exists) {
    $create_sql = "CREATE TABLE IF NOT EXISTS `g5_theme_config` (
      `tc_id` int(11) NOT NULL AUTO_INCREMENT,
      `tc_company_name` varchar(100) DEFAULT NULL COMMENT '회사명',
      `tc_ceo_name` varchar(50) DEFAULT NULL COMMENT '대표자명',
      `tc_business_number` varchar(20) DEFAULT NULL COMMENT '사업자등록번호',
      `tc_phone` varchar(20) DEFAULT NULL COMMENT '대표전화',
      `tc_email` varchar(100) DEFAULT NULL COMMENT '이메일',
      `tc_address` varchar(255) DEFAULT NULL COMMENT '주소',
      `tc_hours_weekday` varchar(50) DEFAULT '평일 09:00 - 18:00' COMMENT '평일 운영시간',
      `tc_hours_lunch` varchar(50) DEFAULT '점심 12:00 - 13:00' COMMENT '점심시간',
      `tc_hours_weekend` varchar(50) DEFAULT '주말/공휴일 휴무' COMMENT '주말 운영시간',
      `tc_blog_url` varchar(255) DEFAULT NULL COMMENT '네이버 블로그 URL',
      `tc_blog_show` tinyint(1) DEFAULT 1 COMMENT '블로그 버튼 노출',
      `tc_kakao_url` varchar(255) DEFAULT NULL COMMENT '카카오톡 오픈채팅 URL',
      `tc_kakao_show` tinyint(1) DEFAULT 1 COMMENT '카카오톡 버튼 노출',
      `tc_instagram_url` varchar(255) DEFAULT NULL COMMENT '인스타그램 URL',
      `tc_instagram_show` tinyint(1) DEFAULT 0 COMMENT '인스타그램 버튼 노출',
      `tc_facebook_url` varchar(255) DEFAULT NULL COMMENT '페이스북 URL',
      `tc_facebook_show` tinyint(1) DEFAULT 0 COMMENT '페이스북 버튼 노출',
      `tc_youtube_url` varchar(255) DEFAULT NULL COMMENT '유튜브 URL',
      `tc_youtube_show` tinyint(1) DEFAULT 0 COMMENT '유튜브 버튼 노출',
      `tc_twitter_url` varchar(255) DEFAULT NULL COMMENT '트위터(X) URL',
      `tc_twitter_show` tinyint(1) DEFAULT 0 COMMENT '트위터 버튼 노출',
      `tc_linkedin_url` varchar(255) DEFAULT NULL COMMENT '링크드인 URL',
      `tc_linkedin_show` tinyint(1) DEFAULT 0 COMMENT '링크드인 버튼 노출',
      `tc_tiktok_url` varchar(255) DEFAULT NULL COMMENT '틱톡 URL',
      `tc_tiktok_show` tinyint(1) DEFAULT 0 COMMENT '틱톡 버튼 노출',
      `tc_copyright` varchar(255) DEFAULT NULL COMMENT '카피라이트',
      PRIMARY KEY (`tc_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    sql_query($create_sql);

    // 기본 데이터 삽입
    $insert_sql = "INSERT INTO `g5_theme_config`
        (`tc_company_name`, `tc_ceo_name`, `tc_business_number`, `tc_phone`, `tc_email`, `tc_address`, `tc_hours_weekday`, `tc_hours_lunch`, `tc_hours_weekend`, `tc_blog_url`, `tc_blog_show`, `tc_kakao_url`, `tc_kakao_show`, `tc_copyright`)
        VALUES
        ('Phantom Design', '홍길동', '123-45-67890', '02-1234-5678', 'contact@phantomdesign.kr', '서울특별시 강남구 테헤란로 123', '평일 09:00 - 18:00', '점심 12:00 - 13:00', '주말/공휴일 휴무', 'https://blog.naver.com', 1, 'https://open.kakao.com', 1, '© 2025 Phantom Design. All rights reserved.')";

    sql_query($insert_sql);
}

// 설정 데이터 가져오기
$config_sql = "SELECT * FROM g5_theme_config LIMIT 1";
$config_result = sql_query($config_sql);
$theme_config = sql_fetch_array($config_result);

if (!$theme_config) {
    $theme_config = [
        'tc_company_name' => 'Phantom Design',
        'tc_phone' => '02-1234-5678',
        'tc_email' => 'info@example.com',
        'tc_hours_weekday' => '평일 09:00 - 18:00',
        'tc_hours_lunch' => '점심 12:00 - 13:00',
        'tc_hours_weekend' => '주말/공휴일 휴무',
        'tc_address' => '',
        'tc_blog_url' => 'https://blog.naver.com',
        'tc_kakao_url' => 'https://open.kakao.com',
        'tc_copyright' => '© 2025 Phantom Design. All rights reserved.'
    ];
}

// 저장 처리
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save') {
    $tc_company_name = isset($_POST['tc_company_name']) ? clean_xss_tags($_POST['tc_company_name']) : '';
    $tc_company_desc = isset($_POST['tc_company_desc']) ? str_replace("\n", '<br>', $_POST['tc_company_desc']) : '';
    $tc_ceo_name = isset($_POST['tc_ceo_name']) ? clean_xss_tags($_POST['tc_ceo_name']) : '';
    $tc_business_number = isset($_POST['tc_business_number']) ? clean_xss_tags($_POST['tc_business_number']) : '';
    $tc_phone = isset($_POST['tc_phone']) ? clean_xss_tags($_POST['tc_phone']) : '';
    $tc_email = isset($_POST['tc_email']) ? clean_xss_tags($_POST['tc_email']) : '';
    $tc_address = isset($_POST['tc_address']) ? clean_xss_tags($_POST['tc_address']) : '';
    $tc_hours_weekday = isset($_POST['tc_hours_weekday']) ? clean_xss_tags($_POST['tc_hours_weekday']) : '';
    $tc_hours_lunch = isset($_POST['tc_hours_lunch']) ? clean_xss_tags($_POST['tc_hours_lunch']) : '';
    $tc_hours_weekend = isset($_POST['tc_hours_weekend']) ? clean_xss_tags($_POST['tc_hours_weekend']) : '';

    $tc_blog_url = isset($_POST['tc_blog_url']) ? clean_xss_tags($_POST['tc_blog_url']) : '';
    $tc_blog_show = isset($_POST['tc_blog_show']) ? 1 : 0;
    $tc_kakao_url = isset($_POST['tc_kakao_url']) ? clean_xss_tags($_POST['tc_kakao_url']) : '';
    $tc_kakao_show = isset($_POST['tc_kakao_show']) ? 1 : 0;
    $tc_facebook_url = isset($_POST['tc_facebook_url']) ? clean_xss_tags($_POST['tc_facebook_url']) : '';
    $tc_facebook_show = isset($_POST['tc_facebook_show']) ? 1 : 0;
    $tc_instagram_url = isset($_POST['tc_instagram_url']) ? clean_xss_tags($_POST['tc_instagram_url']) : '';
    $tc_instagram_show = isset($_POST['tc_instagram_show']) ? 1 : 0;
    $tc_youtube_url = isset($_POST['tc_youtube_url']) ? clean_xss_tags($_POST['tc_youtube_url']) : '';
    $tc_youtube_show = isset($_POST['tc_youtube_show']) ? 1 : 0;
    $tc_twitter_url = isset($_POST['tc_twitter_url']) ? clean_xss_tags($_POST['tc_twitter_url']) : '';
    $tc_twitter_show = isset($_POST['tc_twitter_show']) ? 1 : 0;
    $tc_linkedin_url = isset($_POST['tc_linkedin_url']) ? clean_xss_tags($_POST['tc_linkedin_url']) : '';
    $tc_linkedin_show = isset($_POST['tc_linkedin_show']) ? 1 : 0;
    $tc_tiktok_url = isset($_POST['tc_tiktok_url']) ? clean_xss_tags($_POST['tc_tiktok_url']) : '';
    $tc_tiktok_show = isset($_POST['tc_tiktok_show']) ? 1 : 0;

    $tc_copyright = isset($_POST['tc_copyright']) ? clean_xss_tags($_POST['tc_copyright']) : '';

    $check_sql = "SELECT tc_id FROM g5_theme_config LIMIT 1";
    $check_result = sql_query($check_sql);

    if (sql_num_rows($check_result) > 0) {
        // 업데이트
        $sql = "UPDATE g5_theme_config SET
                tc_company_name = '$tc_company_name',
                tc_company_desc = '$tc_company_desc',
                tc_ceo_name = '$tc_ceo_name',
                tc_business_number = '$tc_business_number',
                tc_phone = '$tc_phone',
                tc_email = '$tc_email',
                tc_address = '$tc_address',
                tc_hours_weekday = '$tc_hours_weekday',
                tc_hours_lunch = '$tc_hours_lunch',
                tc_hours_weekend = '$tc_hours_weekend',
                tc_blog_url = '$tc_blog_url',
                tc_blog_show = $tc_blog_show,
                tc_kakao_url = '$tc_kakao_url',
                tc_kakao_show = $tc_kakao_show,
                tc_facebook_url = '$tc_facebook_url',
                tc_facebook_show = $tc_facebook_show,
                tc_instagram_url = '$tc_instagram_url',
                tc_instagram_show = $tc_instagram_show,
                tc_youtube_url = '$tc_youtube_url',
                tc_youtube_show = $tc_youtube_show,
                tc_twitter_url = '$tc_twitter_url',
                tc_twitter_show = $tc_twitter_show,
                tc_linkedin_url = '$tc_linkedin_url',
                tc_linkedin_show = $tc_linkedin_show,
                tc_tiktok_url = '$tc_tiktok_url',
                tc_tiktok_show = $tc_tiktok_show,
                tc_copyright = '$tc_copyright'
                LIMIT 1";
    } else {
        // 삽입
        $sql = "INSERT INTO g5_theme_config SET
                tc_company_name = '$tc_company_name',
                tc_company_desc = '$tc_company_desc',
                tc_ceo_name = '$tc_ceo_name',
                tc_business_number = '$tc_business_number',
                tc_phone = '$tc_phone',
                tc_email = '$tc_email',
                tc_address = '$tc_address',
                tc_hours_weekday = '$tc_hours_weekday',
                tc_hours_lunch = '$tc_hours_lunch',
                tc_hours_weekend = '$tc_hours_weekend',
                tc_blog_url = '$tc_blog_url',
                tc_blog_show = $tc_blog_show,
                tc_kakao_url = '$tc_kakao_url',
                tc_kakao_show = $tc_kakao_show,
                tc_facebook_url = '$tc_facebook_url',
                tc_facebook_show = $tc_facebook_show,
                tc_instagram_url = '$tc_instagram_url',
                tc_instagram_show = $tc_instagram_show,
                tc_youtube_url = '$tc_youtube_url',
                tc_youtube_show = $tc_youtube_show,
                tc_twitter_url = '$tc_twitter_url',
                tc_twitter_show = $tc_twitter_show,
                tc_linkedin_url = '$tc_linkedin_url',
                tc_linkedin_show = $tc_linkedin_show,
                tc_tiktok_url = '$tc_tiktok_url',
                tc_tiktok_show = $tc_tiktok_show,
                tc_copyright = '$tc_copyright'";
    }

    $result = sql_query($sql);
    if ($result) {
        echo "<script>
            alert('설정이 저장되었습니다.');
            if(window.opener && !window.opener.closed) {
                window.opener.location.reload();
                window.close();
            } else {
                window.location.href = '".G5_THEME_URL."/theme_config_admin.php';
            }
        </script>";
    } else {
        echo "<script>alert('저장에 실패했습니다.');</script>";
        echo "<script>console.error('SQL: ".addslashes($sql)."');</script>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>테마 설정 관리</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Pretendard Variable", Pretendard, -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            background: #fafafa;
            color: #1a1a1a;
        }

        .admin_header {
            background: #fff;
            padding: 24px 32px;
            border-bottom: 1px solid #e8e8e8;
        }

        .admin_header h1 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .admin_content {
            padding: 32px;
            max-width: 800px;
            margin: 0 auto;
        }

        .settings_card {
            background: #fff;
            border-radius: 8px;
            border: 1px solid #e8e8e8;
            padding: 28px;
            margin-bottom: 24px;
        }

        .card_title {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .form_group {
            margin-bottom: 20px;
        }

        .form_group:last-child {
            margin-bottom: 0;
        }

        .form_group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #333;
        }

        .form_group input[type="text"],
        .form_group input[type="email"],
        .form_group input[type="url"],
        .form_group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 13px;
            font-family: inherit;
            transition: all 0.2s;
        }

        .form_group input:focus,
        .form_group textarea:focus {
            outline: none;
            border-color: #000;
            background: #fafafa;
        }

        .form_group .help_text {
            font-size: 11px;
            color: #999;
            margin-top: 6px;
        }

        .form_row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .btn_save {
            width: 100%;
            padding: 14px;
            background: #000;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn_save:hover {
            background: #333;
            transform: translateY(-1px);
        }

        /* Toggle Switch */
        .toggle_switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 28px;
        }

        .toggle_switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle_slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e0e0e0;
            transition: .3s;
            border-radius: 28px;
        }

        .toggle_slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        }

        input:checked + .toggle_slider {
            background-color: #000;
        }

        input:checked + .toggle_slider:before {
            transform: translateX(24px);
        }

        /* SNS Label with Icon */
        .sns_label {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sns_label i {
            font-size: 16px;
            width: 22px;
            text-align: center;
        }

        .sns_label .fa-bold { color: #03C75A; }
        .sns_label .fa-comment { color: #FEE500; text-shadow: 0 0 1px #999; }
        .sns_label .fa-facebook { color: #1877F2; }
        .sns_label .fa-instagram { color: #E4405F; }
        .sns_label .fa-youtube-play { color: #FF0000; }
        .sns_label .fa-twitter { color: #1DA1F2; }
        .sns_label .fa-linkedin { color: #0A66C2; }
        .sns_label .fa-music { color: #000; }

        @media (max-width: 768px) {
            .admin_content {
                padding: 20px 16px;
            }

            .settings_card {
                padding: 20px;
            }

            .form_row {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="admin_header">
        <h1><i class="fas fa-cog"></i> 테마 설정 관리</h1>
    </div>

    <div class="admin_content">
        <form method="post" action="">
            <input type="hidden" name="action" value="save">

            <!-- 기본 정보 -->
            <div class="settings_card">
                <h2 class="card_title">기본 정보</h2>
                <div class="form_group">
                    <label>회사명</label>
                    <input type="text" name="tc_company_name" value="<?php echo htmlspecialchars($theme_config['tc_company_name']); ?>" placeholder="예: Phantom Design">
                </div>
                <div class="form_group">
                    <label>회사 설명</label>
                    <textarea name="tc_company_desc" rows="2" placeholder="예: 프로페셔널한 웹 솔루션으로&#10;비즈니스의 가치를 높입니다"><?php echo htmlspecialchars(strip_tags(str_replace('<br>', "\n", str_replace('<br/>', "\n", str_replace('<br />', "\n", $theme_config['tc_company_desc']))))); ?></textarea>
                    <p class="help_text">푸터에 표시될 회사 설명 (엔터로 줄바꿈)</p>
                </div>
                <div class="form_row">
                    <div class="form_group">
                        <label>대표자명</label>
                        <input type="text" name="tc_ceo_name" value="<?php echo htmlspecialchars($theme_config['tc_ceo_name']); ?>" placeholder="예: 홍길동">
                    </div>
                    <div class="form_group">
                        <label>사업자등록번호</label>
                        <input type="text" name="tc_business_number" value="<?php echo htmlspecialchars($theme_config['tc_business_number']); ?>" placeholder="예: 123-45-67890">
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_group">
                        <label>대표전화</label>
                        <input type="text" name="tc_phone" value="<?php echo htmlspecialchars($theme_config['tc_phone']); ?>" placeholder="예: 02-1234-5678">
                    </div>
                    <div class="form_group">
                        <label>이메일</label>
                        <input type="email" name="tc_email" value="<?php echo htmlspecialchars($theme_config['tc_email']); ?>" placeholder="예: info@example.com">
                    </div>
                </div>
                <div class="form_group">
                    <label>주소</label>
                    <input type="text" name="tc_address" value="<?php echo htmlspecialchars($theme_config['tc_address']); ?>" placeholder="예: 서울시 강남구 테헤란로 123">
                </div>
            </div>

            <!-- 운영시간 -->
            <div class="settings_card">
                <h2 class="card_title">운영시간</h2>
                <div class="form_group">
                    <label>평일</label>
                    <input type="text" name="tc_hours_weekday" value="<?php echo htmlspecialchars($theme_config['tc_hours_weekday']); ?>" placeholder="예: 평일 09:00 - 18:00">
                </div>
                <div class="form_group">
                    <label>점심시간</label>
                    <input type="text" name="tc_hours_lunch" value="<?php echo htmlspecialchars($theme_config['tc_hours_lunch']); ?>" placeholder="예: 점심 12:00 - 13:00">
                </div>
                <div class="form_group">
                    <label>주말/공휴일</label>
                    <input type="text" name="tc_hours_weekend" value="<?php echo htmlspecialchars($theme_config['tc_hours_weekend']); ?>" placeholder="예: 주말/공휴일 휴무">
                </div>
            </div>

            <!-- SNS 링크 -->
            <div class="settings_card">
                <h2 class="card_title">SNS & 채널 링크</h2>

                <!-- 네이버 블로그 -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-bold"></i> 네이버 블로그</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_blog_show" value="1" <?php echo !empty($theme_config['tc_blog_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_blog_url" value="<?php echo htmlspecialchars($theme_config['tc_blog_url']); ?>" placeholder="https://blog.naver.com/yourname">
                    <p class="help_text">우하단 플로팅 버튼에 표시</p>
                </div>

                <!-- 카카오톡 -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-comment"></i> 카카오톡 오픈채팅</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_kakao_show" value="1" <?php echo !empty($theme_config['tc_kakao_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_kakao_url" value="<?php echo htmlspecialchars($theme_config['tc_kakao_url']); ?>" placeholder="https://open.kakao.com/o/...">
                    <p class="help_text">우하단 플로팅 버튼에 표시</p>
                </div>

                <!-- 페이스북 -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-facebook"></i> 페이스북</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_facebook_show" value="1" <?php echo !empty($theme_config['tc_facebook_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_facebook_url" value="<?php echo htmlspecialchars($theme_config['tc_facebook_url']); ?>" placeholder="https://facebook.com/yourpage">
                    <p class="help_text">푸터 소셜 링크에 표시</p>
                </div>

                <!-- 인스타그램 -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-instagram"></i> 인스타그램</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_instagram_show" value="1" <?php echo !empty($theme_config['tc_instagram_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_instagram_url" value="<?php echo htmlspecialchars($theme_config['tc_instagram_url']); ?>" placeholder="https://instagram.com/yourname">
                    <p class="help_text">푸터 소셜 링크에 표시</p>
                </div>

                <!-- 유튜브 -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-youtube-play"></i> 유튜브</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_youtube_show" value="1" <?php echo !empty($theme_config['tc_youtube_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_youtube_url" value="<?php echo htmlspecialchars($theme_config['tc_youtube_url']); ?>" placeholder="https://youtube.com/@yourchannel">
                    <p class="help_text">푸터 소셜 링크에 표시</p>
                </div>

                <!-- 트위터(X) -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-twitter"></i> 트위터 (X)</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_twitter_show" value="1" <?php echo !empty($theme_config['tc_twitter_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_twitter_url" value="<?php echo htmlspecialchars($theme_config['tc_twitter_url']); ?>" placeholder="https://twitter.com/yourname">
                    <p class="help_text">푸터 소셜 링크에 표시</p>
                </div>

                <!-- 링크드인 -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-linkedin"></i> 링크드인</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_linkedin_show" value="1" <?php echo !empty($theme_config['tc_linkedin_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_linkedin_url" value="<?php echo htmlspecialchars($theme_config['tc_linkedin_url']); ?>" placeholder="https://linkedin.com/company/yourcompany">
                    <p class="help_text">푸터 소셜 링크에 표시</p>
                </div>

                <!-- 틱톡 -->
                <div class="form_group">
                    <label style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="sns_label"><i class="fa fa-music"></i> 틱톡</span>
                        <label class="toggle_switch" style="margin: 0;">
                            <input type="checkbox" name="tc_tiktok_show" value="1" <?php echo !empty($theme_config['tc_tiktok_show']) ? 'checked' : ''; ?>>
                            <span class="toggle_slider"></span>
                        </label>
                    </label>
                    <input type="url" name="tc_tiktok_url" value="<?php echo htmlspecialchars($theme_config['tc_tiktok_url']); ?>" placeholder="https://tiktok.com/@yourname">
                    <p class="help_text">푸터 소셜 링크에 표시</p>
                </div>
            </div>

            <!-- 푸터 정보 -->
            <div class="settings_card">
                <h2 class="card_title">푸터 정보</h2>
                <div class="form_group">
                    <label>카피라이트</label>
                    <input type="text" name="tc_copyright" value="<?php echo htmlspecialchars($theme_config['tc_copyright']); ?>" placeholder="© 2025 Phantom Design. All rights reserved.">
                </div>
            </div>

            <button type="submit" class="btn_save">
                <i class="fas fa-save"></i> 저장하기
            </button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
