
<?php
require_once __DIR__ . '/../Utils/HttpClient.php';

class WikipediaService{

    public function getSummary($topic){
        $url="https://en.wikipedia.org/api/rest_v1/page/summary/".urlencode($topic);

        $headers=[
            "Accept: application/json",
            "User-Agent: RubrixQuizBuilder/1.0"
        ];

        $response=HttpClient::get($url,$headers);

        if(!$response) return "";

        $data=json_decode($response,true);
        if(!is_array($data)) return "";

        return $data["extract"] ?? "";
    }
}
?>
