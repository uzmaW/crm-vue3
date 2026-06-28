<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;

class DashboardController extends ActiveController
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

    public function actionStats(): array
    {
        return [
            'totalUsers' => 1247,
            'activeModules' => 8,
            'systemUptime' => '99.9%',
            'apiCalls' => 48293,
            'systemLoad' => [
                'cpu' => 42,
                'memory' => 68,
                'disk' => 34,
                'network' => 23,
            ],
            'performance' => [
                'avgResponseTime' => 1.2,
                'requestsPerSecond' => 156,
                'errorRate' => 0.02,
                'cacheHitRate' => 94.5,
            ],
            'modules' => [
                'crm' => [
                    'contacts' => 2847,
                    'deals' => 342,
                    'companies' => 156,
                    'trend' => '+12%',
                    'growth' => [12, 15, 18, 14, 22, 19, 25],
                ],
                'aiAgents' => [
                    'agents' => 12,
                    'active' => 9,
                    'conversations' => 1247,
                    'trend' => '+8%',
                    'growth' => [8, 10, 12, 15, 11, 18, 20],
                ],
                'aiChat' => [
                    'sessions' => 89,
                    'messages' => 3421,
                    'satisfaction' => 92,
                    'trend' => '+23%',
                    'growth' => [15, 20, 25, 30, 28, 35, 40],
                ],
                'rag' => [
                    'documents' => 342,
                    'chunks' => 12400,
                    'queries' => 892,
                    'trend' => '+15%',
                    'growth' => [5, 8, 12, 10, 15, 18, 22],
                ],
                'media' => [
                    'files' => 1203,
                    'storage' => '2.4 GB',
                    'types' => 12,
                    'trend' => '+5%',
                    'growth' => [80, 85, 90, 88, 92, 95, 98],
                ],
                'pages' => [
                    'pages' => 89,
                    'templates' => 12,
                    'drafts' => 8,
                    'trend' => '+3%',
                    'growth' => [10, 12, 11, 14, 13, 16, 15],
                ],
                'face' => [
                    'detections' => 456,
                    'accuracy' => 94,
                    'collections' => 8,
                    'trend' => '+18%',
                    'growth' => [20, 25, 30, 28, 35, 40, 45],
                ],
                'tenants' => [
                    'tenants' => 8,
                    'active' => 6,
                    'users' => 1247,
                    'trend' => '+2%',
                    'growth' => [6, 6, 7, 7, 8, 8, 8],
                ],
            ],
            'recentActivity' => [
                [
                    'id' => 1,
                    'type' => 'contact',
                    'action' => 'New contact added',
                    'detail' => 'Sarah Chen from TechStart',
                    'time' => '2 minutes ago',
                    'icon' => '👤',
                ],
                [
                    'id' => 2,
                    'type' => 'deal',
                    'action' => 'Deal stage updated',
                    'detail' => 'Enterprise License moved to Negotiation',
                    'time' => '15 minutes ago',
                    'icon' => '💰',
                ],
                [
                    'id' => 3,
                    'type' => 'ai',
                    'action' => 'AI Agent trained',
                    'detail' => 'Sales Assistant updated with new data',
                    'time' => '1 hour ago',
                    'icon' => '🤖',
                ],
                [
                    'id' => 4,
                    'type' => 'media',
                    'action' => 'Files uploaded',
                    'detail' => '24 new media files processed',
                    'time' => '2 hours ago',
                    'icon' => '📁',
                ],
                [
                    'id' => 5,
                    'type' => 'rag',
                    'action' => 'Knowledge base updated',
                    'detail' => 'Product Docs: 15 new documents indexed',
                    'time' => '3 hours ago',
                    'icon' => '📚',
                ],
                [
                    'id' => 6,
                    'type' => 'page',
                    'action' => 'Page published',
                    'detail' => 'API Documentation v2.1',
                    'time' => '4 hours ago',
                    'icon' => '📄',
                ],
                [
                    'id' => 7,
                    'type' => 'face',
                    'action' => 'Faces detected',
                    'detail' => '12 new faces in employee collection',
                    'time' => '5 hours ago',
                    'icon' => '🔍',
                ],
                [
                    'id' => 8,
                    'type' => 'tenant',
                    'action' => 'Tenant activated',
                    'detail' => 'Acme Corp workspace enabled',
                    'time' => '6 hours ago',
                    'icon' => '🏢',
                ],
            ],
        ];
    }

    public function actionModules(): array
    {
        return [
            [
                'key' => 'crm',
                'name' => 'CRM',
                'description' => 'Customer Relationship Management',
                'icon' => '👥',
                'color' => '#06b6d4',
                'gradient' => 'from-cyan-500 to-blue-600',
                'capabilities' => [
                    'Contact management with 360° view',
                    'Deal pipeline with stages and forecasting',
                    'Company profiles and relationships',
                    'Activity tracking and reminders',
                    'Advanced reporting and analytics',
                ],
                'stats' => ['contacts' => 2847, 'deals' => 342, 'companies' => 156],
                'route' => '/crm',
                'trend' => '+12%',
                'satisfaction' => 95,
            ],
            [
                'key' => 'ai_agents',
                'name' => 'AI Agents',
                'description' => 'Autonomous AI Agents for Business',
                'icon' => '🤖',
                'color' => '#10b981',
                'gradient' => 'from-emerald-500 to-teal-600',
                'capabilities' => [
                    'Create and train custom AI agents',
                    'Multi-agent orchestration',
                    'Task automation and scheduling',
                    'Performance monitoring and analytics',
                    'Integration with external APIs',
                ],
                'stats' => ['agents' => 12, 'active' => 9, 'conversations' => 1247],
                'route' => '/ai/agents',
                'trend' => '+8%',
                'satisfaction' => 92,
            ],
            [
                'key' => 'ai_chat',
                'name' => 'AI Chat',
                'description' => 'Intelligent Conversational AI',
                'icon' => '💬',
                'color' => '#f59e0b',
                'gradient' => 'from-amber-500 to-orange-600',
                'capabilities' => [
                    'Multi-model support (GPT-4, Claude, Ollama)',
                    'Context-aware conversations',
                    'Session history and persistence',
                    'Code generation and analysis',
                    'Custom system prompts',
                ],
                'stats' => ['sessions' => 89, 'messages' => 3421, 'satisfaction' => 92],
                'route' => '/ai/chat',
                'trend' => '+23%',
                'satisfaction' => 92,
            ],
            [
                'key' => 'rag',
                'name' => 'RAG Chatbot',
                'description' => 'Retrieval-Augmented Generation',
                'icon' => '📚',
                'color' => '#ef4444',
                'gradient' => 'from-red-500 to-rose-600',
                'capabilities' => [
                    'Knowledge base management',
                    'Document ingestion and chunking',
                    'Semantic search with vector DB',
                    'Source citations and grounding',
                    'Multi-KB aggregation',
                ],
                'stats' => ['documents' => 342, 'chunks' => 12400, 'queries' => 892],
                'route' => '/rag',
                'trend' => '+15%',
                'satisfaction' => 88,
            ],
            [
                'key' => 'media',
                'name' => 'Media Library',
                'description' => 'Digital Asset Management',
                'icon' => '🎨',
                'color' => '#8b5cf6',
                'gradient' => 'from-violet-500 to-purple-600',
                'capabilities' => [
                    'Upload and organize media files',
                    'Image optimization and thumbnails',
                    'Video transcoding',
                    'Tagging and categorization',
                    'CDN-ready asset delivery',
                ],
                'stats' => ['files' => 1203, 'storage' => '2.4 GB', 'types' => 12],
                'route' => '/media',
                'trend' => '+5%',
                'satisfaction' => 90,
            ],
            [
                'key' => 'pages',
                'name' => 'Page CMS',
                'description' => 'Content Management System',
                'icon' => '📄',
                'color' => '#ec4899',
                'gradient' => 'from-pink-500 to-fuchsia-600',
                'capabilities' => [
                    'WYSIWYG page editor',
                    'Drag-and-drop layout builder',
                    'Template gallery',
                    'SEO optimization tools',
                    'Version control and publishing',
                ],
                'stats' => ['pages' => 89, 'templates' => 12, 'drafts' => 8],
                'route' => '/pages',
                'trend' => '+3%',
                'satisfaction' => 87,
            ],
            [
                'key' => 'face',
                'name' => 'Face Detection',
                'description' => 'AI-Powered Facial Recognition',
                'icon' => '🔍',
                'color' => '#14b8a6',
                'gradient' => 'from-teal-500 to-emerald-600',
                'capabilities' => [
                    'Real-time face detection',
                    'Face recognition and matching',
                    'Collection management',
                    'Liveness detection',
                    'Privacy-compliant processing',
                ],
                'stats' => ['detections' => 456, 'accuracy' => 94, 'collections' => 8],
                'route' => '/face',
                'trend' => '+18%',
                'satisfaction' => 91,
            ],
            [
                'key' => 'tenants',
                'name' => 'Tenant Management',
                'description' => 'Multi-Tenant Workspace Administration',
                'icon' => '🏢',
                'color' => '#6366f1',
                'gradient' => 'from-indigo-500 to-blue-600',
                'capabilities' => [
                    'Multi-tenant workspace isolation',
                    'User role and permission management',
                    'Resource allocation and quotas',
                    'Usage monitoring and billing',
                    'Tenant-specific customization',
                ],
                'stats' => ['tenants' => 8, 'active' => 6, 'users' => 1247],
                'route' => '/tenants',
                'trend' => '+2%',
                'satisfaction' => 93,
            ],
        ];
    }
}
