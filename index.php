<?php
require_once 'Calculator.php';

$current_display = '';
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the previous state
    $old_val = $_POST['display_value'] ?? '';
    $key_pressed = $_POST['key'] ?? '';
    $action = $_POST['action'] ?? '';

    if ($action === 'clear') {
        $current_display = '';
    } elseif ($action === 'calculate') {
        // Perform Calculation
        $calc = new Calculator();
        $result = $calc->calculate($old_val);
        
        if ($result === 'Error') {
            $error_msg = $calc->getError();
            $current_display = ''; // Reset on error
        } else {
            $current_display = $result;
        }
    } elseif ($action === 'backspace') {
        // Remove last character
        $current_display = substr($old_val, 0, -1);
    } else {
        // Append number/operator to string
        $current_display = $old_val . $key_pressed;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <form method="post" class="calculator">
        <!-- Error Message Display -->
        <div class="error"><?php echo htmlspecialchars($error_msg); ?></div>

        <!-- Calculator Screen -->
        <input type="text" class="display" name="display_value" value="<?php echo htmlspecialchars($current_display); ?>" readonly>

        <div class="buttons">
            <!-- Row 1 -->
            <button type="submit" name="action" value="clear" class="clear">C</button>
            <button type="submit" name="key" value="(" class="op">(</button>
            <button type="submit" name="key" value=")" class="op">)</button>
            <button type="submit" name="key" value="/" class="op">/</button>

            <!-- Row 2 -->
            <button type="submit" name="key" value="7" class="num">7</button>
            <button type="submit" name="key" value="8" class="num">8</button>
            <button type="submit" name="key" value="9" class="num">9</button>
            <button type="submit" name="key" value="*" class="op">*</button>

            <!-- Row 3 -->
            <button type="submit" name="key" value="4" class="num">4</button>
            <button type="submit" name="key" value="5" class="num">5</button>
            <button type="submit" name="key" value="6" class="num">6</button>
            <button type="submit" name="key" value="-" class="op">-</button>

            <!-- Row 4 -->
            <button type="submit" name="key" value="1" class="num">1</button>
            <button type="submit" name="key" value="2" class="num">2</button>
            <button type="submit" name="key" value="3" class="num">3</button>
            <button type="submit" name="key" value="+" class="op">+</button>

            <!-- Row 5 -->
            <button type="submit" name="key" value="0" class="num">0</button>
            <button type="submit" name="key" value="." class="num">.</button>
            <button type="submit" name="action" value="calculate" class="equal">=</button>
        </div>
    </form>

</body>
</html>