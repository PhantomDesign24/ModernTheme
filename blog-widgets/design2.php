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

<!-- 디자인 2: 카드형 그리드 레이아웃 -->
<style>
.naver-blog-widget-card {
    background: #f9f9f9;
    padding: 30px;
    margin: 20px 0;
}

.naver-blog-widget-card .widget-title {
    font-size: 22px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 20px 0;
    text-align: center;
}

.naver-blog-widget-card .blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr));
    gap: 20px;
}

.naver-blog-widget-card .blog-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.naver-blog-widget-card .blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
}

.naver-blog-widget-card .blog-card a {
    text-decoration: none;
    color: inherit;
}

.naver-blog-widget-card .card-title {
    font-size: 16px;
    font-weight: 600;
    color: #222;
    margin-bottom: 10px;
    line-height: 1.5;
    height: 48px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.naver-blog-widget-card .card-desc {
    font-size: 13px;
    color: #666;
    line-height: 1.6;
    height: 60px;
    overflow: hidden;
    margin-bottom: 10px;
}

.naver-blog-widget-card .card-date {
    font-size: 12px;
    color: #03c75a;
    font-weight: 500;
}
</style>

<div class="naver-blog-widget-card">
    <h3 class="widget-title">📝 블로그 최신글</h3>

    <?php if (!empty($posts)): ?>
        <div class="blog-grid">
            <?php foreach ($posts as $post): ?>
                <div class="blog-card">
                    <a href="<?php echo htmlspecialchars($post['link']); ?>" target="_blank" rel="noopener">
                        <div class="card-title"><?php echo htmlspecialchars($post['title']); ?></div>
                        <div class="card-desc"><?php echo htmlspecialchars(mb_substr($post['description'], 0, 60, 'utf-8')); ?>...</div>
                        <div class="card-date">📅 <?php echo $post['pubDate']; ?></div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-posts">블로그 글을 불러올 수 없습니다.</div>
    <?php endif; ?>
</div>
</body>
</html>
