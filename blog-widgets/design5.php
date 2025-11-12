<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php
// 설정
$blog_id = 'naverofficial'; // 네이버 블로그 아이디
$rss_url = "https://rss.blog.naver.com/{$blog_id}.xml";
$display_count = 5; // 표시할 게시물 수
$cache_time = 3600; // 캐시 시간 (초) - 1시간

// 캐시 파일 경로
$cache_file = G5_DATA_PATH.'/cache/naver_blog_rss_cache.txt';
$cache_dir = dirname($cache_file);

// 캐시 디렉토리 생성
if (!is_dir($cache_dir)) {
    @mkdir($cache_dir, 0755, true);
}

// 캐시 확인
$use_cache = false;
if (file_exists($cache_file)) {
    $cache_mtime = filemtime($cache_file);
    if (time() - $cache_mtime < $cache_time) {
        $use_cache = true;
        $rss_data = file_get_contents($cache_file);
    }
}

// RSS 가져오기
if (!$use_cache) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $rss_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $rss_data = curl_exec($ch);
    curl_close($ch);

    if ($rss_data) {
        @file_put_contents($cache_file, $rss_data);
    }
}

$posts = array();

if ($rss_data) {
    $xml = @simplexml_load_string($rss_data);

    if ($xml && isset($xml->channel->item)) {
        $count = 0;
        foreach ($xml->channel->item as $item) {
            if ($count >= $display_count) break;

            $posts[] = array(
                'title' => (string)$item->title,
                'link' => (string)$item->link,
                'description' => strip_tags((string)$item->description),
                'pubDate' => date('Y.m.d', strtotime((string)$item->pubDate))
            );
            $count++;
        }
    }
}
?>

<!-- 디자인 5: 컴팩트 사이드바 스타일 -->
<style>
.naver-blog-widget-compact {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.naver-blog-widget-compact .widget-title {
    font-size: 16px;
    font-weight: 700;
    color: #222;
    margin: 0 0 15px 0;
    padding-bottom: 10px;
    border-bottom: 3px solid #03c75a;
    display: inline-block;
}

.naver-blog-widget-compact .blog-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.naver-blog-widget-compact .blog-item {
    padding: 10px 0;
    border-bottom: 1px dashed #e5e5e5;
}

.naver-blog-widget-compact .blog-item:last-child {
    border-bottom: none;
}

.naver-blog-widget-compact .blog-item a {
    text-decoration: none;
    color: inherit;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.naver-blog-widget-compact .blog-number {
    flex-shrink: 0;
    width: 24px;
    height: 24px;
    background: #03c75a;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
}

.naver-blog-widget-compact .blog-content {
    flex: 1;
}

.naver-blog-widget-compact .blog-title {
    font-size: 13px;
    font-weight: 500;
    color: #333;
    line-height: 1.4;
    margin-bottom: 4px;
}

.naver-blog-widget-compact .blog-item:hover .blog-title {
    color: #03c75a;
}

.naver-blog-widget-compact .blog-date {
    font-size: 11px;
    color: #999;
}
</style>

<div class="naver-blog-widget-compact">
    <h3 class="widget-title">블로그 포스트</h3>

    <?php if (!empty($posts)): ?>
        <ul class="blog-list">
            <?php $num = 1; foreach ($posts as $post): ?>
                <li class="blog-item">
                    <a href="<?php echo htmlspecialchars($post['link']); ?>" target="_blank" rel="noopener">
                        <div class="blog-number"><?php echo $num++; ?></div>
                        <div class="blog-content">
                            <div class="blog-title"><?php echo htmlspecialchars($post['title']); ?></div>
                            <div class="blog-date"><?php echo $post['pubDate']; ?></div>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <div class="no-posts">블로그 글을 불러올 수 없습니다.</div>
    <?php endif; ?>
</div>
</body>
</html>
