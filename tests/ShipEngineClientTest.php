<?php

namespace AlwaysOpen\ShipEngine\Tests;

use AlwaysOpen\ShipEngine\Models\RequestLog;
use AlwaysOpen\ShipEngine\ShipEngineClient;
use AlwaysOpen\ShipEngine\ShipEngineConfig;
use AlwaysOpen\ShipEngine\ShipEngineServiceProvider;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Orchestra\Testbench\TestCase;

final class ShipEngineClientTest extends TestCase
{
    use DatabaseMigrations;

    protected function getPackageProviders($app): array
    {
        return [ShipEngineServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('cache.default', 'array');
        $app['config']->set('database.default', 'mysql');
        $app['config']->set('database.connections.mysql', [
            'driver' => 'mysql',
            'host' => env('SHIPENGINE_TEST_DB_HOST', '127.0.0.1'),
            'port' => env('SHIPENGINE_TEST_DB_PORT', 3306),
            'database' => env('SHIPENGINE_TEST_DB_DATABASE', 'shipengine_test'),
            'username' => env('SHIPENGINE_TEST_DB_USERNAME', 'root'),
            'password' => env('SHIPENGINE_TEST_DB_PASSWORD', ''),
        ]);
        $app['config']->set('shipengine.request_log_table_name', 'shipengine_test_request_logs');
    }

    public function testStoresRequestAndResponseAsJsonObjects(): void
    {
        $body = ['shipment' => ['external_shipment_id' => 'shipment-42']];
        $response = ['shipment_id' => 'se-42', 'status' => 'pending'];
        $handler = new MockHandler([new Response(201, [], json_encode($response, JSON_THROW_ON_ERROR))]);
        $this->app->instance('shipengine.http_handler', HandlerStack::create($handler));

        $config = new ShipEngineConfig([
            'apiKey' => 'TEST_aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
            'use_local_rate_limit' => true,
        ]);

        $this->assertSame($response, ShipEngineClient::post('/shipments?source=test', $config, $body));
        $request = $handler->getLastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame($body, json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR));
        $this->assertSame(1, Cache::get('shipengine.api-request.count'));
        $this->assertTrue(Cache::lock('shipengine.api-request.lock', 10)->get(static fn () => true));

        $row = DB::table('shipengine_test_request_logs')->sole();
        $this->assertSame('/v1/shipments', $row->path);
        $this->assertSame('source=test', $row->params);
        $this->assertSame('POST', $row->http_method);
        $this->assertSame(201, (int) $row->response_code);
        $this->assertNull($row->exception);
        $this->assertMatchesRegularExpression('/\.\d{3}$/', $row->occurred_at);
        $this->assertSame($body, json_decode($row->body, true, 512, JSON_THROW_ON_ERROR));
        $this->assertEquals($response, json_decode($row->response, true, 512, JSON_THROW_ON_ERROR));

        $log = RequestLog::findOrFail($row->id);
        $this->assertSame($body, $log->body);
        $this->assertEquals($response, $log->response);
    }
}
