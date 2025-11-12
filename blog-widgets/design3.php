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

<!-- 디자인 3: 미니멀 타임라인 -->
<style>
.naver-blog-widget-timeline {
    background: #fff;
    padding: 25px;
    margin: 20px 0;
    border-left: 4px solid #03c75a;
}

.naver-blog-widget-timeline .widget-title {
    font-size: 20px;
    font-weight: 700;
    color: #222;
    margin: 0 0 25px 0;
}

.naver-blog-widget-timeline .timeline-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.naver-blog-widget-timeline .timeline-item {
    position: relative;
    padding-left: 40px;
    padding-bottom: 25px;
    border-left: 2px solid #e0e0e0;
    margin-left: 10px;
}

.naver-blog-widget-timeline .timeline-item:last-child {
    border-left: none;
    padding-bottom: 0;
}

.naver-blog-widget-timeline .timeline-item::before {
    content: '';
    position: absolute;
    left: -6px;
    top: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #03c75a;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #03c75a;
}

.naver-blog-widget-timeline .timeline-item a {
    text-decoration: none;
    color: inherit;
}

.naver-blog-widget-timeline .timeline-date {
    font-size: 11px;
    color: #999;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.naver-blog-widget-timeline .timeline-title {
    font-size: 15px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
    line-height: 1.4;
}

.naver-blog-widget-timeline .timeline-item:hover .timeline-title {
    color: #03c75a;
}

.naver-blog-widget-timeline .timeline-desc {
    font-size: 13px;
    color: #666;
    line-height: 1.5;
}
</style>

<div class="naver-blog-widget-timeline">
    <h3 class="widget-title">Recent Posts</h3>

    <?php if (!empty($posts)): ?>
        <ul class="timeline-list">
            <?php foreach ($posts as $post): ?>
                <li class="timeline-item">
                    <a href="<?php echo htmlspecialchars($post['link']); ?>" target="_blank" rel="noopener">
                        <div class="timeline-date"><?php echo $post['pubDate']; ?></div>
                        <div class="timeline-title"><?php echo htmlspecialchars($post['title']); ?></div>
                        <div class="timeline-desc"><?php echo htmlspecialchars(mb_substr($post['description'], 0, 70, 'utf-8')); ?>...</div>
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
