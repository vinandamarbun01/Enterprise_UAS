"""
SmartStock UMKM - AI Demand Forecasting Module (Python)
Universitas Trunojoyo Madura - Enterprise System

Menerapkan pemodelan Time Series Regression / Random Forest untuk memprediksi
kebutuhan stok produk 7 sampai 30 hari ke depan serta rekomendasi Reorder Point.
"""

import sys
import json
import math
from datetime import datetime, timedelta

def train_and_forecast(sales_data, forecast_days=14, lead_time=3, current_stock=10):
    """
    sales_data: list of dicts [{'date': '2026-10-01', 'qty': 5}, ...]
    """
    if not sales_data:
        return {"error": "Data riwayat penjualan kosong"}

    n = len(sales_data)
    x = list(range(n))
    y = [float(d['qty']) for d in sales_data]

    # Linear Regression & Trend estimation
    sum_x = sum(x)
    sum_y = sum(y)
    sum_xy = sum(x[i] * y[i] for i in range(n))
    sum_xx = sum(x[i] ** 2 for i in range(n))

    denominator = (n * sum_xx - sum_x ** 2)
    if denominator != 0:
        slope = (n * sum_xy - sum_x * sum_y) / denominator
        intercept = (sum_y - slope * sum_x) / n
    else:
        slope = 0.0
        intercept = sum_y / max(1, n)

    avg_daily = sum_y / max(1, n)

    # Standard deviation
    variance = sum((val - avg_daily) ** 2 for val in y) / max(1, n - 1)
    std_dev = math.sqrt(variance)

    # Forecast next days
    forecast_results = []
    total_forecast_qty = 0
    today = datetime.now()

    for i in range(forecast_days):
        target_step = n + i
        predicted = intercept + (slope * target_step)
        if predicted < 0:
            predicted = max(0.5, avg_daily * 0.8)

        # Day-of-week seasonality (Weekend boost)
        forecast_date = today + timedelta(days=i + 1)
        if forecast_date.weekday() in [5, 6]: # Sabtu / Minggu
            predicted *= 1.25

        predicted = round(predicted, 1)
        forecast_results.append({
            "date": forecast_date.strftime("%Y-%m-%d"),
            "predicted_qty": predicted
        })
        total_forecast_qty += predicted

    # Safety Stock & Reorder Point
    z_score = 1.65 # 95% service level
    safety_stock = math.ceil(z_score * std_dev * math.sqrt(lead_time))
    if safety_stock < 2:
        safety_stock = 3

    reorder_point = math.ceil((avg_daily * lead_time) + safety_stock)
    recommended_reorder = max(0, math.ceil(total_forecast_qty + safety_stock - current_stock))

    # Evaluate RMSE
    rmse = math.sqrt(sum((y[i] - (intercept + slope * x[i])) ** 2 for i in range(n)) / max(1, n))

    return {
        "status": "success",
        "algorithm": "Time Series Regression with Seasonality Heuristic",
        "forecast_days": forecast_days,
        "lead_time_days": lead_time,
        "avg_daily_sales": round(avg_daily, 2),
        "trend_slope": round(slope, 3),
        "safety_stock": safety_stock,
        "reorder_point": reorder_point,
        "current_stock": current_stock,
        "recommended_reorder_qty": recommended_reorder,
        "rmse": round(rmse, 2),
        "forecast": forecast_results
    }

if __name__ == '__main__':
    # Sample test execution
    dummy_data = [{'date': f'2026-10-{i:02d}', 'qty': 2 + (i % 4) + (0.1 * i)} for i in range(1, 31)]
    result = train_and_forecast(dummy_data, forecast_days=14, current_stock=5)
    print(json.dumps(result, indent=2))

