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

## 2026-12-20 - Kategorijas un raksti
Padarīts:
- Kategorijas (/kategorijas): saraksts, izveide, nosaukuma, virskategorijas, apraksta, secības un publicēšanas labošana; dzēšana tikai tukšām (bez rakstiem un apakškategorijām), ar apstiprinājumu.
- Raksti: jauns raksts (/raksti/jauns), kategorijas izvēle, ievada un turpinājuma teksts, sākumlapas karodziņš; saraksts ar filtru "tikai sākumlapā" (Izceltais raksts).
- Sānjosla un sākumlapas kartītes (priesteris un super admin) ved uz Rakstiem, Jauno rakstu, Izceltajiem, Kategorijām un S3 failiem.
- Izvēlnes redaktorā punktam ar veidu page parādās saite "Rediģēt rakstu".
Jāizdara:
- Rakstu dzēšana un publiskās kategoriju lapas.
- TinyMCE redaktors rakstu tekstam.
Idejas:
- Rakstu attēli no S3; rakstu versiju vēsture.

## 2026-12-21 – Liturģiskais kalendārs no oficiālā koda
- Avots: oficiālais Liturgical-Calendar/LiturgicalCalendarAPI (zars development, komits f05dccaaf4). Pilns klons `liturgical-calendar-api` projekta saknē, repozitorijā nav (.gitignore), `composer install --no-dev` izpildīts klonā.
- Serviss: compose.yaml servisa `php` komandā fonā darbojas `php -S 127.0.0.1:8001 -t /litcal-api/public` (API_BASE_PATH=/, PHP_CLI_SERVER_WORKERS=6, variables_order=EGPCS); klons iemontēts kā `/litcal-api`.
- Imports: `php artisan litcal:import {gads}` ņem datus no vietējā servisa (latīņu, CIVIL, JAN6/THURSDAY/THURSDAY) un raksta tabulās `litcal_events` un `litcal_readings`.
- Lasījumi: tikai latīņu atsauces, pilnu tekstu oficiālajos datos nav. Admin `/kalendars` rāda atsauces, priesteris ieraksta latviešu tekstu (`readings_lv`).
- Sākumlapa: zem Madonnas bloks `readings-box` rāda šodienas lasījumus (latviešu tekstu, ja ievadīts, citādi atsauces), ar ritināšanu. Kartīte "Šodien" lasījumus nerāda.
- Atlicis: nakts imports (Laravel plānotājs + `schedule:work` compose komandā), klona atjaunināšana ar update_laravel.py, Facebook tiešraide, Epifānijas/Debesbraukšanas/Corpus Christi iestatījumu saskaņošana ar priesteri.

## 2026-12-22 - Attēli un video rakstos
Padarīts:
- Redaktora rīkjosla: treknraksts, slīpraksts, pasvītrojums, attēls, video.
- Attēlu un video augšupielāde no datora uz S3 (mape MEDIA/bildes un MEDIA/video) vai esoša faila izvēle no S3 (MediaController, public/js/admin-editor.js).
- Publiskā saite /media/... pārvirza uz pagaidu S3 saiti; attēli un video rakstā nepārsniedz lapas platumu.
Jāizdara:
- PHP augšupielādes limita pārbaude lieliem video.
- Mediju bibliotēkas lapa (dzēšana, pārsaukšana).

## 2026-12-22 - Redaktora papildinājumi
Padarīts:
- Saites logā PDF izvēle no S3 vai augšupielāde no datora (PDF/Raksti), publiskā saite /pdf/...
- Poga Citāts (draudzes krāsās), teksta un fona krāsa, izvēršamie bloki, melnraksta automātiska saglabāšana (pārlūkā), priekšskatījums.
- Rakstu stili vienā failā public/css/raksts.css (redaktors un publiskā lapa).
Jāizdara:
- Mediju un PDF bibliotēkas lapa (dzēšana, pārsaukšana).

## 2026-12-22 - Foto izmēri un fonti
Padarīts:
- Foto pogas Mazs/Vidējs/Liels un Pa kreisi/Pa labi/Atsevišķi.
- Fonta un burtu izmēra izvēle; 15 brīvie fonti vietnē (public/fonts, public/css/fonti.css).
Jāizdara:
- Pievienot priestera lietotos fontus, kad būs zināmi to nosaukumi.

## 2026-12-22 - Kategoriju jaunais skats
Padarīts:
- Kategorijas kā sakļaujams koks: skaits rakstiem, meklēšana, Izvērst visu un Sakļaut visu.
- Rediģēšana vienā klikšķī (nosaukums, virskategorija, secība, publicēta, apraksts), tukšu kategoriju dzēšana ar apstiprinājumu.
- Kopīgie saraksta stili failā public/css/admin-saraksti.css.
Nākamais:
- Rakstu saraksta jaunais skats (grupas pa kategorijām, tabula ar filtriem).

## 2026-12-22 - Rakstu jaunais skats
Padarīts:
- Raksti pēc noklusējuma sakļautās grupās pa kategorijām ar skaitiem; grupā Pamatraksti ir raksti no vecās vietnes bez kategorijas.
- Meklēšana, kategorijas un statusa filtrs pārslēdz uz tabulu ar kārtošanu un 50 rakstu lappusēm.
- Ātrās darbības rindā: statusa maiņa, sākumlapa jā/nē, rediģēt, pacelt augšā; grupā + rada rakstu izvēlētajā kategorijā.
- Stili failā public/css/admin-raksti.css.
Idejas:
- Vairāku rakstu atlase un masveida darbības.

## 2026-12-26 – Atjauninājumi
- Laravel 13.x uz 140cabc (GitHub fc9e0be9).
- Kategoriju un Rakstu skati saglabāti (komits 2387f4d7).
- Liturģiskais kalendārs: oficiālais kods f05dccaaf4 -> b37c9a9c, pārkompilēts, ielasīts 2026. (553) un 2027. (559) gads.
- Atlicis: kalendāra automātiskais imports, Facebook tiešraide.
- Foto galerijas admin daļa (augšupielāde, sīktēli), super admin sistēmas lapas un pēdējās darbības. Atlicis: publiskā galerija.

## 2026-12-29
- Imidzs: yl3gbc/php-duckdb:php8.7-dev-duckdb2.1-dev100144 (PHP 8.7-dev, DuckDB 2.1.0-dev100144).
- PHP serveris tiek palaists tiesi (php -S ar Laravel server.php), jo caur artisan serve jaunais PHP atbild ar 500.
- Datu rezerve pirms mainas: ~/rezerves/duckdb-20261228-2139.tar
- Liturgiskais kalendars atjauninats uz 04f2e75ac1, ieimportets 2026 un 2027.
- PHP limiti compose.yaml: upload 100M, post 110M, atmina 256M.
- Imidzs: php8.7-dev-duckdb2.1-dev100274 (ar composer un git). Rezerve: ~/rezerves/duckdb-20261229-pirms-100274.tar
- Liturgiskais kalendars atjauninats uz bae89e7074, ieimportets 2026 un 2027.
