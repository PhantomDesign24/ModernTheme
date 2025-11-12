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

<!-- 디자인 4: 다크 모던 스타일 -->
<style>
.naver-blog-widget-dark {
    background: linear-gradient(135deg, #1e1e1e 0%, #2d2d2d 100%);
    border-radius: 16px;
    padding: 30px;
    margin: 20px 0;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
}

.naver-blog-widget-dark .widget-title {
    font-size: 24px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 25px 0;
    text-align: center;
    background: linear-gradient(90deg, #03c75a, #00ff7f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.naver-blog-widget-dark .blog-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.naver-blog-widget-dark .blog-item {
    background: rgba(255,255,255,0.05);
    border-radius: 10px;
    padding: 18px;
    margin-bottom: 12px;
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.3s ease;
}

.naver-blog-widget-dark .blog-item:hover {
    background: rgba(255,255,255,0.08);
    border-color: #03c75a;
    transform: translateX(5px);
}

.naver-blog-widget-dark .blog-item a {
    text-decoration: none;
    color: inherit;
}

.naver-blog-widget-dark .blog-title {
    font-size: 15px;
    font-weight: 600;
    color: #fff;
    margin-bottom: 8px;
    line-height: 1.4;
}

.naver-blog-widget-dark .blog-desc {
    font-size: 13px;
    color: #b0b0b0;
    line-height: 1.5;
    margin-bottom: 8px;
}

.naver-blog-widget-dark .blog-date {
    font-size: 12px;
    color: #03c75a;
}

.naver-blog-widget-dark .view-more {
    text-align: center;
    margin-top: 20px;
}

.naver-blog-widget-dark .view-more a {
    display: inline-block;
    padding: 12px 30px;
    background: linear-gradient(90deg, #03c75a, #00ff7f);
    border-radius: 25px;
    color: #fff;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s;
}

.naver-blog-widget-dark .view-more a:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 20px rgba(3,199,90,0.4);
}
</style>

<div class="naver-blog-widget-dark">
    <h3 class="widget-title">LATEST BLOG POSTS</h3>

    <?php if (!empty($posts)): ?>
        <ul class="blog-list">
            <?php foreach ($posts as $post): ?>
                <li class="blog-item">
                    <a href="<?php echo htmlspecialchars($post['link']); ?>" target="_blank" rel="noopener">
                        <div class="blog-title"><?php echo htmlspecialchars($post['title']); ?></div>
                        <div class="blog-desc"><?php echo htmlspecialchars(mb_substr($post['description'], 0, 80, 'utf-8')); ?>...</div>
                        <div class="blog-date">🕐 <?php echo $post['pubDate']; ?></div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="view-more">
            <a href="https://blog.naver.com/<?php echo $blog_id; ?>" target="_blank" rel="noopener">Visit Blog →</a>
        </div>
    <?php else: ?>
        <div class="no-posts">블로그 글을 불러올 수 없습니다.</div>
    <?php endif; ?>
</div>
</body>
</html>
