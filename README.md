# Sensor Parameters API

API RESTful để lấy dữ liệu sensor và thông tin cấu hình các thông số chất lượng nước.

## Tổng quan

API này cung cấp dữ liệu mô phỏng các thông số chất lượng nước từ sensor, bao gồm:
- Các thông số cơ bản (nhiệt độ, pH, oxy hòa tan, v.v.)
- Kim loại nặng (Fe, Cd, Cr, Cu, Pb, Hg, Zn)
- Biến động theo thời gian trong ngày
- Thông tin cấu hình sensor

## API Endpoints

### 1. Lấy dữ liệu sensor hiện tại
```
GET /api/sensor-data
```

**Response:**
```json
{
  "status": 200,
  "message": "Sensor data retrieved successfully",
  "data": {
    "sensor_parameters": {
      "temperature_c": 28.2,
      "pH": 8.1,
      "dissolved_oxygen": 6.3,
      "ammonia_NH3": 0.045
    },
    "units": {
      "temperature_c": "°C",
      "pH": "",
      "dissolved_oxygen": "mg/L"
    },
    "reading_time": "2025-09-12T14:30:00+07:00"
  },
  "timestamp": "2025-09-12T14:30:00+07:00"
}
```

### 2. Lấy thông tin cấu hình sensor
```
GET /api/sensor-config
```

**Response:**
```json
{
  "status": 200,
  "message": "Sensor configuration retrieved successfully",
  "data": {
    "basic_parameters": {
      "temperature_c": {
        "opt_min": 26,
        "opt_max": 30,
        "min": 20,
        "max": 36,
        "unit": "°C",
        "precision": 1
      }
    },
    "heavy_metals": {},
    "diurnal_variations": {},
    "noise_levels": {},
    "units": {}
  },
  "timestamp": "2025-09-12T14:30:00+07:00"
}
```

### 3. Kiểm tra trạng thái API
```
GET /api/health
```

**Response:**
```json
{
  "status": 200,
  "message": "API is healthy",
  "data": {
    "status": "healthy",
    "version": "1.0",
    "timezone": "Asia/Ho_Chi_Minh",
    "server_time": "2025-09-12T14:30:00+07:00",
    "php_version": "8.0.0",
    "memory_usage": 2097152,
    "peak_memory": 2097152
  },
  "timestamp": "2025-09-12T14:30:00+07:00"
}
```

## Cách sử dụng

### JavaScript (Fetch API)
```javascript
// Lấy dữ liệu sensor
async function getSensorData() {
  try {
    const response = await fetch('/api/sensor-data');
    const data = await response.json();
    
    if (data.status === 200) {
      console.log('Sensor data:', data.data.sensor_parameters);
    } else {
      console.error('Error:', data.message);
    }
  } catch (error) {
    console.error('Network error:', error);
  }
}

getSensorData();
```

### PHP (cURL)
```php
function getSensorData($apiUrl) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl . '/api/sensor-data');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        return json_decode($response, true);
    } else {
        throw new Exception("API Error: HTTP $httpCode");
    }
}

try {
    $data = getSensorData('http://localhost/sensor_params/time_sensor.php');
    print_r($data['data']['sensor_parameters']);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

### Python (requests)
```python
import requests
import json

def get_sensor_data(api_url):
    try:
        response = requests.get(f"{api_url}/api/sensor-data")
        response.raise_for_status()
        
        data = response.json()
        if data['status'] == 200:
            return data['data']['sensor_parameters']
        else:
            raise Exception(f"API Error: {data['message']}")
    except requests.exceptions.RequestException as e:
        raise Exception(f"Network Error: {e}")

try:
    sensor_data = get_sensor_data('http://localhost/sensor_params/time_sensor.php')
    print(json.dumps(sensor_data, indent=2))
except Exception as e:
    print(f"Error: {e}")
```

### cURL Command Line
```bash
curl -X GET "http://localhost/sensor_params/time_sensor.php/api/sensor-data" \
     -H "Accept: application/json"

curl -X GET "http://localhost/sensor_params/time_sensor.php/api/sensor-config" \
     -H "Accept: application/json"

curl -X GET "http://localhost/sensor_params/time_sensor.php/api/health" \
     -H "Accept: application/json"
```

## Thông số được mô phỏng

### Thông số cơ bản
- **temperature_c**: Nhiệt độ (°C)
- **pH**: Độ pH
- **dissolved_oxygen**: Oxy hòa tan (mg/L)
- **ammonia_NH3**: Amoniac (mg/L)
- **nitrite_NO2**: Nitrite (mg/L)
- **nitrate_NO3**: Nitrate (mg/L)
- **hardness**: Độ cứng (mg CaCO3/L)
- **transparency_cm**: Độ trong (cm)
- **phosphate_PO4P**: Phosphate (mg/L)
- **salinity_ppt**: Độ mặn (ppt)
- **chloride_mgL**: Chloride (mg/L)
- **TSS**: Chất rắn lơ lửng (mg/L)
- **COD**: COD (mg/L)

### Kim loại nặng
- **iron_Fe_mgL**: Sắt (mg/L)
- **cadmium_Cd_ugL**: Cadmium (µg/L)
- **chromium_Cr_ugL**: Chromium (µg/L)
- **copper_Cu_ugL**: Đồng (µg/L)
- **lead_Pb_ugL**: Chì (µg/L)
- **mercury_Hg_ugL**: Thủy ngân (µg/L)
- **zinc_Zn_ugL**: Kẽm (µg/L)

## Tính năng bảo mật

- **CORS Support**: Hỗ trợ cross-origin requests
- **Method Validation**: Chỉ chấp nhận GET requests
- **Error Handling**: Xử lý lỗi có cấu trúc
- **Input Validation**: Kiểm tra đầu vào


## Tùy chỉnh

Để thay đổi cấu hình sensor, chỉnh sửa các mảng trong constructor của class `SensorAPI`:

```php
$this->config = [
    "temperature_c" => [
        "opt_min" => 26,
        "opt_max" => 30,
        "min" => 20,
        "max" => 36,
        "unit" => "°C",
        "precision" => 1
    ]
];
```

## Testing

Sử dụng file `test_api.php` được cung cấp để test API hoặc access trực tiếp các URL:

- `http://localhost/sensor_params/time_sensor.php/api/sensor-data`
- `http://localhost/sensor_params/time_sensor.php/api/sensor-config` 
- `http://localhost/sensor_params/time_sensor.php/api/health`

## Lưu ý

1. **Timezone**: API sử dụng timezone `Asia/Ho_Chi_Minh`
2. **Data Simulation**: Dữ liệu được tạo mô phỏng với biến động theo thời gian
3. **No Authentication**: API hiện tại không có authentication
4. **CORS Enabled**: Có thể gọi từ bất kỳ domain nào

## Đóng góp

Để đóng góp vào project:
1. Fork repository
2. Tạo feature branch
3. Commit changes
4. Submit pull request

## License

MIT License - xem file LICENSE để biết thêm chi tiết.