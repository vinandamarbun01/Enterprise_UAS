<?php

namespace App\Http\Controllers;

use App\Models\AiAnomaly;
use App\Models\AiLog;
use App\Models\Product;
use App\Services\AiAnomalyService;
use App\Services\AiAssistantService;
use App\Services\AiForecastingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiController extends Controller
{
    protected AiForecastingService $forecastingService;
    protected AiAssistantService $assistantService;
    protected AiAnomalyService $anomalyService;

    public function __construct(
        AiForecastingService $forecastingService,
        AiAssistantService $assistantService,
        AiAnomalyService $anomalyService
    ) {
        $this->forecastingService = $forecastingService;
        $this->assistantService = $assistantService;
        $this->anomalyService = $anomalyService;
    }

    /**
     * 1. Prediksi Permintaan (AI Demand Forecasting)
     */
    public function forecasting(Request $request)
    {
        $products = Product::with('category')->orderBy('name')->get();
        $selectedProductId = $request->get('product_id', $products->first()?->id ?? 1);
        $forecastDays = (int)$request->get('days', 14);
        $leadTimeDays = (int)$request->get('lead_time', 3);

        $forecast = null;
        if ($selectedProductId) {
            $forecast = $this->forecastingService->forecastProductDemand($selectedProductId, $forecastDays, $leadTimeDays);
        }

        $allSummaries = $this->forecastingService->getAllProductsSummary();

        return view('ai.forecasting', compact('products', 'selectedProductId', 'forecastDays', 'leadTimeDays', 'forecast', 'allSummaries'));
    }

    /**
     * 2. Asisten Bisnis Berbasis LLM (Natural Language to Query)
     */
    public function assistant()
    {
        $recentLogs = AiLog::latest()->take(5)->get();
        return view('ai.assistant', compact('recentLogs'));
    }

    public function askAssistant(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
        ]);

        $response = $this->assistantService->ask($request->prompt, Auth::id());

        return response()->json($response);
    }

    /**
     * 3. Deteksi Anomali (Anomaly Detection)
     */
    public function anomalies(Request $request)
    {
        $query = AiAnomaly::with('resolver');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $anomalies = $query->orderByRaw("FIELD(status, 'pending', 'resolved', 'ignored')")
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => AiAnomaly::count(),
            'pending' => AiAnomaly::where('status', 'pending')->count(),
            'high_risk' => AiAnomaly::where('status', 'pending')->where('severity', 'high')->count(),
            'resolved' => AiAnomaly::where('status', 'resolved')->count(),
        ];

        return view('ai.anomalies', compact('anomalies', 'stats'));
    }

    public function runAnomalyScan()
    {
        $result = $this->anomalyService->runFullScan();
        return back()->with('success', "Pemindaian Anomali selesai: Ditemukan {$result['new_anomalies_found']} anomali baru dari transaksi dan penyesuaian stok.");
    }

    public function resolveAnomaly(Request $request, AiAnomaly $anomaly)
    {
        $validated = $request->validate([
            'action' => 'required|in:resolved,ignored',
            'notes' => 'nullable|string|max:1000',
        ]);

        $anomaly->update([
            'status' => $validated['action'],
            'resolution_notes' => $validated['notes'] ?? 'Telah ditinjau oleh Admin',
            'resolved_by' => Auth::id(),
            'resolved_at' => Carbon::now(),
        ]);

        $statusText = $validated['action'] === 'resolved' ? 'diverifikasi dan diselesaikan' : 'diabaikan';
        return back()->with('success', "Anomali berhasil {$statusText}.");
    }
}

