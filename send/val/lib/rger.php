<?php
$queryString = http_build_query([
  'access_key' => '47495489aff1016ee8761073a212d9af',
  'query' => 'list of emails',
]);

$ch = curl_init(sprintf('%s?%s', 'https://api.serpstack.com/search', $queryString));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$json = curl_exec($ch);
curl_close($ch);

$api_result = json_decode($json, true);

echo "Total results: ", $api_result['search_information']['total_results'], PHP_EOL;

foreach ($api_result['organic_results'] as $number => $result) {
  echo "{$number}. {$result['title']}", PHP_EOL;
}
?>