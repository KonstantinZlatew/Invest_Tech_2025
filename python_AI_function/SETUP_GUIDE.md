# Setup Guide for Secure AI Flow

## Overview
This guide will help you set up the secure AI flow system that uses environment variables instead of hardcoded secrets.

## Prerequisites
- Python 3.8 or higher
- pip package manager

## Installation Steps

### 1. Install Dependencies
```bash
cd python_AI_function
pip install -r requirements.txt
```

### 2. Create Environment File
Create a `.env` file in the `python_AI_function` directory:

```bash
# OpenAI API Configuration
OPENAI_API_KEY=your_actual_openai_api_key_here

# Astra DB Configuration
ASTRA_DB_API_ENDPOINT=your_actual_astra_db_api_endpoint_here
ASTRA_DB_APPLICATION_TOKEN=your_actual_astra_db_application_token_here
```

**Important**: Replace the placeholder values with your actual credentials:
- `your_actual_openai_api_key_here` → Your OpenAI API key (starts with `sk-proj-`)
- `your_actual_astra_db_api_endpoint_here` → Your Astra DB API endpoint URL
- `your_actual_astra_db_application_token_here` → Your Astra DB application token (starts with `AstraCS:`)

### 3. Verify Security
✅ **Secrets removed from code**: All hardcoded secrets have been removed from both `Health_middleware.json` and `my_flow.py`
✅ **Environment variables**: Configuration now uses environment variables
✅ **Git protection**: `.env` file is ignored by git to prevent accidental commits

## Usage

### Method 1: Using the Secure Flow Function
```python
from load_env_config import run_secure_flow

# Run with your parameters
response, specialty = run_secure_flow(
    question="I have a sore throat and headache",
    context_session="Patient has asthma and allergy to penicillin",
    context_website="Medical information from Mayo Clinic"
)

if specialty:
    print("Response:", response)
    print("Specialty:", specialty)
else:
    print("Message:", response)
```

### Method 2: Using the Updated my_flow.py
```bash
python my_flow.py
```

## File Structure
```
python_AI_function/
├── .env                           # Environment variables (create this)
├── .env.template                  # Template for environment variables
├── config_template.txt            # Configuration template
├── Health_middleware.json         # Langflow configuration (secrets removed)
├── load_env_config.py             # Secure configuration loader
├── my_flow.py                     # Updated flow runner (secrets removed)
├── requirements.txt               # Python dependencies
├── SECURITY_SETUP.md              # Security documentation
└── SETUP_GUIDE.md                 # This file
```

## Security Features

### ✅ What's Been Secured
- **OpenAI API Key**: Moved to environment variable
- **Astra DB API Endpoint**: Moved to environment variable  
- **Astra DB Application Token**: Moved to environment variable
- **Git Protection**: `.env` file is in `.gitignore`

### 🔒 Security Best Practices
- Never commit `.env` files to version control
- Use different `.env` files for different environments (dev, staging, prod)
- Regularly rotate your API keys
- Use environment-specific secrets in production

## Troubleshooting

### Common Issues

**1. Missing Environment Variables Error**
```
Configuration Error: Missing required environment variables: OPENAI_API_KEY
```
**Solution**: Ensure your `.env` file exists and contains all required variables.

**2. Module Not Found Error**
```
ModuleNotFoundError: No module named 'langflow'
```
**Solution**: Install dependencies with `pip install -r requirements.txt`

**3. Invalid API Key Error**
```
Runtime Error: Invalid API key
```
**Solution**: Verify your API keys in the `.env` file are correct and active.

## Migration from Old Version

If you were using the old `my_flow.py` with hardcoded secrets:

1. ✅ **Secrets automatically removed** from `my_flow.py`
2. ✅ **JSON configuration updated** to use environment variables
3. ✅ **New secure functions created** in `load_env_config.py`
4. ✅ **Environment template provided** for easy setup

## Production Deployment

For production deployment:

1. Set environment variables in your deployment platform
2. Never include `.env` files in production containers
3. Use your platform's secure secret management system
4. Monitor API usage and costs

## Support

If you encounter any issues:
1. Check that all environment variables are set correctly
2. Verify your API keys are valid and have proper permissions
3. Ensure all dependencies are installed
4. Check the error messages for specific guidance
