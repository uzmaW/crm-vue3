<?php

declare(strict_types=1);

namespace tests\unit\embedding;

use Codeception\Test\Unit;
use packages\rag\src\providers\LocalTfidfProvider;
use packages\rag\src\providers\LocalRandomProjectionProvider;
use packages\rag\src\providers\LocalOnnxProvider;
use packages\rag\src\providers\EmbeddingProviderFactory;

class LocalEmbeddingTest extends Unit
{
    public function testTfidfProviderCreatesEmbedding(): void
    {
        $provider = new LocalTfidfProvider(128);
        
        $embedding = $provider->embed('Hello world, this is a test');
        
        $this->assertIsArray($embedding);
        $this->assertCount(128, $embedding);
        
        // Check all values are floats
        foreach ($embedding as $value) {
            $this->assertIsFloat($value);
        }
    }

    public function testTfidfProviderBatchEmbedding(): void
    {
        $provider = new LocalTfidfProvider(64);
        
        $texts = [
            'Hello world',
            'This is a test',
            'PHP is awesome',
        ];
        
        $embeddings = $provider->embedBatch($texts);
        
        $this->assertCount(3, $embeddings);
        foreach ($embeddings as $embedding) {
            $this->assertCount(64, $embedding);
        }
    }

    public function testTfidfProviderDimension(): void
    {
        $provider = new LocalTfidfProvider(256);
        $this->assertEquals(256, $provider->getDimension());
    }

    public function testTfidfProviderName(): void
    {
        $provider = new LocalTfidfProvider();
        $this->assertEquals('local-tfidf', $provider->getName());
    }

    public function testRandomProjectionProviderCreatesEmbedding(): void
    {
        $provider = new LocalRandomProjectionProvider(128);
        
        $embedding = $provider->embed('Hello world, this is a test');
        
        $this->assertIsArray($embedding);
        $this->assertCount(128, $embedding);
    }

    public function testRandomProjectionProviderConsistency(): void
    {
        $provider = new LocalRandomProjectionProvider(64, 42);
        
        $embedding1 = $provider->embed('Test text');
        $embedding2 = $provider->embed('Test text');
        
        // Same input should produce same output with same seed
        $this->assertEquals($embedding1, $embedding2);
    }

    public function testOnnxProviderCreatesEmbedding(): void
    {
        $provider = new LocalOnnxProvider(128);
        
        $embedding = $provider->embed('Hello world, this is a test');
        
        $this->assertIsArray($embedding);
        $this->assertCount(128, $embedding);
    }

    public function testOnnxProviderBatchEmbedding(): void
    {
        $provider = new LocalOnnxProvider(64);
        
        $texts = ['Test 1', 'Test 2', 'Test 3'];
        $embeddings = $provider->embedBatch($texts);
        
        $this->assertCount(3, $embeddings);
    }

    public function testFactoryCreatesLocalProviders(): void
    {
        $tfidf = EmbeddingProviderFactory::create('local-tfidf');
        $this->assertInstanceOf(LocalTfidfProvider::class, $tfidf);
        
        $rp = EmbeddingProviderFactory::create('local-random-projection');
        $this->assertInstanceOf(LocalRandomProjectionProvider::class, $rp);
        
        $onnx = EmbeddingProviderFactory::create('local-onnx');
        $this->assertInstanceOf(LocalOnnxProvider::class, $onnx);
    }

    public function testFactoryGetAvailable(): void
    {
        $available = EmbeddingProviderFactory::getAvailable();
        
        $this->assertArrayHasKey('local-tfidf', $available);
        $this->assertArrayHasKey('local-random-projection', $available);
        $this->assertArrayHasKey('local-onnx', $available);
    }

    public function testFactoryGetRecommended(): void
    {
        $recommended = EmbeddingProviderFactory::getRecommended();
        
        $this->assertContains($recommended, [
            'local-server',
            'local-random-projection',
        ]);
    }

    public function testSimilarTextsHaveSimilarEmbeddings(): void
    {
        $provider = new LocalRandomProjectionProvider(128, 42);
        
        $embedding1 = $provider->embed('What is PHP programming language?');
        $embedding2 = $provider->embed('Tell me about PHP coding');
        $embedding3 = $provider->embed('How to cook pasta?');
        
        // Similar texts should have higher cosine similarity
        $sim12 = $this->cosineSimilarity($embedding1, $embedding2);
        $sim13 = $this->cosineSimilarity($embedding1, $embedding3);
        
        $this->assertGreaterThan($sim13, $sim12);
    }

    private function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0;
        $normA = 0;
        $normB = 0;
        
        for ($i = 0; $i < count($a); $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] ** 2;
            $normB += $b[$i] ** 2;
        }
        
        $normA = sqrt($normA);
        $normB = sqrt($normB);
        
        if ($normA == 0 || $normB == 0) {
            return 0.0;
        }
        
        return $dot / ($normA * $normB);
    }
}
