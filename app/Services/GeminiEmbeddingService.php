<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiEmbeddingService
{
    private const RETRYABLE_STATUSES = [429, 500, 502, 503, 504];

    /**
     * Genera un vector de embedding de 768 dimensiones para el texto proporcionado.
     *
     * @param string $text
     * @return float[]
     * @throws RuntimeException
     */
    public function embed(string $text): array
    {
        $apiKey = config('services.google_gemini.api_key');
        $model = config('services.google_gemini.model_embedding', 'gemini-embedding-001');

        if (empty($apiKey)) {
            throw new RuntimeException('La clave GEMINI_API_KEY no está configurada en services.google_gemini.api_key.');
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:embedContent?key={$apiKey}";

        $payload = [
            'model' => "models/{$model}",
            'content' => [
                'parts' => [
                    ['text' => $text],
                ],
            ],
            'outputDimensionality' => 768,
        ];

        try {
            $response = Http::timeout(30)
                ->retry(3, fn (int $attempt) => $attempt * 1000, function ($exception) {
                    if ($exception instanceof ConnectionException) {
                        return true;
                    }

                    return $exception instanceof RequestException
                        && in_array($exception->response?->status(), self::RETRYABLE_STATUSES, true);
                }, throw: false)
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            Log::error('Error de conexión al generar embedding con Google Gemini tras reintentos.', [
                'model' => $model,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Error de conexión al generar embedding con Google Gemini: ' . $e->getMessage(),
                503,
                $e
            );
        }

        if ($response->failed()) {
            $status = $response->status();

            Log::error('Error al generar embedding con Google Gemini tras agotar reintentos.', [
                'model'  => $model,
                'status' => $status,
                'body'   => $response->body(),
            ]);

            throw new RuntimeException(
                "Error al generar embedding con Google Gemini ({$status}): " . $response->body(),
                $status
            );
        }

        $values = $response->json('embedding.values');

        if (!is_array($values) || empty($values)) {
            Log::warning('La respuesta de Google Gemini no contiene valores válidos en embedding.values.', [
                'model' => $model,
            ]);

            throw new RuntimeException(
                'La respuesta de Google Gemini no contiene valores válidos en embedding.values.'
            );
        }

        return array_map('floatval', $values);
    }

    /**
     * Alias de embed() para compatibilidad.
     *
     * @param string $text
     * @return float[]
     */
    public function generateEmbedding(string $text): array
    {
        return $this->embed($text);
    }

    /**
     * Alias de embed() para compatibilidad.
     *
     * @param string $text
     * @return float[]
     */
    public function getEmbedding(string $text): array
    {
        return $this->embed($text);
    }
}
