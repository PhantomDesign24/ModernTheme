<?php
// Visual Slider 데이터 가져오기
// 테이블 존재 여부 확인
$table_check = sql_query("SHOW TABLES LIKE 'g5_visual_slider'");
$table_exists = $table_check && sql_num_rows($table_check) > 0;

$slider_count = 0;
if ($table_exists) {
    $slider_sql = "SELECT * FROM g5_visual_slider WHERE vs_use = 1 ORDER BY vs_order ASC, vs_id ASC";
    $slider_result = sql_query($slider_sql);
    $slider_count = $slider_result ? sql_num_rows($slider_result) : 0;
}

// 슬라이더 설정 가져오기
$config_check = sql_query("SHOW TABLES LIKE 'g5_visual_slider_config'");
$config_exists = $config_check && sql_num_rows($config_check) > 0;

$slider_config = array(
    'vsc_effect' => 'fade',
    'vsc_autoplay' => 1,
    'vsc_delay' => 5000,
    'vsc_speed' => 1000,
    'vsc_loop' => 1
);

if ($config_exists) {
    $config_sql = "SELECT * FROM g5_visual_slider_config LIMIT 1";
    $config_result = sql_query($config_sql);
    if ($config_result) {
        $config_data = sql_fetch_array($config_result);
        if ($config_data) {
            $slider_config = $config_data;
        }
    }
}
?>

<!-- Section 1: Main Visual Slider -->
<div class="section_visual">
    <?php if ($slider_count > 0) { ?>
    <div class="visual_swiper swiper"
         data-effect="<?php echo $slider_config['vsc_effect']; ?>"
         data-autoplay="<?php echo $slider_config['vsc_autoplay']; ?>"
         data-delay="<?php echo $slider_config['vsc_delay']; ?>"
         data-speed="<?php echo $slider_config['vsc_speed']; ?>"
         data-loop="<?php echo $slider_config['vsc_loop']; ?>">
        <div class="swiper-wrapper">
            <?php
            while ($slide = sql_fetch_array($slider_result)) {
                $slide_class = $slide['vs_type'] == 'youtube' ? 'slide_youtube' : 'slide_image';
            ?>
            <div class="swiper-slide <?php echo $slide_class; ?>" data-type="<?php echo $slide['vs_type']; ?>">
                <?php if ($slide['vs_type'] == 'youtube') { ?>
                    <!-- YouTube Background Video -->
                    <div class="video_background"
                         data-youtube-id="<?php echo $slide['vs_youtube_id']; ?>"
                         data-start="<?php echo $slide['vs_youtube_start']; ?>"></div>
                <?php } else { ?>
                    <!-- Image Background -->
                    <div class="image_background" style="background-image: url('<?php echo $slide['vs_image']; ?>')"></div>
                <?php } ?>

                <div class="section_inner">
                    <div class="visual_content">
                        <h2 class="visual_title"><?php echo $slide['vs_title']; ?></h2>
                        <p class="visual_desc"><?php echo $slide['vs_desc']; ?></p>
                        <?php if ($slide['vs_link'] && $slide['vs_link_text']) { ?>
                        <a href="<?php echo $slide['vs_link']; ?>" class="btn_contact"><?php echo $slide['vs_link_text']; ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

        <?php if ($slider_count > 1) { ?>
        <!-- Swiper Navigation -->
        <div class="visual_swiper_prev swiper-button-prev"></div>
        <div class="visual_swiper_next swiper-button-next"></div>

        <!-- Swiper Pagination -->
        <div class="visual_swiper_pagination swiper-pagination"></div>
        <?php } ?>
    </div>
    <?php } else { ?>
    <!-- 슬라이더 데이터가 없을 경우 기본 화면 -->
    <div class="visual_empty">
        <div class="section_inner">
            <div class="visual_content">
                <h2 class="visual_title">Phantom Design</h2>
                <p class="visual_desc">슬라이더를 설정해주세요.</p>
            </div>
        </div>
    </div>
    <?php } ?>

    <div class="scroll_indicator">
        <span>SCROLL</span>
        <i class="fa fa-angle-down"></i>
    </div>

    <?php if ($is_admin) { ?>
    <!-- 관리자 전용 슬라이더 관리 버튼 -->
    <button type="button" class="visual_admin_toggle" title="슬라이더 관리">
        <i class="fa fa-cog"></i>
    </button>
    <?php } ?>
</div>
