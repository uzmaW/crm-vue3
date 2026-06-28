<?php

namespace frontend\tests\unit\controllers\api;

use frontend\controllers\api\KpiController;
use Yii;
use yii\base\Application;

/**
 * Unit tests for KpiController
 * 
 * @group api
 * @group kpi
 */
class KpiControllerTest extends \Codeception\Test\Unit
{
    /**
     * @var KpiController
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
        $this->controller = new KpiController('kpi', Yii::$app);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Yii::setApp(null);
    }

    // ==================== DASHBOARD ACTION TESTS ====================

    public function testActionDashboardReturnsKpiData()
    {
        $result = $this->controller->actionDashboard();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
    }

    public function testActionDashboardStructure()
    {
        $result = $this->controller->actionDashboard();
        
        // Should contain various KPI categories
        $this->assertArrayHasKey('summary', $result);
        $this->assertArrayHasKey('kpis', $result);
        $this->assertArrayHasKey('alerts', $result);
        $this->assertArrayHasKey('leaderboard', $result);
        $this->assertArrayHasKey('heatmap', $result);
    }

    public function testActionDashboardSummary()
    {
        $result = $this->controller->actionDashboard();
        
        $summary = $result['summary'];
        $this->assertIsArray($summary);
        
        foreach ($summary as $item) {
            $this->assertArrayHasKey('icon', $item);
            $this->assertArrayHasKey('label', $item);
            $this->assertArrayHasKey('value', $item);
            $this->assertArrayHasKey('color', $item);
        }
    }

    public function testActionDashboardKpisStructure()
    {
        $result = $this->controller->actionDashboard();
        
        $kpis = $result['kpis'];
        $this->assertIsArray($kpis);
        
        // Should have multiple KPI categories
        $this->assertArrayHasKey('financial', $kpis);
        $this->assertArrayHasKey('sales', $kpis);
        $this->assertArrayHasKey('customer', $kpis);
        $this->assertArrayHasKey('operational', $kpis);
        $this->assertArrayHasKey('support', $kpis);
    }

    public function testActionDashboardKpiItemStructure()
    {
        $result = $this->controller->actionDashboard();
        
        foreach ($result['kpis'] as $category => $kpiList) {
            foreach ($kpiList as $kpi) {
                $this->assertArrayHasKey('name', $kpi);
                $this->assertArrayHasKey('value', $kpi);
                $this->assertArrayHasKey('formatted', $kpi);
                $this->assertArrayHasKey('color', $kpi);
                $this->assertArrayHasKey('icon', $kpi);
                $this->assertArrayHasKey('period', $kpi);
                $this->assertArrayHasKey('trend', $kpi);
                $this->assertArrayHasKey('trendDirection', $kpi);
            }
        }
    }

    public function testActionDashboardAlertsStructure()
    {
        $result = $this->controller->actionDashboard();
        
        $alerts = $result['alerts'];
        $this->assertIsArray($alerts);
        
        foreach ($alerts as $alert) {
            $this->assertArrayHasKey('id', $alert);
            $this->assertArrayHasKey('type', $alert);
            $this->assertArrayHasKey('severity', $alert);
            $this->assertArrayHasKey('message', $alert);
            $this->assertArrayHasKey('timestamp', $alert);
            $this->assertArrayHasKey('icon', $alert);
        }
    }

    public function testActionDashboardLeaderboardStructure()
    {
        $result = $this->controller->actionDashboard();
        
        $leaderboard = $result['leaderboard'];
        $this->assertIsArray($leaderboard);
        
        foreach ($leaderboard as $item) {
            $this->assertArrayHasKey('rank', $item);
            $this->assertArrayHasKey('name', $item);
            $this->assertArrayHasKey('value', $item);
            $this->assertArrayHasKey('icon', $item);
            $this->assertArrayHasKey('color', $item);
        }
    }

    public function testActionDashboardHeatmapStructure()
    {
        $result = $this->controller->actionDashboard();
        
        $heatmap = $result['heatmap'];
        $this->assertIsArray($heatmap);
        
        foreach ($heatmap as $row) {
            $this->assertIsArray($row);
            foreach ($row as $cell) {
                $this->assertArrayHasKey('value', $cell);
                $this->assertArrayHasKey('color', $cell);
            }
        }
    }

    // ==================== CATEGORIES ACTION TESTS ====================

    public function testActionCategoriesReturnsCategories()
    {
        $result = $this->controller->actionCategories();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('categories', $result);
    }

    public function testActionCategoriesStructure()
    {
        $result = $this->controller->actionCategories();
        
        $categories = $result['categories'];
        $this->assertIsArray($categories);
        
        foreach ($categories as $category) {
            $this->assertArrayHasKey('key', $category);
            $this->assertArrayHasKey('name', $category);
            $this->assertArrayHasKey('icon', $category);
            $this->assertArrayHasKey('color', $category);
        }
    }

    public function testActionCategoriesContainsExpectedCategories()
    {
        $result = $this->controller->actionCategories();
        
        $categoryKeys = array_column($result['categories'], 'key');
        
        $this->assertContains('financial', $categoryKeys);
        $this->assertContains('sales', $categoryKeys);
        $this->assertContains('customer', $categoryKeys);
        $this->assertContains('operational', $categoryKeys);
        $this->assertContains('support', $categoryKeys);
    }

    // ==================== REALTIME ACTION TESTS ====================

    public function testActionRealtimeReturnsRealtimeData()
    {
        $result = $this->controller->actionRealtime();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('data', $result);
    }

    public function testActionRealtimeStructure()
    {
        $result = $this->controller->actionRealtime();
        
        $data = $result['data'];
        $this->assertArrayHasKey('metrics', $data);
        $this->assertArrayHasKey('trends', $data);
        $this->assertArrayHasKey('updates', $data);
    }

    public function testActionRealtimeMetrics()
    {
        $result = $this->controller->actionRealtime();
        
        $metrics = $result['data']['metrics'];
        $this->assertIsArray($metrics);
        
        foreach ($metrics as $metric) {
            $this->assertArrayHasKey('name', $metric);
            $this->assertArrayHasKey('value', $metric);
            $this->assertArrayHasKey('change', $metric);
        }
    }

    public function testActionRealtimeTrends()
    {
        $result = $this->controller->actionRealtime();
        
        $trends = $result['data']['trends'];
        $this->assertIsArray($trends);
        
        foreach ($trends as $trend) {
            $this->assertArrayHasKey('name', $trend);
            $this->assertArrayHasKey('direction', $trend);
            $this->assertArrayHasKey('percentage', $trend);
        }
    }

    // ==================== ALERTS ACTION TESTS ====================

    public function testActionAlertsReturnsAlerts()
    {
        $result = $this->controller->actionAlerts();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('alerts', $result);
    }

    public function testActionAlertsStructure()
    {
        $result = $this->controller->actionAlerts();
        
        $alerts = $result['alerts'];
        $this->assertIsArray($alerts);
        
        foreach ($alerts as $alert) {
            $this->assertArrayHasKey('id', $alert);
            $this->assertArrayHasKey('type', $alert);
            $this->assertArrayHasKey('severity', $alert);
            $this->assertArrayHasKey('message', $alert);
            $this->assertArrayHasKey('timestamp', $alert);
        }
    }

    public function testActionAlertsSeverityLevels()
    {
        $result = $this->controller->actionAlerts();
        
        $severities = array_column($result['alerts'], 'severity');
        
        // Should contain different severity levels
        $this->assertContains('critical', $severities);
        $this->assertContains('warning', $severities);
        $this->assertContains('info', $severities);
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

    public function testActionDashboardAlwaysSuccessful()
    {
        // Call multiple times to ensure consistency
        for ($i = 0; $i < 5; $i++) {
            $result = $this->controller->actionDashboard();
            $this->assertTrue($result['success']);
        }
    }

    public function testActionCategoriesAlwaysSuccessful()
    {
        for ($i = 0; $i < 5; $i++) {
            $result = $this->controller->actionCategories();
            $this->assertTrue($result['success']);
        }
    }

    public function testActionRealtimeAlwaysSuccessful()
    {
        for ($i = 0; $i < 5; $i++) {
            $result = $this->controller->actionRealtime();
            $this->assertTrue($result['success']);
        }
    }

    public function testActionAlertsAlwaysSuccessful()
    {
        for ($i = 0; $i < 5; $i++) {
            $result = $this->controller->actionAlerts();
            $this->assertTrue($result['success']);
        }
    }
}
