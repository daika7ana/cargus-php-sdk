<?php

declare(strict_types=1);

namespace Daika7ana\Cargus\Tests\Unit\Support;

use Daika7ana\Cargus\Exceptions\ValidationException;
use Daika7ana\Cargus\Support\ApiResponseMapper;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class ApiResponseMapperTest extends TestCase
{
    public function testJsonStringErrorBodySurfacesInMessage(): void
    {
        $response = new Response(400, [], '"Invalid PostalCode"');

        try {
            ApiResponseMapper::assertStatus($response, 200);
            self::fail('Expected ValidationException');
        } catch (ValidationException $e) {
            self::assertStringContainsString('Invalid PostalCode', $e->getMessage());
        }
    }

    public function testPlainTextErrorBodySurfacesInMessage(): void
    {
        $response = new Response(400, [], 'Invalid PostalCode');

        try {
            ApiResponseMapper::assertStatus($response, 200);
            self::fail('Expected ValidationException');
        } catch (ValidationException $e) {
            self::assertStringContainsString('Invalid PostalCode', $e->getMessage());
        }
    }
}
