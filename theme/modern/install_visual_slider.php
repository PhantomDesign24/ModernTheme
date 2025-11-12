<?php
/**
 * Visual Slider 테이블 생성 스크립트
 * 관리자 페이지에서 한 번만 실행하면 됩니다.
 */

include_once('../../common.php');

if (!$is_admin) {
    alert('관리자만 접근 가능합니다.', G5_URL);
}

$sql = "CREATE TABLE IF NOT EXISTS `g5_visual_slider` (
  `vs_id` int(11) NOT NULL AUTO_INCREMENT,
  `vs_type` varchar(20) NOT NULL DEFAULT 'image' COMMENT '슬라이드 타입: image, youtube',
  `vs_title` varchar(255) NOT NULL DEFAULT '' COMMENT '슬라이드 제목',
  `vs_desc` text COMMENT '슬라이드 설명',
  `vs_image` varchar(255) DEFAULT NULL COMMENT '이미지 경로',
  `vs_youtube_id` varchar(50) DEFAULT NULL COMMENT '유튜브 비디오 ID',
  `vs_youtube_start` int(11) DEFAULT 0 COMMENT '유튜브 시작 시간(초)',
  `vs_link` varchar(255) DEFAULT NULL COMMENT '링크 URL',
  `vs_link_text` varchar(100) DEFAULT NULL COMMENT '링크 버튼 텍스트',
  `vs_order` int(11) NOT NULL DEFAULT 0 COMMENT '정렬 순서',
  `vs_use` tinyint(1) NOT NULL DEFAULT 1 COMMENT '사용 여부',
  `vs_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '등록일',
  PRIMARY KEY (`vs_id`),
  KEY `vs_order` (`vs_order`),
  KEY `vs_use` (`vs_use`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

sql_query($sql);

// 기본 샘플 데이터 입력
$sql = "INSERT INTO `g5_visual_slider` (`vs_type`, `vs_title`, `vs_desc`, `vs_youtube_id`, `vs_youtube_start`, `vs_link`, `vs_link_text`, `vs_order`, `vs_use`) VALUES
('youtube', 'Phantom Design', '프로페셔널한 웹 솔루션으로<br>비즈니스의 가치를 높입니다', 'wjQq0nSGS28', 16523, '".G5_BBS_URL."/board.php?bo_table=qa', '프로젝트 문의', 1, 1)";

sql_query($sql);

alert('Visual Slider 테이블이 생성되었습니다.', G5_THEME_URL.'/index.php');
?>
