-- Phantom Design Modern Theme - Page Management System
-- 테마 페이지 관리 테이블

CREATE TABLE IF NOT EXISTS `g5_theme_pages` (
  `tp_id` varchar(50) NOT NULL COMMENT '페이지 ID',
  `tp_category` varchar(20) NOT NULL DEFAULT 'company' COMMENT '카테고리',
  `tp_title` varchar(255) NOT NULL COMMENT '페이지 제목',
  `tp_subtitle` varchar(255) DEFAULT NULL COMMENT '부제목',
  `tp_content` longtext DEFAULT NULL COMMENT '내용',
  `tp_image1` varchar(255) DEFAULT NULL COMMENT '이미지1',
  `tp_image2` varchar(255) DEFAULT NULL COMMENT '이미지2',
  `tp_image3` varchar(255) DEFAULT NULL COMMENT '이미지3',
  `tp_data` longtext DEFAULT NULL COMMENT '추가 데이터 (JSON)',
  `tp_use` tinyint(1) DEFAULT 1 COMMENT '사용여부',
  `tp_order` int(11) DEFAULT 0 COMMENT '정렬순서',
  `tp_created_at` datetime DEFAULT NULL COMMENT '생성일시',
  `tp_updated_at` datetime DEFAULT NULL COMMENT '수정일시',
  PRIMARY KEY (`tp_id`),
  KEY `tp_category` (`tp_category`),
  KEY `tp_use` (`tp_use`),
  KEY `tp_order` (`tp_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='테마 페이지 관리';

-- 기본 데이터 삽입
INSERT INTO `g5_theme_pages` (`tp_id`, `tp_category`, `tp_title`, `tp_subtitle`, `tp_content`, `tp_use`, `tp_order`, `tp_created_at`) VALUES
('company_ceo', 'company', 'CEO 인사말', '대표이사 인사말', '<h3>안녕하십니까, Phantom Design 대표이사 홍길동입니다.</h3>\n<p>저희 Phantom Design을 찾아주신 고객 여러분께 진심으로 감사드립니다.</p>\n<p>저희는 2010년 설립 이래 고객의 가치를 최우선으로 생각하며 끊임없이 혁신하고 발전해왔습니다.</p>\n<p>앞으로도 최고의 서비스와 품질로 고객 여러분의 성공 파트너가 되겠습니다.</p>\n<p class="signature">Phantom Design 대표이사 <strong>홍길동</strong></p>', 1, 0, NOW()),
('company_history', 'company', '연혁', '우리의 발자취', NULL, 1, 1, NOW()),
('company_organization', 'company', '조직도', '우리의 조직 구성', NULL, 1, 2, NOW()),
('company_vision', 'company', '비전 및 목표', 'Vision & Mission', '<h3>Vision</h3>\n<p>고객과 함께 성장하는 최고의 디지털 파트너</p>\n<h3>Mission</h3>\n<ul>\n<li>고객 중심의 혁신적인 솔루션 제공</li>\n<li>최고의 품질과 서비스 추구</li>\n<li>지속적인 성장과 발전</li>\n</ul>', 1, 3, NOW()),
('company_map', 'company', '오시는길', '찾아오시는 길', NULL, 1, 4, NOW());
