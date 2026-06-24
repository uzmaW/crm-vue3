<?php

declare(strict_types=1);

namespace packages\rag\src\controllers;

use packages\rag\src\models\KnowledgeBase;
use packages\rag\src\services\EmbeddingCreator;
use packages\rag\src\services\FulltextSearch;
use packages\rag\src\services\HybridSearch;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class SearchController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly HybridSearch $hybridSearch,
        private readonly EmbeddingCreator $embeddingCreator,
        private readonly FulltextSearch $fulltextSearch,
        $config = []
    ) {
        parent::__construct( $id, $module, $config );
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['@']]],
            ],
        ];
    }

    /**
     * Main search page.
     */
    public function actionIndex(): string
    {
        $query = Yii::$app->request->get( 'q', '' );
        $tenantId = Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0;
        $results = [];
        $searchTime = 0;

        if ( !empty( $query ) )
        {
            $start = microtime( true );
            $results = $this->hybridSearch->search( $query, $tenantId, 20 );
            $searchTime = round( ( microtime( true ) - $start ) * 1000, 2 );
        }

        $knowledgeBases = KnowledgeBase::find()
            ->where( ['tenant_id' => $tenantId] )
            ->orderBy( 'name' )
            ->all();

        return $this->render( 'index', [
            'query' => $query,
            'results' => $results,
            'searchTime' => $searchTime,
            'knowledgeBases' => $knowledgeBases,
        ] );
    }

    /**
     * API endpoint for search.
     */
    public function actionApi(): \yii\web\Response
    {
        $query = Yii::$app->request->get( 'q', '' );
        $tenantId = Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0;
        $limit = (int) Yii::$app->request->get( 'limit', 10 );

        $results = $this->hybridSearch->search( $query, $tenantId, $limit );

        return $this->asJson( [
            'query' => $query,
            'results' => $results,
            'count' => count( $results ),
        ] );
    }

    /**
     * Get search suggestions.
     */
    public function actionSuggest(): \yii\web\Response
    {
        $partial = Yii::$app->request->get( 'q', '' );
        $tenantId = Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0;

        $suggestions = $this->fulltextSearch->getSuggestions( $partial, $tenantId, 5 );

        return $this->asJson( ['suggestions' => $suggestions] );
    }

    /**
     * Reindex knowledge base.
     */
    public function actionReindex( int $kbId ): \yii\web\Response
    {
        $kb = KnowledgeBase::findOne( $kbId );
        if ( $kb === null )
        {
            Yii::$app->session->setFlash( 'error', 'Knowledge base not found.' );
            return $this->redirect( ['index'] );
        }

        $results = $this->embeddingCreator->reindexKnowledgeBase( $kb );

        Yii::$app->session->setFlash( 'success', sprintf(
            'Reindexed: %d documents, %d chunks, %d embeddings',
            $results['documents_processed'],
            $results['chunks_created'],
            $results['embeddings_created']
        ) );

        return $this->redirect( ['index'] );
    }

    /**
     * Search statistics.
     */
    public function actionStats( int $kbId ): \yii\web\Response
    {
        $kb = KnowledgeBase::findOne( $kbId );
        $tenantId = $kb?->tenant_id ?? Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0;

        $stats = $this->hybridSearch->getStats( $tenantId );

        return $this->asJson( $stats );
    }
}
