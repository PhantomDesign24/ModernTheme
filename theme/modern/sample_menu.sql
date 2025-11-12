-- Phantom Design Modern Theme - Sample Menu
-- 기존 메뉴 삭제 (필요시)
-- DELETE FROM g5_menu WHERE me_code LIKE '10%' OR me_code LIKE '20%' OR me_code LIKE '30%' OR me_code LIKE '40%' OR me_code LIKE '50%';

-- 1. 회사소개
INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('10', '회사소개', '#', 'self', 0, 1, 1);

INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('1010', 'CEO 인사말', '/theme/modern/page/company_ceo.php', 'self', 0, 1, 1),
('1020', '연혁', '/theme/modern/page/company_history.php', 'self', 1, 1, 1),
('1030', '조직도', '/theme/modern/page/company_organization.php', 'self', 2, 1, 1),
('1040', '비전 및 목표', '/theme/modern/page/company_vision.php', 'self', 3, 1, 1),
('1050', '오시는길', '/theme/modern/page/company_map.php', 'self', 4, 1, 1);

-- 2. 사업소개
INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('20', '사업소개', '#', 'self', 1, 1, 1);

INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('2010', '사업분야', '/theme/modern/page/business_info.php', 'self', 0, 1, 1),
('2020', '제작프로세스', '/theme/modern/page/business_process.php', 'self', 1, 1, 1),
('2030', '사업전문성', '/theme/modern/page/business_approach.php', 'self', 2, 1, 1);

-- 3. 프로젝트
INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('30', '프로젝트', '#', 'self', 2, 1, 1);

INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('3010', '프로젝트 갤러리', '/bbs/board.php?bo_table=gallery', 'self', 0, 1, 1),
('3020', '포트폴리오', '/bbs/board.php?bo_table=portfolio', 'self', 1, 1, 1);

-- 4. 고객지원
INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('40', '고객지원', '#', 'self', 3, 1, 1);

INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('4010', '공지사항', '/bbs/board.php?bo_table=notice', 'self', 0, 1, 1),
('4020', '자유게시판', '/bbs/board.php?bo_table=free', 'self', 1, 1, 1),
('4030', 'FAQ', '/bbs/faq.php', 'self', 2, 1, 1);

-- 5. 온라인문의
INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('50', '온라인문의', '#', 'self', 4, 1, 1);

INSERT INTO g5_menu (me_code, me_name, me_link, me_target, me_order, me_use, me_mobile_use) VALUES
('5010', '온라인 문의', '/bbs/board.php?bo_table=qa', 'self', 0, 1, 1),
('5020', '1:1 문의', '/bbs/qalist.php', 'self', 1, 1, 1);
