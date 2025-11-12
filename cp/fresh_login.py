#!/usr/bin/env python3
import undetected_chromedriver as uc
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time
import json
import sys
import os
import getpass

def fresh_login(email=None, password=None):
    """새로 로그인하기"""
    
    # 이메일/비밀번호 입력
    if not email:
        email = input("이메일 주소: ")
    if not password:
        password = getpass.getpass("비밀번호: ")
    
    options = uc.ChromeOptions()
    options.add_argument('--headless')
    options.add_argument('--no-sandbox')
    options.add_argument('--disable-dev-shm-usage')
    options.add_argument('--window-size=1920,1080')
    
    driver = None
    try:
        print("\n1. Chrome 시작...")
        driver = uc.Chrome(options=options, version_main=138)
        wait = WebDriverWait(driver, 20)
        print("✅ Chrome 시작 성공!")
        
        # 기존 쿠키 삭제
        if os.path.exists('cookies.json'):
            os.remove('cookies.json')
            print("✅ 기존 쿠키 삭제")
        
        # 로그인 페이지 접속
        print("\n2. 로그인 페이지 접속...")
        driver.get('https://login.coupang.com/login/login.pang')
        time.sleep(3)
        
        # 스크린샷
        driver.save_screenshot("login_page.png")
        
        # 로그인 폼 입력
        print("3. 로그인 정보 입력...")
        
        # 이메일
        email_input = wait.until(
            EC.presence_of_element_located((By.ID, "login-email-input"))
        )
        email_input.clear()
        email_input.send_keys(email)
        time.sleep(1)
        
        # 비밀번호
        password_input = driver.find_element(By.ID, "login-password-input")
        password_input.clear()
        password_input.send_keys(password)
        time.sleep(1)
        
        # 로그인 버튼
        print("4. 로그인 버튼 클릭...")
        login_button = driver.find_element(By.CSS_SELECTOR, ".login__button")
        login_button.click()
        
        print("5. 로그인 처리 대기...")
        time.sleep(5)
        
        # 현재 상태 확인
        current_url = driver.current_url
        print(f"\n현재 URL: {current_url}")
        
        # 인증번호 필요 여부 확인
        if "validate" in current_url or driver.find_elements(By.CSS_SELECTOR, "input[placeholder*='인증']"):
            print("\n⚠️  인증번호가 필요합니다!")
            driver.save_screenshot("auth_required.png")
            
            # 인증번호 입력 대기
            auth_code = input("인증번호를 입력하세요: ")
            
            # 인증번호 입력
            auth_inputs = driver.find_elements(By.CSS_SELECTOR, "input[type='text'], input[type='number']")
            for auth_input in auth_inputs:
                if auth_input.is_displayed() and auth_input.get_attribute('placeholder') and '인증' in auth_input.get_attribute('placeholder'):
                    auth_input.clear()
                    auth_input.send_keys(auth_code)
                    time.sleep(1)
                    
                    # 확인 버튼 클릭
                    confirm_buttons = driver.find_elements(By.TAG_NAME, "button")
                    for btn in confirm_buttons:
                        if "확인" in btn.text or "인증" in btn.text:
                            btn.click()
                            break
                    break
            
            time.sleep(5)
            current_url = driver.current_url
            print(f"인증 후 URL: {current_url}")
        
        # 로그인 성공 확인
        if "login.coupang.com" not in driver.current_url:
            print("\n✅ 로그인 성공!")
            
            # 메인 페이지로 이동
            driver.get('https://www.coupang.com')
            time.sleep(3)
            
            # 쿠키 저장
            cookies = driver.get_cookies()
            with open('cookies.json', 'w') as f:
                json.dump(cookies, f, indent=2)
            
            print(f"✅ 쿠키 저장 완료 ({len(cookies)}개)")
            
            # 로그인 확인
            login_check = driver.execute_script("""
                var elements = document.querySelectorAll('*');
                for (var el of elements) {
                    if (el.textContent.includes('로그아웃') || 
                        el.textContent.includes('마이쿠팡')) {
                        return true;
                    }
                }
                return false;
            """)
            
            if login_check:
                print("✅ 로그인 상태 확인됨!")
            
            driver.save_screenshot("login_success.png")
            return True
        else:
            print("\n❌ 로그인 실패!")
            driver.save_screenshot("login_failed.png")
            return False
            
    except Exception as e:
        print(f"\n❌ 오류 발생: {str(e)}")
        return False
    
    finally:
        if driver:
            driver.quit()
            print("\n브라우저 종료")

if __name__ == "__main__":
    if len(sys.argv) >= 3:
        email = sys.argv[1]
        password = sys.argv[2]
        fresh_login(email, password)
    else:
        fresh_login()