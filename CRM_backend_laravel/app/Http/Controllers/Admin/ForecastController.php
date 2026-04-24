<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ForecastController extends Controller
{
    public function revenue(Request $request)
    {
        $months = $request->get('months', 6);
        
        // Cache 6h — مش lazem تعمل ML call كل مرة
        $cacheKey = "revenue_forecast_{$months}";
        
        $forecast = Cache::remember($cacheKey, 21600, function () use ($months) {
            $response = Http::timeout(30)->get(
                config('services.ml.url') . '/forecast/revenue',
                ['months' => $months]
            );
            
            if ($response->failed()) {
                throw new \Exception('ML Service unavailable');
            }
            
            return $response->json();
        });
        
        // Ajouter les vraies données historiques pour comparaison
        $historical = $this->getHistoricalRevenue();
        
        return response()->json([
            'forecast' => $forecast['forecast'],
            'historical' => $historical,
            'meta' => [
                'model' => $forecast['model'],
                'trained_on' => $forecast['trained_on_months'] . ' months',
                'generated_at' => now()->toISOString(),
            ]
        ]);
    }
    
    private function getHistoricalRevenue(): array
    {
        return \DB::select("
            SELECT 
                TO_CHAR(DATE_TRUNC('month', paid_at), 'YYYY-MM') as month,
                SUM(amount) as total
            FROM invoices
            WHERE status = 'paid'
              AND paid_at >= NOW() - INTERVAL '12 months'
            GROUP BY DATE_TRUNC('month', paid_at)
            ORDER BY month ASC
        ");
    }
}