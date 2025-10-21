# AI Integration Setup Guide

This guide explains how to set up the AI integration for the Invest_Tech_2025 health platform.

## Overview

The AI integration automatically analyzes patient symptoms and medical history to provide health recommendations and specialty suggestions. This happens when patients save their symptoms data.

## Files Created/Modified

### New Files:
1. `run_ai_analysis.php` - PHP endpoint that executes the Python AI function
2. `create_ai_analysis_table.sql` - SQL script to create the database table
3. `test_ai_integration.php` - Test script to verify the integration works
4. `AI_INTEGRATION_SETUP.md` - This setup guide

### Modified Files:
1. `symptoms.php` - Modified to call AI analysis after saving symptoms
2. `doctors_list.php` - Modified to display AI analysis results
3. `python_AI_function/my_flow.py` - Already modified to load dynamic data from JSON files

## Setup Steps

### 1. Database Setup
Run the SQL script to create the required table:
```sql
-- Execute the contents of create_ai_analysis_table.sql
CREATE TABLE IF NOT EXISTS ai_analysis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    symptoms_data TEXT,
    medical_data TEXT,
    ai_response TEXT,
    specialty VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_analysis (user_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);
```

### 2. Python Environment Setup
Make sure your Python environment is properly configured:
- Install required packages: `pip install -r python_AI_function/requirements.txt`
- Ensure the `.env` file is configured with your API keys
- Test the Python script: `python python_AI_function/my_flow.py`

### 3. File Permissions
Ensure the web server can:
- Read from the `data/` directory
- Write to the `data/` directory (for temporary JSON files)
- Execute Python scripts

### 4. Testing the Integration
1. Run `test_ai_integration.php` in your browser
2. Follow a patient through the symptoms form
3. Check that AI analysis appears on the doctors list page

## How It Works

### Flow:
1. Patient fills out symptoms form and clicks "Next"
2. `symptoms.php` saves the data to database
3. `symptoms.php` calls `run_ai_analysis.php` endpoint
4. `run_ai_analysis.php`:
   - Fetches patient's symptoms and medical history from database
   - Creates temporary JSON files for the Python script
   - Executes the Python AI function
   - Parses the AI response
   - Stores the result in the `ai_analysis` table
5. Patient navigates to doctors list page
6. `doctors_list.php` displays the AI analysis results

### AI Analysis Display:
- Shows on the doctors list page in a highlighted blue box
- Displays the AI recommendation
- Shows recommended medical specialty
- Includes timestamp of when analysis was performed

## Troubleshooting

### Common Issues:

1. **Python script not executing**: Check file permissions and Python path
2. **Database errors**: Ensure the `ai_analysis` table exists
3. **AI analysis not appearing**: Check that the symptoms were saved and AI analysis completed
4. **Timeout errors**: Increase timeout in `run_ai_analysis.php` if needed

### Debug Steps:
1. Check PHP error logs
2. Test the Python script manually
3. Verify database table exists and has correct structure
4. Use `test_ai_integration.php` to debug the endpoint

## Security Notes

- The AI analysis endpoint should be protected from unauthorized access
- Consider adding authentication checks to `run_ai_analysis.php`
- Ensure the Python script execution is secure
- Validate all input data before processing

## Performance Considerations

- AI analysis may take 10-30 seconds to complete
- Consider implementing async processing for better user experience
- Monitor server resources when running AI analysis
- Consider caching results to avoid re-running analysis unnecessarily
