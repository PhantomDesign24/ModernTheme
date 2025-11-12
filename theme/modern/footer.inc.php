<?php
if (!defined('_GNUBOARD_')) exit;
?>
<div class="footer_content">
    <div class="footer_grid">
        <!-- Column 1: Company Info -->
        <div class="footer_col footer_company">
            <h4 class="footer_title"><?php echo htmlspecialchars($theme_config['tc_company_name']); ?></h4>
            <p class="footer_desc"><?php echo !empty($theme_config['tc_company_desc']) ? $theme_config['tc_company_desc'] : '프로페셔널한 웹 솔루션으로<br>비즈니스의 가치를 높입니다'; ?></p>
            <div class="footer_social">
                <?php if (!empty($theme_config['tc_facebook_show']) && !empty($theme_config['tc_facebook_url'])) { ?>
                <a href="<?php echo htmlspecialchars($theme_config['tc_facebook_url']); ?>" target="_blank" class="social_link" title="Facebook"><i class="fa fa-facebook"></i></a>
                <?php } ?>
                <?php if (!empty($theme_config['tc_instagram_show']) && !empty($theme_config['tc_instagram_url'])) { ?>
                <a href="<?php echo htmlspecialchars($theme_config['tc_instagram_url']); ?>" target="_blank" class="social_link" title="Instagram"><i class="fa fa-instagram"></i></a>
                <?php } ?>
                <?php if (!empty($theme_config['tc_youtube_show']) && !empty($theme_config['tc_youtube_url'])) { ?>
                <a href="<?php echo htmlspecialchars($theme_config['tc_youtube_url']); ?>" target="_blank" class="social_link" title="YouTube"><i class="fa fa-youtube-play"></i></a>
                <?php } ?>
                <?php if (!empty($theme_config['tc_twitter_show']) && !empty($theme_config['tc_twitter_url'])) { ?>
                <a href="<?php echo htmlspecialchars($theme_config['tc_twitter_url']); ?>" target="_blank" class="social_link" title="Twitter"><i class="fa fa-twitter"></i></a>
                <?php } ?>
                <?php if (!empty($theme_config['tc_linkedin_show']) && !empty($theme_config['tc_linkedin_url'])) { ?>
                <a href="<?php echo htmlspecialchars($theme_config['tc_linkedin_url']); ?>" target="_blank" class="social_link" title="LinkedIn"><i class="fa fa-linkedin"></i></a>
                <?php } ?>
                <?php if (!empty($theme_config['tc_tiktok_show']) && !empty($theme_config['tc_tiktok_url'])) { ?>
                <a href="<?php echo htmlspecialchars($theme_config['tc_tiktok_url']); ?>" target="_blank" class="social_link" title="TikTok"><i class="fa fa-music"></i></a>
                <?php } ?>
            </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="footer_col footer_menu">
            <h4 class="footer_title">Quick Links</h4>
            <ul class="footer_links">
                <li><a href="<?php echo get_pretty_url('content', 'company'); ?>"><i class="fa fa-angle-right"></i> 회사소개</a></li>
                <li><a href="<?php echo G5_BBS_URL ?>/board.php?bo_table=gallery"><i class="fa fa-angle-right"></i> 프로젝트</a></li>
                <li><a href="<?php echo G5_BBS_URL ?>/qalist.php"><i class="fa fa-angle-right"></i> 문의하기</a></li>
                <li><a href="<?php echo G5_BBS_URL ?>/faq.php"><i class="fa fa-angle-right"></i> 자주묻는질문</a></li>
            </ul>
        </div>

        <!-- Column 3: Contact Info -->
        <div class="footer_col footer_contact">
            <h4 class="footer_title">Contact Us</h4>
            <ul class="footer_info_list">
                <?php if (!empty($theme_config['tc_address'])) { ?>
                <li>
                    <i class="fa fa-map-marker"></i>
                    <span><?php echo htmlspecialchars($theme_config['tc_address']); ?></span>
                </li>
                <?php } ?>
                <?php if (!empty($theme_config['tc_phone'])) { ?>
                <li>
                    <i class="fa fa-phone"></i>
                    <a href="tel:<?php echo str_replace('-', '', $theme_config['tc_phone']); ?>"><?php echo htmlspecialchars($theme_config['tc_phone']); ?></a>
                </li>
                <?php } ?>
                <?php if (!empty($theme_config['tc_email'])) { ?>
                <li>
                    <i class="fa fa-envelope-o"></i>
                    <a href="mailto:<?php echo $theme_config['tc_email']; ?>"><?php echo htmlspecialchars($theme_config['tc_email']); ?></a>
                </li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer_bottom">
        <div class="footer_legal">
            <a href="<?php echo get_pretty_url('content', 'privacy'); ?>">개인정보처리방침</a>
            <span class="divider">|</span>
            <a href="<?php echo get_pretty_url('content', 'provision'); ?>">서비스이용약관</a>
        </div>
        <div class="footer_copyright">
            <p><?php echo !empty($theme_config['tc_copyright']) ? $theme_config['tc_copyright'] : 'Copyright © 2025 All rights reserved.'; ?></p>
        </div>
        <div class="footer_business">
            <p>
                <?php if (!empty($theme_config['tc_business_number'])) { ?>
                사업자등록번호: <?php echo htmlspecialchars($theme_config['tc_business_number']); ?>
                <?php } ?>
                <?php if (!empty($theme_config['tc_ceo_name']) && !empty($theme_config['tc_business_number'])) { ?> | <?php } ?>
                <?php if (!empty($theme_config['tc_ceo_name'])) { ?>
                대표: <?php echo htmlspecialchars($theme_config['tc_ceo_name']); ?>
                <?php } ?>
            </p>
        </div>
    </div>
</div>
