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

<!-- 디자인 6: 네이버 스타일 -->
<style>
.naver-blog-widget-naver {
    background: #fff;
    border: 2px solid #03c75a;
    border-radius: 10px;
    padding: 25px;
    margin: 20px 0;
}

.naver-blog-widget-naver .widget-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.naver-blog-widget-naver .widget-title {
    font-size: 20px;
    font-weight: 700;
    color: #03c75a;
    margin: 0;
}

.naver-blog-widget-naver .blog-badge {
    background: #03c75a;
    color: #fff;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.naver-blog-widget-naver .blog-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.naver-blog-widget-naver .blog-item {
    padding: 15px;
    margin-bottom: 10px;
    background: #f8f8f8;
    border-radius: 8px;
    transition: all 0.2s;
}

.naver-blog-widget-naver .blog-item:hover {
    background: #e8f5e9;
}

.naver-blog-widget-naver .blog-item a {
    text-decoration: none;
    color: inherit;
}

.naver-blog-widget-naver .blog-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.naver-blog-widget-naver .blog-date {
    font-size: 12px;
    color: #03c75a;
    font-weight: 600;
}

.naver-blog-widget-naver .blog-new {
    background: #ff4444;
    color: #fff;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
}

.naver-blog-widget-naver .blog-title {
    font-size: 15px;
    font-weight: 600;
    color: #222;
    margin-bottom: 6px;
    line-height: 1.4;
}

.naver-blog-widget-naver .blog-desc {
    font-size: 13px;
    color: #666;
    line-height: 1.5;
}
</style>

<div class="naver-blog-widget-naver">
    <div class="widget-header">
        <h3 class="widget-title">네이버 블로그</h3>
        <span class="blog-badge">NAVER</span>
    </div>

    <?php if (!empty($posts)): ?>
        <ul class="blog-list">
            <?php
            $current_date = date('Y.m.d');
            foreach ($posts as $index => $post):
                $is_new = ($post['pubDate'] === $current_date);
            ?>
                <li class="blog-item">
                    <a href="<?php echo htmlspecialchars($post['link']); ?>" target="_blank" rel="noopener">
                        <div class="blog-meta">
                            <span class="blog-date">📅 <?php echo $post['pubDate']; ?></span>
                            <?php if ($is_new): ?>
                                <span class="blog-new">NEW</span>
                            <?php endif; ?>
                        </div>
                        <div class="blog-title"><?php echo htmlspecialchars($post['title']); ?></div>
                        <div class="blog-desc"><?php echo htmlspecialchars(mb_substr($post['description'], 0, 70, 'utf-8')); ?>...</div>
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
