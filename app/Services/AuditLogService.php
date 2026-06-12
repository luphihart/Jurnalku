<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    /**
     * Mencatat aktivitas ke tabel audit_logs.
     *
     * @param string $aktivitas Deskripsi aktivitas
     * @param array|null $payload Payload data (sebelum/sesudah perubahan)
     * @param int|null $userId ID pengguna (jika tidak sedang login)
     */
    public static function log(string $aktivitas, ?array $payload = null, ?int $userId = null): void
    {
        $user = Auth::user();
        $uid = $userId ?? ($user ? $user->id : null);
        $role = $user ? $user->role : 'system';

        // Dapatkan User Agent dan deteksi OS serta Browser
        $userAgent = Request::header('User-Agent', '');
        $os = self::getOS($userAgent);
        $browser = self::getBrowser($userAgent);

        AuditLog::create([
            'user_id' => $uid,
            'role' => $role,
            'aktivitas' => $aktivitas,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'user_agent' => substr($userAgent, 0, 255),
            'os' => $os,
            'browser' => $browser,
            'payload' => $payload,
        ]);
    }

    /**
     * Deteksi nama Sistem Operasi dari User Agent.
     */
    public static function getOS(string $userAgent): string
    {
        $osPlatform = "Unknown OS";
        $osArray = [
            '/windows nt 10/i'      =>  'Windows 10/11',
            '/windows nt 6.3/i'     =>  'Windows 8.1',
            '/windows nt 6.2/i'     =>  'Windows 8',
            '/windows nt 6.1/i'     =>  'Windows 7',
            '/macintosh|mac os x/i' =>  'Mac OS X',
            '/linux/i'              =>  'Linux',
            '/ubuntu/i'             =>  'Ubuntu',
            '/iphone/i'             =>  'iPhone',
            '/ipod/i'               =>  'iPod',
            '/ipad/i'               =>  'iPad',
            '/android/i'            =>  'Android',
        ];

        foreach ($osArray as $regex => $value) {
            if (preg_match($regex, $userAgent)) {
                $osPlatform = $value;
                break;
            }
        }
        return $osPlatform;
    }

    /**
     * Deteksi nama Browser dari User Agent.
     */
    public static function getBrowser(string $userAgent): string
    {
        $browser = "Unknown Browser";
        $browserArray = [
            '/edge|edg/i'      => 'Edge',
            '/opera|opr/i'     => 'Opera',
            '/chrome|crios/i'  => 'Chrome',
            '/firefox|fxios/i' => 'Firefox',
            '/safari/i'        => 'Safari',
            '/msie|trident/i'  => 'Internet Explorer',
            '/netscape/i'      => 'Netscape',
            '/maxthon/i'       => 'Maxthon',
            '/konqueror/i'     => 'Konqueror',
            '/mobile/i'        => 'Mobile Browser'
        ];

        foreach ($browserArray as $regex => $value) {
            if (preg_match($regex, $userAgent)) {
                $browser = $value;
                break;
            }
        }
        return $browser;
    }
}
