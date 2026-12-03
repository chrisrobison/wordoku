#!/usr/bin/php
<?php
// Offline helper: fetches word definitions from the WordsAPI (RapidAPI).
// The API key must be supplied via the environment, e.g.:
//   RAPIDAPI_KEY=your_key php getdefs.php
$apiKey = getenv('RAPIDAPI_KEY');
if (!$apiKey) {
    fwrite(STDERR, "RAPIDAPI_KEY environment variable is not set.\n");
    exit(1);
}
$words = array_map('trim', file("9plus.txt"));
print_r($words);

$cnt = count($words);

$out = array();
for ($i=0; $i<$cnt; $i++) {
    $word = $words[$i];

    $url = "https://wordsapiv1.p.rapidapi.com/words/" . rawurlencode($word) . "/definitions";
    $result = shell_exec('curl --request GET --url ' . escapeshellarg($url)
        . ' --header ' . escapeshellarg('x-rapidapi-host: wordsapiv1.p.rapidapi.com')
        . ' --header ' . escapeshellarg('x-rapidapi-key: ' . $apiKey));

    $obj = json_decode($result);
    $out[$word] = $obj->definitions;
}

$json = json_encode($out);
file_put_contents("9plus-def.json", $json);
print_r($json);

?>
