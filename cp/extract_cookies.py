#!/usr/bin/env python3
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
import json
import time
import getpass

def login_and_save_cookies():
    """Selenium으로 로그인 후 쿠키 저장"""
    
    # 사용자 정보 입력
    print("=== 쿠팡 로그인 정보 ===")
    email = input("이메일: ")
    password = getpass.getpass("비밀번호: ")
    
    # Chrome 옵션 설정
    chrome_options = Options()
    # GUI 모드로 실행 (로그인 과정 확인용)
    # chrome_options.add_argument('--headless')  # 주석 처리
    chrome_options.add_argument('--no-sandbox')
    chrome_options.add_argument('--disable-dev-shm-usage')
    chrome_options.add_argument('--window-size=1280,720')
    chrome_options.add_argument('--user-agent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36')
    
    driver = None
    try:
        print("\n브라우저 시작...")
        service = Service('/usr/local/bin/chromedriver')
        driver = webdriver.Chrome(service=service, options=chrome_options)
        wait = WebDriverWait(driver, 30)
        
        # 쿠팡 로그인 페이지
        print("로그인 페이지 접속...")
        driver.get('https://login.coupang.com/login/login.pang')
        time.sleep(3)
        
        # 이메일 입력
        print("이메일 입력...")
        email_input = wait.until(EC.presence_of_element_located((By.ID, 'login-email-input')))
        email_input.clear()
        email_input.send_keys(email)
        time.sleep(1)
        
        # 비밀번호 입력
        print("비밀번호 입력...")
        password_input = driver.find_element(By.ID, 'login-password-input')
        password_input.clear()
        password_input.send_keys(password)
        time.sleep(1)
        
        # 로그인 버튼 클릭
        print("로그인 시도...")
        login_button = driver.find_element(By.CSS_SELECTOR, 'button[type="submit"]')
        login_button.click()
        
        # 로그인 완료 대기
        print("로그인 처리 중...")
        time.sleep(5)
        
        # 메인 페이지로 이동 확인
        if 'login' not in driver.current_url:
            print("✅ 로그인 성공!")
            
            # 쿠키 저장
            cookies = driver.get_cookies()
            with open('cookies.json', 'w') as f:
                json.dump(cookies, f, indent=2)
            
            print(f"✅ {len(cookies)}개의 쿠키가 저장되었습니다.")
            
            # 주요 쿠키 확인
            for cookie in cookies:
                if cookie['name'] in ['PCID', 'sid', 'login']:
                    print(f"  - {cookie['name']}: {cookie['value'][:20]}...")
            
            return True
        else:
            print("❌ 로그인 실패")
            # 스크린샷 저장
            driver.save_screenshot('login_failed.png')
            return False
            
    except Exception as e:
        print(f"❌ 오류: {str(e)}")
        if driver:
            driver.save_screenshot('login_error.png')
        return False
        
    finally:
        if driver:
            driver.quit()

def use_existing_session():
    """기존 Chrome 세션 사용"""
    print("\n=== 기존 Chrome 세션 사용 ===")
    print("1. 새 터미널에서 Chrome 실행:")
    print("   google-chrome --remote-debugging-port=9222 --user-data-dir=/tmp/chrome_session")
    print("\n2. Chrome에서 쿠팡 로그인")
    print("\n3. 이 스크립트 계속 실행")
    
    input("\n준비되면 Enter 키를 누르세요...")
    
    chrome_options = Options()
    chrome_options.add_experimental_option("debuggerAddress", "127.0.0.1:9222")
    
    try:
        driver = webdriver.Chrome(options=chrome_options)
        
        # 쿠팡으로 이동
        driver.get('https://www.coupang.com')
        time.sleep(2)
        
        # 쿠키 저장
        cookies = driver.get_cookies()
        with open('cookies.json', 'w') as f:
            json.dump(cookies, f, indent=2)
        
        print(f"✅ {len(cookies)}개의 쿠키가 저장되었습니다.")
        return True
        
    except Exception as e:
        print(f"❌ 오류: {str(e)}")
        return False

if __name__ == "__main__":
    print("쿠팡 로그인 및 쿠키 저장\n")
    print("1. 자동 로그인")
    print("2. 기존 Chrome 세션 사용")
    
    choice = input("\n선택 (1 또는 2): ")
    
    if choice == '1':
        login_and_save_cookies()
    elif choice == '2':
        use_existing_session()
    else:
        print("잘못된 선택")