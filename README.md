``markdown
# 🧮 Secure PHP Server-Side Calculator

A robust, object-oriented calculator application built entirely with **PHP, HTML, and CSS**. 

Unlike standard web calculators that rely on client-side JavaScript, this project demonstrates **state management** and **secure input processing** purely on the server side.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![PHP](https://img.shields.io/badge/php-%3E%3D8.0-777BB4.svg)

## ✨ Features

- **Server-Side Logic**: All calculations and state updates happen on the server.
- **State Persistence**: Maintains the calculation string across page reloads using PHP form handling.
- **Security First**: Implements a Strict Validator to prevent Code Injection.
- **Complex Operations**: Supports parentheses `()`, decimals, and standard operators.
- **Error Handling**: Gracefully handles syntax errors and division by zero.
- **Modern UI**: Responsive Dark Mode design using CSS Grid.

## 🛠️ Tech Stack

- **Backend**: Native PHP (Object-Oriented)
- **Frontend**: HTML5
- **Styling**: CSS3 (Flexbox & Grid)
- **Logic**: Custom Input Parser & Validator

## 📂 Project Structure

```text
/
├── index.php        # The View & Controller (UI and Form Handling)
├── Calculator.php   # The Model (Validation & Math Logic)
├── style.css        # Dark Theme Styling
└── README.md        # Documentation
```

## 🚀 Getting Started

### Prerequisites
You need **PHP 7.4** or higher installed on your machine.

### Installation & Run

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/php-calculator.git
   cd php-calculator
   ```

2. **Start the local server**
   You can use the built-in PHP server:
   ```bash
   php -S localhost:8000
   ```

3. **Open in Browser**
   Navigate to:
   [http://localhost:8000](http://localhost:8000)

## 🔒 Security Architecture

Since this calculator evaluates mathematical strings, security is the top priority. The `Calculator.php` class implements a multi-layer defense:

1. **Allowlist Regex**: The input is checked against `/^[0-9\.\+\-\*\/\(\)\s]+$/`. If any letter, quote, or special character (like `;`) is found, the execution is blocked immediately.
2. **Syntax Validation**: Checks for logical errors (e.g., `5++5` or `/0`) before processing.
3. **Sandboxed Evaluation**: The math is processed only after passing strict validation, preventing Arbitrary Code Execution (ACE).

## 🧠 How It Works (The Logic Flow)

1. **User Action**: User clicks a button (e.g., "7").
2. **Form Submission**: The form submits a POST request containing the *previous value* and the *new key*.
3. **State Reconstruction**: PHP concatenates the string (e.g., `"5+"` + `"7"` becomes `"5+7"`).
4. **Rendering**: The page reloads with the new string inside the input field.
5. **Calculation**: When `=` is pressed, the `Calculator` class validates the string and returns the result.

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
```