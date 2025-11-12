<?php
if (!defined('_GNUBOARD_')) exit;

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/tail.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
    return;
}
?>

            </div>
        </div>
        <!-- Content End -->
    </div>
    <!-- Main End -->

    <!-- FAQ Slide Panel -->
    <div id="faq_slide_panel" class="slide_panel">
        <div class="slide_panel_overlay"></div>
        <div class="slide_panel_container">
            <div class="slide_panel_header">
                <h2><i class="fa fa-question-circle"></i> 자주 묻는 질문</h2>
                <button type="button" class="slide_panel_close" onclick="closeFaqPanel()">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="slide_panel_body" id="faq_panel_content">
                <div class="panel_loading">
                    <i class="fa fa-spinner fa-spin"></i>
                    <p>로딩 중...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer id="phantom_footer">
        <?php include_once(G5_THEME_PATH.'/footer.inc.php'); ?>
    </footer>

            <script>
            $(function() {
                // 모바일에서 페이지 로드 시 사이드바 초기화
                if ($(window).width() <= 1024) {
                    $('#phantom_header').removeClass('active');
                    $('.phantom_sidebar').removeClass('active');
                    $('.mobile_menu_toggle').removeClass('active');
                    $('body').removeClass('menu-open');
                    console.log('Mobile sidebar initialized - active removed');
                }

                // Top button
                $("#phantom_top_btn").on("click", function() {
                    $("html, body").animate({scrollTop:0}, 500);
                    return false;
                });

                // Menu click toggle
                $(".menu_item.has_submenu > .menu_link").on("click", function(e) {
                    e.preventDefault();
                    var $parent = $(this).parent();

                    if($parent.hasClass("active")) {
                        $parent.removeClass("active");
                    } else {
                        $(".menu_item").removeClass("active");
                        $parent.addClass("active");
                    }
                });

                // Submenu link click - allow navigation
                $(".submenu a").on("click", function(e) {
                    e.stopPropagation();
                });

                // Scroll indicator click
                $('.scroll_indicator').on('click', function() {
                    var nextSection = $(this).closest('.phantom_section').next('.phantom_section');
                    if(nextSection.length) {
                        nextSection[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });

                // Sidebar Notice Navigation (서브페이지용)
                <?php if(!defined('_INDEX_')) { ?>
                var currentNoticeIndex = 0;
                var $noticeSlider = $('.notice_slider');
                var totalNotices = $noticeSlider.find('a').length;

                if(totalNotices > 0) {
                    function updateNoticeSlide() {
                        $noticeSlider.css({
                            'transform': 'translateY(' + (-36 * currentNoticeIndex) + 'px)',
                            'transition': 'transform 0.3s ease',
                            'animation': 'none'
                        });
                    }

                    $('.notice_prev').on('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        currentNoticeIndex = (currentNoticeIndex - 1 + totalNotices) % totalNotices;
                        updateNoticeSlide();
                    });

                    $('.notice_next').on('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        currentNoticeIndex = (currentNoticeIndex + 1) % totalNotices;
                        updateNoticeSlide();
                    });
                }
                <?php } ?>

                // Mobile Menu Toggle
                $(document).on('click', '.mobile_menu_toggle', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Mobile menu toggle clicked');
                    console.log('Sidebar before:', $('.phantom_sidebar').hasClass('active'));

                    $(this).toggleClass('active');
                    $('.phantom_sidebar').toggleClass('active');
                    $('body').toggleClass('menu-open');

                    console.log('Sidebar after:', $('.phantom_sidebar').hasClass('active'));
                    console.log('Sidebar element:', $('.phantom_sidebar').length);
                    console.log('Sidebar transform:', $('.phantom_sidebar').css('transform'));
                });

                // 오버레이 클릭시 메뉴 닫기
                $('body').on('click', function(e) {
                    if ($('body').hasClass('menu-open')) {
                        if (!$(e.target).closest('.phantom_sidebar').length &&
                            !$(e.target).closest('.mobile_menu_toggle').length) {
                            $('.mobile_menu_toggle').removeClass('active');
                            $('.phantom_sidebar').removeClass('active');
                            $('body').removeClass('menu-open');
                        }
                    }
                });
            });
            </script>

    <!-- Quick Action Buttons -->
    <div class="quick_action_buttons">
        <?php if (!empty($theme_config['tc_blog_show']) && !empty($theme_config['tc_blog_url'])) { ?>
        <a href="<?php echo htmlspecialchars($theme_config['tc_blog_url']); ?>" target="_blank" class="quick_btn quick_btn_blog" title="네이버 블로그">
            <i class="fa fa-bold"></i>
        </a>
        <?php } ?>
        <?php if (!empty($theme_config['tc_kakao_show']) && !empty($theme_config['tc_kakao_url'])) { ?>
        <a href="<?php echo htmlspecialchars($theme_config['tc_kakao_url']); ?>" target="_blank" class="quick_btn quick_btn_kakao" title="카카오톡 오픈채팅">
            <i class="fa fa-comment"></i>
        </a>
        <?php } ?>
        <button type="button" id="phantom_top_btn" class="quick_btn quick_btn_top" title="맨 위로">
            <i class="fa fa-angle-up"></i>
        </button>
    </div>

</div>
<!-- Wrap End -->

<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<script>
$(function() {
    font_resize("phantom_content", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});
</script>

<?php
include_once(G5_THEME_PATH."/tail.sub.php");
