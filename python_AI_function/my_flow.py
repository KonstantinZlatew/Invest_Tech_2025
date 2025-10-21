"""
Secure Flow Runner for Invest_Tech_2025
This module runs the Langflow with environment variables instead of hardcoded secrets.
"""

import json
import os
from load_env_config import run_secure_flow

def load_medical_history():
    """
    Load medical history data from JSON file and format as context string.
    """
    try:
        # Get the path to the data directory (one level up from python_AI_function)
        current_dir = os.path.dirname(os.path.abspath(__file__))
        data_dir = os.path.join(os.path.dirname(current_dir), 'data')
        medical_history_path = os.path.join(data_dir, 'medical_history.json')
        
        with open(medical_history_path, 'r', encoding='utf-8') as file:
            medical_data = json.load(file)
        
        if medical_data and len(medical_data) > 0:
            patient = medical_data[0]  # Get first patient record
            context_parts = []
            
            if patient.get('chronic_conditions'):
                context_parts.append(f"Chronic conditions: {patient['chronic_conditions']}")
            if patient.get('current_medications'):
                context_parts.append(f"Current medications: {patient['current_medications']}")
            if patient.get('allergies'):
                context_parts.append(f"Allergies: {patient['allergies']}")
            if patient.get('surgeries'):
                context_parts.append(f"Previous surgeries: {patient['surgeries']}")
            
            return ". ".join(context_parts) if context_parts else "No medical history available."
        else:
            return "No medical history data found."
            
    except FileNotFoundError:
        return "Medical history file not found."
    except json.JSONDecodeError:
        return "Error reading medical history file."
    except Exception as e:
        return f"Error loading medical history: {str(e)}"

def load_symptoms():
    """
    Load symptoms data from JSON file and format as question string.
    """
    try:
        # Get the path to the data directory (one level up from python_AI_function)
        current_dir = os.path.dirname(os.path.abspath(__file__))
        data_dir = os.path.join(os.path.dirname(current_dir), 'data')
        symptoms_path = os.path.join(data_dir, 'symptoms.json')
        
        with open(symptoms_path, 'r', encoding='utf-8') as file:
            symptoms_data = json.load(file)
        
        if symptoms_data and len(symptoms_data) > 0:
            symptom = symptoms_data[0]  # Get first symptom record
            question_parts = []
            
            if symptom.get('description'):
                question_parts.append(symptom['description'])
            if symptom.get('body_area'):
                question_parts.append(f"Affected area: {symptom['body_area']}")
            if symptom.get('duration'):
                question_parts.append(f"Duration: {symptom['duration']}")
            if symptom.get('severity'):
                question_parts.append(f"Severity (1-10): {symptom['severity']}")
            if symptom.get('presets') and len(symptom['presets']) > 0:
                question_parts.append(f"Related symptoms: {', '.join(symptom['presets'])}")
            
            return ". ".join(question_parts) if question_parts else "No symptoms described."
        else:
            return "No symptoms data found."
            
    except FileNotFoundError:
        return "Symptoms file not found."
    except json.JSONDecodeError:
        return "Error reading symptoms file."
    except Exception as e:
        return f"Error loading symptoms: {str(e)}"

def main():
    """
    Main function to run the secure flow with dynamic inputs from JSON files.
    """
    # Load dynamic inputs from JSON files
    print("Loading medical history and symptoms data...")
    question = load_symptoms()
    context_session = load_medical_history()
    context_website = "Medical information fetched from Mayo Clinic."
    
    print(f"Question (from symptoms): {question}")
    print(f"Medical History Context: {context_session}")
    print("\n" + "="*50 + "\n")

    try:
        # Run the secure flow
        response, specialty = run_secure_flow(
            question=question,
            context_session=context_session,
            context_website=context_website
        )
        
        if specialty:
            print("AI Response:", response)
            print("Recommended Specialty:", specialty)
        else:
            print("AI Message:", response)
            
    except ValueError as e:
        print(f"Configuration Error: {e}")
        print("Please ensure your .env file is properly configured with all required variables.")
    except Exception as e:
        print(f"Runtime Error: {e}")

if __name__ == "__main__":
    main()