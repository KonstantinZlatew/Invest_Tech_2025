"""
Secure Flow Runner for Invest_Tech_2025
This module runs the Langflow with environment variables instead of hardcoded secrets.
"""

from load_env_config import run_secure_flow
def main():
    """
    Main function to run the secure flow with example inputs.
    """
    # Define your dynamic inputs
    question = "I have a sore throat and a fever."
    context_session = "Patient has asthma and an allergy to penicillin."
    context_website = "Medical information fetched from Mayo Clinic."

    try:
        # Run the secure flow
        response, specialty = run_secure_flow(
            question=question,
            context_session=context_session,
            context_website=context_website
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

if __name__ == "__main__":
    main()