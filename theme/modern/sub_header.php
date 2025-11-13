<?php
if (!defined('_GNUBOARD_')) exit;

/**
 * 서브페이지 공통 헤더
 *
 * 사용법:
 * $sub_title = 'CEO 인사말';
 * $sub_category = '회사소개';
 * include_once(G5_THEME_PATH.'/sub_header.php');
 */

// 전역 변수 가져오기
global $is_admin, $member;

// 기본값 설정
$sub_title = isset($sub_title) ? $sub_title : $g5['title'];
$sub_category = isset($sub_category) ? $sub_category : '';
$sub_desc = isset($sub_desc) ? $sub_desc : '';
$sub_bg_image = isset($sub_bg_image) ? $sub_bg_image : ''; // 배경 이미지
$sub_bg_color = isset($sub_bg_color) ? $sub_bg_color : '#fafafa'; // 배경 색상
$sub_text_color = isset($sub_text_color) ? $sub_text_color : '#111'; // 텍스트 색상
$sub_bg_size = isset($sub_bg_size) ? $sub_bg_size : 'cover'; // 배경 이미지 크기 (cover/contain)
$sub_bg_opacity = isset($sub_bg_opacity) ? $sub_bg_opacity : 50; // 배경 오버레이 투명도 (0-100)
$current_page_id = isset($current_page_id) ? $current_page_id : ''; // 현재 페이지 ID
?>

<style>
.sub_header {
    width: 100%;
    min-height: 280px;
    background-color: <?php echo $sub_bg_color; ?>;
    <?php if ($sub_bg_image) { ?>
    background-image: url('<?php echo $sub_bg_image; ?>');
    background-size: <?php echo isset($sub_bg_size) ? $sub_bg_size : 'cover'; ?>;
    background-position: center;
    background-repeat: no-repeat;
    <?php } ?>
    border-bottom: none;
    padding: 0;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

<?php if ($sub_bg_image) {
    $opacity_value = $sub_bg_opacity / 100; // 0-100을 0-1로 변환
?>
.sub_header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, <?php echo $opacity_value; ?>);
    z-index: 1;
}

.sub_header_inner {
    position: relative;
    z-index: 2;
}

.sub_breadcrumb,
.sub_breadcrumb a,
.sub_category_label,
.sub_title_h1,
.sub_desc {
    color: <?php echo $sub_text_color; ?> !important;
}

.sub_breadcrumb a:hover {
    color: #ff0000 !important;
}
<?php } ?>

.sub_header_inner {
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 60px 60px;
}

.sub_breadcrumb {
    font-size: 13px;
    color: rgba(255,255,255,0.4);
    margin-bottom: 40px;
    text-align: center;
    opacity: 0;
    animation: fadeInDown 0.6s ease-out 0.2s forwards;
}

.sub_breadcrumb a {
    color: rgba(255,255,255,0.5);
    text-decoration: none;
    transition: color 0.3s;
}

.sub_breadcrumb a:hover {
    color: #fff;
}

.sub_breadcrumb i {
    margin: 0 6px;
    font-size: 9px;
    opacity: 0.5;
}

.sub_title_wrap {
    text-align: center;
    position: relative;
}

.sub_category_label {
    font-size: 14px;
    font-weight: 600;
    color: rgba(255,255,255,0.7);
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 4px;
    display: block;
    opacity: 0;
    animation: fadeInDown 0.6s ease-out 0.4s forwards;
}

.sub_title_h1 {
    font-size: 56px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 0;
    line-height: 1.2;
    letter-spacing: -0.02em;
    position: relative;
    display: inline-block;
    opacity: 0;
    animation: fadeInUp 0.8s ease-out 0.6s forwards;
}

.sub_title_h1::after {
    content: '';
    position: absolute;
    bottom: -16px;
    left: 50%;
    transform: translateX(-50%) scaleX(0);
    width: 80px;
    height: 3px;
    background: #fff;
    animation: lineExpand 0.8s ease-out 1s forwards;
}

.sub_desc {
    font-size: 17px;
    color: rgba(255,255,255,0.85);
    line-height: 1.8;
    max-width: 800px;
    margin: 36px auto 0;
    font-weight: 400;
    opacity: 0;
    animation: fadeInUp 0.6s ease-out 1.2s forwards;
}

/* 애니메이션 */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes lineExpand {
    from {
        transform: translateX(-50%) scaleX(0);
    }
    to {
        transform: translateX(-50%) scaleX(1);
    }
}

@media (max-width: 1024px) {
    .sub_header {
        min-height: 220px;
    }

    .sub_header_inner {
        padding: 60px 40px;
    }

    .sub_title_h1 {
        font-size: 38px;
    }

    .sub_desc {
        font-size: 16px;
    }
}

@media (max-width: 768px) {
    .sub_header {
        min-height: 180px;
    }

    .sub_header_inner {
        padding: 40px 20px;
    }

    .sub_breadcrumb {
        font-size: 12px;
        margin-bottom: 20px;
    }

    .sub_breadcrumb {
        margin-bottom: 30px;
    }

    .sub_category_label {
        font-size: 12px;
        margin-bottom: 14px;
        letter-spacing: 3px;
    }

    .sub_title_h1 {
        font-size: 36px;
        margin-bottom: 0;
    }

    .sub_title_h1::after {
        width: 60px;
        height: 2px;
        bottom: -12px;
    }

    .sub_desc {
        font-size: 15px;
        margin-top: 30px;
    }
}
</style>

<?php
// 디버깅 (문제 확인용)
echo "<!-- DEBUG: is_admin=" . (isset($is_admin) ? ($is_admin ? 'YES' : 'NO') : 'UNDEFINED') . ", current_page_id=" . (isset($current_page_id) ? $current_page_id : 'EMPTY') . " -->";
?>

<!-- 스크립트는 항상 출력 -->
<script>
function openPageSetting(pageId) {
    console.log('🚀 openPageSetting 실행:', pageId);
    const modal = document.getElementById('pageSettingModal');
    console.log('🚀 모달 요소:', modal);
    if (modal) {
        modal.classList.add('active');
        console.log('🚀 모달 열림');
        loadPageSettings(pageId);
        checkPermissions();
    } else {
        console.error('❌ 모달 요소를 찾을 수 없음');
    }
}

function checkPermissions() {
    fetch('<?php echo G5_THEME_URL; ?>/page_config_api.php?action=check_permission')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const statusEl = document.getElementById('permission_status');
                if (!data.all_ok) {
                    let msg = '⚠️ 권한 문제:\n';
                    if (!data.checks.config_writable) msg += '- page_config.php 쓰기 권한 없음\n';
                    if (!data.checks.img_writable) msg += '- img 폴더 쓰기 권한 없음\n';
                    statusEl.innerHTML = '<div style="background:#fff3cd;color:#856404;padding:12px;border-radius:4px;margin-bottom:16px;font-size:13px;line-height:1.6;">' + msg.replace(/\n/g, '<br>') + '</div>';
                }
            }
        });
}

function closePageSetting() {
    const modal = document.getElementById('pageSettingModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

function loadPageSettings(pageId) {
    console.log('📡 loadPageSettings 시작:', pageId);
    // 캐시 방지를 위해 timestamp 추가
    const timestamp = new Date().getTime();
    const url = '<?php echo G5_THEME_URL; ?>/page_config_api.php?action=get&page_id=' + pageId + '&_=' + timestamp;
    console.log('📡 API URL:', url);

    fetch(url)
        .then(res => {
            console.log('📡 응답 받음:', res.status);
            return res.json();
        })
        .then(data => {
            console.log('📡 파싱된 데이터:', data);
            if (data.success) {
                console.log('불러온 설정:', data.config);

                document.getElementById('setting_page_id').value = pageId;
                document.getElementById('setting_title').value = data.config.title || '';
                document.getElementById('setting_category').value = data.config.category || '';
                document.getElementById('setting_desc').value = data.config.desc || '';
                document.getElementById('setting_bg_image').value = data.config.bg_image || '';

                // 배경 크기 설정
                const bgSize = data.config.bg_size || 'cover';
                if (bgSize === 'cover') {
                    document.getElementById('bg_size_cover').checked = true;
                } else {
                    document.getElementById('bg_size_contain').checked = true;
                }

                const bgColor = data.config.bg_color || '#fafafa';
                document.getElementById('setting_bg_color').value = bgColor;
                document.getElementById('setting_bg_color_text').value = bgColor;
                document.getElementById('bg_color_preview').style.background = bgColor;

                const textColor = data.config.text_color || '#111111';
                document.getElementById('setting_text_color').value = textColor;
                document.getElementById('setting_text_color_text').value = textColor;
                document.getElementById('text_color_preview').style.background = textColor;

                // 투명도 설정
                const bgOpacity = data.config.bg_opacity || 50;
                document.getElementById('setting_bg_opacity').value = bgOpacity;
                document.getElementById('setting_bg_opacity_text').value = bgOpacity;

                // 이미지 미리보기 - requestAnimationFrame으로 DOM 업데이트 보장
                console.log('🔍 미리보기 처리 시작');
                console.log('🔍 bg_image 값:', data.config.bg_image);
                console.log('🔍 bg_image 타입:', typeof data.config.bg_image);
                console.log('🔍 bg_image 길이:', data.config.bg_image ? data.config.bg_image.length : 0);

                requestAnimationFrame(() => {
                    const preview = document.getElementById('img_preview');
                    const coverPreview = document.querySelector('.cover_preview .preview_img');
                    const containPreview = document.querySelector('.contain_preview .preview_img');

                    console.log('DOM 요소 확인:', {
                        preview: !!preview,
                        coverPreview: !!coverPreview,
                        containPreview: !!containPreview,
                        bgImage: data.config.bg_image
                    });

                    if (data.config.bg_image && data.config.bg_image.length > 0) {
                        console.log('🎯 이미지 있음! 미리보기 업데이트 시작');
                        // 메인 미리보기
                        if (preview) {
                            preview.style.backgroundImage = 'url("' + data.config.bg_image + '")';
                            preview.style.backgroundSize = bgSize;
                            preview.classList.add('active');
                        }

                        // cover/contain 옵션 미리보기
                        if (coverPreview) {
                            console.log('Cover 클래스 before:', coverPreview.className);
                            coverPreview.classList.remove('no_image');
                            coverPreview.style.backgroundImage = 'url("' + data.config.bg_image + '")';
                            console.log('Cover 클래스 after:', coverPreview.className);
                            console.log('Cover style:', coverPreview.style.backgroundImage);
                            console.log('✅ Cover 미리보기 설정 완료');
                        } else {
                            console.error('❌ coverPreview 요소 없음');
                        }

                        if (containPreview) {
                            console.log('Contain 클래스 before:', containPreview.className);
                            containPreview.classList.remove('no_image');
                            containPreview.style.backgroundImage = 'url("' + data.config.bg_image + '")';
                            console.log('Contain 클래스 after:', containPreview.className);
                            console.log('Contain style:', containPreview.style.backgroundImage);
                            console.log('✅ Contain 미리보기 설정 완료');
                        } else {
                            console.error('❌ containPreview 요소 없음');
                        }
                    } else {
                        // 이미지 없음
                        if (preview) {
                            preview.style.backgroundImage = '';
                            preview.classList.remove('active');
                        }
                        if (coverPreview) coverPreview.classList.add('no_image');
                        if (containPreview) containPreview.classList.add('no_image');
                        console.log('이미지 없음 - "이미지 없음" 표시');
                    }
                });
            }
        })
        .catch(error => {
            console.error('설정 불러오기 실패:', error);
        });
}

// 이미지 업로드 처리
function handleImageUpload(input) {
    if (input.files && input.files[0]) {
        const formData = new FormData();
        formData.append('image', input.files[0]);

        fetch('<?php echo G5_THEME_URL; ?>/image_upload.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('setting_bg_image').value = data.url;

                // 메인 미리보기
                const preview = document.getElementById('img_preview');
                preview.style.backgroundImage = 'url(' + data.url + ')';
                preview.classList.add('active');

                // cover/contain 옵션 미리보기도 업데이트
                updateBgSizePreview(data.url);
            } else {
                alert('업로드 실패: ' + data.message);
            }
        })
        .catch(error => {
            console.error('업로드 에러:', error);
            alert('업로드 중 오류 발생');
        });
    }
}

// 배경 크기 미리보기 업데이트
function updateBgSizePreview(imageUrl) {
    const bgImage = imageUrl || document.getElementById('setting_bg_image').value;
    const mainPreview = document.getElementById('img_preview');
    const bgSize = document.querySelector('input[name="bg_size"]:checked')?.value || 'cover';

    console.log('미리보기 업데이트:', bgImage, bgSize);

    if (bgImage) {
        // 메인 미리보기
        if (mainPreview) {
            mainPreview.style.backgroundImage = 'url("' + bgImage + '")';
            mainPreview.style.backgroundSize = bgSize;
            mainPreview.classList.add('active');
        }

        // cover/contain 옵션 미리보기 - 실제 이미지로 교체
        const coverPreview = document.querySelector('.cover_preview .preview_img');
        const containPreview = document.querySelector('.contain_preview .preview_img');

        if (coverPreview) {
            coverPreview.style.backgroundImage = 'url("' + bgImage + '")';
            coverPreview.classList.remove('no_image');
            console.log('Cover 미리보기 업데이트:', bgImage);
        }
        if (containPreview) {
            containPreview.style.backgroundImage = 'url("' + bgImage + '")';
            containPreview.classList.remove('no_image');
            console.log('Contain 미리보기 업데이트:', bgImage);
        }
    } else {
        // 이미지 없으면 no_image 클래스 추가
        const coverPreview = document.querySelector('.cover_preview .preview_img');
        const containPreview = document.querySelector('.contain_preview .preview_img');
        if (coverPreview) coverPreview.classList.add('no_image');
        if (containPreview) containPreview.classList.add('no_image');
        console.log('이미지 없음 - "이미지 없음" 표시');
    }
}

// 이미지 제거
function clearImage() {
    document.getElementById('setting_bg_image').value = '';
    document.getElementById('setting_bg_image_file').value = '';
    const preview = document.getElementById('img_preview');
    preview.style.backgroundImage = '';
    preview.classList.remove('active');
}

// 컬러 피커 동기화
document.addEventListener('DOMContentLoaded', function() {
    const bgColorPicker = document.getElementById('setting_bg_color');
    const bgColorText = document.getElementById('setting_bg_color_text');
    const bgColorPreview = document.getElementById('bg_color_preview');

    if (bgColorPicker) {
        bgColorPicker.addEventListener('input', function() {
            bgColorText.value = this.value;
            bgColorPreview.style.background = this.value;
        });
    }

    if (bgColorText) {
        bgColorText.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                bgColorPicker.value = this.value;
                bgColorPreview.style.background = this.value;
            }
        });
    }

    const textColorPicker = document.getElementById('setting_text_color');
    const textColorText = document.getElementById('setting_text_color_text');
    const textColorPreview = document.getElementById('text_color_preview');

    if (textColorPicker) {
        textColorPicker.addEventListener('input', function() {
            textColorText.value = this.value;
            textColorPreview.style.background = this.value;
        });
    }

    if (textColorText) {
        textColorText.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                textColorPicker.value = this.value;
                textColorPreview.style.background = this.value;
            }
        });
    }

    // 투명도 슬라이더 동기화
    const opacitySlider = document.getElementById('setting_bg_opacity');
    const opacityText = document.getElementById('setting_bg_opacity_text');

    if (opacitySlider && opacityText) {
        opacitySlider.addEventListener('input', function() {
            opacityText.value = this.value;
        });

        opacityText.addEventListener('input', function() {
            const val = Math.max(0, Math.min(100, parseInt(this.value) || 0));
            this.value = val;
            opacitySlider.value = val;
        });
    }
});

function savePageSettings() {
    const form = document.getElementById('pageSettingForm');

    // 배경 크기 가져오기
    const bgSize = document.querySelector('input[name="bg_size"]:checked').value;

    // 수동으로 데이터 수집
    const data = {
        page_id: document.getElementById('setting_page_id').value,
        title: document.getElementById('setting_title').value,
        category: document.getElementById('setting_category').value,
        desc: document.getElementById('setting_desc').value,
        bg_image: document.getElementById('setting_bg_image').value,
        bg_size: bgSize,
        bg_color: document.getElementById('setting_bg_color').value,
        text_color: document.getElementById('setting_text_color').value,
        bg_opacity: document.getElementById('setting_bg_opacity').value,
    };

    console.log('저장할 데이터:', data);

    // URLSearchParams로 전송
    const params = new URLSearchParams(data);

    fetch('<?php echo G5_THEME_URL; ?>/page_config_api.php?action=save', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: params
    })
    .then(res => res.json())
    .then(data => {
        console.log('응답:', data);
        if (data.success) {
            alert('저장되었습니다. 페이지를 새로고침합니다.');
            // 캐시 무시하고 강제 새로고침
            location.href = location.href.split('?')[0] + '?_=' + new Date().getTime();
        } else {
            alert('저장 실패: ' + data.message);
        }
    })
    .catch(error => {
        console.error('에러:', error);
        alert('저장 중 오류 발생');
    });

    return false;
}

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('page_setting_modal')) {
        closePageSetting();
    }
});
</script>

<?php if (isset($is_admin) && $is_admin && !empty($current_page_id)) { ?>
<!-- 관리자 설정 버튼 -->
<div class="admin_setting_btn">
    <button onclick="openPageSetting('<?php echo $current_page_id; ?>')">
        <i class="fa fa-cog"></i> 페이지 헤더 설정
    </button>
</div>

<style>
.admin_setting_btn {
    position: absolute;
    top: 16px;
    right: 20px;
    z-index: 100;
}

.admin_setting_btn button {
    background: #ff0000;
    color: #fff;
    border: none;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 4px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s;
}

.admin_setting_btn button:hover {
    background: #cc0000;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.2);
}

.admin_setting_btn button i {
    margin-right: 6px;
}

/* 설정 모달 */
.page_setting_modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    z-index: 99999;
    align-items: center;
    justify-content: center;
}

.page_setting_modal.active {
    display: flex;
}

.modal_content {
    background: #fff;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
    border-radius: 8px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
}

.modal_header {
    padding: 20px 24px;
    border-bottom: 1px solid #e5e5e5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fafafa;
}

.modal_title {
    font-size: 20px;
    font-weight: 700;
    color: #111;
}

.modal_close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #666;
}

.modal_body {
    padding: 24px;
}

.modal_form_row {
    margin-bottom: 20px;
}

.modal_form_label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.modal_form_input,
.modal_form_textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    font-size: 14px;
    border-radius: 4px;
}

.modal_form_input:focus,
.modal_form_textarea:focus {
    outline: none;
    border-color: #ff0000;
}

.modal_form_textarea {
    min-height: 80px;
    resize: vertical;
}

/* 이미지 업로드 */
.img_upload_wrap {
    display: flex;
    gap: 8px;
    align-items: center;
}

.img_upload_wrap .modal_form_input {
    flex: 1;
}

.btn_upload,
.btn_clear {
    padding: 10px 16px;
    background: #111;
    color: #fff;
    border: none;
    font-size: 13px;
    cursor: pointer;
    border-radius: 4px;
    white-space: nowrap;
    transition: all 0.3s;
}

.btn_upload:hover {
    background: #ff0000;
}

.btn_clear {
    background: #666;
    padding: 10px 12px;
}

.btn_clear:hover {
    background: #ff0000;
}

.img_preview {
    margin-top: 12px;
    width: 100%;
    height: 150px;
    background: #f5f5f5;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: none;
    position: relative;
}

.img_preview.active {
    display: block;
}

.img_preview::after {
    content: '미리보기';
    position: absolute;
    bottom: 8px;
    right: 8px;
    background: rgba(0,0,0,0.6);
    color: #fff;
    padding: 4px 8px;
    font-size: 11px;
    border-radius: 2px;
}

/* 컬러 피커 */
.color_picker_wrap {
    display: flex;
    gap: 12px;
    align-items: center;
}

.color_input_picker {
    width: 60px;
    height: 40px;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
}

.color_input_text {
    width: 120px;
    padding: 10px 12px;
    border: 1px solid #ddd;
    font-size: 14px;
    border-radius: 4px;
    font-family: monospace;
}

.color_preview {
    width: 40px;
    height: 40px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

/* 배경 크기 옵션 */
.bg_size_options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.bg_size_option {
    cursor: pointer;
}

.bg_size_option input[type="radio"] {
    display: none;
}

.option_card {
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    padding: 16px;
    transition: all 0.3s;
    background: #fafafa;
}

.bg_size_option input:checked + .option_card {
    border-color: #ff0000;
    background: #fff;
}

.option_card:hover {
    border-color: #ff0000;
}

.option_preview {
    width: 100%;
    height: 100px;
    background: #e8e8e8;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 12px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.preview_img {
    width: 100%;
    height: 100%;
    position: relative;
    background-color: #f0f0f0;
    background-position: center;
    background-repeat: no-repeat;
}

.preview_img.no_image {
    background-image: url('data:image/svg+xml,<svg width="180" height="60" xmlns="http://www.w3.org/2000/svg"><rect width="180" height="60" fill="%23ddd"/><text x="90" y="35" font-family="Arial" font-size="12" fill="%23999" text-anchor="middle">이미지 없음</text></svg>');
}

.preview_img::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border: 2px dashed rgba(0,0,0,0.1);
    pointer-events: none;
}

.cover_preview .preview_img {
    background-size: cover;
}

.contain_preview .preview_img {
    background-size: contain;
}

.cover_preview::after {
    content: 'Cover: 꽉 채움';
    position: absolute;
    bottom: 6px;
    right: 6px;
    background: rgba(0,0,0,0.7);
    color: #fff;
    padding: 4px 8px;
    font-size: 11px;
    border-radius: 3px;
    font-weight: 500;
}

.contain_preview::after {
    content: 'Contain: 전체 표시';
    position: absolute;
    bottom: 6px;
    right: 6px;
    background: rgba(0,100,200,0.7);
    color: #fff;
    padding: 4px 8px;
    font-size: 11px;
    border-radius: 3px;
    font-weight: 500;
}

.contain_preview::after {
    content: '여백 생김 (전체 표시)';
    position: absolute;
    bottom: 4px;
    right: 4px;
    background: rgba(0,100,200,0.8);
    color: #fff;
    padding: 2px 6px;
    font-size: 10px;
    border-radius: 2px;
}

.option_label {
    font-size: 14px;
    font-weight: 600;
    color: #111;
    margin-bottom: 4px;
}

.option_desc {
    font-size: 12px;
    color: #888;
}

.help_text {
    font-size: 12px;
    color: #666;
    line-height: 1.5;
}

.help_text strong {
    color: #ff0000;
    font-weight: 600;
}

/* 색상 그리드 */
.color_grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.color_item_label {
    font-size: 12px;
    color: #666;
    margin-bottom: 8px;
    font-weight: 600;
}

/* 투명도 조절 */
.opacity_control {
    display: flex;
    align-items: center;
    gap: 12px;
}

.opacity_slider {
    flex: 1;
    height: 6px;
    border-radius: 3px;
    background: #e5e5e5;
    outline: none;
    -webkit-appearance: none;
}

.opacity_slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #ff0000;
    cursor: pointer;
}

.opacity_slider::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #ff0000;
    cursor: pointer;
    border: none;
}

.opacity_input {
    width: 70px;
    padding: 8px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    text-align: center;
}

.opacity_unit {
    font-size: 14px;
    color: #666;
    font-weight: 600;
}

.modal_footer {
    padding: 16px 24px;
    border-top: 1px solid #e5e5e5;
    text-align: right;
    background: #fafafa;
}

.btn_modal_save {
    background: #ff0000;
    color: #fff;
    border: none;
    padding: 12px 32px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 4px;
    transition: all 0.3s;
}

.btn_modal_save:hover {
    background: #cc0000;
}
</style>

<!-- 설정 모달 -->
<div id="pageSettingModal" class="page_setting_modal">
    <div class="modal_content">
        <div class="modal_header">
            <h3 class="modal_title">페이지 헤더 설정</h3>
            <button class="modal_close" onclick="closePageSetting()">&times;</button>
        </div>
        <div class="modal_body">
            <div id="permission_status"></div>
            <form id="pageSettingForm">
                <input type="hidden" id="setting_page_id" name="page_id">

                <div class="modal_form_row">
                    <label class="modal_form_label">제목</label>
                    <input type="text" id="setting_title" name="title" class="modal_form_input">
                </div>

                <div class="modal_form_row">
                    <label class="modal_form_label">카테고리</label>
                    <input type="text" id="setting_category" name="category" class="modal_form_input">
                </div>

                <div class="modal_form_row">
                    <label class="modal_form_label">설명</label>
                    <textarea id="setting_desc" name="desc" class="modal_form_textarea"></textarea>
                </div>

                <div class="modal_form_row">
                    <label class="modal_form_label">배경 이미지</label>
                    <div class="help_text" style="margin-bottom: 8px;">
                        📐 권장 크기: <strong>1920x280px</strong> (Full HD) 또는 <strong>1600x280px</strong>
                    </div>
                    <div class="img_upload_wrap">
                        <input type="file" id="setting_bg_image_file" accept="image/*" style="display:none" onchange="handleImageUpload(this)">
                        <input type="text" id="setting_bg_image" name="bg_image" class="modal_form_input"
                               placeholder="<?php echo G5_THEME_URL; ?>/img/sub_bg.jpg" readonly>
                        <button type="button" class="btn_upload" onclick="document.getElementById('setting_bg_image_file').click()">
                            <i class="fa fa-upload"></i> 업로드
                        </button>
                        <button type="button" class="btn_clear" onclick="clearImage()">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                    <div id="img_preview" class="img_preview"></div>
                </div>

                <div class="modal_form_row">
                    <label class="modal_form_label">배경 이미지 크기 조정</label>
                    <div class="bg_size_options">
                        <label class="bg_size_option">
                            <input type="radio" name="bg_size" id="bg_size_cover" value="cover" checked onchange="updateBgSizePreview()">
                            <div class="option_card">
                                <div class="option_preview cover_preview">
                                    <div class="preview_img no_image"></div>
                                </div>
                                <div class="option_label">Cover</div>
                                <div class="option_desc">꽉 채움 (잘림 가능)</div>
                            </div>
                        </label>
                        <label class="bg_size_option">
                            <input type="radio" name="bg_size" id="bg_size_contain" value="contain" onchange="updateBgSizePreview()">
                            <div class="option_card">
                                <div class="option_preview contain_preview">
                                    <div class="preview_img no_image"></div>
                                </div>
                                <div class="option_label">Contain</div>
                                <div class="option_desc">전체 표시 (여백 가능)</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="modal_form_row">
                    <label class="modal_form_label">색상 설정</label>
                    <div class="color_grid">
                        <div class="color_item">
                            <div class="color_item_label">배경색</div>
                            <div class="color_picker_wrap">
                                <input type="color" id="setting_bg_color" name="bg_color" class="color_input_picker">
                                <input type="text" id="setting_bg_color_text" class="color_input_text"
                                       placeholder="#fafafa" maxlength="7">
                                <div class="color_preview" id="bg_color_preview"></div>
                            </div>
                        </div>
                        <div class="color_item">
                            <div class="color_item_label">텍스트색</div>
                            <div class="color_picker_wrap">
                                <input type="color" id="setting_text_color" name="text_color" class="color_input_picker">
                                <input type="text" id="setting_text_color_text" class="color_input_text"
                                       placeholder="#111111" maxlength="7">
                                <div class="color_preview" id="text_color_preview"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal_form_row">
                    <label class="modal_form_label">배경 오버레이 투명도</label>
                    <div class="opacity_control">
                        <input type="range" id="setting_bg_opacity" name="bg_opacity"
                               min="0" max="100" value="50" class="opacity_slider">
                        <input type="number" id="setting_bg_opacity_text"
                               min="0" max="100" value="50" class="opacity_input">
                        <span class="opacity_unit">%</span>
                    </div>
                    <div class="help_text">배경 이미지 위에 어두운 오버레이 투명도 (0: 투명, 100: 불투명)</div>
                </div>
            </form>
        </div>
        <div class="modal_footer">
            <button type="button" class="btn_modal_save" onclick="savePageSettings()">저장</button>
        </div>
    </div>
</div>
<?php } ?>

<div class="sub_header">
    <div class="sub_header_inner">
        <!-- 브레드크럼 -->
        <div class="sub_breadcrumb">
            <a href="<?php echo G5_URL; ?>"><i class="fa fa-home"></i> Home</a>
            <?php if ($sub_category) { ?>
                <i class="fa fa-angle-right"></i>
                <span><?php echo $sub_category; ?></span>
            <?php } ?>
            <i class="fa fa-angle-right"></i>
            <span><?php echo $sub_title; ?></span>
        </div>

        <!-- 타이틀 -->
        <div class="sub_title_wrap">
            <?php if ($sub_category) { ?>
            <div class="sub_category_label"><?php echo $sub_category; ?></div>
            <?php } ?>
            <h1 class="sub_title_h1"><?php echo $sub_title; ?></h1>
            <?php if ($sub_desc) { ?>
            <p class="sub_desc"><?php echo $sub_desc; ?></p>
            <?php } ?>
        </div>
    </div>
</div>
