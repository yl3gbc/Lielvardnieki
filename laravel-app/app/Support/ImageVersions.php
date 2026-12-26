<?php
namespace App\Support;
class ImageVersions
{
    public static function make(string $path, int $side, int $quality = 82): string
    {
        ini_set('memory_limit', '768M');
        $im = imagecreatefromstring((string) file_get_contents($path));
        if (! $im) {
            throw new \RuntimeException('Attēlu nevar nolasīt.');
        }
        $o = self::orientation($path);
        if ($o === 3) {
            $im = imagerotate($im, 180, 0);
        } elseif ($o === 6) {
            $im = imagerotate($im, -90, 0);
        } elseif ($o === 8) {
            $im = imagerotate($im, 90, 0);
        }
        $w = imagesx($im);
        $h = imagesy($im);
        $k = min(1, $side / max($w, $h));
        $out = imagecreatetruecolor(max(1, (int) round($w * $k)), max(1, (int) round($h * $k)));
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $im, 0, 0, 0, 0, imagesx($out), imagesy($out), $w, $h);
        ob_start();
        imagejpeg($out, null, $quality);
        return (string) ob_get_clean();
    }
    private static function orientation(string $path): int
    {
        $f = fopen($path, 'rb');
        $d = (string) fread($f, 65536);
        fclose($f);
        if (substr($d, 0, 2) !== "\xFF\xD8") {
            return 1;
        }
        $i = 2;
        while ($i + 4 < strlen($d) && $d[$i] === "\xFF") {
            $len = unpack('n', substr($d, $i + 2, 2))[1];
            if (ord($d[$i + 1]) === 0xE1 && substr($d, $i + 4, 6) === "Exif\0\0") {
                $t = $i + 10;
                $le = substr($d, $t, 2) === 'II';
                $s = fn (int $o) => unpack($le ? 'v' : 'n', substr($d, $t + $o, 2))[1];
                $ifd = unpack($le ? 'V' : 'N', substr($d, $t + 4, 4))[1];
                for ($k = 0, $n = $s($ifd); $k < $n; $k++) {
                    if ($s($ifd + 2 + 12 * $k) === 0x0112) {
                        return $s($ifd + 10 + 12 * $k);
                    }
                }
                return 1;
            }
            $i += 2 + $len;
        }
        return 1;
    }
}
