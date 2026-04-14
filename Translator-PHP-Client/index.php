<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darija Translator (PHP Client)</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; background: #f4f4f9; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        textarea { width: 100%; height: 100px; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; resize: none; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #218838; }
        .result { margin-top: 20px; padding: 15px; background: #e9ecef; border-radius: 4px; min-height: 50px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Translate English to Darija</h2>

    <form method="POST" action="">
        <textarea name="englishText" placeholder="Enter English text here..." required><?php echo isset($_POST['englishText']) ? htmlspecialchars($_POST['englishText']) : ''; ?></textarea>
        <button type="submit">Translate</button>
    </form>

    <?php
    // Check if the form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['englishText'])) {

        $textToTranslate = trim($_POST['englishText']);

        // Remove hidden newlines and quotes to prevent JSON formatting errors
        $textToTranslate = preg_replace('/[\r\n]+/', ' ', $textToTranslate);
        $textToTranslate = str_replace('"', "'", $textToTranslate);

        // API Endpoint and Credentials
        $apiUrl = "http://localhost:8080/api/translator/translate";
        $credentials = "admin:admin123";

        // Initialize cURL session
        $ch = curl_init($apiUrl);

        // Configure cURL options for POST request with Basic Auth
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $textToTranslate);
        curl_setopt($ch, CURLOPT_USERPWD, $credentials);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: text/plain'
        ]);

        // Execute the request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Handle potential errors
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            echo "<div class='result' style='color: red;'><strong>Connection Error:</strong> " . htmlspecialchars($error_msg) . "</div>";
        } elseif ($httpCode !== 200) {
            echo "<div class='result' style='color: red;'><strong>API Error (Code " . $httpCode . "):</strong> " . htmlspecialchars($response) . "</div>";
        } else {
            // Display successful translation
            echo "<div class='result'><strong>Darija Translation:</strong><br><br>" . htmlspecialchars($response) . "</div>";
        }
    }
    ?>
</div>

</body>
</html>