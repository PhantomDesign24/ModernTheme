#!/usr/bin/env python3
"""
파일명: headless_test.py
위치: /var/www/html/sms/cp/headless_test.py
기능: 헤드리스 모드로 실행하면서 각 단계별 스크린샷 저장
"""

import undetected_chromedriver as uc
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time
import sys
import os

def test_login_headless(email, password):
    print("=== 쿠팡 로그인 헤드리스 테스트 (스크린샷 포함) ===")
    
    # Chrome 옵션 설정 (헤드리스 모드)
    options = uc.ChromeOptions()
    options.add_argument('--headless')  # 헤드리스 모드
    options.add_argument('--no-sandbox')
    options.add_argument('--disable-dev-shm-usage')
    options.add_argument('--disable-gpu')
    options.add_argument('--window-size=1920,1080')
    
    # 스크린샷 저장 경로
    screenshot_dir = "/var/www/html/sms/cp/screenshots"
    if not os.path.exists(screenshot_dir):
        os.makedirs(screenshot_dir)
        print(f"✅ 스크린샷 디렉토리 생성: {screenshot_dir}")
    
    print("\n1. Chrome 브라우저 시작 중...")
    try:
        driver = uc.Chrome(options=options, version_main=138)
        wait = WebDriverWait(driver, 20)
        print("✅ Chrome 브라우저 시작 성공!")
    except Exception as e:
        print(f"❌ Chrome 시작 실패: {e}")
        return
    
    try:
        # 쿠팡 메인 페이지
        print("\n2. 쿠팡 메인 페이지 접속 중...")
        driver.get('https://www.coupang.com')
        time.sleep(3)
        driver.save_screenshot(f"{screenshot_dir}/01_main_page.png")
        print(f"✅ 메인 페이지 스크린샷: 01_main_page.png")
        print(f"   현재 URL: {driver.current_url}")
        
        # 로그인 페이지
        print("\n3. 로그인 페이지로 이동 중...")
        driver.get('https://login.coupang.com/login/login.pang')
        time.sleep(3)
        driver.save_screenshot(f"{screenshot_dir}/02_login_page.png")
        print(f"✅ 로그인 페이지 스크린샷: 02_login_page.png")
        print(f"   현재 URL: {driver.current_url}")
        
        # 로그인 폼 찾기
        print("\n4. 로그인 폼 요소 찾기...")
        try:
            email_input = wait.until(
                EC.presence_of_element_located((By.ID, "login-email-input"))
            )
            print("✅ 이메일 입력란 찾음")
            
            password_input = driver.find_element(By.ID, "login-password-input")
            print("✅ 비밀번호 입력란 찾음")
            
            login_button = driver.find_element(By.CSS_SELECTOR, ".login__button")
            print("✅ 로그인 버튼 찾음")
        except Exception as e:
            print(f"❌ 로그인 폼 요소를 찾을 수 없음: {e}")
            driver.save_screenshot(f"{screenshot_dir}/error_form_not_found.png")
            return
        
        # 로그인 정보 입력
        print("\n5. 로그인 정보 입력 중...")
        email_input.clear()
        email_input.send_keys(email)
        print(f"✅ 이메일 입력: {email}")
        
        password_input.clear()
        password_input.send_keys(password)
        print("✅ 비밀번호 입력 완료")
        
        # 입력 후 스크린샷
        driver.save_screenshot(f"{screenshot_dir}/03_login_filled.png")
        print("✅ 로그인 정보 입력 스크린샷: 03_login_filled.png")
        
        # 로그인 실행
        print("\n6. 로그인 버튼 클릭...")
        login_button.click()
        print("✅ 로그인 버튼 클릭됨")
        
        # 로그인 처리 대기
        print("\n7. 로그인 처리 중... (각 단계별 스크린샷)")
        for i in range(5):
            time.sleep(2)
            driver.save_screenshot(f"{screenshot_dir}/04_after_login_{i+1}sec.png")
            print(f"   {(i+1)*2}초 후 스크린샷: 04_after_login_{i+1}sec.png")
            print(f"   현재 URL: {driver.current_url}")
        
        # 최종 상태 확인
        print(f"\n8. 로그인 후 최종 상태:")
        print(f"   현재 URL: {driver.current_url}")
        print(f"   페이지 제목: {driver.title}")
        
        # 페이지 소스 분석
        page_source = driver.page_source
        
        # 인증 관련 키워드 확인
        auth_keywords = ['인증번호', '본인 확인', '인증', 'SMS', '휴대폰']
        found_keywords = []
        for keyword in auth_keywords:
            if keyword in page_source:
                found_keywords.append(keyword)
        
        if found_keywords:
            print(f"\n⚠️  인증 관련 키워드 발견: {', '.join(found_keywords)}")
            driver.save_screenshot(f"{screenshot_dir}/05_auth_required.png")
            print("✅ 인증 페이지 스크린샷: 05_auth_required.png")
            
            # 인증 관련 버튼 찾기
            print("\n9. 인증 관련 버튼 검색 중...")
            buttons = driver.find_elements(By.TAG_NAME, "button")
            auth_buttons = []
            for idx, btn in enumerate(buttons):
                btn_text = btn.text.strip()
                if btn_text and any(k in btn_text for k in ['인증', 'SMS', '받기', '발송']):
                    auth_buttons.append(f"버튼 {idx}: '{btn_text}'")
                    # 버튼 하이라이트
                    driver.execute_script("arguments[0].style.border='3px solid red'", btn)
            
            if auth_buttons:
                print("✅ 발견된 인증 관련 버튼:")
                for btn_info in auth_buttons:
                    print(f"   {btn_info}")
                driver.save_screenshot(f"{screenshot_dir}/06_auth_buttons_highlighted.png")
                print("✅ 인증 버튼 하이라이트 스크린샷: 06_auth_buttons_highlighted.png")
            
        elif "login.coupang.com" not in driver.current_url:
            print("✅ 로그인 성공!")
            driver.save_screenshot(f"{screenshot_dir}/07_login_success.png")
            print("✅ 로그인 성공 스크린샷: 07_login_success.png")
        else:
            print("❌ 로그인 실패 - 여전히 로그인 페이지에 있음")
            driver.save_screenshot(f"{screenshot_dir}/08_login_failed.png")
            print("✅ 로그인 실패 스크린샷: 08_login_failed.png")
        
        # 쿠키 정보
        cookies = driver.get_cookies()
        print(f"\n10. 쿠키 정보:")
        print(f"    총 쿠키 개수: {len(cookies)}")
        if cookies:
            print("    주요 쿠키:")
            for cookie in cookies[:5]:  # 처음 5개만
                print(f"    - {cookie['name']}: {cookie['value'][:20]}...")
        
        print(f"\n✅ 모든 스크린샷이 {screenshot_dir}에 저장되었습니다.")
        print("   웹 브라우저에서 확인: http://도메인/sms/cp/screenshots/")
        
    except Exception as e:
        print(f"\n❌ 오류 발생: {str(e)}")
        driver.save_screenshot(f"{screenshot_dir}/error_exception.png")
        import traceback
        traceback.print_exc()
    
    finally:
        driver.quit()
        print("\n✅ 테스트 종료")

if __name__ == "__main__":
    print("쿠팡 로그인 헤드리스 테스트 (스크린샷 저장)")
    print("-" * 50)
    
    if len(sys.argv) < 3:
        email = input("이메일 주소: ")
        password = input("비밀번호: ")
    else:
        email = sys.argv[1]
        password = sys.argv[2]
    
    test_login_headless(email, password)