<?php

declare(strict_types=1);

namespace GetStream\Auth;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use GetStream\Exceptions\StreamException;

/**
 * JWT token generator for GetStream authentication.
 */
class JWTGenerator
{
    private string $secret;
    private string $algorithm;

    /**
     * Create a new JWTGenerator.
     *
     * @param string $secret    The API secret
     * @param string $algorithm JWT algorithm (default: HS256)
     */
    public function __construct(string $secret, string $algorithm = 'HS256')
    {
        if (empty($secret)) {
            throw new StreamException('JWT secret cannot be empty');
        }

        $this->secret = $secret;
        $this->algorithm = $algorithm;
    }

    /**
     * Generate a server-side token for API authentication.
     *
     * @param array    $claims     Additional claims to include
     * @param int|null $expiration Token expiration in seconds (null for no expiration)
     *
     * @return string JWT token
     */
    public function generateServerToken(array $claims = [], ?int $expiration = null): string
    {
        $now = time();

        $payload = array_merge([
            'iat' => $now,
            'server' => true,
        ], $claims);

        if ($expiration !== null) {
            $payload['exp'] = $now + $expiration;
        }

        return $this->encode($payload);
    }

    /**
     * Generate a user token for client-side authentication.
     *
     * @param string   $userId     The user ID
     * @param array    $claims     Additional claims to include. They cannot override the user ID.
     * @param int|null $expiration Token expiration in seconds (null for no expiration)
     *
     * @return string JWT token
     */
    public function generateUserToken(string $userId, array $claims = [], ?int $expiration = null): string
    {
        if (empty($userId)) {
            throw new StreamException('User ID cannot be empty');
        }

        $now = time();

        $payload = $claims;
        $payload['iat'] ??= $now;

        if ($expiration !== null) {
            unset($payload['exp']);
            $payload['exp'] = $now + $expiration;
        }

        // user_id is always the last key.
        unset($payload['user_id']);
        $payload['user_id'] = $userId;

        return $this->encode($payload);
    }

    private function encode(array $payload): string
    {
        $hash = ['HS256' => 'sha256', 'HS384' => 'sha384', 'HS512' => 'sha512'][$this->algorithm] ?? null;
        if ($hash === null) {
            return JWT::encode($payload, $this->secret, $this->algorithm);
        }

        // Signed by hand: php-jwt 7 refuses an HMAC key shorter than the hash, and the API accepts any app secret.
        $unsigned = JWT::urlsafeB64Encode(JWT::jsonEncode(['typ' => 'JWT', 'alg' => $this->algorithm]))
            . '.' . JWT::urlsafeB64Encode(JWT::jsonEncode($payload));

        return $unsigned . '.' . JWT::urlsafeB64Encode(hash_hmac($hash, $unsigned, $this->secret, true));
    }

    /**
     * Verify and decode a JWT token.
     *
     * @param string $token The JWT token to verify
     *
     * @return array Decoded token payload
     *
     * @throws StreamException
     */
    public function verifyToken(string $token): array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algorithm));

            return (array) $decoded;
        } catch (\Exception $e) {
            throw new StreamException('Invalid JWT token: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Verify a webhook signature.
     *
     * @param string $body      The request body
     * @param string $signature The signature to verify
     *
     * @return bool True if signature is valid
     */
    public function verifyWebhookSignature(string $body, string $signature): bool
    {
        $expectedSignature = hash_hmac('sha256', $body, $this->secret);

        return hash_equals($expectedSignature, $signature);
    }
}
