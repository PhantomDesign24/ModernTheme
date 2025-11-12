<?php
/**
 * 테마 설정 테이블 재생성
 */
include_once('../../common.php');

if (!$is_admin) {
    alert('관리자만 접근 가능합니다.', G5_URL);
    exit;
}

// 기존 테이블 삭제
sql_query("DROP TABLE IF EXISTS g5_theme_config");

// 새로운 테이블 생성
$create_sql = "CREATE TABLE `g5_theme_config` (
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

alert('테마 설정 테이블이 재생성되었습니다.', G5_THEME_URL.'/theme_config_admin.php');
?>
