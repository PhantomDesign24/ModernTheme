#!/usr/bin/env python3
import json
import os
from datetime import datetime

def check_cookie_status():
    """쿠키 파일 상태 확인"""
    
    cookie_file = 'cookies.json'
    
    print("=== 쿠키 상태 확인 ===\n")
    
    # 1. 파일 존재 확인
    if not os.path.exists(cookie_file):
        print("❌ cookies.json 파일이 없습니다!")
        print("   → 로그인이 필요합니다.")
        return False
    
    # 2. 파일 정보
    file_stat = os.stat(cookie_file)
    file_modified = datetime.fromtimestamp(file_stat.st_mtime)
    file_size = file_stat.st_size
    
    print(f"파일 정보:")
    print(f"  수정 시간: {file_modified}")
    print(f"  파일 크기: {file_size} bytes")
    print(f"  경과 시간: {datetime.now() - file_modified}")
    
    # 3. 쿠키 내용 확인
    try:
        with open(cookie_file, 'r') as f:
            cookies = json.load(f)
        
        print(f"\n쿠키 개수: {len(cookies)}개")
        
        # 주요 쿠키 확인
        important_cookies = ['member_srl', 'login', 'session', 'CPSESSION']
        found_cookies = []
        
        for cookie in cookies:
            name = cookie.get('name', '')
            domain = cookie.get('domain', '')
            
            # 만료 시간 확인
            expiry = cookie.get('expiry')
            if expiry:
                expiry_date = datetime.fromtimestamp(expiry)
                is_expired = expiry_date < datetime.now()
                
                if is_expired:
                    print(f"\n⚠️  만료된 쿠키: {name}")
                    print(f"   만료일: {expiry_date}")
            
            # 중요 쿠키 확인
            for important in important_cookies:
                if important.lower() in name.lower():
                    found_cookies.append(name)
        
        print(f"\n발견된 주요 쿠키: {found_cookies}")
        
        # 4. 쿠키 샘플 출력
        print("\n쿠키 샘플 (처음 3개):")
        for i, cookie in enumerate(cookies[:3]):
            print(f"\n쿠키 {i+1}:")
            print(f"  이름: {cookie.get('name')}")
            print(f"  도메인: {cookie.get('domain')}")
            print(f"  경로: {cookie.get('path')}")
            if cookie.get('expiry'):
                print(f"  만료: {datetime.fromtimestamp(cookie.get('expiry'))}")
        
        return True
        
    except json.JSONDecodeError:
        print("\n❌ 쿠키 파일이 손상되었습니다!")
        return False
    except Exception as e:
        print(f"\n❌ 오류: {e}")
        return False

def delete_cookies():
    """쿠키 파일 삭제"""
    cookie_file = 'cookies.json'
    if os.path.exists(cookie_file):
        os.remove(cookie_file)
        print("✅ 쿠키 파일 삭제됨")
    else:
        print("쿠키 파일이 없습니다")

if __name__ == "__main__":
    import sys
    
    if len(sys.argv) > 1 and sys.argv[1] == "delete":
        delete_cookies()
    else:
        valid = check_cookie_status()
        
        if not valid:
            print("\n💡 해결 방법:")
            print("1. 쿠키 삭제: python3 check_cookies.py delete")
            print("2. 다시 로그인: python3 coupang_manager.py login 이메일 비밀번호")