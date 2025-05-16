<?php

namespace Src\Utils;

use DateTime;
use Throwable;

require_once __DIR__ . '/functions.php';

class ErrorHandler
{
    private static string $log_path = 'error.log'; // Giá trị mặc định

    public static function getLogPath(): string
    {
        return self::$log_path;
    }

    public static function setLogPath(string $path): void
    {
        self::$log_path = $path;
    }

    public static function handle_exception(Throwable $error): void
    {
        http_response_code(500); // Thiết lập mã trạng thái HTTP 500 (Lỗi máy chủ nội bộ)
        header("Content-Type: application/json; charset=UTF-8");
        $error_data = [
            'status' => 'error',
            'error' => [
                'code' => $error->getCode(),
                'message' => $error->getMessage(),
                'file' => $error->getFile(),
                'line' => $error->getLine(),
                "stackTrace" => $error->getTraceAsString(),
                'timestamp' => (new DateTime())->format('Y-m-d H:i:s')
            ]
        ];

        // Hiện JSON ra client
        echo setUnescapedAndPrettyJsonFlags($error_data);

        // Ghi log vào file
        self::log_to_file($error_data['error']);
    }

    private static function log_to_file(array $error): void
    {
        $log_dir = dirname(__DIR__, 2) . '/logs';
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0777, true); // Tạo folder nếu chưa có
        }

        $log_file = "$log_dir/" . self::$log_path;
        $log_entry = "[" . $error['timestamp'] . "] "
            . "Error: {$error['message']} "
            . "(Code: {$error['code']}) in {$error['file']} on line {$error['line']}\n";

        file_put_contents($log_file, $log_entry, FILE_APPEND);
    }
}
