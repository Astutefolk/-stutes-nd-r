# Multi-Utility Messaging & Validation Platform (PHP)

A lightweight web-based utility platform built with **PHP, HTML, Bootstrap**, and third-party APIs to provide bulk messaging, number validation, URL shortening, and SMTP-to-SMS functionality from a single dashboard.

---

## Project Background

This project was originally developed in **2022** as an internal utility tool and client-facing solution for managing bulk messaging operations and data validation using external APIs.

At the time of development, the application was deployed privately and not hosted in a public repository.  
It has now been uploaded to GitHub for **documentation, portfolio, and reference purposes**.

---

## Core Features

### 📩 Bulk SMS Sending
- Send bulk SMS messages to multiple recipients
- Integrated with **Onbuka SMS API**
- Supports custom sender IDs and message batching
- Basic delivery response handling and logging

### 🔗 URL Shortener
- Generate short URLs for campaigns and messaging
- Integrated with **Apilayer URL Shortener API**
- Useful for tracking and reducing SMS character usage

### 📞 USA Number Extractor & Validator
- Extract phone numbers from uploaded lists or text input
- Validate US phone numbers using **Numverify API**
- Detects invalid, inactive, or improperly formatted numbers

### 📧 SMTP to SMS Gateway
- Convert email messages into SMS
- Admin-preloaded SMTP accounts
- SMTP credentials are managed centrally by the administrator
- Designed for internal routing and controlled usage

### 🛠 Admin Configuration
- Preconfigured API keys and SMTP accounts
- Centralized configuration files
- Basic access control for sensitive settings

---

## Technology Stack

- **Backend:** PHP (procedural + lightweight modular structure)
- **Frontend:** HTML, Bootstrap
- **APIs Used:**
  - Onbuka SMS API
  - Apilayer API
  - Numverify API
- **Server:** Apache / Nginx (PHP 7.x compatible)
- **Database:** Optional / File-based (depending on deployment)

---

## Project Structure (Simplified)

---

## Use Cases

- Bulk SMS marketing campaigns
- Number list cleaning and validation
- Message routing through email-to-SMS
- Utility dashboard for internal messaging tools
- Lightweight SaaS-style messaging services

---

## Security Notes

- API keys are stored server-side and not exposed to the client
- SMTP credentials are admin-controlled
- Input validation applied to prevent malformed requests
- Rate limits handled at API integration level

---

## Limitations

- Depends on third-party API availability
- Not intended for high-scale enterprise throughput
- Designed primarily for small to medium-scale operations

---

## Future Improvements (Planned / Optional)

- Improved logging and reporting
- User role management
- Message delivery analytics
- Queue-based message processing
- Database-backed history tracking

---

## Disclaimer

This project integrates third-party APIs. Usage is subject to the terms and policies of the respective service providers (Onbuka, Apilayer, Numverify).

---

## Author

Developed as a standalone PHP utility project for messaging and validation workflows.


# Update: Initial project structure and layout

# Update: Bootstrap UI and dashboard layout

# Update: User authentication and session handling

# Update: Bulk SMS integration using Onbuka API

# Update: URL shortener feature using Apilayer API

# Update: USA number extractor and validation using Numverify

# Update: SMTP to SMS gateway implementation

# Update: Admin SMTP preload and configuration panel

# Update: Improved error handling and API response validation

# Update: UI refinements and bug fixes
