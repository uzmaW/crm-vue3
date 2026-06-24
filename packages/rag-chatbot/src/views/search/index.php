<?php

declare(strict_types=1);

use packages\rag\src\models\KnowledgeBase;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var string $query */
/* @var array $results */
/* @var float $searchTime */
/* @var KnowledgeBase[] $knowledgeBases */

$this->title = 'Search';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rag-search">
    <h1>Knowledge Base Search</h1>

    <!-- Search Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?= Url::to( ['index'] ) ?>">
                <div class="input-group input-group-lg">
                    <input type="text"
                           name="q"
                           class="form-control"
                           placeholder="Search documents..."
                           value="<?= Html::encode( $query ) ?>"
                           autofocus
                           id="search-input">
                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>
                </div>
            </form>

            <?php if ( !empty( $query ) ): ?>
            <div class="mt-2 text-muted">
                Found <strong><?= count( $results ) ?></strong> results
                in <strong><?= $searchTime ?></strong>ms
                <?php if ( !empty( $results ) ): ?>
                    | Search method: Hybrid (Vector + Fulltext)
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Search Results -->
    <?php if ( !empty( $results ) ): ?>
    <div class="search-results">
        <?php foreach ( $results as $index => $result ): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title">
                            <?= Html::encode( $result['document_title'] ?? 'Document #' . $result['document_id'] ) ?>
                        </h5>
                        <p class="card-text"><?= Html::encode( $result['content'] ) ?></p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-<?= $result['type'] === 'hybrid' ? 'success' : ( $result['type'] === 'vector' ? 'primary' : 'secondary' ) ?>">
                            <?= ucfirst( $result['type'] ) ?>
                        </span>
                        <br>
                        <small class="text-muted">
                            Score: <?= round( $result['combined_score'] * 100, 1 ) ?>%
                        </small>
                    </div>
                </div>
                <div class="mt-2">
                    <small class="text-muted">
                        Vector: <?= round( $result['vector_score'] * 100, 1 ) ?>% |
                        Fulltext: <?= round( $result['fulltext_score'] * 100, 1 ) ?>%
                    </small>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php elseif ( !empty( $query ) ): ?>
    <div class="alert alert-info">
        No results found for "<?= Html::encode( $query ) ?>". Try different keywords.
    </div>
    <?php endif; ?>

    <!-- Knowledge Bases -->
    <?php if ( !empty( $knowledgeBases ) ): ?>
    <div class="card mt-4">
        <div class="card-header">Knowledge Bases</div>
        <div class="card-body">
            <div class="list-group list-group-flush">
                <?php foreach ( $knowledgeBases as $kb ): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= Html::encode( $kb->name ) ?></strong>
                        <br>
                        <small class="text-muted"><?= $kb->document_count ?> documents</small>
                    </div>
                    <div>
                        <?= Html::a( 'Reindex', ['reindex', 'kbId' => $kb->id], [
                            'class' => 'btn btn-outline-warning btn-sm',
                            'data' => ['confirm' => 'Reindex all documents? This may take a while.'],
                        ] ) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
$js = <<<'JS'
                            // Search suggestions
                            const searchInput = document.getElementById('search-input');
                            let debounceTimer;

                            if (searchInput) {
                                searchInput.addEventListener('input', function(e) {
                                    clearTimeout(debounceTimer);
                                    debounceTimer = setTimeout(() => {
                                        const query = e.target.value;
                                        if (query.length >= 2) {
                                            fetch('/rag/search/suggest?q=' + encodeURIComponent(query))
                                                .then(r => r.json())
                                                .then(data => {
                                                    // Handle suggestions if needed
                                                    console.log('Suggestions:', data.suggestions);
                                                });
                                        }
                                    }, 300);
                                });
                            }
                            JS;
$this->registerJs( $js );
?>
