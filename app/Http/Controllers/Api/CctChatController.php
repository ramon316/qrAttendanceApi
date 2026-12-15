<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CctQueryRequest;
use App\Services\CctRagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class CctChatController extends Controller
{
    public function __construct(
        protected CctRagService $ragService
    ) {}

    /**
     * Procesa una consulta en lenguaje natural sobre el CCT IMSS-SNTSS (con soporte multi-turn).
     */
    public function preguntar(CctQueryRequest $request): JsonResponse
    {
        try {
            $pregunta = $request->validated('pregunta');
            $sessionId = $request->validated('session_id');
            $limite = (int) ($request->validated('limite') ?? 4);
            $refresh = $request->boolean('refresh', false);
            $userIdentifier = $request->user()?->id ? (string) $request->user()->id : $request->ip();

            $resultado = $this->ragService->ask(
                $pregunta,
                $sessionId,
                $limite,
                $refresh,
                $userIdentifier
            );

            return response()->json($resultado, 200);
        } catch (Throwable $e) {
            Log::error('Error en CctChatController@preguntar al consultar el asistente CCT.', [
                'exception'  => get_class($e),
                'code'       => $e->getCode(),
                'message'    => $e->getMessage(),
                'session_id' => $request->input('session_id'),
            ]);

            $isTransientSaturation = in_array((int) $e->getCode(), [429, 500, 502, 503, 504], true)
                || str_contains(strtolower($e->getMessage()), 'gemini')
                || str_contains(strtolower($e->getMessage()), 'timed out')
                || str_contains(strtolower($e->getMessage()), 'unavailable')
                || str_contains(strtolower($e->getMessage()), 'high demand');

            if ($isTransientSaturation) {
                return response()->json([
                    'message' => 'El asistente se encuentra con alta demanda en este momento. Por favor, intenta nuevamente en unos segundos.',
                ], 503);
            }

            return response()->json([
                'message' => 'Ocurrió un error al procesar tu consulta. Por favor, intenta nuevamente.',
            ], 500);
        }
    }

    /**
     * Devuelve la sesión y el historial completo de mensajes para una conversación dada.
     */
    public function verSesion(string $session): JsonResponse
    {
        $chatSession = DB::table('cct_chat_sessions')->where('id', $session)->first();

        if (!$chatSession) {
            return response()->json([
                'success' => false,
                'message' => 'La sesión de conversación solicitada no existe.',
            ], 404);
        }

        $mensajes = DB::table('cct_chat_messages')
            ->where('session_id', $session)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id'         => $msg->id,
                    'role'       => $msg->role,
                    'content'    => $msg->content,
                    'fuentes'    => $msg->fuentes ? json_decode($msg->fuentes, true) : null,
                    'created_at' => $msg->created_at,
                ];
            });

        return response()->json([
            'session_id'      => $chatSession->id,
            'titulo'          => $chatSession->titulo,
            'user_identifier' => $chatSession->user_identifier,
            'created_at'      => $chatSession->created_at,
            'updated_at'      => $chatSession->updated_at,
            'mensajes'        => $mensajes,
        ], 200);
    }

    /**
     * Alias de verSesion() para compatibilidad de nombres de acción.
     */
    public function obtenerConversacion(string $session): JsonResponse
    {
        return $this->verSesion($session);
    }
}
