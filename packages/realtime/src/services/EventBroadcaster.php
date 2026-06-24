<?php

declare(strict_types=1);

namespace packages\realtime\src\services;

use packages\realtime\src\models\Channel;
use packages\realtime\src\models\Event;
use Yii;
use yii\helpers\Json;

class EventBroadcaster
{
    /**
     * Broadcast event to a channel.
     */
    public function broadcast( int $tenantId, string $channelName, string $eventName, mixed $payload ): void
    {
        $channel = Channel::find()
            ->where( ['tenant_id' => $tenantId, 'name' => $channelName] )
            ->one();

        if ( $channel === null )
        {
            return;
        }

        // Store event in DB
        $event = new Event();
        $event->tenant_id = $tenantId;
        $event->channel_id = $channel->id;
        $event->event_name = $eventName;
        $event->payload = is_string( $payload ) ? $payload : Json::encode( $payload );
        $event->save();

        // Write to Redis/filesystem for WebSocket server to pick up
        // (In production, use Redis pub/sub between Yii2 and Ratchet)
        $this->publishToQueue( $tenantId, $channelName, $eventName, $payload );
    }

    /**
     * Get recent events for a channel.
     */
    public function getRecentEvents( int $channelId, int $limit = 50 ): array
    {
        return Event::find()
            ->where( ['channel_id' => $channelId] )
            ->orderBy( 'created_at DESC' )
            ->limit( $limit )
            ->all();
    }

    private function publishToQueue( int $tenantId, string $channelName, string $eventName, mixed $payload ): void
    {
        // Write event to a file queue (for dev)
        // In production, use Redis: PUBLISH realtime:{$tenantId}:{$channelName} {$json}
        $event = [
            'tenant_id' => $tenantId,
            'channel' => $channelName,
            'event' => $eventName,
            'data' => $payload,
            'timestamp' => time(),
        ];

        $queueDir = Yii::getAlias( '@runtime/realtime-queue' );
        if ( !is_dir( $queueDir ) )
        {
            mkdir( $queueDir, 0o777, true );
        }

        $file = $queueDir . '/' . md5( uniqid() ) . '.json';
        file_put_contents( $file, Json::encode( $event ) );
    }
}
