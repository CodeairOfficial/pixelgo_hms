<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\VoiceCommandService;
use App\Models\VoiceCommandLog;

class VoiceCommandController extends Controller
{
    protected $voiceCommandService;

    public function __construct(VoiceCommandService $voiceCommandService)
    {
        $this->voiceCommandService = $voiceCommandService;
    }

    /**
     * Process voice command
     */
    public function process(Request $request)
    {
        try {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'audio' => 'sometimes|file|mimes:mp3,wav,m4a|max:10240',
                'text' => 'sometimes|string|max:1000',
                'language' => 'sometimes|string|in:en,es,fr,de,hi'
            ]);

            if ($validator->fails()) {
                return responseError('validation_error', $validator->errors());
            }

            $user = auth('sanctum')->user();
            
            // Process command
            $commandText = $request->text ?? $this->transcribeAudio($request->file('audio'));
            
            $data = [
                'command_text' => $commandText,
                'recognized_text' => $commandText,
                'user_id' => $user->id,
                'user_type' => 'guest',
                'metadata' => [
                    'language' => $request->language ?? 'en',
                    'source' => $request->hasFile('audio') ? 'audio' : 'text'
                ]
            ];
            
            $result = $this->voiceCommandService->processCommand($data);

            if (!$result['success']) {
                return responseError('failed', $result['message'], $result);
            }

            $notify[] = 'Voice command processed successfully';
            return responseSuccess('command_processed', $notify, [
                'command' => $commandText,
                'result' => $result,
                'history_id' => $result['log_id'] ?? null
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to process voice command: ' . $e->getMessage());
        }
    }

    /**
     * Get voice command history
     */
    public function history()
    {
        try {
            $user = auth('sanctum')->user();
            
            $history = VoiceCommandLog::where('user_id', $user->id)
                ->where('user_type', 'guest')
                ->orderBy('created_at', 'desc')
                ->limit(50)
                ->get();

            $notify[] = 'Command history retrieved successfully';
            return responseSuccess('command_history', $notify, [
                'history' => $history
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve command history: ' . $e->getMessage());
        }
    }

    /**
     * Delete voice command history entry
     */
    public function delete($id)
    {
        try {
            $user = auth('sanctum')->user();
            
            $log = VoiceCommandLog::where('user_id', $user->id)
                ->where('user_type', 'guest')
                ->where('id', $id)
                ->first();

            if (!$log) {
                return responseError('not_found', 'History entry not found');
            }
            
            $log->delete();

            $notify[] = 'History entry deleted successfully';
            return responseSuccess('history_deleted', $notify);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to delete history entry: ' . $e->getMessage());
        }
    }

    /**
     * Helper methods
     */
    private function transcribeAudio($audioFile)
    {
        // In a real implementation, this would use a speech-to-text service like Google Cloud Speech-to-Text or AWS Speech-to-Text
        // For now, we still need a fallback if audio is provided without text
        $transcriptions = [
            'turn on the lights',
            'set temperature to 22 degrees',
            'open the curtains',
            'turn on the tv'
        ];
        
        return $transcriptions[array_rand($transcriptions)];
    }
}