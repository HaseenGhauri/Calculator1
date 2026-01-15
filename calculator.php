<?php

class Calculator {
    private $expression = '';
    private $error = '';

    // ALLOWED: Numbers, Operators, Decimal, Parentheses
    // BLOCKED: Letters, Quotes, Semicolons (prevents code injection)
    private $allowedPattern = '/^[0-9\.\+\-\*\/\(\)\s]+$/';

    public function calculate($input) {
        $this->expression = trim($input);

        if (empty($this->expression)) {
            return '';
        }

        // 1. Validate Security
        if (!$this->validateCharacters($this->expression)) {
            $this->error = "Error: Invalid characters detected";
            return 'Error';
        }

        // 2. Validate Math Logic (e.g., prevent /0 or ++--)
        if (!$this->validateSyntax($this->expression)) {
            $this->error = "Error: Syntax error";
            return 'Error';
        }

        // 3. Process Math
        try {
            // Since we validated strictly, we can use eval safely,
            // or build a parser. For brevity/accuracy in PHP:
            $result = null;
            $code = 'return ' . $this->expression . ';';
            
            // Catch division by zero
            set_error_handler(function($errno, $errstr) {
                throw new Exception($errstr);
            });

            $result = eval($code);
            
            restore_error_handler();

            return $result;

        } catch (Throwable $e) {
            $this->error = "Error: Math error";
            return 'Error';
        }
    }

    private function validateCharacters($str) {
        return preg_match($this->allowedPattern, $str);
    }

    private function validateSyntax($str) {
        // Prevent double operators (e.g., 5++5) except for negative numbers
        if (strpos($str, '++') !== false || strpos($str, '--') !== false || strpos($str, '//') !== false) {
            return false;
        }
        // Prevent division by zero literally in string
        if (strpos($str, '/0') !== false) {
            return false;
        }
        return true;
    }

    public function getError() {
        return $this->error;
    }
}