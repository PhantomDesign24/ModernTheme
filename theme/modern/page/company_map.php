<?php
include_once('../../../common.php');

// 페이지 데이터 가져오기
$page_sql = "SELECT * FROM g5_theme_pages WHERE tp_id = 'company_map' AND tp_use = 1 LIMIT 1";
$page_result = sql_query($page_sql);
$page = sql_fetch_array($page_result);

if (!$page) {
    alert('페이지를 찾을 수 없습니다.', G5_URL);
    exit;
}

// 테마 설정에서 주소 가져오기
$config_sql = "SELECT * FROM g5_theme_config LIMIT 1";
$config_result = sql_query($config_sql);
$theme_config = sql_fetch_array($config_result);

$g5['title'] = $page['tp_title'];

include_once(G5_THEME_PATH.'/head.php');
?>

<style>
.page_container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 50px 40px;
}

.page_header {
    text-align: center;
    margin-bottom: 50px;
}

.page_header h2 {
    font-size: 32px;
    color: #000;
    margin-bottom: 12px;
    font-weight: 700;
    letter-spacing: -0.03em;
}

.page_header .subtitle {
    font-size: 14px;
    color: #737373;
    font-weight: 400;
}

.map_container {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 32px;
    margin-bottom: 50px;
}

.map_box {
    background: #F5F5F5;
    border-radius: 4px;
    overflow: hidden;
    border: 1px solid #E0E0E0;
    height: 400px;
}

#map {
    width: 100%;
    height: 100%;
}

.contact_info {
    background: #FAFAFA;
    border-radius: 4px;
    padding: 32px 24px;
    border: 1px solid #E0E0E0;
}

.contact_info h3 {
    font-size: 18px;
    color: #000;
    margin-bottom: 24px;
    font-weight: 700;
    padding-bottom: 16px;
    border-bottom: 1px solid #E0E0E0;
    letter-spacing: -0.02em;
}

.info_item {
    display: flex;
    gap: 14px;
    margin-bottom: 16px;
    padding: 14px;
    background: #fff;
    border-radius: 2px;
    border: 1px solid #E0E0E0;
    transition: all 0.2s;
}

.info_item:hover {
    border-color: #000;
}

.info_icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    background: #000;
    border-radius: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 16px;
}

.info_content {
    flex: 1;
}

.info_label {
    font-size: 12px;
    color: #999;
    margin-bottom: 4px;
    font-weight: 600;
}

.info_text {
    font-size: 14px;
    color: #000;
    line-height: 1.5;
    font-weight: 600;
}

.transport_section {
    background: #FAFAFA;
    border-radius: 4px;
    padding: 40px;
    border: 1px solid #E0E0E0;
}

.transport_section h3 {
    font-size: 20px;
    color: #000;
    margin-bottom: 32px;
    text-align: center;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.transport_grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.transport_card {
    background: #fff;
    padding: 24px;
    border-radius: 4px;
    text-align: center;
    border: 1px solid #E0E0E0;
    transition: all 0.2s;
}

.transport_card:hover {
    border-color: #000;
}

.transport_icon {
    width: 56px;
    height: 56px;
    margin: 0 auto 16px;
    background: #000;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #fff;
}

.transport_content h4 {
    font-size: 16px;
    color: #000;
    margin-bottom: 10px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.transport_content p {
    font-size: 13px;
    color: #737373;
    line-height: 1.6;
}

@media (max-width: 1024px) {
    .page_container {
        padding: 40px 24px;
    }

    .page_header h2 {
        font-size: 24px;
    }

    .page_header {
        margin-bottom: 40px;
    }

    .map_container {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .map_box {
        height: 300px;
    }

    .contact_info {
        padding: 24px 20px;
    }

    .transport_section {
        padding: 32px 20px;
    }

    .transport_grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
}
</style>

<div class="page_container">
    <div class="page_header">
        <h2><?php echo htmlspecialchars($page['tp_title']); ?></h2>
        <?php if ($page['tp_subtitle']) { ?>
        <p class="subtitle"><?php echo htmlspecialchars($page['tp_subtitle']); ?></p>
        <?php } ?>
    </div>

    <div class="map_container">
        <div class="map_box">
            <div id="map"></div>
        </div>

        <div class="contact_info">
            <h3>연락처 정보</h3>

            <?php if ($theme_config && $theme_config['tc_address']) { ?>
            <div class="info_item">
                <div class="info_icon">
                    <i class="fa fa-map-marker"></i>
                </div>
                <div class="info_content">
                    <div class="info_label">주소</div>
                    <div class="info_text"><?php echo htmlspecialchars($theme_config['tc_address']); ?></div>
                </div>
            </div>
            <?php } ?>

            <?php if ($theme_config && $theme_config['tc_phone']) { ?>
            <div class="info_item">
                <div class="info_icon">
                    <i class="fa fa-phone"></i>
                </div>
                <div class="info_content">
                    <div class="info_label">전화</div>
                    <div class="info_text"><?php echo htmlspecialchars($theme_config['tc_phone']); ?></div>
                </div>
            </div>
            <?php } ?>

            <?php if ($theme_config && $theme_config['tc_email']) { ?>
            <div class="info_item">
                <div class="info_icon">
                    <i class="fa fa-envelope-o"></i>
                </div>
                <div class="info_content">
                    <div class="info_label">이메일</div>
                    <div class="info_text"><?php echo htmlspecialchars($theme_config['tc_email']); ?></div>
                </div>
            </div>
            <?php } ?>

            <?php if ($theme_config && $theme_config['tc_hours_weekday']) { ?>
            <div class="info_item">
                <div class="info_icon">
                    <i class="fa fa-clock-o"></i>
                </div>
                <div class="info_content">
                    <div class="info_label">운영시간</div>
                    <div class="info_text">
                        <?php echo htmlspecialchars($theme_config['tc_hours_weekday']); ?><br>
                        <?php if ($theme_config['tc_hours_lunch']) echo htmlspecialchars($theme_config['tc_hours_lunch']) . '<br>'; ?>
                        <?php if ($theme_config['tc_hours_weekend']) echo htmlspecialchars($theme_config['tc_hours_weekend']); ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class="transport_section">
        <h3>대중교통 안내</h3>
        <div class="transport_grid">
            <div class="transport_card">
                <div class="transport_icon">
                    <i class="fa fa-subway"></i>
                </div>
                <div class="transport_content">
                    <h4>지하철</h4>
                    <p>2호선 강남역 3번 출구<br>도보 5분 거리</p>
                </div>
            </div>
            <div class="transport_card">
                <div class="transport_icon">
                    <i class="fa fa-bus"></i>
                </div>
                <div class="transport_content">
                    <h4>버스</h4>
                    <p>간선: 146, 740, 341<br>지선: 4419, 6411</p>
                </div>
            </div>
            <div class="transport_card">
                <div class="transport_icon">
                    <i class="fa fa-car"></i>
                </div>
                <div class="transport_content">
                    <h4>주차</h4>
                    <p>건물 내 지하주차장<br>2시간 무료 (방문객)</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kakao Map API -->
<script type="text/javascript" src="//dapi.kakao.com/v2/maps/sdk.js?appkey=YOUR_KAKAO_MAP_API_KEY&autoload=false"></script>
<script>
// 카카오맵 초기화
kakao.maps.load(function() {
    var mapContainer = document.getElementById('map');
    var mapOption = {
        center: new kakao.maps.LatLng(37.4979, 127.0276), // 강남역 좌표
        level: 3
    };

    var map = new kakao.maps.Map(mapContainer, mapOption);

    // 마커 생성
    var markerPosition = new kakao.maps.LatLng(37.4979, 127.0276);
    var marker = new kakao.maps.Marker({
        position: markerPosition
    });
    marker.setMap(map);

    // 인포윈도우 생성
    var infowindow = new kakao.maps.InfoWindow({
        content: '<div style="padding:10px 15px;font-size:14px;font-weight:600;">Phantom Design</div>'
    });
    infowindow.open(map, marker);
});
</script>

<?php
include_once(G5_THEME_PATH.'/tail.php');
?>
