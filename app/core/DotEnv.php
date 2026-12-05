<?php
class DotEnv {
    public static function load($path) {
        if (!file_exists($path)) {
            return false;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Lewati baris kosong atau baris komentar (#)
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            // Pisahkan key dan value berdasarkan tanda '='
            if (strpos($line, '=') !== false) {
                list($key, $val) = explode('=', $line, 2);
                $key = trim($key);
                $val = trim($val);

                // Hapus tanda kutip jika value diapit kutip ganda atau tunggal
                if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                    (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
                    $val = substr($val, 1, -1);
                }

                // Daftarkan ke getenv(), $_ENV, dan $_SERVER
                putenv(sprintf('%s=%s', $key, $val));
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
            }
        }
        return true;
    }
}
