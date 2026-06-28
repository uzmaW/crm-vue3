<?php

namespace frontend\tests\unit\controllers\api;

use frontend\controllers\api\CacheController;
use Yii;
use yii\base\Application;

/**
 * Unit tests for CacheController
 * 
 * @group api
 * @group cache
 */
class CacheControllerTest extends \Codeception\Test\Unit
{
    /**
     * @var CacheController
     */
    private $controller;

    /**
     * @var Application
     */
    private $app;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock Yii application
        $this->app = $this->getMockBuilder(Application::class)
            ->disableOriginalConstructor()
            ->getMock();
        
        Yii::setApp($this->app);
        
        // Create controller
        $this->controller = new CacheController('cache', Yii::$app);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Yii::setApp(null);
    }

    // ==================== STATS ACTION TESTS ====================

    public function testActionStatsReturnsCacheStats()
    {
        $result = $this->controller->actionStats();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
    }

    public function testActionStatsStructure()
    {
        $result = $this->controller->actionStats();
        
        $this->assertArrayHasKey('hitRate', $result);
        $this->assertArrayHasKey('totalKeys', $result);
        $this->assertArrayHasKey('usedMemory', $result);
        $this->assertArrayHasKey('limitMemory', $result);
        $this->assertArrayHasKey('healthScore', $result);
        $this->assertArrayHasKey('healthStatus', $result);
        $this->assertArrayHasKey('modules', $result);
    }

    public function testActionStatsHitRateIsNumeric()
    {
        $result = $this->controller->actionStats();
        
        $this->assertIsFloat($result['hitRate']);
        $this->assertGreaterThanOrEqual(0, $result['hitRate']);
        $this->assertLessThanOrEqual(100, $result['hitRate']);
    }

    public function testActionStatsTotalKeysIsInteger()
    {
        $result = $this->controller->actionStats();
        
        $this->assertIsInt($result['totalKeys']);
        $this->assertGreaterThanOrEqual(0, $result['totalKeys']);
    }

    public function testActionStatsMemoryValuesAreStrings()
    {
        $result = $this->controller->actionStats();
        
        $this->assertIsString($result['usedMemory']);
        $this->assertIsString($result['limitMemory']);
    }

    public function testActionStatsHealthScoreIsNumeric()
    {
        $result = $this->controller->actionStats();
        
        $this->assertIsInt($result['healthScore']);
        $this->assertGreaterThanOrEqual(0, $result['healthScore']);
        $this->assertLessThanOrEqual(100, $result['healthScore']);
    }

    public function testActionStatsModulesStructure()
    {
        $result = $this->controller->actionStats();
        
        $modules = $result['modules'];
        $this->assertIsArray($modules);
        
        foreach ($modules as $module) {
            $this->assertArrayHasKey('name', $module);
            $this->assertArrayHasKey('keys', $module);
            $this->assertArrayHasKey('size', $module);
            $this->assertArrayHasKey('hitRate', $module);
            $this->assertArrayHasKey('ttl', $module);
        }
    }

    // ==================== CLEAR ACTION TESTS ====================

    public function testActionClearReturnsSuccess()
    {
        $result = $this->controller->actionClear('user');
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }

    public function testActionClearWithDifferentModule()
    {
        $result = $this->controller->actionClear('product');
        
        $this->assertTrue($result['success']);
    }

    public function testActionClearMessage()
    {
        $result = $this->controller->actionClear('session');
        
        $this->assertArrayHasKey('message', $result);
        $this->assertStringContainsString('Cache cleared', $result['message']);
    }

    // ==================== KEYS ACTION TESTS ====================

    public function testActionKeysReturnsCacheKeys()
    {
        $result = $this->controller->actionKeys();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('keys', $result);
        $this->assertArrayHasKey('total', $result);
        $this->assertArrayHasKey('page', $result);
        $this->assertArrayHasKey('perPage', $result);
    }

    public function testActionKeysStructure()
    {
        $result = $this->controller->actionKeys();
        
        $keys = $result['keys'];
        $this->assertIsArray($keys);
        
        foreach ($keys as $key) {
            $this->assertArrayHasKey('id', $key);
            $this->assertArrayHasKey('key', $key);
            $this->assertArrayHasKey('module', $key);
            $this->assertArrayHasKey('size', $key);
            $this->assertArrayHasKey('ttl', $key);
            $this->assertArrayHasKey('createdAt', $key);
        }
    }

    public function testActionKeysPagination()
    {
        $result = $this->controller->actionKeys();
        
        $this->assertArrayHasKey('page', $result);
        $this->assertArrayHasKey('perPage', $result);
        $this->assertArrayHasKey('total', $result);
        
        $this->assertIsInt($result['page']);
        $this->assertIsInt($result['perPage']);
        $this->assertIsInt($result['total']);
    }

    // ==================== PERFORMANCE ACTION TESTS ====================

    public function testActionPerformanceReturnsPerformanceData()
    {
        $result = $this->controller->actionPerformance();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
    }

    public function testActionPerformanceStructure()
    {
        $result = $this->controller->actionPerformance();
        
        $this->assertArrayHasKey('cacheOperations', $result);
        $this->assertArrayHasKey('responseTimes', $result);
        $this->assertArrayHasKey('recommendations', $result);
    }

    public function testActionPerformanceCacheOperations()
    {
        $result = $this->controller->actionPerformance();
        
        $operations = $result['cacheOperations'];
        $this->assertIsArray($operations);
        
        foreach ($operations as $operation => $stats) {
            $this->assertArrayHasKey('count', $stats);
            $this->assertArrayHasKey('avgTime', $stats);
        }
    }

    public function testActionPerformanceResponseTimes()
    {
        $result = $this->controller->actionPerformance();
        
        $responseTimes = $result['responseTimes'];
        $this->assertIsArray($responseTimes);
        
        foreach ($responseTimes as $time) {
            $this->assertIsFloat($time);
        }
    }

    public function testActionPerformanceRecommendations()
    {
        $result = $this->controller->actionPerformance();
        
        $recommendations = $result['recommendations'];
        $this->assertIsArray($recommendations);
        
        foreach ($recommendations as $recommendation) {
            $this->assertArrayHasKey('title', $recommendation);
            $this->assertArrayHasKey('description', $recommendation);
            $this->assertArrayHasKey('priority', $recommendation);
        }
    }

    // ==================== HEALTH ACTION TESTS ====================

    public function testActionHealthReturnsHealthData()
    {
        $result = $this->controller->actionHealth();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
    }

    public function testActionHealthStructure()
    {
        $result = $this->controller->actionHealth();
        
        $this->assertArrayHasKey('status', $result);
        $this->assertArrayHasKey('score', $result);
        $this->assertArrayHasKey('checks', $result);
        $this->assertArrayHasKey('timestamp', $result);
    }

    public function testActionHealthChecks()
    {
        $result = $this->controller->actionHealth();
        
        $checks = $result['checks'];
        $this->assertIsArray($checks);
        
        foreach ($checks as $check) {
            $this->assertArrayHasKey('name', $check);
            $this->assertArrayHasKey('status', $check);
            $this->assertArrayHasKey('message', $check);
        }
    }

    // ==================== FLUSH ACTION TESTS ====================

    public function testActionFlushReturnsSuccess()
    {
        $result = $this->controller->actionFlush();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }

    public function testActionFlushMessage()
    {
        $result = $this->controller->actionFlush();
        
        $this->assertStringContainsString('Cache flushed', $result['message']);
    }

    // ==================== WARM ACTION TESTS ====================

    public function testActionWarmReturnsSuccess()
    {
        $result = $this->controller->actionWarm();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }

    public function testActionWarmMessage()
    {
        $result = $this->controller->actionWarm();
        
        $this->assertStringContainsString('Cache warmed', $result['message']);
    }

    // ==================== OPTIMIZE ACTION TESTS ====================

    public function testActionOptimizeReturnsSuccess()
    {
        $result = $this->controller->actionOptimize();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }

    public function testActionOptimizeMessage()
    {
        $result = $this->controller->actionOptimize();
        
        $this->assertStringContainsString('Cache optimized', $result['message']);
    }

    // ==================== BEHAVIORS TESTS ====================

    public function testBehaviorsIncludesCors()
    {
        $behaviors = $this->controller->behaviors();
        
        $this->assertArrayHasKey('cors', $behaviors);
        $this->assertEquals(\yii\filters\Cors::class, $behaviors['cors']['class']);
    }

    public function testBehaviorsDisablesAuthentication()
    {
        $behaviors = $this->controller->behaviors();
        
        $this->assertArrayNotHasKey('authenticator', $behaviors);
    }

    public function testActionsReturnsEmptyArray()
    {
        $actions = $this->controller->actions();
        
        $this->assertIsArray($actions);
        $this->assertEmpty($actions);
    }

    // ==================== EDGE CASES ====================

    public function testActionClearWithEmptyModule()
    {
        $result = $this->controller->actionClear('');
        
        $this->assertTrue($result['success']);
    }

    public function testActionStatsAlwaysSuccessful()
    {
        for ($i = 0; $i < 5; $i++) {
            $result = $this->controller->actionStats();
            $this->assertTrue($result['success']);
        }
    }

    public function testActionKeysAlwaysSuccessful()
    {
        for ($i = 0; i < 5; $i++) {
            $result = $this->controller->actionKeys();
            $this->assertTrue($result['success']);
        }
    }

    public function testActionHealthAlwaysSuccessful()
    {
        for ($i = 0; $i < 5; $i++) {
            $result = $this->controller->actionHealth();
            $this->assertTrue($result['success']);
        }
    }

    public function testActionPerformanceAlwaysSuccessful()
    {
        for ($i = 0; $i < 5; $i++) {
            $result = $this->controller->actionPerformance();
            $this->assertTrue($result['success']);
        }
    }

    // ==================== DATA VALIDATION TESTS ====================

    public function testActionStatsDataTypes()
    {
        $result = $this->controller->actionStats();
        
        $this->assertIsFloat($result['hitRate']);
        $this->assertIsInt($result['totalKeys']);
        $this->assertIsInt($result['healthScore']);
        $this->assertIsString($result['usedMemory']);
        $this->assertIsString($result['limitMemory']);
        $this->assertIsString($result['healthStatus']);
    }

    public function testActionKeysDataTypes()
    {
        $result = $this->controller->actionKeys();
        
        $this->assertIsArray($result['keys']);
        $this->assertIsInt($result['total']);
        $this->assertIsInt($result['page']);
        $this->assertIsInt($result['perPage']);
    }

    public function testActionPerformanceDataTypes()
    {
        $result = $this->controller->actionPerformance();
        
        $this->assertIsArray($result['cacheOperations']);
        $this->assertIsArray($result['responseTimes']);
        $this->assertIsArray($result['recommendations']);
    }

    public function testActionHealthDataTypes()
    {
        $result = $this->controller->actionHealth();
        
        $this->assertIsString($result['status']);
        $this->assertIsInt($result['score']);
        $this->assertIsArray($result['checks']);
        $this->assertIsString($result['timestamp']);
    }
}
