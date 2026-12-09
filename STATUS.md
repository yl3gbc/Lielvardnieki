# STATUS: lielvardnieki.online

Atjaunojam pēc katra darba posma. Pēdējoreiz: 2026-12-05.

## Lēmumi
- Steks: Laravel (PHP 8.5) + DuckDB. Attēls no Docker Hub: `yl3gbc/ylff-php-duckdb` (PHP 8.5.13, pdo_duckdb 2.0.1.2, DuckDB 2.1 dev). Python tikai rezerves variants, ja lielo katoļu kalendāru nevar ieviest PHP.
- Saturs un sadaļas tikai pēc prāvesta apstiprinātiem norādījumiem; nekopējam no lielvardnieki.lv.
- Vecais Laravel kods ir tikai atsauce. Serveris: komandas palaiž Arnis pats.
- Faili: PDF uz S3 (Euronodes). Izvēlnes glabājas DuckDB.

## Padarīts
- Vecā Laravel 13 versija (`main`): reklāmkarogs, sānjosla, Joomla izvēļņu eksports, admin pieteikšanās (super_admin, priest), media_files/media_links.
- `wip-serveris`: foto galerijas sākums, super-admin, DuckDB savienojums, S3 konfigurācija.
- Sagatavota pāreja uz Docker Hub attēlu (PR): compose, composer.json no Packagist, DuckDB konfigurācija, `jsonb`/`lockForUpdate` labojumi. NAV vēl palaists un pārbaudīts.

## Jādara (secībā)
1. Pārbaudīt attēlu (`php -m`, `composer`) un ģenerēt `composer.lock` (`composer update`), ielikt repo.
2. Pirmā palaišana uz Docker Hub attēla (README), pārbaudīt migrācijas un vietni.
3. Izvēlnes DuckDB (PDF saites uz S3).
4. Admin paneļi: prāvesta un super-admin (pēc apstiprinātajām skicēm, bordo/krēma).
5. Raksti ar TinyMCE redaktoru.
6. Kalendāra kartīte "Šodien" sānjoslā virs Madonnas attēla (Liturgical-Calendar API, pl/la, latviešu nosaukumus ieraksta prāvests).
7. Foto galerija.
8. Pēdējā vecā SQL izmetuma pārnese (tikai vajadzīgie dati).

## Attēla pārbaude (2026-12-05)
- PHP 8.5.13, Composer 2.11.3, lietotājs www-data (uid 33), OPcache pēc noklusējuma izslēgts (compose ieslēdz ar `PHP_OPCACHE_ENABLE=1`).
- Ir: pdo_duckdb, pdo_sqlite, pdo_pgsql, pdo_mysql, mbstring, openssl, tokenizer, xml, dom, fileinfo, zip, curl, redis, pcntl.
- NAV: intl, gd, exif, bcmath. Laravel 13, laravel-duckdb un esošais kods tos neprasa. Vajadzēs gd tikai, ja serverī taisīsim galerijas sīktēlus; tad jāpievieno attēlam.
- Compose palaiž konteineru ar hosta lietotāja UID/GID (`.env` saknē), tāpēc `data/` un `laravel-app/storage` ir rakstāmi bez `chown`.

## Ideju saraksts (vēlāk)
- Pilna kalendāra lapa (tikai ja prāvests piekrīt).
- Latvijas svētku un nosacījumu pievienošana kalendāram caur admin.
- Kalendāra tulkojumu saraksts prāvesta panelī.
- Galerijas sīktēli (vajadzēs `gd` paplašinājumu attēlā, vai ģenerēt tos augšupielādes brīdī citur).
- Produkcijai: nginx + php-fpm attēls (`serversideup/php:8.5-fpm-nginx` bāze) `artisan serve` vietā.
- DuckDB rezerves kopijas (`EXPORT DATABASE`) uz S3.
- Trīs valodas: latviešu, poļu, latīņu.

## Atvērti jautājumi
- Vai attēlā ir composer un visi paplašinājumi?
- Kalendāra kods/saite no Arņa.

## 2026-12-05
- Padarīts: Docker Hub attēls, abi admin paneļi (DuckDB).
- Padarīts: kalendāra imports (litcal:import, VA 2027) un kartīte "Šodien" sānjoslā.
- Padarīts: izvēlnes datubāzē (menu:install, 231 punkts), MenuController, skati, maršruti.
- Padarīts: vienots admin rāmis (zils super adminam, bordo priesterim), logo un kauss.
- Padarīts: liturģiskā kalendāra tulkojumi (CalendarController, skats, maršruti, sānjoslas saite).
- Jāveic: publisko izvēlni pārslēgt uz menu_items (ar open_side kreisi/labi).
- Jāveic: evaņģēlija fragments citātu lodziņā zem Madonnas; sānjosla vienā ekrānā.
- Jāveic: raksti, bildes, audio, video, kategorijas; S3 PDF augšupielāde.
- Jāveic: super admina servera info un S3 mapju skaits/apjoms; sākuma statistika no DB.
- Idejas: pilna kalendāra lapa (ja priesteris vēlēsies); lasījumi no cita avota.

## 2026-12-08 – S3 faili (PDF)
Izdarīts:
- Admin sadaļa /faili (abas lomas): mapju saraksts, jaunas mapes izveide, PDF augšupielāde (vairāki faili, līdz 50 MB, privāti S3).
- S3 sakne ir mape PDF; mapju un failu nosaukumi bez garumzīmēm.
- Tukšas mapes dzēšana ar apstiprinājumu; visas darbības ieraksta admin_activity.
- Faili: FileController, routes/admin-files.php, skats admin/files.blade.php.
Atlicis:
- Sānjoslas saite uz S3 failiem abās panelēs.
- Pārbaudīt PDF augšupielādi (lūgšanas, mape PDF/lugsanas).
- Izvēlnes redaktorā izvēlēties augšupielādēto failu (s3_key).
- Publiskais ceļš /izvelnes-fails/{id} (pagaidu saite uz S3).
- Publiskā izvēlne no menu_items ar saitēm un open_side.
- Komanda menu:link-s3: PDF saskaņošana ar veco izvēlnes ceļiem.
Idejas:
- Failu pārsaukšana un pārvietošana, failu dzēšana ar apstiprinājumu.
- Meklēšana failos, PDF pirmskats.

## 2026-12-09
Padarīts:
- PDF failu izvēle izvēlnē no S3, saites atveras jaunā logā (arī ārējie dokumenti un saites).
- Izvēlnes punkti ar rakstu (Rožukronis, Rūgtās asaras) rāda raksta tekstu: /lapa/{id}.
- Admin sadaļa Raksti (/raksti): saraksts, meklēšana, kategorijas filtrs, rediģēšana, datuma "pacelt augšā", sākumlapas karodziņš un secība.
- Laravel atjaunināts līdz jaunākajam komitam (skripts scripts/update_laravel.py), darbs saglabāts GitHub.
Jāizdara:
- Skripts scripts/update_laravel.py jāizpilda katru dienu.
- Admin sānjoslā saite uz Rakstiem; saite "Rediģēt rakstu" izvēlnes redaktorā.
- Kategoriju (23) rediģēšana.
- Sākumlapa lasa rakstus pēc sort_at un secības.
- Pārējās lūgšanu PDF piesaistīt izvēlnes punktiem.
