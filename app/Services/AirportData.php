<?php

namespace App\Services;
use GuzzleHttp\Client;
use Log;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Cache;

Class AirportData 
{

    public $flights = [];

    public function getData()
    {
        // Cache key for storing the flight data
        $cacheKey = 'beirut_airport_flights';
    
        // Attempt to retrieve the data from cache
        $flights = Cache::get($cacheKey);
    
        // If the cache is empty, fetch the data and store it in cache
        if (!$flights) {
            $client = HttpClient::create();
            $browser = new HttpBrowser($client);
    
            $arrivalUrl = 'https://www.beirutairport.gov.lb/_flight.php?action=&srch=&type=arivl&lang=en';
            $departureUrl = 'https://www.beirutairport.gov.lb/_flight.php?action=&srch=&type=dprtr&lang=en';
    
            $arrivalFlights = $this->crawlFlights($browser, $arrivalUrl, 'Arrival');
            $departureFlights = $this->crawlFlights($browser, $departureUrl, 'Departure');
    
            // Merge the arrival and departure flights
            $flights = array_merge($arrivalFlights, $departureFlights);
    
            // Store the flights data in cache for 15 minutes
            Cache::put($cacheKey, $flights, now()->addMinutes(15));
        }

        // Convert the $flights array to CSV format and return it
        return $this->convertToCsv($flights);
    }

    private function crawlFlights(HttpBrowser $browser, $url, $type)
    {
        $crawler = $browser->request('GET', $url);
    
        $flights = [];
        $crawler->filter('table.flight_table tbody tr')->each(function (Crawler $node) use (&$flights, $type) {
            $flight = [
                'type' => $type,
                'time' => $node->filter('td')->eq(1)->text(),
                'flight_no' => $node->filter('td')->eq(2)->text(),
                'from_or_to' => $node->filter('td')->eq(3)->text(),
                'country' => $node->filter('td')->eq(4)->text(),
                'via' => $node->filter('td')->eq(5)->text(),
                'belt' => $node->filter('td')->eq(6)->text(),
                'status' => $node->filter('td')->eq(7)->text(),
                'real' => $node->filter('td')->eq(8)->text(),
            ];
            array_push($flights, $flight);
        });
    
        return $flights;
    }

    private function convertToCsv($data)
    {
        // Open a memory stream to hold the CSV data
        $output = fopen('php://temp', 'r+');

        // Add the CSV headers (assuming the keys of the first item represent all keys)
        if (!empty($data)) {
            fputcsv($output, array_keys($data[0]));
        }

        // Add the flight data rows
        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        // Rewind the memory stream to the beginning
        rewind($output);

        // Fetch the contents of the memory stream and store it in a variable
        $csv = stream_get_contents($output);

        // Close the memory stream
        fclose($output);


        Log::info($csv);
        
        // Return the CSV data as a string
        return $csv;
    }
}