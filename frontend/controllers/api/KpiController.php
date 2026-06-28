<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;

class KpiController extends ActiveController
{
    public $modelClass = 'common\models\User';

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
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
     * Get ERP KPI Dashboard Data
     */
    public function actionDashboard(): array
    {
        return [
            'success' => true,
            'lastUpdated' => date('Y-m-d H:i:s'),
            'kpis' => [
                // Financial KPIs
                'financial' => [
                    [
                        'key' => 'revenue',
                        'name' => 'Total Revenue',
                        'value' => '$2,450,000',
                        'formatted' => '$2.45M',
                        'target' => '$3,000,000',
                        'progress' => 81.67,
                        'trend' => '+12.5%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '💰',
                        'period' => 'This Quarter',
                        'gauge' => [
                            'min' => 0,
                            'max' => 3000000,
                            'value' => 2450000,
                        ],
                    ],
                    [
                        'key' => 'profit_margin',
                        'name' => 'Profit Margin',
                        'value' => '24.5%',
                        'formatted' => '24.5%',
                        'target' => '25%',
                        'progress' => 98,
                        'trend' => '+2.1%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '📈',
                        'period' => 'This Quarter',
                    ],
                    [
                        'key' => 'expenses',
                        'name' => 'Operating Expenses',
                        'value' => '$1,850,000',
                        'formatted' => '$1.85M',
                        'target' => '$1,800,000',
                        'progress' => 102.78,
                        'trend' => '+4.2%',
                        'trendDirection' => 'down',
                        'color' => '#ef4444',
                        'icon' => '💸',
                        'period' => 'This Quarter',
                    ],
                    [
                        'key' => 'cash_flow',
                        'name' => 'Cash Flow',
                        'value' => '$600,000',
                        'formatted' => '$600K',
                        'target' => '$500,000',
                        'progress' => 120,
                        'trend' => '+8.3%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '💵',
                        'period' => 'This Month',
                    ],
                ],

                // Sales KPIs
                'sales' => [
                    [
                        'key' => 'total_sales',
                        'name' => 'Total Sales',
                        'value' => '1,247',
                        'formatted' => '1.25K',
                        'target' => '1,500',
                        'progress' => 83.13,
                        'trend' => '+15.2%',
                        'trendDirection' => 'up',
                        'color' => '#3b82f6',
                        'icon' => '🛒',
                        'period' => 'This Quarter',
                    ],
                    [
                        'key' => 'avg_deal_size',
                        'name' => 'Average Deal Size',
                        'value' => '$2,500',
                        'formatted' => '$2.5K',
                        'target' => '$3,000',
                        'progress' => 83.33,
                        'trend' => '+7.1%',
                        'trendDirection' => 'up',
                        'color' => '#3b82f6',
                        'icon' => '💼',
                        'period' => 'This Quarter',
                    ],
                    [
                        'key' => 'conversion_rate',
                        'name' => 'Conversion Rate',
                        'value' => '28.5%',
                        'formatted' => '28.5%',
                        'target' => '30%',
                        'progress' => 95,
                        'trend' => '+3.2%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '🎯',
                        'period' => 'This Quarter',
                    ],
                    [
                        'key' => 'sales_growth',
                        'name' => 'Sales Growth',
                        'value' => '18.2%',
                        'formatted' => '18.2%',
                        'target' => '20%',
                        'progress' => 91,
                        'trend' => '+2.5%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '📊',
                        'period' => 'YoY',
                    ],
                ],

                // Customer KPIs
                'customers' => [
                    [
                        'key' => 'total_customers',
                        'name' => 'Total Customers',
                        'value' => '2,847',
                        'formatted' => '2.85K',
                        'target' => '3,000',
                        'progress' => 94.9,
                        'trend' => '+12%',
                        'trendDirection' => 'up',
                        'color' => '#8b5cf6',
                        'icon' => '👥',
                        'period' => 'All Time',
                    ],
                    [
                        'key' => 'active_customers',
                        'name' => 'Active Customers',
                        'value' => '2,156',
                        'formatted' => '2.16K',
                        'target' => '2,500',
                        'progress' => 86.24,
                        'trend' => '+8.5%',
                        'trendDirection' => 'up',
                        'color' => '#8b5cf6',
                        'icon' => '✅',
                        'period' => 'This Month',
                    ],
                    [
                        'key' => 'retention_rate',
                        'name' => 'Retention Rate',
                        'value' => '92.5%',
                        'formatted' => '92.5%',
                        'target' => '95%',
                        'progress' => 97.37,
                        'trend' => '+1.2%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '🔄',
                        'period' => 'This Quarter',
                    ],
                    [
                        'key' => 'nps',
                        'name' => 'Net Promoter Score',
                        'value' => '72',
                        'formatted' => '72',
                        'target' => '80',
                        'progress' => 90,
                        'trend' => '+4',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '⭐',
                        'period' => 'This Quarter',
                    ],
                ],

                // Operational KPIs
                'operations' => [
                    [
                        'key' => 'productivity',
                        'name' => 'Employee Productivity',
                        'value' => '88%',
                        'formatted' => '88%',
                        'target' => '90%',
                        'progress' => 97.78,
                        'trend' => '+2.3%',
                        'trendDirection' => 'up',
                        'color' => '#f59e0b',
                        'icon' => '⚡',
                        'period' => 'This Month',
                    ],
                    [
                        'key' => 'utilization',
                        'name' => 'Resource Utilization',
                        'value' => '75%',
                        'formatted' => '75%',
                        'target' => '85%',
                        'progress' => 88.24,
                        'trend' => '-2.1%',
                        'trendDirection' => 'down',
                        'color' => '#f59e0b',
                        'icon' => '🔧',
                        'period' => 'This Month',
                    ],
                    [
                        'key' => 'on_time_delivery',
                        'name' => 'On-Time Delivery',
                        'value' => '96%',
                        'formatted' => '96%',
                        'target' => '98%',
                        'progress' => 97.96,
                        'trend' => '+1.5%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '📦',
                        'period' => 'This Quarter',
                    ],
                    [
                        'key' => 'quality_score',
                        'name' => 'Quality Score',
                        'value' => '94',
                        'formatted' => '94/100',
                        'target' => '95',
                        'progress' => 98.95,
                        'trend' => '+0.8',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '✨',
                        'period' => 'This Quarter',
                    ],
                ],

                // Technical KPIs
                'technical' => [
                    [
                        'key' => 'uptime',
                        'name' => 'System Uptime',
                        'value' => '99.9%',
                        'formatted' => '99.9%',
                        'target' => '100%',
                        'progress' => 99.9,
                        'trend' => '+0.1%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '🖥️',
                        'period' => 'Last 30 Days',
                    ],
                    [
                        'key' => 'response_time',
                        'name' => 'API Response Time',
                        'value' => '120ms',
                        'formatted' => '120 ms',
                        'target' => '100ms',
                        'progress' => 83.33,
                        'trend' => '-15%',
                        'trendDirection' => 'up',
                        'color' => '#3b82f6',
                        'icon' => '⚡',
                        'period' => 'Last Hour',
                    ],
                    [
                        'key' => 'error_rate',
                        'name' => 'Error Rate',
                        'value' => '0.02%',
                        'formatted' => '0.02%',
                        'target' => '0%',
                        'progress' => 99.98,
                        'trend' => '-0.01%',
                        'trendDirection' => 'up',
                        'color' => '#10b981',
                        'icon' => '🛡️',
                        'period' => 'Last 7 Days',
                    ],
                    [
                        'key' => 'requests',
                        'name' => 'API Requests',
                        'value' => '48,293',
                        'formatted' => '48.3K',
                        'target' => '50,000',
                        'progress' => 96.59,
                        'trend' => '+8.5%',
                        'trendDirection' => 'up',
                        'color' => '#3b82f6',
                        'icon' => '📡',
                        'period' => 'Today',
                    ],
                ],
            ],

            'charts' => [
                'revenueTrend' => [
                    'type' => 'line',
                    'title' => 'Revenue Trend',
                    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    'datasets' => [
                        [
                            'label' => 'This Year',
                            'data' => [200000, 250000, 300000, 350000, 400000, 450000],
                            'borderColor' => '#3b82f6',
                            'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                            'fill' => true,
                        ],
                        [
                            'label' => 'Last Year',
                            'data' => [180000, 220000, 260000, 290000, 330000, 360000],
                            'borderColor' => '#8b5cf6',
                            'backgroundColor' => 'rgba(139, 92, 246, 0.1)',
                            'fill' => true,
                        ],
                    ],
                ],
                'salesByCategory' => [
                    'type' => 'pie',
                    'title' => 'Sales by Category',
                    'labels' => ['Software', 'Services', 'Consulting', 'Training'],
                    'data' => [35, 25, 20, 20],
                    'colors' => ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'],
                ],
                'customerGrowth' => [
                    'type' => 'bar',
                    'title' => 'Customer Growth',
                    'labels' => ['Q1', 'Q2', 'Q3', 'Q4'],
                    'datasets' => [
                        [
                            'label' => 'New Customers',
                            'data' => [450, 520, 680, 820],
                            'backgroundColor' => '#10b981',
                        ],
                        [
                            'label' => 'Churned',
                            'data' => [120, 95, 80, 65],
                            'backgroundColor' => '#ef4444',
                        ],
                    ],
                ],
            ],

            'heatmap' => [
                'rows' => [
                    ['Module', 'Usage', 'Satisfaction', 'Issues'],
                    ['CRM', '92%', '95%', '5'],
                    ['AI Agents', '88%', '92%', '8'],
                    ['RAG Chatbot', '85%', '88%', '12'],
                    ['Media Library', '80%', '90%', '3'],
                    ['Face Detection', '75%', '91%', '2'],
                ],
                'colors' => [
                    ['#f0fdf4', '#dcfce7', '#bbf7d0', '#86efac', '#4ade80', '#22c55e'],
                    ['#fef3c7', '#fde68a', '#fcd34d', '#fbbf24', '#f59e0b'],
                    ['#fee2e2', '#fecaca', '#fca5a5', '#f87171', '#ef4444'],
                ],
            ],

            'leaderboard' => [
                [
                    'rank' => 1,
                    'name' => 'Sarah Chen',
                    'score' => 98,
                    'deals' => 45,
                    'revenue' => '$125,000',
                    'avatar' => 'SC',
                ],
                [
                    'rank' => 2,
                    'name' => 'John Doe',
                    'score' => 95,
                    'deals' => 38,
                    'revenue' => '$110,000',
                    'avatar' => 'JD',
                ],
                [
                    'rank' => 3,
                    'name' => 'Mike Johnson',
                    'score' => 92,
                    'deals' => 32,
                    'revenue' => '$95,000',
                    'avatar' => 'MJ',
                ],
                [
                    'rank' => 4,
                    'name' => 'Elena Kozlov',
                    'score' => 88,
                    'deals' => 28,
                    'revenue' => '$85,000',
                    'avatar' => 'EK',
                ],
                [
                    'rank' => 5,
                    'name' => 'James Wilson',
                    'score' => 85,
                    'deals' => 25,
                    'revenue' => '$75,000',
                    'avatar' => 'JW',
                ],
            ],

            'summary' => [
                'totalRevenue' => '$2,450,000',
                'totalCustomers' => '2,847',
                'totalSales' => '1,247',
                'activeProjects' => '42',
                'systemHealth' => '99.9%',
            ],
        ];
    }

    /**
     * Get KPI categories
     */
    public function actionCategories(): array
    {
        return [
            'success' => true,
            'categories' => [
                [
                    'key' => 'financial',
                    'name' => 'Financial',
                    'icon' => '💰',
                    'color' => '#10b981',
                    'description' => 'Revenue, expenses, and profitability metrics',
                ],
                [
                    'key' => 'sales',
                    'name' => 'Sales',
                    'icon' => '🛒',
                    'color' => '#3b82f6',
                    'description' => 'Sales performance and conversion metrics',
                ],
                [
                    'key' => 'customers',
                    'name' => 'Customers',
                    'icon' => '👥',
                    'color' => '#8b5cf6',
                    'description' => 'Customer acquisition and retention metrics',
                ],
                [
                    'key' => 'operations',
                    'name' => 'Operations',
                    'icon' => '🔧',
                    'color' => '#f59e0b',
                    'description' => 'Productivity and efficiency metrics',
                ],
                [
                    'key' => 'technical',
                    'name' => 'Technical',
                    'icon' => '🖥️',
                    'color' => '#06b6d4',
                    'description' => 'System performance and reliability metrics',
                ],
            ],
        ];
    }

    /**
     * Get real-time KPI updates
     */
    public function actionRealtime(): array
    {
        return [
            'success' => true,
            'timestamp' => date('Y-m-d H:i:s'),
            'updates' => [
                [
                    'kpi' => 'revenue',
                    'newValue' => '$2,458,500',
                    'oldValue' => '$2,450,000',
                    'change' => '+8,500',
                    'timestamp' => date('Y-m-d H:i:s'),
                ],
                [
                    'kpi' => 'total_sales',
                    'newValue' => '1,252',
                    'oldValue' => '1,247',
                    'change' => '+5',
                    'timestamp' => date('Y-m-d H:i:s'),
                ],
                [
                    'kpi' => 'total_customers',
                    'newValue' => '2,851',
                    'oldValue' => '2,847',
                    'change' => '+4',
                    'timestamp' => date('Y-m-d H:i:s'),
                ],
            ],
            'notifications' => [
                'New sale recorded: $1,500',
                'New customer registered',
                'System performance: All green',
            ],
        ];
    }

    /**
     * Get KPI alerts
     */
    public function actionAlerts(): array
    {
        return [
            'success' => true,
            'critical' => [
                [
                    'id' => 1,
                    'title' => 'High Error Rate on API Gateway',
                    'message' => 'Error rate has increased to 0.5% in the last hour',
                    'kpi' => 'error_rate',
                    'severity' => 'critical',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'status' => 'unresolved',
                ],
            ],
            'warning' => [
                [
                    'id' => 2,
                    'title' => 'Low Conversion Rate',
                    'message' => 'Conversion rate dropped to 25% this week',
                    'kpi' => 'conversion_rate',
                    'severity' => 'warning',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'status' => 'investigating',
                ],
            ],
            'info' => [
                [
                    'id' => 3,
                    'title' => 'New Revenue Record',
                    'message' => 'Monthly revenue exceeded $2M for the first time',
                    'kpi' => 'revenue',
                    'severity' => 'info',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'status' => 'resolved',
                ],
            ],
        ];
    }
}
