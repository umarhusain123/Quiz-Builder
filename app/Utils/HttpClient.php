
<?php
require_once __DIR__ . '/Logger.php';
class HttpClient{
    public static function get($url,$headers=[]){
        if(!function_exists('curl_init')) return false;

        $ch=curl_init($url);

        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        curl_setopt($ch,CURLOPT_HTTPHEADER,$headers);
        curl_setopt($ch,CURLOPT_TIMEOUT,15);

        $response=curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($response === false) {
            Logger::error('HTTP GET failed', [
                'url' => $url,
                'httpCode' => $httpCode,
                'curlError' => $curlError,
            ]);
            return false;
        }

        if ($httpCode >= 400) {
            Logger::warn('HTTP GET non-2xx', [
                'url' => $url,
                'httpCode' => $httpCode,
                'snippet' => substr((string) $response, 0, 500),
            ]);
        }

        return $response;
    }

    public static function post($url,$data,$headers){
        if(!function_exists('curl_init')) return false;

        $ch=curl_init($url);

        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
        curl_setopt($ch,CURLOPT_POST,true);
        curl_setopt($ch,CURLOPT_HTTPHEADER,$headers);
        curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));

        curl_setopt($ch,CURLOPT_TIMEOUT,30);

        $response=curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($response === false) {
            Logger::error('HTTP POST failed', [
                'url' => $url,
                'httpCode' => $httpCode,
                'curlError' => $curlError,
            ]);
            return false;
        }

        if ($httpCode >= 400) {
            Logger::warn('HTTP POST non-2xx', [
                'url' => $url,
                'httpCode' => $httpCode,
                'snippet' => substr((string) $response, 0, 500),
            ]);
        }

        return $response;
    }
}
?>
