<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;

class CrawlWebsite extends Command
{
    protected $signature = 'crawl:website';

    protected $description = 'Crawl data from a specified website';

    public $flights = [];

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $client = HttpClient::create();
        $browser = new HttpBrowser($client);
        $url = 'https://www.beirutairport.gov.lb/_flight.php?lang=en'; // Replace with the URL of the website you want to crawl
        $crawler = $browser->request('GET', $url);
        // Extract flight information from the table
        $flights = [];
        $crawler->filter('table.flight_table tbody tr')->each(function (Crawler $node) {
            $flight = [
                // 'airline' => $node->filter('td')->eq(0)->filter('img')->attr('title'),
                'time' => $node->filter('td')->eq(1)->text(),
                'flight_no' => $node->filter('td')->eq(2)->text(),
                'from' => $node->filter('td')->eq(3)->text(),
                'country' => $node->filter('td')->eq(4)->text(),
                'via' => $node->filter('td')->eq(5)->text(),
                'belt' => $node->filter('td')->eq(6)->text(),
                'status' => $node->filter('td')->eq(7)->text(),
                'real' => $node->filter('td')->eq(8)->text(),
            ];
            array_push($this->flights, $flight);
        });
        // Convert the flights array to JSON
        dd($this->flights);
    }
}
