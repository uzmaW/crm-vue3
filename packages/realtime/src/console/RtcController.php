<?php

declare(strict_types=1);

namespace packages\realtime\src\console;

use packages\realtime\src\server\WebSocketServer;
use Ratchet\Http\HttpServer;
use Ratchet\Server\IoServer;
use Ratchet\WebSocket\WsServer;
use yii\console\Controller;
use yii\console\ExitCode;

class RtcController extends Controller
{
    public string $host = '0.0.0.0';

    public int $port = 20081;

    public function options($actionID): array
    {
        return ['host', 'port'];
    }

    public function actionServe(): int
    {
        $this->stdout( "Starting WebSocket server on {$this->host}:{$this->port}" . PHP_EOL );

        $server = IoServer::factory(
            new HttpServer(
                new WsServer(
                    new WebSocketServer()
                )
            ),
            $this->port,
            $this->host
        );

        $this->stdout( "WebSocket server running. Press Ctrl+C to stop." . PHP_EOL );
        $server->run();

        return ExitCode::OK;
    }
}
