<?php

declare(strict_types=1);

namespace App\Core\Security;

class SsrfProtection
{
    /**
     * Private and reserved IPv4 CIDR blocks to block.
     */
    private const BLOCKED_IPV4_RANGES = [
        '0.0.0.0/8',       // Current network
        '10.0.0.0/8',      // Private network (RFC 1918)
        '100.64.0.0/10',   // Shared Address Space (Carrier-grade NAT)
        '127.0.0.0/8',     // Loopback
        '169.254.0.0/16',  // Link-local / Cloud Metadata Service (AWS/GCP/Azure)
        '172.16.0.0/12',   // Private network (RFC 1918)
        '192.0.0.0/24',    // IETF Protocol Assignments
        '192.0.2.0/24',    // TEST-NET-1
        '192.168.0.0/16',  // Private network (RFC 1918)
        '198.18.0.0/15',   // Network benchmark tests
        '198.51.100.0/24', // TEST-NET-2
        '203.0.113.0/24',  // TEST-NET-3
        '224.0.0.0/4',     // Multicast
        '240.0.0.0/4',     // Reserved for future use
        '255.255.255.255/32', // Broadcast
    ];

    /**
     * Allowed outbound HTTP ports.
     */
    private const ALLOWED_PORTS = [80, 443, 8080, 8443];

    /**
     * Assert that a URL is safe from SSRF attacks before requesting it.
     * Throws SecurityException if the URL is targeted at private/internal infrastructure.
     *
     * @param string $url
     * @return string Validated safe URL
     * @throws SecurityException
     */
    public static function assertSafeUrl(string $url): string
    {
        $parsed = parse_url($url);

        if (!$parsed || empty($parsed['scheme']) || empty($parsed['host'])) {
            throw new SecurityException("Malformed URL rejected for outbound request.", 400, 'ssrf');
        }

        // Scheme enforcement: HTTP/HTTPS only
        $scheme = strtolower($parsed['scheme']);
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new SecurityException("Protocol [{$scheme}] is forbidden for outbound requests.", 403, 'ssrf');
        }

        // Port enforcement
        if (isset($parsed['port']) && !in_array((int) $parsed['port'], self::ALLOWED_PORTS, true)) {
            throw new SecurityException("Port [{$parsed['port']}] is not permitted for outbound requests.", 403, 'ssrf');
        }

        $host = strtolower($parsed['host']);

        // Block obvious local names
        if (in_array($host, ['localhost', 'localhost.localdomain', 'ip6-localhost', 'ip6-loopback'], true)) {
            throw new SecurityException("Access to local address is blocked by SSRF protection.", 403, 'ssrf');
        }

        // Resolve DNS to IP
        $ips = @dns_get_record($host, DNS_A + DNS_AAAA);
        $resolvedIps = [];

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $resolvedIps[] = $host;
        } elseif ($ips && is_array($ips)) {
            foreach ($ips as $record) {
                if (!empty($record['ip'])) {
                    $resolvedIps[] = $record['ip'];
                } elseif (!empty($record['ipv6'])) {
                    $resolvedIps[] = $record['ipv6'];
                }
            }
        } else {
            $ip = @gethostbyname($host);
            if ($ip && $ip !== $host) {
                $resolvedIps[] = $ip;
            }
        }

        if (empty($resolvedIps)) {
            throw new SecurityException("Could not resolve host [{$host}] to a valid IP address.", 400, 'ssrf');
        }

        foreach ($resolvedIps as $ip) {
            if (self::isPrivateOrReservedIp($ip)) {
                throw new SecurityException("Access to internal/private IP [{$ip}] is blocked by SSRF defense.", 403, 'ssrf');
            }
        }

        return $url;
    }

    /**
     * Check if a URL is safe without throwing an exception.
     */
    public static function isSafeUrl(string $url): bool
    {
        try {
            self::assertSafeUrl($url);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Check if an IP address is within private, loopback, or reserved network ranges.
     */
    public static function isPrivateOrReservedIp(string $ip): bool
    {
        // IPv6 Check
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            // Check loopback ::1, unique local fc00::/7, link-local fe80::/10
            if ($ip === '::1' || str_starts_with(strtolower($ip), 'fe8') || str_starts_with(strtolower($ip), 'fe9')
                || str_starts_with(strtolower($ip), 'fea') || str_starts_with(strtolower($ip), 'feb')
                || str_starts_with(strtolower($ip), 'fc') || str_starts_with(strtolower($ip), 'fd')) {
                return true;
            }
            return !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        }

        // IPv4 Check
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return true;
        }

        $ipLong = ip2long($ip);
        if ($ipLong === false) {
            return true;
        }

        foreach (self::BLOCKED_IPV4_RANGES as $cidr) {
            [$subnet, $bits] = explode('/', $cidr);
            $subnetLong = ip2long($subnet);
            $mask = -1 << (32 - (int) $bits);
            $subnetMasked = $subnetLong & $mask;

            if (($ipLong & $mask) === $subnetMasked) {
                return true;
            }
        }

        return false;
    }
}
