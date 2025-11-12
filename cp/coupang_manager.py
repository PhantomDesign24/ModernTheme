#!/usr/bin/env python3
import warnings
warnings.filterwarnings('ignore')

import undetected_chromedriver as uc
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
import time
import json
import sys
import os

def realtime_cart(product_id):
    """각 단계마다 스크린샷을 저장하고 확인"""
    
    print(f"=== 쿠팡 장바구니 추가 ===")
    print(f"상품 ID: {product_id}\n")
    
    # 스크린샷 디렉토리 생성
    if not os.path.exists('screenshots'):
        os.makedirs('screenshots')
    
    options = uc.ChromeOptions()
    options.add_argument('--headless')
    options.add_argument('--no-sandbox')
    options.add_argument('--disable-dev-shm-usage')
    options.add_argument('--window-size=1280,800')
    
    driver = None
    step = 0
    
    def save_screenshot(name):
        nonlocal step
        step += 1
        filename = f'screenshots/{step:02d}_{name}.png'
        driver.save_screenshot(filename)
        print(f"[스크린샷] {filename}")
        return filename
    
    try:
        print("브라우저 시작...")
        driver = uc.Chrome(options=options)
        
        # 메인 페이지
        driver.get('https://www.coupang.com')
        time.sleep(3)
        save_screenshot('main_page')
        
        # 쿠키 로드
        try:
            with open('cookies.json', 'r') as f:
                cookies = json.load(f)
            for cookie in cookies:
                try:
                    driver.add_cookie(cookie)
                except:
                    pass
            driver.refresh()
            time.sleep(3)
            save_screenshot('after_cookies')
        except:
            print("쿠키 없음")
        
        # 검색
        search = driver.find_element(By.CSS_SELECTOR, "input[name='q']")
        search.send_keys("휴지")
        save_screenshot('search_input')
        search.send_keys(Keys.ENTER)
        time.sleep(4)
        save_screenshot('search_results')
        
        # 상품 클릭
        product = driver.find_element(By.CSS_SELECTOR, "a[href*='/vp/products/']")
        product.click()
        time.sleep(4)
        save_screenshot('product_page')
        
        # 목표 상품으로 이동
        driver.get(f'https://www.coupang.com/vp/products/{product_id}')
        time.sleep(5)
        save_screenshot('target_product')
        
        # 상품 정보
        try:
            title = driver.find_element(By.CSS_SELECTOR, ".prod-buy-header__title").text
            print(f"\n상품: {title}")
        except:
            print("\n상품을 찾을 수 없습니다")
            save_screenshot('error_no_product')
            return
        
        # 장바구니 클릭
        clicked = driver.execute_script("""
            const btns = document.querySelectorAll('button');
            for (const btn of btns) {
                if (btn.textContent.includes('장바구니')) {
                    btn.style.backgroundColor = 'yellow';
                    btn.click();
                    return true;
                }
            }
            return false;
        """)
        
        if clicked:
            print("장바구니 클릭!")
            time.sleep(3)
            save_screenshot('after_cart_click')
        else:
            print("장바구니 버튼 없음")
            save_screenshot('no_cart_button')
        
        print(f"\n완료! screenshots 폴더에 {step}개의 스크린샷이 저장되었습니다.")
        
    except Exception as e:
        print(f"오류: {str(e)}")
        if driver:
            save_screenshot('error')
    finally:
        if driver:
            driver.quit()

if __name__ == "__main__":
    if len(sys.argv) != 2:
        print("사용법: python3 realtime.py <상품ID>")
        sys.exit(1)
    
    realtime_cart(sys.argv[1])
    
    print("\n스크린샷 보기:")
    print("ls -la screenshots/")