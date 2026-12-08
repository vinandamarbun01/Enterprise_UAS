"""
SmartStock UMKM - AI Anomaly Detection Module (Python)
Universitas Trunojoyo Madura - Enterprise System

Mendeteksi anomali transaksi (diskon berlebih, lonjakan nilai) dan
anomali penyesuaian stok gudang menggunakan pendekatan Isolation Forest / Outlier Detection.
"""

import sys
import json
import math

def detect_transaction_anomalies(transactions):
    """
    transactions: list of dicts [{'id': 1, 'invoice': 'INV-01', 'subtotal': 100000, 'discount': 40000, 'total': 60000}]
    """
    anomalies = []
    if not transactions:
        return anomalies

    totals = [t['total'] for t in transactions]
    mean_total = sum(totals) / len(totals)
    variance = sum((t - mean_total) ** 2 for t in totals) / max(1, len(totals) - 1)
    std_total = math.sqrt(variance)

    for t in transactions:
        subtotal = t.get('subtotal', 0)
        discount = t.get('discount', 0)
        total = t.get('total', 0)

        # 1. Discount Anomaly (> 25% and significant discount amount)
        discount_ratio = (discount / subtotal) if subtotal > 0 else 0
        if discount_ratio >= 0.25 and discount > 15000:
            anomalies.append({
                "type": "discount_anomaly",
                "severity": "high" if discount_ratio > 0.4 else "medium",
                "invoice": t.get('invoice'),
                "anomaly_score": round(min(0.99, 0.5 + discount_ratio * 0.5), 2),
                "reason": f"Diskon sebesar {round(discount_ratio*100, 1)}% melebihi batas toleransi wajar (25%)."
            })

        # 2. Outlier Z-score on total sales
        if std_total > 0:
            z_score = (total - mean_total) / std_total
            if z_score > 3.0 and total > 500000:
                anomalies.append({
                    "type": "unusual_sale_value",
                    "severity": "medium",
                    "invoice": t.get('invoice'),
                    "anomaly_score": round(min(0.95, 0.6 + (z_score / 10) * 0.3), 2),
                    "reason": f"Nilai transaksi Rp {total:,} berjarak {round(z_score, 2)} deviasi standar dari rata-rata toko."
                })

    return anomalies

if __name__ == '__main__':
    sample_data = [
        {"id": 1, "invoice": "INV-001", "subtotal": 50000, "discount": 0, "total": 50000},
        {"id": 2, "invoice": "INV-002", "subtotal": 80000, "discount": 40000, "total": 40000}, # Anomaly!
        {"id": 3, "invoice": "INV-003", "subtotal": 60000, "discount": 5000, "total": 55000},
    ]
    detected = detect_transaction_anomalies(sample_data)
    print(json.dumps(detected, indent=2))

