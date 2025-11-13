<?php
include_once('./_common.php');

if (!$is_admin) {
    die('관리자만 접근 가능합니다.');
}

// OPcache 초기화
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "✅ OPcache 초기화 완료<br>";
} else {
    echo "⚠️ OPcache 사용 안 함<br>";
}

// 파일 상태 캐시 초기화
clearstatcache(true);
echo "✅ 파일 캐시 초기화 완료<br>";

// page_config.php 강제 리로드
$config_file = G5_THEME_PATH.'/page_config.php';
if (function_exists('opcache_invalidate')) {
    opcache_invalidate($config_file, true);
    echo "✅ page_config.php 캐시 무효화 완료<br>";
}

echo "<br><a href='./page/company_ceo.php'>CEO 페이지로 이동</a>";
?>
