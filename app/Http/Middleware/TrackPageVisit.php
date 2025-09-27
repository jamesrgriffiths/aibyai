<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;

class TrackPageVisit
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only track successful GET requests
        if ($request->isMethod('get') && $response->getStatusCode() < 400) {
            try {
                $ua = (string) $request->userAgent();
                [$device, $os, $browser] = $this->parseUserAgent($ua);
                $geo = $this->lookupGeo($request->ip());
                PageVisit::create([
                    'path' => substr($request->path(), 0, 255),
                    'ip' => $request->ip(),
                    'user_agent' => substr($ua, 0, 500),
                    'device_type' => $device,
                    'os' => $os,
                    'browser' => $browser,
                    'country' => $geo['country'] ?? null,
                    'region' => $geo['region'] ?? null,
                    'city' => $geo['city'] ?? null,
                    'latitude' => $geo['lat'] ?? null,
                    'longitude' => $geo['lon'] ?? null,
                    'visited_at' => now(),
                ]);
            } catch (\Throwable $e) {
                // Silently ignore tracking failures
            }
        }

        return $response;
    }
    private function parseUserAgent(string $ua): array
    {
        $uaL = strtolower($ua);
        $device = str_contains($uaL, 'mobile') ? 'mobile' : (str_contains($uaL, 'tablet') ? 'tablet' : 'desktop');
        $os = 'Unknown';
        if (str_contains($uaL, 'windows')) $os = 'Windows';
        elseif (str_contains($uaL, 'mac os x') || str_contains($uaL, 'macintosh')) $os = 'macOS';
        elseif (str_contains($uaL, 'android')) $os = 'Android';
        elseif (str_contains($uaL, 'iphone') || str_contains($uaL, 'ipad') || str_contains($uaL, 'ios')) $os = 'iOS';
        elseif (str_contains($uaL, 'linux')) $os = 'Linux';

        $browser = 'Unknown';
        if (str_contains($uaL, 'edg/')) $browser = 'Edge';
        elseif (str_contains($uaL, 'chrome/')) $browser = 'Chrome';
        elseif (str_contains($uaL, 'safari/') && !str_contains($uaL, 'chrome/')) $browser = 'Safari';
        elseif (str_contains($uaL, 'firefox/')) $browser = 'Firefox';

        return [$device, $os, $browser];
    }

    private function lookupGeo(?string $ip): array
    {
        if (!$ip) return [];
        // Use ipinfo.io free endpoint without token (best effort). Replace with a token if you have one.
        try {
            $resp = @file_get_contents("https://ipinfo.io/" . urlencode($ip) . "/json");
            if (!$resp) return [];
            $data = json_decode($resp, true) ?: [];
            $loc = isset($data['loc']) ? explode(',', $data['loc']) : [];
            return [
                'country' => $data['country'] ?? null,
                'region' => $data['region'] ?? null,
                'city' => $data['city'] ?? null,
                'lat' => isset($loc[0]) ? (float) $loc[0] : null,
                'lon' => isset($loc[1]) ? (float) $loc[1] : null,
            ];
        } catch (\Throwable $e) {
            return [];
        }
    }
}


