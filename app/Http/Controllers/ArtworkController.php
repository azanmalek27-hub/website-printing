<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ArtworkPreflightService;
use App\Models\ArtworkFile;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArtworkController extends Controller
{
    public function __construct(
        private ArtworkPreflightService $preflightService
    ) {
        $this->middleware('auth');
    }

    /**
     * Upload artwork untuk order item
     */
    public function upload(Request $request, OrderItem $orderItem): JsonResponse
    {
        // Verify ownership
        if ($orderItem->order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dibenarkan.'
            ], 403);
        }

        $request->validate([
            'artwork' => 'required|file|max:2097152', // 2GB max
            'description' => 'nullable|string|max:500',
            'print_specs' => 'nullable|array'
        ], [
            'artwork.required' => 'Sila pilih fail artwork.',
            'artwork.file' => 'Fail yang dipilih tidak sah.',
            'artwork.max' => 'Saiz fail tidak boleh melebihi 2GB.',
            'description.max' => 'Penerangan tidak boleh melebihi 500 aksara.'
        ]);

        try {
            $printSpecs = $request->input('print_specs', []);
            $printSpecs['width_inches'] = $orderItem->width_ft ?? 0;
            $printSpecs['height_inches'] = $orderItem->height_ft ?? 0;
            $printSpecs['print_type'] = $orderItem->product->type ?? 'standard';

            $result = $this->preflightService->processUpload(
                $request->file('artwork'),
                Auth::id(),
                $printSpecs
            );

            if ($result['success']) {
                // Link artwork to order item
                $result['artwork_file']->update([
                    'order_item_id' => $orderItem->id,
                    'description' => $request->input('description')
                ]);

                // Update order item status
                $orderItem->update(['artwork_status' => 'uploaded']);

                return response()->json([
                    'success' => true,
                    'message' => 'Artwork berjaya dimuat naik dan dianalisis.',
                    'data' => [
                        'artwork_id' => $result['artwork_file']->id,
                        'analysis' => $result['analysis'],
                        'recommendations' => $result['recommendations'],
                        'status' => $result['artwork_file']->status
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'errors' => $result['errors'] ?? ['Gagal memproses artwork.']
            ], 422);

        } catch (\Exception $e) {
            \Log::error('Artwork upload error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'order_item_id' => $orderItem->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ralat sistem. Sila cuba lagi.'
            ], 500);
        }
    }

    /**
     * Jana proof untuk artwork
     */
    public function generateProof(Request $request, ArtworkFile $artworkFile): JsonResponse
    {
        // Verify ownership
        if ($artworkFile->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dibenarkan.'
            ], 403);
        }

        $request->validate([
            'show_bleed' => 'boolean',
            'show_cut_marks' => 'boolean',
            'proof_notes' => 'nullable|string|max:1000'
        ]);

        try {
            $proofSettings = [
                'show_bleed' => $request->boolean('show_bleed'),
                'show_cut_marks' => $request->boolean('show_cut_marks'),
                'notes' => $request->input('proof_notes', '')
            ];

            $result = $this->preflightService->generateProof($artworkFile, $proofSettings);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'proof_url' => route('artwork.proof.download', $artworkFile)
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menjana proof.'
            ], 500);
        }
    }

    /**
     * Approve atau reject proof
     */
    public function updateProofStatus(Request $request, ArtworkFile $artworkFile): JsonResponse
    {
        // Verify ownership
        if ($artworkFile->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dibenarkan.'
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'message' => 'nullable|string|max:1000'
        ], [
            'status.required' => 'Sila pilih status proof.',
            'status.in' => 'Status tidak sah.',
            'message.max' => 'Mesej tidak boleh melebihi 1000 aksara.'
        ]);

        try {
            $status = $request->input('status');
            $message = $request->input('message', '');

            $artworkFile->update([
                'proof_status' => $status,
                'proof_message' => $message,
                'proof_approved_at' => $status === 'approved' ? now() : null
            ]);

            // Update order item status
            if ($artworkFile->orderItem) {
                $newStatus = $status === 'approved' ? 'proof_approved' : 'proof_rejected';
                $artworkFile->orderItem->update(['artwork_status' => $newStatus]);

                // Update order status if all items approved
                $order = $artworkFile->orderItem->order;
                if ($status === 'approved' && $order->orderItems()->where('artwork_status', '!=', 'proof_approved')->count() === 0) {
                    $order->update(['status' => 'in_production']);
                }
            }

            return response()->json([
                'success' => true,
                'message' => $status === 'approved' 
                    ? 'Proof telah diluluskan. Tempahan akan diproses.'
                    : 'Proof telah ditolak. Sila muat naik artwork baharu.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengemas kini status proof.'
            ], 500);
        }
    }

    /**
     * Download proof file
     */
    public function downloadProof(ArtworkFile $artworkFile)
    {
        // Verify ownership
        if ($artworkFile->user_id !== Auth::id()) {
            abort(403, 'Akses tidak dibenarkan.');
        }

        if (!$artworkFile->proof_path) {
            abort(404, 'Proof belum dijana.');
        }

        return Storage::disk('private')->download(
            $artworkFile->proof_path,
            'proof_' . $artworkFile->original_filename
        );
    }

    /**
     * Download original artwork
     */
    public function downloadOriginal(ArtworkFile $artworkFile)
    {
        // Verify ownership or admin
        if ($artworkFile->user_id !== Auth::id() && !Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403, 'Akses tidak dibenarkan.');
        }

        return Storage::disk('private')->download(
            $artworkFile->file_path,
            $artworkFile->original_filename
        );
    }

    /**
     * Get artwork analysis details
     */
    public function getAnalysis(ArtworkFile $artworkFile): JsonResponse
    {
        // Verify ownership
        if ($artworkFile->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dibenarkan.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'analysis' => $artworkFile->analysis_data,
                'status' => $artworkFile->status,
                'recommendations' => $this->generateRecommendations($artworkFile->analysis_data)
            ]
        ]);
    }

    /**
     * Delete artwork file
     */
    public function destroy(ArtworkFile $artworkFile): JsonResponse
    {
        // Verify ownership
        if ($artworkFile->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dibenarkan.'
            ], 403);
        }

        // Cannot delete if proof already approved
        if ($artworkFile->proof_status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat memadamkan artwork yang sudah diluluskan.'
            ], 422);
        }

        try {
            // Delete files
            if ($artworkFile->file_path) {
                Storage::disk('private')->delete($artworkFile->file_path);
            }
            if ($artworkFile->thumbnail_path) {
                Storage::disk('private')->delete($artworkFile->thumbnail_path);
            }
            if ($artworkFile->proof_path) {
                Storage::disk('private')->delete($artworkFile->proof_path);
            }

            // Delete record
            $artworkFile->delete();

            return response()->json([
                'success' => true,
                'message' => 'Artwork berjaya dipadamkan.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memadamkan artwork.'
            ], 500);
        }
    }

    private function generateRecommendations(array $analysisData): array
    {
        $recommendations = [];

        // Resolution recommendations
        if (($analysisData['resolution_dpi'] ?? 72) < 300) {
            $recommendations[] = [
                'type' => 'quality',
                'title' => 'Tingkatkan Resolusi',
                'description' => 'Sila upload imej dengan resolusi minimum 300 DPI untuk hasil printing terbaik.',
                'priority' => 'high'
            ];
        }

        // Size recommendations
        if (!empty($analysisData['warnings'])) {
            foreach ($analysisData['warnings'] as $warning) {
                if (strpos(strtolower($warning), 'saiz') !== false) {
                    $recommendations[] = [
                        'type' => 'size',
                        'title' => 'Periksa Saiz',
                        'description' => $warning,
                        'priority' => 'medium'
                    ];
                }
            }
        }

        return $recommendations;
    }
}