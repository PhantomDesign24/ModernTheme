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

<style>
.naver-blog-widget {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    padding: 20px;
    margin: 20px 0;
}

.naver-blog-widget .widget-title {
    font-size: 18px;
    font-weight: 600;
    color: #222;
    margin: 0 0 15px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #222;
}

.naver-blog-widget .blog-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.naver-blog-widget .blog-item {
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.naver-blog-widget .blog-item:last-child {
    border-bottom: none;
}

.naver-blog-widget .blog-item a {
    display: block;
    text-decoration: none;
    color: #333;
    transition: color 0.2s;
}

.naver-blog-widget .blog-item a:hover {
    color: #03c75a;
}

.naver-blog-widget .blog-item a:hover .blog-title {
    text-decoration: underline;
}

.naver-blog-widget .blog-title {
    font-size: 14px;
    font-weight: 500;
    margin: 0 0 5px 0;
    line-height: 1.4;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.naver-blog-widget .blog-desc {
    font-size: 13px;
    color: #666;
    line-height: 1.5;
    margin: 5px 0;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.naver-blog-widget .blog-date {
    font-size: 12px;
    color: #999;
    margin-top: 5px;
}

.naver-blog-widget .no-posts {
    text-align: center;
    padding: 30px 0;
    color: #999;
    font-size: 14px;
}

.naver-blog-widget .view-more {
    text-align: center;
    margin-top: 15px;
}

.naver-blog-widget .view-more a {
    display: inline-block;
    padding: 8px 20px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 3px;
    color: #666;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.2s;
}

.naver-blog-widget .view-more a:hover {
    background: #f8f8f8;
    border-color: #999;
    color: #333;
}

@media (max-width: 768px) {
    .naver-blog-widget {
        padding: 15px;
        margin: 10px;
    }

    .naver-blog-widget .widget-title {
        font-size: 16px;
    }

    .naver-blog-widget .blog-title {
        font-size: 13px;
    }

    .naver-blog-widget .blog-desc {
        font-size: 12px;
    }
}
</style>

<div class="naver-blog-widget">
    <h3 class="widget-title">블로그 최신글</h3>

    <?php if (!empty($posts)): ?>
        <ul class="blog-list">
            <?php foreach ($posts as $post): ?>
                <li class="blog-item">
                    <a href="<?php echo htmlspecialchars($post['link']); ?>" target="_blank" rel="noopener">
                        <div class="blog-title"><?php echo htmlspecialchars($post['title']); ?></div>
                        <div class="blog-desc"><?php echo htmlspecialchars(mb_substr($post['description'], 0, 80, 'utf-8')); ?>...</div>
                        <div class="blog-date"><?php echo $post['pubDate']; ?></div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="view-more">
            <a href="https://blog.naver.com/<?php echo $blog_id; ?>" target="_blank" rel="noopener">블로그 방문하기</a>
        </div>
    <?php else: ?>
        <div class="no-posts">블로그 글을 불러올 수 없습니다.</div>
    <?php endif; ?>
</div>
</body>
</html>
