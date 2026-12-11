<?php

declare(strict_types=1);

namespace GetStream\Tests;

use Firebase\JWT\JWT;
use GetStream\Auth\JWTGenerator;
use GetStream\ChatClient;
use GetStream\Client;
use GetStream\ClientBuilder;
use GetStream\Exceptions\StreamException;
use GetStream\Feed;
use GetStream\GeneratedModels\UploadChannelFileRequest;
use GetStream\GeneratedModels\UploadChannelRequest;
use GetStream\Http\HttpClientInterface;
use GetStream\StreamResponse;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{
    private HttpClientInterface|MockObject $mockHttpClient;

    protected function setUp(): void
    {
        $this->mockHttpClient = $this->createMock(HttpClientInterface::class);

        // Set rather than read the ambient environment: CI runs this lane with no credentials.
        $_ENV['STREAM_API_KEY'] = 'env-key';
        $_ENV['STREAM_API_SECRET'] = '0123456789abcdef0123456789abcdef';
    }

    protected function tearDown(): void
    {
        unset($_ENV['STREAM_API_KEY'], $_ENV['STREAM_API_SECRET']);
    }

    /**
     * @test
     */
    public function clientConstruction(): void
    {
        // Load credentials from environment
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        // Assert - verify environment credentials are loaded
        self::assertNotEmpty($client->getApiKey());
        self::assertNotEmpty($client->getApiSecret());
        self::assertSame('https://chat.stream-io-api.com', $client->getBaseUrl());
        self::assertSame($this->mockHttpClient, $client->getHttpClient());
        self::assertInstanceOf(JWTGenerator::class, $client->getJWTGenerator());
    }

    /**
     * @test
     */
    public function clientConstructionWithDefaults(): void
    {
        // Load from environment with defaults
        $client = ClientBuilder::fromEnv()->build();

        // Assert
        self::assertNotEmpty($client->getApiKey());
        self::assertNotEmpty($client->getApiSecret());
        self::assertSame('https://chat.stream-io-api.com', $client->getBaseUrl());
    }

    /**
     * @test
     */
    public function clientConstructionWithEmptyApiKey(): void
    {
        $this->expectException(StreamException::class);
        $this->expectExceptionMessage('API key cannot be empty');

        new Client('', 'test-api-secret');
    }

    /**
     * @test
     */
    public function clientConstructionWithEmptyApiSecret(): void
    {
        $this->expectException(StreamException::class);
        $this->expectExceptionMessage('API secret cannot be empty');

        new Client('test-api-key', '');
    }

    /**
     * @test
     */
    public function feedCreation(): void
    {
        // Arrange
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        // Act
        $feed = $client->feed('user', '123');

        // Assert
        self::assertInstanceOf(Feed::class, $feed);
        self::assertSame('user', $feed->getFeedGroup());
        self::assertSame('123', $feed->getFeedId());
    }

    /**
     * @test
     */
    public function createUserToken(): void
    {
        // Arrange
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        // Act
        $token = $client->createUserToken('user-123');

        // Assert
        self::assertIsString($token);
        self::assertNotEmpty($token);

        // Verify it's a valid JWT format (3 parts separated by dots)
        $parts = explode('.', $token);
        self::assertCount(3, $parts);

        // Verify the payload contains the user_id
        $payload = json_decode(base64_decode($parts[1], true), true);
        self::assertSame('user-123', $payload['user_id']);
    }

    /**
     * @test
     */
    public function createUserTokenWithClaims(): void
    {
        // Arrange
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();
        $claims = ['role' => 'admin', 'permissions' => ['read', 'write']];

        // Act
        $token = $client->createUserToken('user-123', $claims, 3600);

        // Assert
        self::assertIsString($token);
        self::assertNotEmpty($token);

        // Verify the payload contains the custom claims
        $parts = explode('.', $token);
        $payload = json_decode(base64_decode($parts[1], true), true);
        self::assertSame('user-123', $payload['user_id']);
        self::assertSame('admin', $payload['role']);
        self::assertSame(['read', 'write'], $payload['permissions']);
        self::assertArrayHasKey('exp', $payload); // Should have expiration
    }

    /**
     * @test
     */
    public function createUserTokenClaimsCannotOverrideUserId(): void
    {
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        $token = $client->createUserToken('user-123', [
            'user_id' => 'other-user',
            'USER_ID' => '',
            "u\u{017F}er_id" => '',
            'role' => 'admin',
        ], 3600);

        $parts = explode('.', $token);
        $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/'), true), true);
        self::assertSame('user-123', $payload['user_id']);
        self::assertSame('user_id', array_key_last($payload));
        self::assertSame('admin', $payload['role']);
    }

    /**
     * @test
     */
    public function listQueryParamsAreSentCommaSeparated(): void
    {
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        $this->mockHttpClient->expects(self::once())
            ->method('request')
            ->with('GET', self::stringContains('?product=chat%2Cvideo&limit=10&api_key=env-key'))
            ->willReturn(new StreamResponse(200, [], []));

        $client->makeRequest('GET', '/api/v2/hooks/events', ['product' => ['chat', 'video'], 'limit' => 10]);
    }

    /**
     * @test
     */
    public function channelUploadsAreSentAsMultipart(): void
    {
        $client = new ChatClient('key', 'secret', 'https://example.com', $this->mockHttpClient);
        $file = base64_encode('hello');

        $this->mockHttpClient->expects(self::exactly(2))
            ->method('request')
            ->with('POST', self::anything(), self::callback(fn (array $headers) => !isset($headers['Content-Type'])), self::callback(fn ($body) => is_array($body) && $body[0]['name'] === 'file' && $body[0]['contents'] === 'hello'))
            ->willReturn(new StreamResponse(200, [], []));

        $client->uploadChannelFile('messaging', 'general', new UploadChannelFileRequest(file: $file));
        $client->uploadChannelImage('messaging', 'general', new UploadChannelRequest(file: $file));
    }

    /**
     * @test
     */
    public function shortSecretSignsTokens(): void
    {
        $token = (new JWTGenerator('short'))->generateUserToken('john');
        [$header, $payload, $signature] = explode('.', $token);

        self::assertSame(JWT::urlsafeB64Encode(hash_hmac('sha256', $header . '.' . $payload, 'short', true)), $signature);
        self::assertSame('john', JWT::jsonDecode(JWT::urlsafeB64Decode($payload))->user_id);
    }

    /**
     * @test
     */
    public function listQueryParamWithCommaIsRejected(): void
    {
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        $this->mockHttpClient->expects(self::never())->method('request');
        $this->expectException(StreamException::class);

        $client->makeRequest('DELETE', '/api/v2/feeds/users/u1/interests', ['tags' => ['rock', 'rock, pop']]);
    }

    /**
     * @test
     */
    public function pathParamsArePercentEncoded(): void
    {
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        $this->mockHttpClient->expects(self::once())
            ->method('request')
            ->with(
                'GET',
                'https://chat.stream-io-api.com/api/v2/video/call/default/..%2Fother%3Fhard_delete%3Dtrue%23frag?api_key=env-key'
            )
            ->willReturn(new StreamResponse(200, [], []));

        $client->makeRequest(
            'GET',
            '/api/v2/video/call/{type}/{id}',
            [],
            null,
            ['type' => 'default', 'id' => '../other?hard_delete=true#frag']
        );
    }

    /**
     * @test
     *
     * @dataProvider invalidPathParamProvider
     */
    public function emptyAndDotSegmentPathParamsAreRejected(string $badValue): void
    {
        $client = ClientBuilder::fromEnv()
            ->httpClient($this->mockHttpClient)
            ->build();

        $this->mockHttpClient->expects(self::never())->method('request');
        $this->expectException(StreamException::class);

        $client->makeRequest('GET', '/api/v2/tasks/{id}', [], null, ['id' => $badValue]);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidPathParamProvider(): array
    {
        return [
            'empty' => [''],
            'single dot' => ['.'],
            'double dot' => ['..'],
        ];
    }
}
