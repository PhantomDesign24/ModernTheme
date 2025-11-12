#!/usr/bin/env python3
"""
파일명: simple_test.py
위치: /var/www/html/sms/cp/simple_test.py
기능: 가장 기본적인 브라우저 테스트
"""

import undetected_chromedriver as uc
import time

print("=== 간단한 Chrome 브라우저 테스트 ===")

try:
    print("1. Chrome 옵션 설정...")
    options = uc.ChromeOptions()
    options.add_argument('--no-sandbox')
    options.add_argument('--disable-dev-shm-usage')
    
    print("2. Chrome 브라우저 시작 시도...")
    driver = uc.Chrome(options=options, version_main=138)
    print("✅ Chrome 브라우저 시작 성공!")
    
    print("3. 구글 접속 테스트...")
    driver.get('https://www.google.com')
    time.sleep(3)
    print(f"✅ 현재 페이지 제목: {driver.title}")
    print(f"✅ 현재 URL: {driver.current_url}")
    
    print("\n4. 쿠팡 접속 테스트...")
    driver.get('https://www.coupang.com')
    time.sleep(3)
    print(f"✅ 현재 페이지 제목: {driver.title}")
    print(f"✅ 현재 URL: {driver.current_url}")
    
    print("\n브라우저를 닫으려면 엔터를 누르세요...")
    input()
    
    driver.quit()
    print("✅ 테스트 완료!")
    
except Exception as e:
    print(f"❌ 오류 발생: {str(e)}")
    import traceback
    traceback.print_exc()