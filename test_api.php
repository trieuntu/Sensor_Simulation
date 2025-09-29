<?php
/**
 * Test file để kiểm tra API Sensor hoạt động
 * Chạy file này để test các endpoint khác nhau
 */

echo "<h1>Test Sensor API</h1>";

// Test các endpoint
$base_url = "http://localhost/sensor_params/time_sensor.php";

$endpoints = [
    'Sensor Data' => '/api/sensor-data',
    'Sensor Config' => '/api/sensor-config', 
    'Health Check' => '/api/health',
    'Invalid Endpoint' => '/api/invalid'
];

foreach ($endpoints as $name => $endpoint) {
    echo "<h2>Testing: $name</h2>";
    echo "<p><strong>URL:</strong> $base_url$endpoint</p>";
    
    // Tạo link để test trực tiếp
    echo "<p><a href='$base_url$endpoint' target='_blank'>Test $name</a></p>";
    
    echo "<hr>";
}

echo "<h2>Test bằng cURL (command line)</h2>";
echo "<pre>";
echo "# Test sensor data\n";
echo "curl -X GET '$base_url/api/sensor-data'\n\n";

echo "# Test sensor config\n";
echo "curl -X GET '$base_url/api/sensor-config'\n\n";

echo "# Test health check\n";
echo "curl -X GET '$base_url/api/health'\n\n";

echo "# Test invalid endpoint\n";
echo "curl -X GET '$base_url/api/invalid'\n\n";

echo "# Test with wrong method\n";
echo "curl -X POST '$base_url/api/sensor-data'\n";
echo "</pre>";

echo "<h2>Test bằng JavaScript (Fetch API)</h2>";
echo "<pre>";
echo "// Test sensor data\n";
echo "fetch('$base_url/api/sensor-data')\n";
echo "  .then(response => response.json())\n";
echo "  .then(data => console.log(data));\n\n";

echo "// Test với async/await\n";
echo "async function getSensorData() {\n";
echo "  try {\n";
echo "    const response = await fetch('$base_url/api/sensor-data');\n";
echo "    const data = await response.json();\n";
echo "    console.log(data);\n";
echo "  } catch (error) {\n";
echo "    console.error('Error:', error);\n";
echo "  }\n";
echo "}\n";
echo "</pre>";
?>