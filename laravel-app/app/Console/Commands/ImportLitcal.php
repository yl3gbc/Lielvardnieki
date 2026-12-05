<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportLitcal extends Command
{
    protected $signature = 'litcal:import {year}';
    protected $description = 'Importē liturģisko kalendāru no API (Vatikāna kalendārs, latīņu)';

    public function handle(): int
    {
        DB::statement('CREATE TABLE IF NOT EXISTS litcal_events (
            event_date DATE, event_key VARCHAR, name_la VARCHAR,
            grade INTEGER, grade_lcl VARCHAR, color VARCHAR,
            PRIMARY KEY (event_date, event_key))');
        DB::statement('CREATE TABLE IF NOT EXISTS litcal_translations (
            event_key VARCHAR PRIMARY KEY, name_pl VARCHAR, name_lv VARCHAR, readings_lv VARCHAR)');

        $year = (int) $this->argument('year');
        $url = "https://litcal.johnromanodorazio.com/api/dev/calendar/nation/VA/{$year}";
        $json = @file_get_contents($url);
        if ($json === false) {
            $this->error('API nav pieejams: ' . $url);
            return self::FAILURE;
        }
        $data = json_decode($json, true);
        if (!isset($data['litcal'])) {
            $this->error('Negaidīta atbilde no API');
            return self::FAILURE;
        }

        $rows = [];
        foreach ($data['litcal'] as $e) {
            $rows[] = [
                substr($e['date'], 0, 10), $e['event_key'], $e['name'],
                (int) $e['grade'], $e['grade_lcl'], implode(',', $e['color']),
            ];
        }
        $dates = array_column($rows, 0);
        DB::delete('DELETE FROM litcal_events WHERE event_date BETWEEN ? AND ?', [min($dates), max($dates)]);
        foreach ($rows as $r) {
            DB::insert('INSERT INTO litcal_events VALUES (?, ?, ?, ?, ?, ?)', $r);
        }
        $this->info(count($rows) . " ieraksti ielasīti ({$year}), no " . min($dates) . ' līdz ' . max($dates));
        return self::SUCCESS;
    }
}
