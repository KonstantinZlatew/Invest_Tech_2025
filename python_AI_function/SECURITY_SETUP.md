# Security Setup Instructions

## Environment Variables Configuration

The secrets have been moved from the JSON configuration file to environment variables for security. Follow these steps to set up your environment:

### 1. Create Environment File

Create a `.env` file in the `python_AI_function` directory with the following content:

```bash
# OpenAI API Configuration
OPENAI_API_KEY=your_actual_openai_api_key_here

# Astra DB Configuration
ASTRA_DB_API_ENDPOINT=your_actual_astra_db_api_endpoint_here
ASTRA_DB_APPLICATION_TOKEN=your_actual_astra_db_application_token_here
```

### 2. Replace Placeholder Values

Replace the placeholder values with your actual credentials:

- `your_actual_openai_api_key_here` → Your OpenAI API key (starts with `sk-proj-`)
- `your_actual_astra_db_api_endpoint_here` → Your Astra DB API endpoint URL
- `your_actual_astra_db_application_token_here` → Your Astra DB application token (starts with `AstraCS:`)

### 3. Security Notes

- ✅ The `.env` file is already added to `.gitignore` and will not be committed to version control
- ✅ The original secrets have been removed from the JSON configuration file
- ✅ The JSON file now references environment variable names instead of actual secrets
- ⚠️ Never commit the `.env` file to version control
- ⚠️ Keep your `.env` file secure and don't share it

### 4. Using the Configuration

When running your application, make sure to load the environment variables from the `.env` file. Most frameworks and libraries have built-in support for loading `.env` files.

For Python applications, you can use libraries like `python-dotenv`:

```python
from dotenv import load_dotenv
import os

# Load environment variables from .env file
load_dotenv()

# Access the variables
openai_api_key = os.getenv('OPENAI_API_KEY')
astra_db_endpoint = os.getenv('ASTRA_DB_API_ENDPOINT')
astra_db_token = os.getenv('ASTRA_DB_APPLICATION_TOKEN')
```

## Original Secrets (for reference)

The following secrets were moved to environment variables:

1. **OpenAI API Key**: Used in two places in the configuration
2. **Astra DB API Endpoint**: The database connection URL
3. **Astra DB Application Token**: Authentication token for Astra DB

All secrets have been successfully removed from the `Health_middleware.json` file and replaced with environment variable references.

