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

        DB::statement('CREATE TABLE IF NOT EXISTS litcal_readings (event_date DATE, event_key VARCHAR, readings VARCHAR, PRIMARY KEY (event_date, event_key))');
        $lab = ['first_reading' => 'Lectio I', 'responsorial_psalm' => 'Psalmus', 'second_reading' => 'Lectio II', 'gospel_acclamation' => 'Alleluia', 'gospel' => 'Evangelium'];
        $flat = function ($v, $p = '') use (&$flat, $lab) {
            if (! is_array($v)) { return $v === null || $v === '' ? [] : [$p . $v]; }
            $o = [];
            foreach ($v as $k => $x) { $o = array_merge($o, $flat($x, $p . ($lab[$k] ?? $k) . (is_array($x) ? ' – ' : ': '))); }
            return $o;
        };
        $year = (int) $this->argument('year');
        $url = "http://127.0.0.1:8001/calendar/{$year}?locale=la&year_type=CIVIL&epiphany=JAN6&ascension=THURSDAY&corpus_christi=THURSDAY&return_type=JSON";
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
        $rd = [];
        foreach ($data['litcal'] as $e) {
            $t = implode(' | ', $flat($e['readings'] ?? []));
            if ($t !== '') { $rd[] = [substr($e['date'], 0, 10), $e['event_key'], $t]; }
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
        DB::delete('DELETE FROM litcal_readings WHERE event_date BETWEEN ? AND ?', [min($dates), max($dates)]);
        foreach ($rd as $r) {
            DB::insert('INSERT INTO litcal_readings VALUES (?, ?, ?)', $r);
        }
        $this->info(count($rows) . " ieraksti ielasīti ({$year}), no " . min($dates) . ' līdz ' . max($dates));
        return self::SUCCESS;
    }
}
