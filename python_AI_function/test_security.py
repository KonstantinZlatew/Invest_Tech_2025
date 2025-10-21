"""
Security Test Script for Invest_Tech_2025
This script verifies that all secrets have been properly removed and environment variables are working.
"""

import os
import re
import json
from pathlib import Path

def check_file_for_secrets(file_path: str) -> list:
    """
    Check a file for potential secrets and return a list of findings.
    
    Args:
        file_path (str): Path to the file to check
        
    Returns:
        list: List of potential secrets found
    """
    secrets_found = []
    
    try:
        with open(file_path, 'r', encoding='utf-8') as f:
            content = f.read()
            
        # Patterns for common secrets
        patterns = {
            'OpenAI API Key': r'sk-proj-[A-Za-z0-9_-]{48}',
            'Astra DB Token': r'AstraCS:[A-Za-z0-9_-]{64}',
            'API Endpoint': r'https://[a-f0-9-]+\.apps\.astra\.datastax\.com',
        }
        
        for secret_type, pattern in patterns.items():
            matches = re.findall(pattern, content)
            for match in matches:
                secrets_found.append({
                    'type': secret_type,
                    'value': match,
                    'file': file_path
                })
                
    except FileNotFoundError:
        secrets_found.append({
            'type': 'File Not Found',
            'value': file_path,
            'file': file_path
        })
    except Exception as e:
        secrets_found.append({
            'type': 'Error',
            'value': str(e),
            'file': file_path
        })
    
    return secrets_found

def check_environment_variables() -> dict:
    """
    Check if environment variables are properly set.
    
    Returns:
        dict: Status of environment variables
    """
    env_vars = {
        'OPENAI_API_KEY': os.getenv('OPENAI_API_KEY'),
        'ASTRA_DB_API_ENDPOINT': os.getenv('ASTRA_DB_API_ENDPOINT'),
        'ASTRA_DB_APPLICATION_TOKEN': os.getenv('ASTRA_DB_APPLICATION_TOKEN')
    }
    
    status = {}
    for var_name, var_value in env_vars.items():
        if var_value:
            # Check if it looks like a real value (not just the variable name)
            if var_value.startswith('sk-proj-') or var_value.startswith('AstraCS:') or 'astra.datastax.com' in var_value:
                status[var_name] = '✅ Set (Real Value)'
            else:
                status[var_name] = '⚠️ Set (Variable Name Only)'
        else:
            status[var_name] = '❌ Not Set'
    
    return status

def main():
    """
    Main security check function.
    """
    print("🔒 Security Check for Invest_Tech_2025")
    print("=" * 50)
    
    # Check files for secrets
    files_to_check = [
        'Health_middleware.json',
        'my_flow.py',
        'load_env_config.py'
    ]
    
    print("\n📁 Checking files for exposed secrets:")
    all_secrets = []
    
    for file_path in files_to_check:
        secrets = check_file_for_secrets(file_path)
        if secrets:
            all_secrets.extend(secrets)
            print(f"❌ {file_path}: Found {len(secrets)} potential secrets")
            for secret in secrets:
                print(f"   - {secret['type']}: {secret['value'][:20]}...")
        else:
            print(f"✅ {file_path}: No secrets found")
    
    # Check environment variables
    print("\n🌍 Checking environment variables:")
    env_status = check_environment_variables()
    for var_name, status in env_status.items():
        print(f"   {var_name}: {status}")
    
    # Check if .env file exists
    print("\n📄 Checking .env file:")
    env_file_path = Path('.env')
    if env_file_path.exists():
        print("✅ .env file exists")
        # Check if it's in .gitignore
        try:
            with open('.gitignore', 'r') as f:
                gitignore_content = f.read()
            if '.env' in gitignore_content:
                print("✅ .env is in .gitignore")
            else:
                print("⚠️ .env is NOT in .gitignore")
        except FileNotFoundError:
            print("⚠️ .gitignore file not found")
    else:
        print("❌ .env file not found")
        print("   Create it using the template in config_template.txt")
    
    # Summary
    print("\n📊 Summary:")
    if all_secrets:
        print(f"❌ Security Issues Found: {len(all_secrets)} secrets still exposed")
        print("   Please review and remove these secrets from the code.")
    else:
        print("✅ No secrets found in code files")
    
    env_issues = sum(1 for status in env_status.values() if '❌' in status or '⚠️' in status)
    if env_issues == 0:
        print("✅ All environment variables properly configured")
    else:
        print(f"⚠️ Environment Issues: {env_issues} variables need attention")
    
    if not all_secrets and env_issues == 0:
        print("\n🎉 Security check passed! Your configuration is secure.")
    else:
        print("\n⚠️ Please fix the issues above before deploying to production.")

if __name__ == "__main__":
    main()
