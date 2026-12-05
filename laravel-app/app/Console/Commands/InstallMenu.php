<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class InstallMenu extends Command
{
    protected $signature = 'menu:install';
    protected $description = 'Izveido izvēlņu tabulas un pārkopē esošos punktus no joomla_menus';
    public function handle(): int
    {
        $db = DB::connection('duckdb');
        $db->statement("CREATE TABLE IF NOT EXISTS menus (
            menu_key VARCHAR PRIMARY KEY,
            title VARCHAR NOT NULL,
            created_at TIMESTAMP
        )");
        $now = now()->toDateTimeString();
        foreach (['main' => 'Galvenā izvēlne', 'media' => 'Multimediju izvēlne'] as $key => $title) {
            if (! $db->table('menus')->where('menu_key', $key)->exists()) {
                $db->table('menus')->insert(['menu_key' => $key, 'title' => $title, 'created_at' => $now]);
                $this->info("Izvēlne {$key} pievienota.");
            }
        }
        $db->statement('CREATE SEQUENCE IF NOT EXISTS menu_items_seq START 1000');
        $db->statement("CREATE TABLE IF NOT EXISTS menu_items (
            id BIGINT PRIMARY KEY DEFAULT nextval('menu_items_seq'),
            menu VARCHAR NOT NULL,
            parent_id BIGINT,
            title VARCHAR NOT NULL,
            kind VARCHAR NOT NULL,
            url VARCHAR,
            s3_key VARCHAR,
            legacy_path VARCHAR,
            sort_order INTEGER NOT NULL DEFAULT 0,
            is_visible BOOLEAN NOT NULL DEFAULT true,
            icon VARCHAR,
            open_side VARCHAR DEFAULT 'auto',
            created_at TIMESTAMP,
            updated_at TIMESTAMP
        )");
        $db->statement('CREATE SEQUENCE IF NOT EXISTS admin_activity_seq START 1');
        $db->statement("CREATE TABLE IF NOT EXISTS admin_activity (
            id BIGINT PRIMARY KEY DEFAULT nextval('admin_activity_seq'),
            user_id BIGINT,
            user_name VARCHAR,
            action VARCHAR NOT NULL,
            details VARCHAR,
            created_at TIMESTAMP
        )");
        $this->info('Tabulas menu_items, menus un admin_activity ir gatavas.');
        $existing = $db->table('menu_items')->count();
        if ($existing > 0) {
            $this->info("menu_items jau satur {$existing} ierakstus, kopēšana netiek veikta.");
            return self::SUCCESS;
        }
        $rows = $db->select(
            "SELECT joomla_id, menutype, parent_id, level, lft, title, link
             FROM joomla_menus
             WHERE published = 1 AND access = 1 AND menutype IN ('mainmenu', 'multimedijas')
             ORDER BY level, lft"
        );
        if (count($rows) === 0) {
            $this->warn('joomla_menus nav atbilstošu ierakstu.');
            return self::FAILURE;
        }
        $parents = [];
        foreach ($rows as $r) {
            $parents[(int) $r->parent_id] = true;
        }
        $known = [1 => true];
        $insert = [];
        foreach ($rows as $r) {
            $id = (int) $r->joomla_id;
            $parent = (int) $r->parent_id;
            if (! isset($known[$parent])) {
                continue;
            }
            $known[$id] = true;
            $link = trim((string) $r->link);
            $url = null;
            $legacy = null;
            if (isset($parents[$id])) {
                $kind = 'heading';
            } elseif (str_ends_with(strtolower($link), '.pdf')) {
                $kind = 'pdf';
                $legacy = ltrim($link, '/');
            } elseif (preg_match('#^https?://#i', $link)) {
                $kind = 'external';
                $url = $link;
            } elseif (str_contains($link, 'com_datsogallery')) {
                $kind = 'route';
                $url = 'public.galleries.index';
            } else {
                $kind = 'page';
            }
            $insert[] = [
                'id' => $id,
                'menu' => $r->menutype === 'mainmenu' ? 'main' : 'media',
                'parent_id' => $parent === 1 ? null : $parent,
                'title' => trim((string) $r->title),
                'kind' => $kind,
                'url' => $url,
                's3_key' => null,
                'legacy_path' => $legacy,
                'sort_order' => (int) $r->lft,
                'is_visible' => true,
                'icon' => null,
                'open_side' => 'auto',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        $db->transaction(function () use ($db, $insert) {
            foreach (array_chunk($insert, 50) as $chunk) {
                $db->table('menu_items')->insert($chunk);
            }
        });
        $this->info('Pārkopēti punkti: '.count($insert));
        foreach ($db->select('SELECT menu, kind, count(*) AS n FROM menu_items GROUP BY menu, kind ORDER BY menu, kind') as $s) {
            $this->line("  {$s->menu} / {$s->kind}: {$s->n}");
        }
        return self::SUCCESS;
    }
}
