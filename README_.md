# NOVA DIGITAL LAB — Technical Code Samples

Prepared for technical review by Stellar Web Solutions.

## 1. PHP Authentication Example

**Original project:** NOVA AERO AI  
**Source file:** `login.php`  
**Technologies:** PHP, PDO, MySQL, sessions, HTML.

The example demonstrates an administrator sign-in flow: CSRF validation, a prepared database query, active-account filtering, password hash verification, session ID regeneration, session variables, generic authentication errors, and redirects.

**Dependencies and context:** This is an excerpt from the NOVA AERO AI application, not a standalone application. It expects the original shared helper file `../includes/functions.php` to define `logged_in()`, `redirect()`, `csrf_check()`, `csrf_token()`, `db()`, and `e()`. The database must contain an `admins` table with the columns used in the query. The original page also uses the project's CSS and logo assets.

## 2. JavaScript Interactive Assistant

**Original project:** NOVA NEXUS  
**Source file:** `assistant.js`  
**Technologies:** Vanilla JavaScript (ES6+), DOM APIs, event listeners, CSS injection.

The example creates a floating assistant widget, opens and closes its panel, handles form submission, matches visitor questions against predefined keywords, and appends messages to the interface. It uses `textContent` for message rendering.

**Important scope note:** The assistant uses predefined, keyword-based responses. It does not call an AI model or a remote API.

## Authorship and scope

These examples are based on source files supplied from the NOVA AERO AI and NOVA NEXUS projects. They are formatted and documented for review. They should be described as personal project work only to the extent that the author personally implemented the underlying code.

No production credentials, database passwords, private keys, or customer records are included in these samples.
