# Darija LLM Translator Service

A robust, multi-client ecosystem for translating English text to Moroccan Darija using **Google Gemini** and a custom **Java Jakarta REST API**. This project demonstrates full-stack integration, secure authentication, and seamless cross-platform communication.

## Features
* **Centralized Java Backend:** Powered by Jersey and Grizzly, acting as a secure gateway to the Gemini AI API.
* **Security-First Design:** Custom Jakarta Authentication filter implementing Basic Auth (`admin:admin123`) to protect the translation endpoint.
* **Multi-Platform Support:**
    * **Chrome Extension:** A Manifest V3 extension to translate web content on the fly.
    * **PHP Web App:** A clean, server-side web interface for quick translations.
    * **Python CLI:** A lightweight terminal-based script for developers.
    * **React Native Mobile:** A real-time translation app for iOS and Android built with Expo.

## System Architecture
The system utilizes a **Cloudflare Tunnel** to expose the local Java service to the public internet. This allows the mobile application to communicate with the Mac-hosted backend securely across different networks, bypassing common local network isolation issues.

## Tech Stack
* **Backend:** Java 17+, Jakarta EE, Jersey, Grizzly Server.
* **AI Integration:** Google Gemini 2.0 Flash Lite.
* **Clients:** JavaScript (Manifest V3), PHP 8.x, Python 3.x, React Native (Expo).
* **Networking:** Cloudflare Tunnel (`cloudflared`).

## Prerequisites
* Java JDK 17 or higher
* Node.js & npm (for Mobile & Extension)
* PHP 8.0+
* Python 3.x
* A valid Gemini API Key from [Google AI Studio](https://aistudio.google.com/)

## Quick Start

### 1. Run the Backend
1. Open the `darija-web-service` project in IntelliJ IDEA.
2. Add your Gemini API Key to the `GEMINI_API_KEY` variable in `TranslatorResource.java`.
3. Run `Main.java`. The server will start at `http://localhost:8080`.
### 2. Launch the Clients

* **Chrome Extension:**
    1. Open Chrome and go to `chrome://extensions/`.
    2. Enable **Developer mode** (top right toggle).
    3. Click **Load unpacked** and select your extension folder.
    4. Highlight text on any website, right-click, and select "Translate to Darija"!

* **Python CLI:** Run `python3 translator.py` in your terminal.

* **PHP Web App:** Run `php -S localhost:8000` and visit `http://localhost:8000` in your browser.

* **Mobile App:**
    ```bash
    cd DarijaMobileClient
    npx expo start
    ```
  *Scan the QR code with the **Expo Go** app on your phone!*
### 3. Start the Tunnel (Required for Mobile)
In a new terminal window, run:
```bash
cloudflared tunnel --url http://localhost:8080


