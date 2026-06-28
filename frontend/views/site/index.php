<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Nexus Platform';
$this->params['meta_description'] = 'Nexus Platform — a modern operations suite for CRM, RAG, AI agents, media, realtime and tenant workflows.';
$this->params['meta_keywords'] = 'nexus, platform, crm, rag, ai, realtime';
?>

<!-- Hero Section -->
<section class="nx-hero">
    <div class="nx-orbs">
        <div class="nx-orb nx-orb-1"></div>
        <div class="nx-orb nx-orb-2"></div>
        <div class="nx-orb nx-orb-3"></div>
    </div>
    <div class="nx-grid-overlay"></div>
    <div class="nx-hero-content">
        <div class="nx-hero-badge">
            <span class="nx-badge-dot"></span>
            Platform v2.0 — Now with AI Agents &amp; RAG
        </div>
        <h1 class="nx-hero-title">
            <span class="nx-hero-line">Your Unified</span>
            <span class="nx-hero-line nx-gradient-text">Operations Suite</span>
        </h1>
        <p class="nx-hero-subtitle">
            CRM, AI Agents, RAG Chatbot, Face Detection, Media Library, Page CMS
            — all powered by a multi-tenant architecture with real-time collaboration.
        </p>
        <div class="nx-hero-actions">
            <?= Html::a(
                '<span>🚀</span> Open Vue Dashboard',
                ['/vue/dist/'],
                ['class' => 'nx-btn nx-btn-primary']
            ) ?>
            <?= Html::a(
                '<span>📋</span> PHP Modules',
                '#modules',
                ['class' => 'nx-btn nx-btn-secondary']
            ) ?>
        </div>
        <div class="nx-hero-stats">
            <div class="nx-hero-stat">
                <span class="nx-hero-stat-value">2,847</span>
                <span class="nx-hero-stat-label">Contacts</span>
            </div>
            <div class="nx-hero-stat">
                <span class="nx-hero-stat-value">342</span>
                <span class="nx-hero-stat-label">Deals</span>
            </div>
            <div class="nx-hero-stat">
                <span class="nx-hero-stat-value">12</span>
                <span class="nx-hero-stat-label">AI Agents</span>
            </div>
            <div class="nx-hero-stat">
                <span class="nx-hero-stat-value">8</span>
                <span class="nx-hero-stat-label">KBs</span>
            </div>
        </div>
    </div>
</section>

<!-- Modules Section -->
<section id="modules" class="nx-section">
    <div class="nx-section-header">
        <span class="nx-section-tag">Modules</span>
        <h2 class="nx-section-title">Everything you need, <span class="nx-gradient-text">nothing you don't</span></h2>
        <p class="nx-section-desc">8 integrated modules that work together seamlessly.</p>
    </div>

    <div class="nx-modules-grid">
        <!-- Tenant Management -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #6366f1, #a5b4fc);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #6366f1, #a5b4fc);">
                    <span class="nx-module-icon">🏢</span>
                </div>
                <h3 class="nx-module-name">Tenant Management</h3>
                <p class="nx-module-desc">Multi-tenant provisioning with isolated data planes and access control.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">8</span>
                    <span class="nx-module-stat-label">tenants active</span>
                </div>
                <?= Html::a('Open Module →', ['/tenant/tenant/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>

        <!-- CRM -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #7c3aed, #a78bfa);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #7c3aed, #a78bfa);">
                    <span class="nx-module-icon">👥</span>
                </div>
                <h3 class="nx-module-name">CRM</h3>
                <p class="nx-module-desc">Track leads, deals, companies and pipeline activity with a clean dashboard.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">2,847</span>
                    <span class="nx-module-stat-label">contacts managed</span>
                </div>
                <?= Html::a('Open Module →', ['/crm/dashboard/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>

        <!-- AI Agents -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #10b981, #34d399);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #10b981, #34d399);">
                    <span class="nx-module-icon">🤖</span>
                </div>
                <h3 class="nx-module-name">AI Agents</h3>
                <p class="nx-module-desc">Create, configure and chat with AI agents powered by OpenAI or Ollama.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">12</span>
                    <span class="nx-module-stat-label">agents deployed</span>
                </div>
                <?= Html::a('Open Module →', ['/ai/agent/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>

        <!-- RAG Chatbot -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                    <span class="nx-module-icon">📚</span>
                </div>
                <h3 class="nx-module-name">RAG Chatbot</h3>
                <p class="nx-module-desc">Build knowledge bases from documents and chat with context-aware AI.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">8</span>
                    <span class="nx-module-stat-label">knowledge bases</span>
                </div>
                <?= Html::a('Open Module →', ['/rag/rag/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>

        <!-- Face Detection -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #ef4444, #fca5a5);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #ef4444, #fca5a5);">
                    <span class="nx-module-icon">🔍</span>
                </div>
                <h3 class="nx-module-name">Face Detection</h3>
                <p class="nx-module-desc">Detect, group and search faces across uploaded media for verification.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">456</span>
                    <span class="nx-module-stat-label">faces indexed</span>
                </div>
                <?= Html::a('Open Module →', ['/face/face/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>

        <!-- Upload & Media -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #ec4899, #f9a8d4);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #ec4899, #f9a8d4);">
                    <span class="nx-module-icon">🖼️</span>
                </div>
                <h3 class="nx-module-name">Media Library</h3>
                <p class="nx-module-desc">Upload, organize and serve images, documents and videos with CDN support.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">1,203</span>
                    <span class="nx-module-stat-label">files stored</span>
                </div>
                <?= Html::a('Open Module →', ['/upload/media/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>

        <!-- Page CMS -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #8b5cf6, #c4b5fd);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #8b5cf6, #c4b5fd);">
                    <span class="nx-module-icon">📄</span>
                </div>
                <h3 class="nx-module-name">Page CMS</h3>
                <p class="nx-module-desc">Create and manage pages with templates, blocks and a visual editor.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">89</span>
                    <span class="nx-module-stat-label">pages published</span>
                </div>
                <?= Html::a('Open Module →', ['/page/page/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>

        <!-- AI Chat -->
        <div class="nx-module-card">
            <div class="nx-module-glow" style="background: linear-gradient(135deg, #06b6d4, #67e8f9);"></div>
            <div class="nx-module-inner">
                <div class="nx-module-icon-wrap" style="background: linear-gradient(135deg, #06b6d4, #67e8f9);">
                    <span class="nx-module-icon">💬</span>
                </div>
                <h3 class="nx-module-name">AI Chat</h3>
                <p class="nx-module-desc">General-purpose AI chat sessions with provider selection and history.</p>
                <div class="nx-module-stats">
                    <span class="nx-module-stat">34</span>
                    <span class="nx-module-stat-label">active sessions</span>
                </div>
                <?= Html::a('Open Module →', ['/ai-chat/chat/index'], ['class' => 'nx-module-link']) ?>
            </div>
        </div>
    </div>
</section>

<!-- Tech Stack -->
<section class="nx-section">
    <div class="nx-section-header">
        <span class="nx-section-tag">Tech Stack</span>
        <h2 class="nx-section-title">Built with <span class="nx-gradient-text">modern tools</span></h2>
    </div>
    <div class="nx-tech-grid">
        <div class="nx-tech-card"><span class="nx-tech-icon">💚</span><span class="nx-tech-name">Vue 3</span><span class="nx-tech-role">Frontend</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">⚡</span><span class="nx-tech-name">Vite</span><span class="nx-tech-role">Build Tool</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">🍍</span><span class="nx-tech-name">Pinia</span><span class="nx-tech-role">State</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">🔷</span><span class="nx-tech-name">Yii2</span><span class="nx-tech-role">Backend</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">🐘</span><span class="nx-tech-name">PHP 8.2</span><span class="nx-tech-role">Runtime</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">🗄️</span><span class="nx-tech-name">MySQL</span><span class="nx-tech-role">Database</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">🧠</span><span class="nx-tech-name">OpenAI</span><span class="nx-tech-role">AI Provider</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">🦙</span><span class="nx-tech-name">Ollama</span><span class="nx-tech-role">Local AI</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">📡</span><span class="nx-tech-name">WebSocket</span><span class="nx-tech-role">Realtime</span></div>
        <div class="nx-tech-card"><span class="nx-tech-icon">🐳</span><span class="nx-tech-name">Docker</span><span class="nx-tech-role">Deploy</span></div>
    </div>
</section>
