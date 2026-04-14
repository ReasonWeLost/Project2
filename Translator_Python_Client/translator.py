import urllib.request
import urllib.error
import base64

print("==================================")
print("   Darija LLM Translator CLI      ")
print("==================================")
print("Type 'exit' to quit the application.\n")

url = "http://localhost:8080/api/translator/translate"

# Encode the bouncer credentials
credentials = b"admin:admin123"
encoded_credentials = base64.b64encode(credentials).decode("utf-8")

while True:
    text_to_translate = input("Enter English text: ")

    if text_to_translate.lower().strip() == 'exit':
        print("Goodbye! :]")
        break

    if not text_to_translate.strip():
        continue

    # Clean the text to prevent JSON formatting errors on the server
    clean_text = text_to_translate.replace('\n', ' ').replace('\r', '').replace('"', "'")

    # Prepare the POST request
    req = urllib.request.Request(url, data=clean_text.encode('utf-8'))
    req.add_header('Content-Type', 'text/plain')
    req.add_header('Authorization', f'Basic {encoded_credentials}')

    try:
        # Fire off the request to the Java backend
        with urllib.request.urlopen(req) as response:
            result = response.read().decode('utf-8')
            print(f"\nDarija Translation:\n{result}\n")

    except urllib.error.HTTPError as e:
        error_msg = e.read().decode('utf-8')
        print(f"\nAPI Error ({e.code}): {error_msg}\n")

    except urllib.error.URLError:
        print("\nConnection Error: Backend unreachable. Is Grizzly running? ;w;\n")