<?php

namespace Tests\Unit;

use App\Services\CctRagService;
use App\Services\CctSearchService;
use App\Services\GeminiEmbeddingService;
use Illuminate\Support\Facades\Http;
use ReflectionMethod;
use Tests\TestCase;

class CctServicesTest extends TestCase
{
    public function test_services_can_be_instantiated_and_configured(): void
    {
        $embeddingService = app(GeminiEmbeddingService::class);
        $searchService = app(CctSearchService::class);
        $ragService = app(CctRagService::class);

        $this->assertInstanceOf(GeminiEmbeddingService::class, $embeddingService);
        $this->assertInstanceOf(CctSearchService::class, $searchService);
        $this->assertInstanceOf(CctRagService::class, $ragService);
    }

    public function test_embedding_service_returns_768_float_vector(): void
    {
        config([
            'services.google_gemini.api_key' => 'fake-api-key',
            'services.google_gemini.model_embedding' => 'gemini-embedding-001',
        ]);

        $fakeVector = array_fill(0, 768, 0.125);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'embedding' => [
                    'values' => $fakeVector,
                ],
            ], 200),
        ]);

        $service = app(GeminiEmbeddingService::class);
        $result = $service->embed('Cláusula de vacaciones');

        $this->assertCount(768, $result);
        $this->assertSame(0.125, $result[0]);
    }

    public function test_embedding_service_retries_on_503_and_succeeds(): void
    {
        config([
            'services.google_gemini.api_key' => 'fake-api-key',
            'services.google_gemini.model_embedding' => 'gemini-embedding-001',
        ]);

        $fakeVector = array_fill(0, 768, 0.5);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push(['error' => ['code' => 503, 'message' => 'Unavailable']], 503)
                ->push(['embedding' => ['values' => $fakeVector]], 200),
        ]);

        $service = app(GeminiEmbeddingService::class);
        $result = $service->embed('Prueba de reintento');

        $this->assertCount(768, $result);
        $this->assertSame(0.5, $result[0]);
        Http::assertSentCount(2);
    }

    public function test_rag_service_falls_back_to_secondary_model_after_primary_503(): void
    {
        config([
            'services.google_gemini.api_key' => 'fake-api-key',
            'services.google_gemini.model_chat' => 'gemini-3.5-flash',
            'services.google_gemini.model_chat_fallback' => 'gemini-2.5-flash-lite',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent*' => Http::response(
                ['error' => ['code' => 503, 'message' => 'High demand']],
                503
            ),
            'generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Respuesta generada desde el modelo fallback.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $ragService = app(CctRagService::class);
        $method = new ReflectionMethod(CctRagService::class, 'callGeminiGenerate');
        $method->setAccessible(true);

        $data = $method->invoke($ragService, [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => 'Hola']]],
            ],
        ]);

        $this->assertSame(
            'Respuesta generada desde el modelo fallback.',
            data_get($data, 'candidates.0.content.parts.0.text')
        );
        // 3 intentos en modelo principal + 1 intento exitoso en fallback = 4 peticiones
        Http::assertSentCount(4);
    }

    public function test_controller_returns_503_friendly_message_when_gemini_is_saturated(): void
    {
        $mockRag = $this->createMock(CctRagService::class);
        $mockRag->method('ask')->willThrowException(
            new \RuntimeException('Error al generar respuesta en Gemini tras reintentos y fallback (503)', 503)
        );
        $this->app->instance(CctRagService::class, $mockRag);

        $response = $this->postJson('/api/cct/preguntar', [
            'pregunta' => '¿Cuántos días de aguinaldo corresponden?',
        ]);

        $response->assertStatus(503)
            ->assertExactJson([
                'message' => 'El asistente se encuentra con alta demanda en este momento. Por favor, intenta nuevamente en unos segundos.',
            ]);
    }

    public function test_cosine_similarity_handles_normal_and_zero_vectors(): void
    {
        $searchService = app(CctSearchService::class);
        $method = new ReflectionMethod(CctSearchService::class, 'cosineSimilarity');
        $method->setAccessible(true);

        $this->assertEqualsWithDelta(1.0, $method->invoke($searchService, [1.0, 2.0, 3.0], [1.0, 2.0, 3.0]), 0.0001);
        $this->assertSame(0.0, $method->invoke($searchService, [0.0, 0.0], [1.0, 2.0]));
    }
}
