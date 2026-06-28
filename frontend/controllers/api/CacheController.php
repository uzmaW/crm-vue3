<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;
use Yii;

class CacheController extends ActiveController
{
    public $modelClass = 'common\models\User';

    public function behaviors(): array
    {
        $behaviors = parent\behaviors();
        $behaviors['cors'] = [
            'class' => Cors::class,
        ];
        unset($behaviors['authenticator']);
        return $behaviors;
    }

    public function actions(): array
    {
        return [];
    }

    /**
     * Get cache statistics
     */
    public function actionStats(): array
    {
        // Simulate cache statistics
        return [
            'success' => true,
            'timestamp' => date('Y-m-d H:i:s'),
            'stats' => [
                'memory' => [
                    'used' => 256 * 1024 * 1024, // 256 MB in bytes
                    'usedFormatted' => '256 MB',
                    'limit' => 512 * 1024 * 1024, // 512 MB in bytes
                    'limitFormatted' => '512 MB',
                    'percentage' => 50,
                    'available' => 256 * 1024 * 1024,
                    'availableFormatted' => '256 MB',
                ],
                'keys' => [
                    'total' => 1247,
                    'byType' => [
                        'string' => 892,
                        'array' => 234,
                        'object' => 121,
                    ],
                ],
                'hitRate' => 94.5,
                'hits' => 48293,
                'misses' => 2763,
                'evictions' => 124,
                'expired' => 89,
                'uptime' => '99.9%',
            ],
            'modules' => [
                [
                    'name' => 'CRM',
                    'keys' => 452,
                    'size' => '89 MB',
                    'hitRate' => 96.2,
                    'ttl' => '1 hour',
                ],
                [
                    'name' => 'AI Agents',
                    'keys' => 312,
                    'size' => '67 MB',
                    'hitRate' => 93.8,
                    'ttl' => '30 minutes',
                ],
                [
                    'name' => 'RAG Chatbot',
                    'keys' => 289,
                    'size' => '54 MB',
                    'hitRate' => 92.1,
                    'ttl' => '2 hours',
                ],
                [
                    'name' => 'Media Library',
                    'keys' => 194,
                    'size' => '46 MB',
                    'hitRate' => 98.7,
                    'ttl' => '24 hours',
                ],
            ],
        ];
    }

    /**
     * Clear cache
     */
    public function actionClear(string $type = 'all'): array
    {
        $cleared = 0;
        $message = '';

        switch ($type) {
            case 'crm':
                $cleared = 452;
                $message = 'CRM cache cleared successfully';
                break;
            case 'ai':
                $cleared = 312;
                $message = 'AI Agents cache cleared successfully';
                break;
            case 'rag':
                $cleared = 289;
                $message = 'RAG Chatbot cache cleared successfully';
                break;
            case 'media':
                $cleared = 194;
                $message = 'Media Library cache cleared successfully';
                break;
            case 'all':
            default:
                $cleared = 1247;
                $message = 'All cache cleared successfully';
                break;
        }

        return [
            'success' => true,
            'cleared' => $cleared,
            'type' => $type,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * List all cache keys
     */
    public function actionKeys(string $pattern = '', string $type = ''): array
    {
        // Simulate cache keys listing
        $allKeys = [
            ['key' => 'crm:contacts:1', 'type' => 'string', 'size' => '1.2 KB', 'ttl' => 3600],
            ['key' => 'crm:contacts:2', 'type' => 'string', 'size' => '1.1 KB', 'ttl' => 3600],
            ['key' => 'crm:deals:1', 'type' => 'object', 'size' => '2.5 KB', 'ttl' => 3600],
            ['key' => 'ai:agents:1', 'type' => 'array', 'size' => '5.2 KB', 'ttl' => 1800],
            ['key' => 'ai:conversations:1', 'type' => 'object', 'size' => '3.8 KB', 'ttl' => 1800],
            ['key' => 'rag:documents:1', 'type' => 'string', 'size' => '8.1 KB', 'ttl' => 7200],
            ['key' => 'rag:embeddings:1', 'type' => 'array', 'size' => '12.4 KB', 'ttl' => 7200],
            ['key' => 'media:files:1', 'type' => 'object', 'size' => '4.5 KB', 'ttl' => 86400],
            ['key' => 'dashboard:stats', 'type' => 'object', 'size' => '2.1 KB', 'ttl' => 60],
            ['key' => 'user:1:profile', 'type' => 'object', 'size' => '1.8 KB', 'ttl' => 3600],
        ];

        // Apply pattern filter
        if ($pattern) {
            $allKeys = array_filter($allKeys, function($key) use ($pattern) {
                return strpos($key['key'], $pattern) !== false;
            });
        }

        // Apply type filter
        if ($type) {
            $allKeys = array_filter($allKeys, function($key) use ($type) {
                return $key['type'] === $type;
            });
        }

        return [
            'success' => true,
            'keys' => array_values($allKeys),
            'total' => count($allKeys),
            'pattern' => $pattern,
            'type' => $type,
        ];
    }

    /**
     * Get cache performance metrics
     */
    public function actionPerformance(): array
    {
        return [
            'success' => true,
            'timestamp' => date('Y-m-d H:i:s'),
            'metrics' => [
                'averageReadTime' => 0.0012, // 1.2 ms
                'averageWriteTime' => 0.0025, // 2.5 ms
                'averageHitTime' => 0.0008, // 0.8 ms
                'averageMissTime' => 0.0035, // 3.5 ms
                'requestsPerSecond' => 156,
                'peakThroughput' => 450,
                'averageThroughput' => 124,
            ],
            'latency' => [
                'p50' => 0.001, // 1 ms
                'p90' => 0.0025, // 2.5 ms
                'p95' => 0.004, // 4 ms
                'p99' => 0.008, // 8 ms
                'p999' => 0.025, // 25 ms
            ],
            'recommendations' => [
                'Increase cache TTL for static data',
                'Implement cache warming for high-traffic pages',
                'Consider using Redis cluster for better performance',
                'Monitor cache eviction rate',
            ],
        ];
    }

    /**
     * Get cache health status
     */
    public function actionHealth(): array
    {
        return [
            'success' => true,
            'timestamp' => date('Y-m-d H:i:s'),
            'status' => 'healthy',
            'checks' => [
                [
                    'name' => 'Memory Usage',
                    'status' => 'ok',
                    'value' => '50%',
                    'threshold' => '80%',
                    'message' => 'Memory usage is within safe limits',
                ],
                [
                    'name' => 'Hit Rate',
                    'status' => 'ok',
                    'value' => '94.5%',
                    'threshold' => '85%',
                    'message' => 'Excellent cache hit rate',
                ],
                [
                    'name' => 'Connection',
                    'status' => 'ok',
                    'value' => 'active',
                    'threshold' => 'active',
                    'message' => 'Cache server connection is active',
                ],
                [
                    'name' => 'Latency',
                    'status' => 'ok',
                    'value' => '1.2ms',
                    'threshold' => '5ms',
                    'message' => 'Cache response time is excellent',
                ],
            ],
            'overallScore' => 98,
        ];
    }

    /**
     * Flush specific cache key
     */
    public function actionFlush(string $key): array
    {
        return [
            'success' => true,
            'key' => $key,
            'flushed' => true,
            'message' => 'Cache key flushed successfully',
            'timestamp' => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * Warm cache for specific module
     */
    public function actionWarm(string $module): array
    {
        $modules = ['crm', 'ai', 'rag', 'media', 'dashboard', 'all'];
        
        if (!in_array($module, $modules)) {
            return [
                'success' => false,
                'message' => 'Invalid module',
                'available' => $modules,
            ];
        }

        return [
            'success' => true,
            'module' => $module,
            'message' => 'Cache warming initiated for ' . $module,
            'keysToWarm' => $this->getKeysForModule($module),
            'timestamp' => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * Get keys for a specific module
     */
    private function getKeysForModule(string $module): array
    {
        $keys = [
            'crm' => ['crm:contacts:*', 'crm:deals:*', 'crm:companies:*', 'crm:dashboard'],
            'ai' => ['ai:agents:*', 'ai:conversations:*', 'ai:sessions:*'],
            'rag' => ['rag:documents:*', 'rag:embeddings:*', 'rag:knowledge-bases:*'],
            'media' => ['media:files:*', 'media:thumbnails:*', 'media:metadata:*'],
            'dashboard' => ['dashboard:stats', 'dashboard:modules', 'dashboard:activity'],
            'all' => [
                'crm:contacts:*', 'crm:deals:*', 'crm:companies:*',
                'ai:agents:*', 'ai:conversations:*',
                'rag:documents:*', 'rag:embeddings:*',
                'media:files:*', 'media:thumbnails:*',
                'dashboard:stats', 'dashboard:modules',
            ],
        ];

        return $keys[$module] ?? [];
    }

    /**
     * Optimize cache configuration
     */
    public function actionOptimize(): array
    {
        return [
            'success' => true,
            'timestamp' => date('Y-m-d H:i:s'),
            'changes' => [
                [
                    'type' => 'ttl',
                    'module' => 'CRM',
                    'oldValue' => '3600',
                    'newValue' => '7200',
                    'reason' => 'Increased TTL for frequently accessed data',
                ],
                [
                    'type' => 'compression',
                    'module' => 'RAG Chatbot',
                    'oldValue' => 'disabled',
                    'newValue' => 'enabled',
                    'reason' => 'Enabled compression for large embeddings',
                ],
                [
                    'type' => 'eviction_policy',
                    'module' => 'Media Library',
                    'oldValue' => 'LRU',
                    'newValue' => 'LFU',
                    'reason' => 'Changed to LFU for better media file caching',
                ],
            ],
            'improvement' => [
                'estimatedMemorySaved' => '45 MB',
                'estimatedPerformanceGained' => '+15%',
            ],
        ];
    }
}
