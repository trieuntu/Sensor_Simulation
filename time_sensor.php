<?php
/**
 * Sensor Parameters API
 * 
 * RESTful API để lấy dữ liệu sensor và thông tin cấu hình
 * Endpoints:
 * - GET /api/sensor-data - Lấy dữ liệu sensor hiện tại
 * - GET /api/sensor-config - Lấy thông tin cấu hình sensor
 * - GET /api/health - Kiểm tra trạng thái API
 * 
 * @author Trieu_NTU
 * @version 1.0
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

/**
 * Class SensorAPI - Xử lý các API request cho sensor data
 */
class SensorAPI {
    
    private $config;
    private $metalsConfig;
    private $diurnalConfig;
    private $noiseConfig;
    private $units;
    
    public function __construct() {
        $this->initializeConfigurations();
        $this->handleCORS();
    }
    
    /**
     * Khởi tạo các cấu hình sensor
     */
    private function initializeConfigurations() {
        // Optimal ranges (opt_min/opt_max) and safety bounds (min/max)
        $this->config = [
            "temperature_c"       => ["opt_min"=>26,  "opt_max"=>30,  "min"=>20,  "max"=>36,  "unit"=>"°C",          "precision"=>1],
            "pH"                  => ["opt_min"=>7.5, "opt_max"=>8.5, "min"=>6.8, "max"=>9.2, "unit"=>"",            "precision"=>2],
            "dissolved_oxygen"    => ["opt_min"=>5,   "opt_max"=>7,   "min"=>2.5, "max"=>11,  "unit"=>"mg/L",        "precision"=>2],
            "ammonia_NH3"         => ["opt_min"=>0.02,"opt_max"=>0.08,"min"=>0.0, "max"=>0.3, "unit"=>"mg/L",        "precision"=>3],
            "nitrite_NO2"         => ["opt_min"=>0.1, "opt_max"=>0.9, "min"=>0.0, "max"=>5.0, "unit"=>"mg/L",        "precision"=>2],
            "nitrate_NO3"         => ["opt_min"=>1.0, "opt_max"=>8.0, "min"=>0.0, "max"=>30,  "unit"=>"mg/L",        "precision"=>1],
            "hardness"            => ["opt_min"=>20,  "opt_max"=>150, "min"=>5,   "max"=>300, "unit"=>"mg CaCO3/L",  "precision"=>0],
            "transparency_cm"     => ["opt_min"=>30,  "opt_max"=>35,  "min"=>10,  "max"=>60,  "unit"=>"cm",          "precision"=>0],
            "phosphate_PO4P"      => ["opt_min"=>0.05,"opt_max"=>0.20,"min"=>0.0, "max"=>1.0, "unit"=>"mg/L",        "precision"=>3],
            "salinity_ppt"        => ["opt_min"=>15,  "opt_max"=>25,  "min"=>0,   "max"=>35,  "unit"=>"ppt",         "precision"=>1],
            "chloride_mgL"        => ["opt_min"=>15*543,"opt_max"=>25*543,"min"=>0,"max"=>35*543,"unit"=>"mg/L","precision"=>0],
            "TSS"                 => ["opt_min"=>30,  "opt_max"=>90,  "min"=>0,   "max"=>200, "unit"=>"mg/L",        "precision"=>0],
            "COD"                 => ["opt_min"=>5,   "opt_max"=>18,  "min"=>0,   "max"=>60,  "unit"=>"mg/L",        "precision"=>1],
        ];

        // Heavy metals (most in µg/L; Fe in mg/L)
        $this->metalsConfig = [
            "iron_Fe_mgL"     => ["opt_min"=>0.05, "opt_max"=>0.8,  "min"=>0.0,  "max"=>1.0,  "unit"=>"mg/L",  "precision"=>2],
            "cadmium_Cd_ugL"  => ["opt_min"=>0.5,  "opt_max"=>8.0,  "min"=>0.0,  "max"=>10.0, "unit"=>"µg/L",  "precision"=>1],
            "chromium_Cr_ugL" => ["opt_min"=>5,    "opt_max"=>80,   "min"=>0.0,  "max"=>100,  "unit"=>"µg/L",  "precision"=>0],
            "copper_Cu_ugL"   => ["opt_min"=>2,    "opt_max"=>20,   "min"=>0.0,  "max"=>25,   "unit"=>"µg/L",  "precision"=>0],
            "lead_Pb_ugL"     => ["opt_min"=>5,    "opt_max"=>80,   "min"=>0.0,  "max"=>100,  "unit"=>"µg/L",  "precision"=>0],
            "mercury_Hg_ugL"  => ["opt_min"=>0.01, "opt_max"=>0.08, "min"=>0.0,  "max"=>0.1,  "unit"=>"µg/L",  "precision"=>3],
            "zinc_Zn_ugL"     => ["opt_min"=>5,    "opt_max"=>80,   "min"=>0.0,  "max"=>100,  "unit"=>"µg/L",  "precision"=>0],
        ];

        // Diurnal (day–night) amplitudes & peaks
        $this->diurnalConfig = [
            "temperature_c"   => ["amp"=>1.0,  "peak_hour"=>15], // nóng nhất xế chiều
            "pH"              => ["amp"=>0.3,  "peak_hour"=>14], // pH cao buổi chiều
            "dissolved_oxygen"=> ["amp"=>1.5,  "peak_hour"=>17], // DO cao chiều–tối
            "transparency_cm" => ["amp"=>2.0,  "peak_hour"=>12], // độ trong biến đổi nhẹ
        ];

        // Noise (small) per metric for one-shot reading
        $this->noiseConfig = [
            "ammonia_NH3"    => 0.02,
            "nitrite_NO2"    => 0.2,
            "nitrate_NO3"    => 2.0,
            "phosphate_PO4P" => 0.05,
            "hardness"       => 20.0,
            "salinity_ppt"   => 0.8,
            "TSS"            => 10.0,
            "COD"            => 3.0,
            // metals
            "iron_Fe_mgL"     => 0.10,
            "cadmium_Cd_ugL"  => 1.0,
            "chromium_Cr_ugL" => 10.0,
            "copper_Cu_ugL"   => 2.0,
            "lead_Pb_ugL"     => 5.0,
            "mercury_Hg_ugL"  => 0.01,
            "zinc_Zn_ugL"     => 5.0,
        ];

        $this->units = [
            "temperature_c"=>"°C","pH"=>"","dissolved_oxygen"=>"mg/L","ammonia_NH3"=>"mg/L",
            "nitrite_NO2"=>"mg/L","nitrate_NO3"=>"mg/L","hardness"=>"mg CaCO3/L","transparency_cm"=>"cm",
            "phosphate_PO4P"=>"mg/L","salinity_ppt"=>"ppt","chloride_mgL"=>"mg/L","TSS"=>"mg/L","COD"=>"mg/L",
            "iron_Fe_mgL"=>"mg/L","cadmium_Cd_ugL"=>"µg/L","chromium_Cr_ugL"=>"µg/L","copper_Cu_ugL"=>"µg/L",
            "lead_Pb_ugL"=>"µg/L","mercury_Hg_ugL"=>"µg/L","zinc_Zn_ugL"=>"µg/L"
        ];
    }

    /**
     * Xử lý CORS headers
     */
    private function handleCORS() {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        // Handle preflight OPTIONS request
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }

    /* ---------------- Helper Functions ---------------- */
    private function randFloat(float $min, float $max): float {
        return $min + (mt_rand() / mt_getrandmax()) * ($max - $min);
    }
    
    private function clamp(float $v, float $min, float $max): float {
        return max($min, min($max, $v));
    }
    
    private function roundn(float $v, int $n): float { 
        return round($v, $n); 
    }

    /**
     * Tạo response JSON với format chuẩn
     */
    private function jsonResponse($data, $status = 200, $message = 'Success') {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        
        $response = [
            'status' => $status,
            'message' => $message,
            'data' => $data,
            'timestamp' => (new DateTimeImmutable())->format(DateTimeInterface::ATOM)
        ];
        
        echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }

    /**
     * Tạo error response
     */
    private function errorResponse($message, $status = 400, $details = null) {
        $data = ['error' => $message];
        if ($details) {
            $data['details'] = $details;
        }
        $this->jsonResponse($data, $status, 'Error');
    }

    /**
     * Tạo dữ liệu sensor ngẫu nhiên
     */
    public function generateSensorData() {
        $now = new DateTimeImmutable();
        $hour = (int)$now->format('G'); // 0..23

        // 1) Start from a center inside optimal range (midpoint)
        $center = [];
        foreach ($this->config as $k => $c) {
            if ($k === "chloride_mgL") continue; // sẽ suy ra từ salinity
            $center[$k] = ($c["opt_min"] + $c["opt_max"]) / 2.0;
        }
        foreach ($this->metalsConfig as $k => $c) {
            $center[$k] = ($c["opt_min"] + $c["opt_max"]) / 2.0;
        }

        // 2) Apply diurnal to selected metrics (sin by current hour) + tiny wiggle
        $reading = [];
        foreach (["temperature_c","pH","dissolved_oxygen","transparency_cm"] as $key) {
            $c = $this->config[$key];
            $amp  = $this->diurnalConfig[$key]["amp"];
            $peak = $this->diurnalConfig[$key]["peak_hour"];

            $angle = 2.0 * M_PI * (($hour - $peak) / 24.0);
            $sin_component = -sin($angle);            // peak at peak_hour
            $wiggle = $this->randFloat(-0.05, 0.05);        // nhiễu rất nhỏ

            $val = $center[$key] + $amp * $sin_component + $wiggle;
            $val = $this->clamp($val, $c["min"], $c["max"]);
            $reading[$key] = $this->roundn($val, $c["precision"]);
        }

        // 3) Other metrics: random within optimal + small noise; clamp to safety
        foreach (["ammonia_NH3","nitrite_NO2","nitrate_NO3","phosphate_PO4P","hardness","salinity_ppt","TSS","COD"] as $key) {
            $c = $this->config[$key];
            $val = $this->randFloat($c["opt_min"], $c["opt_max"]);
            $val += $this->randFloat(-$this->noiseConfig[$key], $this->noiseConfig[$key]);
            $val = $this->clamp($val, $c["min"], $c["max"]);
            $reading[$key] = $this->roundn($val, $c["precision"]);
        }

        // 4) Derive chloride from salinity
        $reading["chloride_mgL"] = $this->roundn($reading["salinity_ppt"] * 543.0, $this->config["chloride_mgL"]["precision"]);

        // 5) Heavy metals: random within optimal + small noise; clamp
        foreach ($this->metalsConfig as $key => $c) {
            $val = $this->randFloat($c["opt_min"], $c["opt_max"]);
            $delta = $this->noiseConfig[$key];
            $val += $this->randFloat(-$delta, $delta);
            $val = $this->clamp($val, $c["min"], $c["max"]);
            $reading[$key] = $this->roundn($val, $c["precision"]);
        }

        return [
            "sensor_parameters" => $reading,
            "units" => $this->units,
            "reading_time" => $now->format(DateTimeInterface::ATOM)
        ];
    }

    /**
     * API Route Handler
     */
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $fullUri = $_SERVER['REQUEST_URI'];
        
        // Route handling
        if ($method !== 'GET') {
            $this->errorResponse('Method not allowed. Only GET requests are supported.', 405);
        }

        // Simple routing based on URI content
        if (strpos($fullUri, 'sensor-data') !== false || $fullUri === $_SERVER['SCRIPT_NAME'] || $fullUri === '/') {
            $this->getSensorData();
        } elseif (strpos($fullUri, 'sensor-config') !== false) {
            $this->getSensorConfig();
        } elseif (strpos($fullUri, 'health') !== false) {
            $this->getHealthStatus();
        } else {
            $this->errorResponse('Endpoint not found', 404, [
                'requested_uri' => $fullUri,
                'script_name' => $_SERVER['SCRIPT_NAME'],
                'available_endpoints' => [
                    'GET /sensor_params/time_sensor.php/api/sensor-data' => 'Lấy dữ liệu sensor hiện tại',
                    'GET /sensor_params/time_sensor.php/api/sensor-config' => 'Lấy thông tin cấu hình sensor',
                    'GET /sensor_params/time_sensor.php/api/health' => 'Kiểm tra trạng thái API'
                ]
            ]);
        }
    }

    /**
     * GET /api/sensor-data - Lấy dữ liệu sensor hiện tại
     */
    private function getSensorData() {
        try {
            $data = $this->generateSensorData();
            $this->jsonResponse($data, 200, 'Sensor data retrieved successfully');
        } catch (Exception $e) {
            $this->errorResponse('Failed to generate sensor data', 500, $e->getMessage());
        }
    }

    /**
     * GET /api/sensor-config - Lấy thông tin cấu hình sensor
     */
    private function getSensorConfig() {
        $configData = [
            'basic_parameters' => $this->config,
            'heavy_metals' => $this->metalsConfig,
            'diurnal_variations' => $this->diurnalConfig,
            'noise_levels' => $this->noiseConfig,
            'units' => $this->units
        ];
        
        $this->jsonResponse($configData, 200, 'Sensor configuration retrieved successfully');
    }

    /**
     * GET /api/health - Kiểm tra trạng thái API
     */
    private function getHealthStatus() {
        $healthData = [
            'status' => 'healthy',
            'version' => '1.0',
            'timezone' => date_default_timezone_get(),
            'server_time' => (new DateTimeImmutable())->format(DateTimeInterface::ATOM),
            'php_version' => PHP_VERSION,
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true)
        ];
        
        $this->jsonResponse($healthData, 200, 'API is healthy');
    }
}

// Initialize and handle the request
try {
    $api = new SensorAPI();
    $api->handleRequest();
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 500,
        'message' => 'Internal Server Error',
        'error' => $e->getMessage(),
        'timestamp' => (new DateTimeImmutable())->format(DateTimeInterface::ATOM)
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>
