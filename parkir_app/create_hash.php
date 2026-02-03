<?php
echo "<h2>🔐 GENERATE PASSWORD HASH</h2>";

// Password yang mau di-hash
$password = "123";

// Generate hash
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<p><strong>Password:</strong> $password</p>";
echo "<p><strong>Hash:</strong></p>";
echo "<textarea rows='3' cols='80' style='font-family: monospace;'>$hash</textarea>";

echo "<hr>";

echo "<h3>📋 SQL untuk UPDATE di phpMyAdmin:</h3>";
echo "<pre style='background: #f0f0f0; padding: 10px;'>";
echo "UPDATE tb_user SET password = '$hash' WHERE username = 'admin';";
echo "</pre>";

echo "<h3>🧪 Test Verify:</h3>";
$test_password = "123";
if (password_verify($test_password, $hash)) {
    echo "<p style='color: green;'>✅ Password '123' cocok dengan hash!</p>";
} else {
    echo "<p style='color: red;'>❌ Password tidak cocok!</p>";
}
?>