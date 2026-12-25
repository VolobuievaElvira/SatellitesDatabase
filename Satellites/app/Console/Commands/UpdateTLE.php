<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;


#[Signature('update-tle')]
#[Description('Command description')]
class UpdateTLE extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $satellites = DB::table('Satellites')
            ->pluck('ID', 'NORAD');

        $response = Http::timeout(120)
            -> get('https://celestrak.org/NORAD/elements/gp.php?GROUP=active&FORMAT=JSON');
            // -> get('http://localhost/active.json');

        if (!$response->successful()) {
            $this->error('Request failed. HTTP status: ' . $response->status());
            return self::FAILURE;
        }

        $data = $response->json();

        if (!is_array($data)) {
            $this->error('Invalid response data.');
            return self::FAILURE;
        }

        foreach ($data as $item) {
            $norad = $item['NORAD_CAT_ID'] ?? null;
            if (!$norad || !isset($satellites[$norad])) {
                continue;
            }

            $satelliteID = $satellites[$norad];
            $date = Carbon::parse($item['EPOCH'])
            ->format('Y-m-d H:i:s');

            $exists = DB::connection('mysql_admin')
                ->table('TLE')
                ->where('SatelliteID', $satelliteID)
                ->where('Date', $date)
                ->exists();

            if ($exists) {
                continue;
            }

            $record = [
                'SatelliteID' => $satelliteID,
                'Date' => $date,
                'Inclination' => $item['INCLINATION'] ?? null,
                'RAAN' => $item['RA_OF_ASC_NODE'] ?? null,
                'Eccentricity' => $item['ECCENTRICITY'] ?? null,
                'ArgumentOfPerigee' => $item['ARG_OF_PERICENTER'] ?? null,
                'MeanAnomaly' => $item['MEAN_ANOMALY'] ?? null,
                'MeanMotion' => $item['MEAN_MOTION'] ?? null,
                'RevolutionNumber' => $item['REV_AT_EPOCH'] ?? null,
            ];

            DB::connection('mysql_admin')
                ->table('TLE')
                ->insert($record);
        }

        return self::SUCCESS;
    }
}