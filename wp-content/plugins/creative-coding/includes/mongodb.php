<?php
phpinfo();
function getMongoDBClient() {
    $client = new MongoDB\Client("mongodb+srv://<username>:<password>@cluster0.mongodb.net/myFirstDatabase?retryWrites=true&w=majority");
    return $client;
}

// Now you can get a MongoDB client like this:
$client = getMongoDBClient();

// And use it to select your database and collection:
$database = $client->selectDatabase('School_Database');
$collection = $database->selectCollection('Class_Schedule');
$apiKey= "wk6Ozwu2H4RGkxrQ";
?>