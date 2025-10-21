"""
Environment Configuration Loader for Invest_Tech_2025
This module loads environment variables and provides secure configuration management.
"""

import os
from dotenv import load_dotenv
from typing import Dict, Any

def load_environment_config() -> Dict[str, str]:
    """
    Load environment variables from .env file and return configuration dictionary.
    
    Returns:
        Dict[str, str]: Dictionary containing environment variables
    """
    # Load environment variables from .env file
    load_dotenv()
    
    config = {
        'OPENAI_API_KEY': os.getenv('OPENAI_API_KEY'),
        'ASTRA_DB_API_ENDPOINT': os.getenv('ASTRA_DB_API_ENDPOINT'),
        'ASTRA_DB_APPLICATION_TOKEN': os.getenv('ASTRA_DB_APPLICATION_TOKEN')
    }
    
    # Validate that all required environment variables are set
    missing_vars = [key for key, value in config.items() if not value]
    if missing_vars:
        raise ValueError(f"Missing required environment variables: {', '.join(missing_vars)}")
    
    return config

def get_secure_tweaks() -> Dict[str, Any]:
    """
    Generate TWEAKS dictionary with environment variables instead of hardcoded secrets.
    
    Returns:
        Dict[str, Any]: TWEAKS dictionary with secure configuration
    """
    config = load_environment_config()
    
    TWEAKS = {
        "CharacterTextSplitter-QqUby": {
            "chunk_overlap": 200,
            "chunk_size": 1000,
            "separator": ""
        },
        "AstraDBGraph-0qfQa": {
            "api_endpoint": config['ASTRA_DB_API_ENDPOINT'],
            "batch_size": None,
            "bulk_delete_concurrency": None,
            "bulk_insert_batch_concurrency": None,
            "bulk_insert_overwrite_concurrency": None,
            "collection_indexing_policy": "",
            "collection_name": "investtech",
            "keyspace": "",
            "metadata_incoming_links_key": "",
            "metadata_indexing_exclude": "",
            "metadata_indexing_include": "",
            "metric": "cosine",
            "number_of_results": 4,
            "pre_delete_collection": False,
            "search_filter": {},
            "search_query": "",
            "search_score_threshold": 0,
            "search_type": "MMR (Max Marginal Relevance) Graph Traversal",
            "setup_mode": "Sync",
            "should_cache_vector_store": True,
            "token": config['ASTRA_DB_APPLICATION_TOKEN']
        },
        "OpenAIEmbeddings-7x6T3": {
            "chunk_size": 1000,
            "client": "",
            "default_headers": {},
            "default_query": {},
            "deployment": "",
            "dimensions": None,
            "embedding_ctx_length": 1024,
            "max_retries": 3,
            "model": "text-embedding-3-small",
            "model_kwargs": {},
            "openai_api_base": "",
            "openai_api_key": config['OPENAI_API_KEY'],
            "openai_api_type": "",
            "openai_api_version": "",
            "openai_organization": "",
            "openai_proxy": "",
            "request_timeout": None,
            "show_progress_bar": False,
            "skip_empty": False,
            "tiktoken_enable": True,
            "tiktoken_model_name": ""
        },
        "ChatInput-ZQjco": {
            "files": "",
            "background_color": "",
            "chat_icon": "",
            "input_value": "",
            "sender": "User",
            "sender_name": "User",
            "session_id": "",
            "should_store_message": True,
            "text_color": ""
        },
        "ParseData-u3w0t": {
            "sep": "\n",
            "template": "{text}"
        },
        "Prompt-p8KmQ": {
            "template": "You are a medical assistant helping patients find the right specialist.\n\nYou will be given:\n- Medical information about diseases and symptoms. (From {context_website})\n- The patient's chronic illnesses and allergies. (From {context_session})\n- The patient's described symptoms. (From {question})\n\nIf there is no data in the contexts, ignore them.\n\nYour task:\n1. Based primarily on the information in {context_website}, recommend the right type of doctor the patient should visit.\n2. If no relevant info is found there, use your own reasoning.\n3. Give a short, friendly response (one sentence).\n4. Then, provide the specialty only (one or two words).\n\nExample format:\nResponse: That sounds serious, you should visit an ENT specialist immediately.\nSpecialty: ENT specialist.\n\nContext from website:\n{context_website}\n\nPatient's chronic info:\n{context_session}\n\nSymptoms:\n{question}",
            "tool_placeholder": "",
            "question": "",
            "context_website": "",
            "context_session": ""
        },
        "OpenAIModel-bPzHE": {
            "api_key": config['OPENAI_API_KEY'],
            "input_value": "",
            "json_mode": False,
            "max_retries": 5,
            "max_tokens": None,
            "model_kwargs": {},
            "model_name": "gpt-4o-mini",
            "openai_api_base": "",
            "seed": 1,
            "stream": False,
            "system_message": "",
            "temperature": 0.1,
            "timeout": 700
        },
        "ChatOutput-7iuuE": {
            "background_color": "",
            "chat_icon": "",
            "clean_data": True,
            "data_template": "{text}",
            "sender": "Machine",
            "sender_name": "AI",
            "session_id": "",
            "should_store_message": True,
            "text_color": ""
        },
        "URL-bPgdr": {
            "format": "Text",
            "urls": [
                "https://www.mayoclinic.org/"
            ]
        },
        "TextInput-2JmfE": {
            "input_value": ""
        },
        "AstraDBToolComponent-Tb4wc": {
            "api_endpoint": config['ASTRA_DB_API_ENDPOINT'],
            "collection_name": "",
            "namespace": "default_keyspace",
            "number_of_results": 5,
            "projection_attributes": "*",
            "static_filters": {},
            "token": config['ASTRA_DB_APPLICATION_TOKEN'],
            "tool_description": "",
            "tool_name": "",
            "tool_params": {}
        }
    }
    
    return TWEAKS

def run_secure_flow(question: str, context_session: str = "", context_website: str = ""):
    """
    Run the Langflow with secure environment variables.
    
    Args:
        question (str): The user's question/symptoms
        context_session (str): Patient's chronic illnesses and allergies
        context_website (str): Medical information from website
    
    Returns:
        tuple: (response_part, specialty_part) or (message, None)
    """
    from langflow.load import run_flow_from_json
    
    # Get secure tweaks
    TWEAKS = get_secure_tweaks()
    
    # Update TWEAKS with dynamic inputs
    TWEAKS["Prompt-p8KmQ"]["question"] = question
    TWEAKS["Prompt-p8KmQ"]["context_session"] = context_session
    TWEAKS["Prompt-p8KmQ"]["context_website"] = context_website
    
    # Get the current directory path for the JSON file
    current_dir = os.path.dirname(os.path.abspath(__file__))
    json_file_path = os.path.join(current_dir, "Health_middleware.json")
    
    result = run_flow_from_json(
        flow=json_file_path,
        input_value=question,
        tweaks=TWEAKS
    )
    
    # Access the first result (Langflow returns a list)
    run_output = result[0]
    
    # Access the first output item inside it
    output_data = run_output.outputs[0]
    
    # Now get the message text
    message = output_data.outputs["message"]["message"]
    
    # Clean print
    if "Specialty:" in message:
        response_part, specialty_part = message.split("Specialty:")
        response_part = response_part.replace("Response:", "").strip()
        specialty_part = specialty_part.strip()
        return response_part, specialty_part
    else:
        return message.strip(), None

if __name__ == "__main__":
    # Example usage
    try:
        response, specialty = run_secure_flow(
            question="I have a sore throat and headache",
            context_session="Patient has asthma and an allergy to penicillin.",
            context_website="Medical information fetched from Mayo Clinic."
        )
        
        if specialty:
            print("Response:", response)
            print("Specialty:", specialty)
        else:
            print("Message:", response)
            
    except ValueError as e:
        print(f"Configuration Error: {e}")
        print("Please ensure your .env file is properly configured with all required variables.")
    except Exception as e:
        print(f"Runtime Error: {e}")
