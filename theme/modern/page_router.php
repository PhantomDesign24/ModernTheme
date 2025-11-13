<?php
/**
 * 짧은 글 주소 라우터
 *
 * .htaccess 설정:
 * RewriteRule ^page/([a-zA-Z0-9_-]+)$ theme/modern/page_router.php?page=$1 [L,QSA]
 *
 * 사용예:
 * /page/ceo → page/company_ceo.php
 * /page/history → page/company_history.php
 */

include_once('../../../common.php');

// 페이지 매핑
$page_routes = [
    'ceo' => 'company_ceo.php',
    'history' => 'company_history.php',
    'map' => 'company_map.php',
    'organization' => 'company_organization.php',
    'vision' => 'company_vision.php',
];

// 요청된 페이지
$requested_page = isset($_GET['page']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['page']) : '';

// 라우팅
if (isset($page_routes[$requested_page]) && file_exists(G5_THEME_PATH.'/page/'.$page_routes[$requested_page])) {
    include_once(G5_THEME_PATH.'/page/'.$page_routes[$requested_page]);
} else {
    // 404 처리
    alert('페이지를 찾을 수 없습니다.', G5_URL);
}
?>
