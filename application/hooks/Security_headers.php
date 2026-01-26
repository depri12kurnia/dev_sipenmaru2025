<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Security_headers
{
    public function apply()
    {
        // Common security headers
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: no-referrer-when-downgrade');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

        // Content Security Policy (baseline, adjust as needed)
        $csp = "default-src 'self'; "
            . "script-src 'self' 'unsafe-inline' 'unsafe-eval' cdn.jsdelivr.net ajax.googleapis.com www.googletagmanager.com; "
            . "style-src 'self' 'unsafe-inline' fonts.googleapis.com cdn.jsdelivr.net cdnjs.cloudflare.com unpkg.com; "
            . "img-src 'self' data: https:; "
            . "font-src 'self' fonts.gstatic.com cdnjs.cloudflare.com data:; "
            . "connect-src 'self' www.google-analytics.com";
        header('Content-Security-Policy: ' . $csp);

        // Enforce HSTS on HTTPS
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }
}
