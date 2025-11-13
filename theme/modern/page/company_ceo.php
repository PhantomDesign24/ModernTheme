<?php
include_once('../../../common.php');

// 페이지 데이터 가져오기
$page_sql = "SELECT * FROM g5_theme_pages WHERE tp_id = 'company_ceo' AND tp_use = 1 LIMIT 1";
$page_result = sql_query($page_sql);
$page = sql_fetch_array($page_result);

if (!$page) {
    alert('페이지를 찾을 수 없습니다.', G5_URL);
    exit;
}

$g5['title'] = $page['tp_title'];

include_once(G5_THEME_PATH.'/head.php');

// 캐시 무효화
$config_file = G5_THEME_PATH.'/page_config.php';
if (function_exists('opcache_invalidate')) {
    opcache_invalidate($config_file, true);
}
clearstatcache(true, $config_file);

// 페이지 설정 불러오기
include(G5_THEME_PATH.'/page_config.php'); // include_once 대신 include 사용
apply_sub_header('company_ceo');
?>

<style>
#phantom_content_title {
    display: none !important;
}

.scontents {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 60px 40px;
    position: relative;
}

.bg_vline {
    position: absolute;
    left: 50%;
    top: 0;
    width: 1px;
    height: 40px;
    background: #ddd;
    transform: translateX(-50%);
}

.eng {
    font-size: 28px;
    font-weight: 500;
    color: #333;
    text-align: center;
    margin-bottom: 12px;
}

.eng em {
    color: #ff0000;
    font-style: normal;
}

.stitle {
    font-size: 18px;
    line-height: 1.6;
    color: #333;
    text-align: center;
    margin-bottom: 60px;
}

/* 메인 CEO 섹션 */
.company1-1 {
    margin-bottom: 80px;
}

.img_cont {
    position: relative;
    margin-bottom: 60px;
}

.imgs {
    width: 100%;
    height: 450px;
    background: #e8e8e8;
    display: flex;
    align-items: center;
    justify-content: center;
}

.img_nemo {
    position: absolute;
    bottom: -40px;
    right: 60px;
    background: #fff;
    padding: 40px 50px;
    border-left: 4px solid #ff0000;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    max-width: 500px;
}

.img_nemo em {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #ff0000;
    letter-spacing: 1px;
    margin-bottom: 12px;
    font-style: normal;
}

.img_nemo p {
    font-size: 20px;
    line-height: 1.6;
    color: #333;
    font-weight: 500;
}

/* CEO 메시지 */
.ceo_msg {
    padding: 0;
}

.txts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    margin-bottom: 40px;
}

.txts dl {
    padding: 0;
}

.txts dt {
    font-size: 20px;
    font-weight: 700;
    color: #111;
    line-height: 1.5;
    margin-bottom: 20px;
}

.txts dd p {
    font-size: 15px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 16px;
}

.sign {
    text-align: right;
    font-size: 16px;
    color: #333;
    padding-top: 20px;
    border-top: 1px solid #e5e5e5;
}

.sign span {
    font-size: 20px;
    font-weight: 700;
    color: #111;
    margin-left: 8px;
}

/* 회사개요 섹션 */
.page_title1 {
    text-align: center;
    margin: 80px 0 40px 0;
}

.page_title1 .title {
    font-size: 32px;
    font-weight: 700;
    color: #111;
    margin-bottom: 12px;
}

.page_title1 .title_desc {
    font-size: 16px;
    color: #666;
    line-height: 1.6;
}

/* 회사개요 그리드 */
.company1-2 ul {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    list-style: none;
    padding: 0;
}

.company1-2 li {
    background: #fafafa;
    border: 1px solid #e8e8e8;
    transition: all 0.3s;
}

.company1-2 li:hover {
    background: #fff;
    border-color: #ff0000;
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.08);
}

.company1-2 .con_box {
    padding: 32px 20px;
    text-align: center;
}

.company1-2 .icons {
    font-size: 36px;
    color: #ff0000;
    margin-bottom: 16px;
}

.company1-2 .txts dt {
    font-size: 14px;
    font-weight: 600;
    color: #888;
    margin-bottom: 8px;
}

.company1-2 .txts dd {
    font-size: 18px;
    font-weight: 700;
    color: #111;
}

/* 반응형 */
@media (max-width: 1024px) {
    .txts {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .img_nemo {
        right: 30px;
        bottom: -30px;
        padding: 30px 40px;
        max-width: 450px;
    }

    .company1-2 ul {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .scontents {
        padding: 40px 20px;
    }

    .eng {
        font-size: 22px;
    }

    .stitle {
        font-size: 16px;
        margin-bottom: 40px;
    }

    .imgs {
        height: 300px;
    }

    .img_nemo {
        position: static;
        margin-top: 20px;
        padding: 24px 20px;
        max-width: 100%;
    }

    .img_nemo em {
        font-size: 12px;
    }

    .img_nemo p {
        font-size: 16px;
    }

    .txts dt {
        font-size: 18px;
        margin-bottom: 16px;
    }

    .txts dd p {
        font-size: 14px;
        margin-bottom: 12px;
    }

    .page_title1 {
        margin: 60px 0 30px 0;
    }

    .page_title1 .title {
        font-size: 24px;
    }

    .page_title1 .title_desc {
        font-size: 14px;
    }

    .company1-2 ul {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .company1-2 .con_box {
        padding: 24px 16px;
    }

    .company1-2 .icons {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .company1-2 .txts dt {
        font-size: 13px;
    }

    .company1-2 .txts dd {
        font-size: 16px;
    }
}
</style>

<div class="scontents">
    <div class="bg_vline"></div>

    <p class="eng"><em><?php echo htmlspecialchars($page['tp_title']); ?></em> 인사말</p>
    <p class="stitle">
        <?php
        if ($page['tp_subtitle']) {
            echo nl2br(htmlspecialchars($page['tp_subtitle']));
        } else {
            echo '고객을 가장 먼저 생각하는 기업, 고객이 먼저 자랑하는 기업이 되겠습니다.';
        }
        ?>
    </p>

    <div class="company1-1">
        <div class="img_cont">
            <div class="imgs"></div>
            <div class="img_nemo">
                <em>CEO GREETINGS</em>
                <p>함께 성장하고 서로 신뢰하는<br>행복한 기업문화를 꿈꾸는 기업!</p>
            </div>
        </div>

        <div class="ceo_msg">
            <div class="txts">
                <dl>
                    <dt>
                        안녕하십니까?<br>
                        <?php echo htmlspecialchars($page['tp_title']); ?> 홈페이지를 방문해주셔서<br>
                        진심으로 감사드립니다.
                    </dt>
                    <dd>
                        <?php
                        if ($page['tp_content']) {
                            $content = $page['tp_content'];
                            $paragraphs = explode('</p>', $content);
                            $half = ceil(count($paragraphs) / 2);

                            for ($i = 0; $i < $half; $i++) {
                                if (!empty(trim(strip_tags($paragraphs[$i])))) {
                                    echo $paragraphs[$i] . '</p>';
                                }
                            }
                        } else {
                        ?>
                            <p>저희는 2015년 설립 이래 끊임없는 혁신과 도전정신으로 업계 최고의 서비스를 제공하기 위해 노력해왔습니다. 고객 만족을 최우선 가치로 삼고, 신뢰받는 기업이 되기 위해 전 직원이 최선을 다하고 있습니다.</p>
                            <p>우리는 단순히 제품과 서비스를 제공하는 것을 넘어, 고객의 성공 파트너가 되고자 합니다. 고객의 니즈를 정확히 파악하고, 최적의 솔루션을 제시하며, 지속적인 사후관리를 통해 고객의 성공을 함께 만들어가고 있습니다.</p>
                        <?php
                        }
                        ?>
                    </dd>
                </dl>
                <dl>
                    <dd>
                        <?php
                        if ($page['tp_content']) {
                            for ($i = $half; $i < count($paragraphs); $i++) {
                                if (!empty(trim(strip_tags($paragraphs[$i])))) {
                                    echo $paragraphs[$i] . '</p>';
                                }
                            }
                        } else {
                        ?>
                            <p>또한 급변하는 시장 환경에 능동적으로 대응하기 위해 지속적인 연구개발과 인재 육성에 투자하고 있으며, 업계를 선도하는 기술력과 노하우를 축적해왔습니다.</p>
                            <p>앞으로도 저희는 초심을 잃지 않고 고객 중심의 경영철학을 바탕으로 더 나은 가치를 창출하겠습니다. 모든 임직원이 한마음으로 고객의 성공을 위해 헌신하며, 지속적인 혁신과 성장을 통해 업계 최고의 기업으로 발돋움하겠습니다.</p>
                            <p>감사합니다.</p>
                        <?php
                        }
                        ?>
                    </dd>
                </dl>
            </div>
            <div class="sign">대표이사 <span>홍길동</span></div>
        </div>
    </div>

    <!-- 회사개요 -->
    <div class="page_title1">
        <h2 class="title">회사개요</h2>
        <p class="title_desc">함께 성장하고 서로 신뢰하는 행복한 기업문화를 꿈꾸는 기업!</p>
    </div>

    <div class="company1-2">
        <ul>
            <li>
                <div class="con_box">
                    <div class="icons"><i class="fa fa-building"></i></div>
                    <dl class="txts">
                        <dt>회사명</dt>
                        <dd>회사명을 입력하세요</dd>
                    </dl>
                </div>
            </li>
            <li>
                <div class="con_box">
                    <div class="icons"><i class="fa fa-user-tie"></i></div>
                    <dl class="txts">
                        <dt>대표</dt>
                        <dd>홍길동</dd>
                    </dl>
                </div>
            </li>
            <li>
                <div class="con_box">
                    <div class="icons"><i class="fa fa-calendar"></i></div>
                    <dl class="txts">
                        <dt>설립일</dt>
                        <dd>2015년</dd>
                    </dl>
                </div>
            </li>
            <li>
                <div class="con_box">
                    <div class="icons"><i class="fa fa-money"></i></div>
                    <dl class="txts">
                        <dt>자본금</dt>
                        <dd>10억원</dd>
                    </dl>
                </div>
            </li>
            <li>
                <div class="con_box">
                    <div class="icons"><i class="fa fa-line-chart"></i></div>
                    <dl class="txts">
                        <dt>매출</dt>
                        <dd>50억원</dd>
                    </dl>
                </div>
            </li>
            <li>
                <div class="con_box">
                    <div class="icons"><i class="fa fa-users"></i></div>
                    <dl class="txts">
                        <dt>임직원수</dt>
                        <dd>총 50명</dd>
                    </dl>
                </div>
            </li>
        </ul>
    </div>
</div>

<?php
include_once(G5_THEME_PATH.'/tail.php');
?>
