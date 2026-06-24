<?php

declare(strict_types=1);

namespace packages\realtime\src\server;

use Exception;
use packages\realtime\src\models\Channel;
use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;
use yii\helpers\Json;

class WebSocketServer implements MessageComponentInterface
{
    /** @var array<int, ConnectionInterface> */
    private array $connections = [];

    /** @var array<string, array<int, ConnectionInterface>> channel => connections */
    private array $channels = [];

    /** @var array<int, array> connection_id => metadata */
    private array $connectionMeta = [];

    public function onOpen( ConnectionInterface $conn ): void
    {
        $this->connections[$conn->resourceId] = $conn;
        $this->connectionMeta[$conn->resourceId] = [
            'connected_at' => time(),
            'channels' => [],
        ];

        $conn->send( Json::encode( [
            'event' => 'connected',
            'data' => ['resourceId' => $conn->resourceId],
        ] ) );
    }

    public function onMessage( ConnectionInterface $from, $msg ): void
    {
        try
        {
            $data = Json::decode( $msg );
            $event = $data['event'] ?? '';

            match ( $event )
            {
                'subscribe' => $this->handleSubscribe( $from, $data ),
                'unsubscribe' => $this->handleUnsubscribe( $from, $data ),
                'publish' => $this->handlePublish( $from, $data ),
                'ping' => $this->handlePing( $from ),
                default => $from->send( Json::encode( [
                    'event' => 'error',
                    'data' => ['message' => "Unknown event: {$event}"],
                ] ) ),
            };
        } catch ( Exception $e )
        {
            $from->send( Json::encode( [
                'event' => 'error',
                'data' => ['message' => 'Invalid message format'],
            ] ) );
        }
    }

    public function onClose( ConnectionInterface $conn ): void
    {
        // Remove from all channels
        foreach ( $this->connectionMeta[$conn->resourceId]['channels'] ?? [] as $channel )
        {
            $this->unsubscribeFromChannel( $conn, $channel );
        }

        unset( $this->connections[$conn->resourceId] );
        unset( $this->connectionMeta[$conn->resourceId] );
    }

    public function onError( ConnectionInterface $conn, Exception $e ): void
    {
        $conn->close();
    }

    private function handleSubscribe( ConnectionInterface $conn, array $data ): void
    {
        $channelName = $data['channel'] ?? '';
        if ( empty( $channelName ) )
        {
            return;
        }

        $this->subscribeToChannel( $conn, $channelName );

        $conn->send( Json::encode( [
            'event' => 'subscribed',
            'data' => ['channel' => $channelName],
        ] ) );

        // Notify channel
        $this->broadcastToChannel( $channelName, [
            'event' => 'member_added',
            'data' => ['channel' => $channelName, 'resourceId' => $conn->resourceId],
        ], $conn );
    }

    private function handleUnsubscribe( ConnectionInterface $conn, array $data ): void
    {
        $channelName = $data['channel'] ?? '';
        if ( empty( $channelName ) )
        {
            return;
        }

        $this->unsubscribeFromChannel( $conn, $channelName );

        $conn->send( Json::encode( [
            'event' => 'unsubscribed',
            'data' => ['channel' => $channelName],
        ] ) );
    }

    private function handlePublish( ConnectionInterface $conn, array $data ): void
    {
        $channelName = $data['channel'] ?? '';
        $payload = $data['data'] ?? [];

        $this->broadcastToChannel( $channelName, [
            'event' => 'message',
            'data' => [
                'channel' => $channelName,
                'payload' => $payload,
                'from' => $conn->resourceId,
            ],
        ] );
    }

    private function handlePing( ConnectionInterface $conn ): void
    {
        $conn->send( Json::encode( [
            'event' => 'pong',
            'data' => ['time' => time()],
        ] ) );
    }

    private function subscribeToChannel( ConnectionInterface $conn, string $channelName ): void
    {
        if ( !isset( $this->channels[$channelName] ) )
        {
            $this->channels[$channelName] = [];
        }
        $this->channels[$channelName][$conn->resourceId] = $conn;
        $this->connectionMeta[$conn->resourceId]['channels'][] = $channelName;
    }

    private function unsubscribeFromChannel( ConnectionInterface $conn, string $channelName ): void
    {
        unset( $this->channels[$channelName][$conn->resourceId] );
        $this->connectionMeta[$conn->resourceId]['channels'] = array_filter(
            $this->connectionMeta[$conn->resourceId]['channels'],
            fn ( $ch ) => $ch !== $channelName
        );
    }

    private function broadcastToChannel( string $channelName, array $data, ?ConnectionInterface $exclude = null ): void
    {
        if ( !isset( $this->channels[$channelName] ) )
        {
            return;
        }

        $message = Json::encode( $data );
        foreach ( $this->channels[$channelName] as $conn )
        {
            if ( $exclude === null || $conn->resourceId !== $exclude->resourceId )
            {
                $conn->send( $message );
            }
        }
    }

    /**
     * Broadcast event to a channel from external code.
     */
    public function broadcast( string $channelName, string $eventName, mixed $payload ): void
    {
        $this->broadcastToChannel( $channelName, [
            'event' => $eventName,
            'data' => ['payload' => $payload],
        ] );
    }

    public function getChannelCount(): int
    {
        return count( $this->channels );
    }

    public function getConnectionCount(): int
    {
        return count( $this->connections );
    }
}
