<?php
function checkin_url() {
    global $config;
    if (!empty($config['visitor_url'])) return $config['visitor_url'];
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[a-zA-Z0-9.-]+(?::[0-9]{1,5})?$/D', $host)) return '';
    $hostname = explode(':', $host)[0];
    if ($hostname === 'localhost' || strpos($hostname, '127.') === 0 || $hostname === '0.0.0.0') {
        $ip = '';
        if (function_exists('socket_create')) {
            $sock = @socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
            if ($sock !== false) {
                if (@socket_connect($sock, '192.0.2.1', 9)) @socket_getsockname($sock, $ip);
                socket_close($sock);
            }
        }
        if (!$ip || strpos($ip, '127.') === 0 || $ip === '0.0.0.0') {
            $ip = gethostbyname(gethostname());
        }
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) || strpos($ip, '127.') === 0 || $ip === '0.0.0.0') return '';
        $host = $ip . (strpos($host, ':') !== false ? ':' . explode(':', $host)[1] : '');
    }
    $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/tv.php'));
    if (basename($path) === 'api') $path = dirname($path);
    return $scheme . '://' . $host . rtrim($path, '/') . '/';
}
