<?php
if (!defined('_INDEX_')) define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit;

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/index.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/index.php');
    return;
}

include_once(G5_THEME_PATH.'/head.php');
?>

<!-- Phantom Design - Sections -->
<div id="container">

    <?php include_once(G5_THEME_PATH.'/sections/section_visual.php'); ?>

    <?php include_once(G5_THEME_PATH.'/sections/section_projects.php'); ?>

    <?php include_once(G5_THEME_PATH.'/sections/section_services.php'); ?>

    <?php include_once(G5_THEME_PATH.'/sections/section_news.php'); ?>

</div>

<style>
/* Visual Slider Styles */
.visual_swiper {
    width: 100%;
    height: 100vh;
}

.visual_swiper .swiper-slide {
    position: relative;
    width: 100%;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.visual_swiper .swiper-slide .section_inner {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 1200px;
    padding: 0 20px;
}

.visual_swiper .image_background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: 1;
}

.visual_swiper .image_background::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: 2;
}

.visual_swiper .video_background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
    overflow: hidden;
}

.visual_swiper .video_background::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: 2;
}

.visual_swiper .video_background iframe {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 120vw;
    height: 67.5vw;
    min-height: 120vh;
    min-width: 213.33vh;
    transform: translate(-50%, -50%);
    pointer-events: none;
    z-index: 1;
}

.visual_swiper .visual_swiper_prev,
.visual_swiper .visual_swiper_next {
    color: #fff;
    width: 50px;
    height: 50px;
}

.visual_swiper .visual_swiper_prev::after,
.visual_swiper .visual_swiper_next::after {
    font-size: 24px;
}

.visual_swiper .visual_swiper_pagination {
    bottom: 30px;
}

.visual_swiper .swiper-pagination-bullet {
    width: 12px;
    height: 12px;
    background: rgba(255, 255, 255, 0.5);
    opacity: 1;
}

.visual_swiper .swiper-pagination-bullet-active {
    background: #fff;
}

/* Admin Toggle Button */
.section_visual .visual_admin_toggle {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 50px;
    height: 50px;
    background: rgba(0, 123, 255, 0.9);
    color: #fff;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    transition: all 0.3s;
    backdrop-filter: blur(10px);
}

.section_visual .visual_admin_toggle:hover {
    background: rgba(0, 86, 179, 0.9);
    transform: scale(1.1) rotate(90deg);
}

@media (max-width: 768px) {
    .section_visual .visual_admin_toggle {
        width: 45px;
        height: 45px;
        top: 15px;
        right: 15px;
        font-size: 18px;
    }
}

/* Admin Modal */
.visual_admin_modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    z-index: 10000;
    overflow: auto;
}

.visual_admin_modal.active {
    display: block;
}

.visual_admin_modal iframe {
    width: 95%;
    max-width: 1400px;
    height: 90vh;
    margin: 5vh auto;
    display: block;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
}

@media (max-width: 768px) {
    .visual_swiper .visual_swiper_prev,
    .visual_swiper .visual_swiper_next {
        width: 40px;
        height: 40px;
    }

    .visual_swiper .visual_swiper_prev::after,
    .visual_swiper .visual_swiper_next::after {
        font-size: 18px;
    }
}
</style>

<script>
$(document).ready(function() {
    // Visual Swiper Init
    var visualSwiper = null;
    if(document.querySelector('.visual_swiper') && typeof Swiper !== 'undefined') {
        var $swiperEl = $('.visual_swiper');

        // data 속성에서 설정 가져오기
        var effect = $swiperEl.data('effect') || 'fade';
        var autoplayEnabled = $swiperEl.data('autoplay') == 1;
        var delay = parseInt($swiperEl.data('delay')) || 5000;
        var speed = parseInt($swiperEl.data('speed')) || 1000;
        var loop = $swiperEl.data('loop') == 1;

        // Swiper 설정 객체
        var swiperConfig = {
            slidesPerView: 1,
            spaceBetween: 0,
            loop: loop,
            speed: speed,
            pagination: {
                el: '.visual_swiper_pagination',
                clickable: true
            },
            navigation: {
                prevEl: '.visual_swiper_prev',
                nextEl: '.visual_swiper_next'
            },
            on: {
                slideChange: function() {
                    // 슬라이드 변경 시 유튜브 비디오 로드
                    initYoutubeVideos();
                }
            }
        };

        // 자동재생 설정
        if (autoplayEnabled) {
            swiperConfig.autoplay = {
                delay: delay,
                disableOnInteraction: false
            };
        }

        // 효과 설정
        switch(effect) {
            case 'fade':
                swiperConfig.effect = 'fade';
                swiperConfig.fadeEffect = { crossFade: true };
                break;
            case 'cube':
                swiperConfig.effect = 'cube';
                swiperConfig.cubeEffect = {
                    shadow: true,
                    slideShadows: true,
                    shadowOffset: 20,
                    shadowScale: 0.94
                };
                break;
            case 'coverflow':
                swiperConfig.effect = 'coverflow';
                swiperConfig.coverflowEffect = {
                    rotate: 50,
                    stretch: 0,
                    depth: 100,
                    modifier: 1,
                    slideShadows: true
                };
                break;
            case 'flip':
                swiperConfig.effect = 'flip';
                swiperConfig.flipEffect = {
                    slideShadows: true,
                    limitRotation: true
                };
                break;
            case 'slide':
            default:
                swiperConfig.effect = 'slide';
                break;
        }

        // Swiper 초기화
        visualSwiper = new Swiper('.visual_swiper', swiperConfig);

        // 초기 유튜브 비디오 로드
        initYoutubeVideos();
    }

    // YouTube Background Video Init
    function initYoutubeVideos() {
        $('.visual_swiper .swiper-slide-active .video_background').each(function() {
            var $this = $(this);
            if($this.children('iframe').length > 0) return; // 이미 로드됨

            var youtubeId = $this.data('youtube-id');
            var startTime = $this.data('start') || 0;

            if(youtubeId && youtubeId !== 'YOUR_YOUTUBE_VIDEO_ID') {
                var iframeUrl = 'https://www.youtube.com/embed/' + youtubeId +
                    '?autoplay=1' +
                    '&mute=1' +
                    '&loop=1' +
                    '&playlist=' + youtubeId +
                    '&start=' + startTime +
                    '&controls=0' +
                    '&showinfo=0' +
                    '&rel=0' +
                    '&iv_load_policy=3' +
                    '&modestbranding=1' +
                    '&playsinline=1' +
                    '&disablekb=1' +
                    '&fs=0' +
                    '&autohide=1';

                $this.html(
                    '<iframe src="' + iframeUrl + '" ' +
                    'frameborder="0" ' +
                    'allow="autoplay; encrypted-media" ' +
                    'style="pointer-events: none;"></iframe>'
                );
            }
        });
    }

    // Admin Toggle Button Click
    $('.visual_admin_toggle').on('click', function() {
        var modal = $('<div class="visual_admin_modal active"></div>');
        var iframe = $('<iframe src="<?php echo G5_THEME_URL; ?>/visual_slider_admin.php"></iframe>');

        modal.append(iframe);
        $('body').append(modal);

        // 모달 외부 클릭시 닫기
        modal.on('click', function(e) {
            if(e.target === this) {
                modal.remove();
            }
        });

        // ESC 키로 닫기
        $(document).on('keyup.modalClose', function(e) {
            if(e.key === 'Escape') {
                modal.remove();
                $(document).off('keyup.modalClose');
            }
        });
    });

    // Projects Swiper Init
    if(document.querySelector('.projects_swiper') && typeof Swiper !== 'undefined') {
        const isMobile = () => window.innerWidth < 768;

        new Swiper('.projects_swiper', {
            slidesPerView: isMobile() ? 1 : 'auto',
            spaceBetween: 0,
            loop: false,
            pagination: {
                el: '.projects_pagination',
                clickable: true
            },
            navigation: {
                prevEl: '.projects_prev',
                nextEl: '.projects_next'
            }
        });
    }

    // Services Swiper (Mobile Only)
    if(window.innerWidth < 768 && document.querySelector('.services_list')) {
        $('.services_list').addClass('swiper').wrapInner('<div class="swiper-wrapper"></div>');
        $('.service_row').addClass('swiper-slide');
        $('.services_list').append('<div class="services_pagination swiper-pagination"></div>');

        new Swiper('.services_list', {
            slidesPerView: 1,
            spaceBetween: 0,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false
            },
            pagination: {
                el: '.services_pagination',
                clickable: true
            }
        });
    }

    // Sidebar Notice Navigation (메인+서브 공통)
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
            console.log('Notice index:', currentNoticeIndex);
        }

        $(document).on('click', '.notice_prev', function(e) {
            e.preventDefault();
            e.stopPropagation();
            currentNoticeIndex = (currentNoticeIndex - 1 + totalNotices) % totalNotices;
            updateNoticeSlide();
        });

        $(document).on('click', '.notice_next', function(e) {
            e.preventDefault();
            e.stopPropagation();
            currentNoticeIndex = (currentNoticeIndex + 1) % totalNotices;
            updateNoticeSlide();
        });
    }

    // index.php의 모바일 메뉴는 tail.php에서 처리하므로 여기서는 제거

});
</script>

<?php
include_once(G5_THEME_PATH.'/tail.php');
