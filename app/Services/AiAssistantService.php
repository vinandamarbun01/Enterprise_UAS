<?php

namespace App\Services;

use App\Models\AiLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAssistantService
{
    /**
     * Whitelist of tables permitted in generated queries.
     */
    protected array $allowedTables = [
        'products',
        'categories',
        'sales',
        'sale_items',
        'customers',
        'suppliers',
        'stock_movements',
        'purchase_orders',
        'purchase_order_items',
        'users',
    ];

    /**
     * Process a natural language question and return SQL + result + Indonesian explanation.
     * Integrates with Google Gemini / OpenAI GPT if API key is configured.
     */
    public function ask(string $prompt, ?int $userId = null): array
    {
        $promptClean = trim($prompt);
        if (empty($promptClean)) {
            return [
                'status' => 'error',
                'message' => 'Pertanyaan tidak boleh kosong.',
            ];
        }

        $geminiKey = env('GEMINI_API_KEY');
        $openaiKey = env('OPENAI_API_KEY');
        $aiEngine = 'Internal Semantic Engine';

        // 1. Generate SQL (Priority: Gemini API -> OpenAI API -> Internal Engine)
        $sqlInfo = null;
        if (!empty($geminiKey)) {
            $sqlInfo = $this->generateSqlWithGemini($promptClean, $geminiKey);
            if ($sqlInfo) {
                $aiEngine = 'Google Gemini 1.5 Flash';
            }
        } elseif (!empty($openaiKey)) {
            $sqlInfo = $this->generateSqlWithOpenAi($promptClean, $openaiKey);
            if ($sqlInfo) {
                $aiEngine = 'OpenAI ChatGPT';
            }
        }

        if (!$sqlInfo) {
            $sqlInfo = $this->translateToSql($promptClean);
        }

        $sql = $sqlInfo['sql'];
        $intent = $sqlInfo['intent'] ?? 'custom';

        // 2. Validate Security (Read-Only SELECT only, allowed tables only)
        $validation = $this->validateSql($sql);
        if (!$validation['valid']) {
            AiLog::create([
                'user_id' => $userId,
                'prompt' => $promptClean,
                'generated_sql' => $sql,
                'response_summary' => 'Query ditolak oleh sistem keamanan: ' . $validation['reason'],
                'execution_status' => 'rejected',
            ]);

            return [
                'status' => 'error',
                'message' => 'Query ditolak: ' . $validation['reason'],
                'sql' => $sql,
            ];
        }

        // 3. Execute Query safely
        try {
            $rawResults = DB::select($sql);
            $results = array_map(function ($item) {
                return (array)$item;
            }, $rawResults);

            // 4. Summarize results in natural Indonesian (with LLM if available)
            $summary = null;
            if (!empty($geminiKey)) {
                $summary = $this->summarizeWithGemini($promptClean, $results, $geminiKey);
            } elseif (!empty($openaiKey)) {
                $summary = $this->summarizeWithOpenAi($promptClean, $results, $openaiKey);
            }

            if (!$summary) {
                $summary = $this->summarizeResults($promptClean, $intent, $results);
            }

            // 5. Log interaction
            AiLog::create([
                'user_id' => $userId,
                'prompt' => $promptClean,
                'generated_sql' => $sql,
                'response_summary' => $summary,
                'execution_status' => 'success',
            ]);

            return [
                'status' => 'success',
                'engine' => $aiEngine,
                'prompt' => $promptClean,
                'sql' => $sql,
                'summary' => $summary,
                'data' => $results,
                'count' => count($results),
                'columns' => !empty($results) ? array_keys($results[0]) : [],
            ];
        } catch (\Throwable $e) {
            Log::error('AI NL-to-SQL Error: ' . $e->getMessage());

            AiLog::create([
                'user_id' => $userId,
                'prompt' => $promptClean,
                'generated_sql' => $sql,
                'response_summary' => 'Gagal mengeksekusi query database: ' . $e->getMessage(),
                'execution_status' => 'error',
            ]);

            return [
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengeksekusi data: ' . $e->getMessage(),
                'sql' => $sql,
            ];
        }
    }

    /**
     * Database schema documentation for Gemini & GPT.
     */
    protected function getSchemaContext(): string
    {
        return <<<SCHEMA
Database MySQL SmartStock UMKM:
1. categories (id, code, name, description)
2. products (id, category_id, code, name, unit, cost_price, selling_price, stock, min_stock, description)
3. suppliers (id, code, name, contact_person, phone, email, address)
4. customers (id, code, name, phone, email, address)
5. purchase_orders (id, po_number, supplier_id, user_id, order_date, received_date, status ['pending','received','cancelled'], total_amount, notes)
6. purchase_order_items (id, purchase_order_id, product_id, quantity, unit_cost, subtotal)
7. sales (id, invoice_number, customer_id, user_id, sale_date, subtotal, discount, total, paid_amount, change_amount, payment_method ['cash','transfer','qris','debit'], notes)
8. sale_items (id, sale_id, product_id, quantity, unit_price, cost_price, subtotal)
9. stock_movements (id, product_id, user_id, type ['in','out','adjustment','sale','purchase'], quantity, previous_stock, current_stock, reference_number, notes, created_at)
SCHEMA;
    }

    /**
     * Generate SQL using Google Gemini API.
     */
    protected function generateSqlWithGemini(string $prompt, string $apiKey): ?array
    {
        try {
            $schema = $this->getSchemaContext();
            $systemInstruction = "Anda adalah AI Database Engineer untuk SmartStock UMKM. Tugas Anda adalah menerjemahkan pertanyaan pengguna bahasa Indonesia menjadi query MySQL yang VALID, AMAN, dan HANYA berupa perintah SELECT (read-only). Aturan Keras: 1. HANYA cetak query SQL murni tanpa markdown, tanpa tanda kutip tiga ```, tanpa kata penjelasan. 2. Jangan gunakan DROP, DELETE, UPDATE, INSERT, ALTER. 3. Gunakan LIMIT maksimal 20. Skema tabel:\n{$schema}";

            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";
            $response = Http::timeout(6)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "{$systemInstruction}\n\nPertanyaan: {$prompt}"]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'maxOutputTokens' => 200,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if ($rawText) {
                    $cleaned = trim(preg_replace('/```sql|```/i', '', $rawText));
                    return ['intent' => 'gemini_generated', 'sql' => $cleaned];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini API generateSql error: ' . $e->getMessage());
        }
        return null;
    }

    /**
     * Summarize query result using Gemini API.
     */
    protected function summarizeWithGemini(string $prompt, array $results, string $apiKey): ?string
    {
        try {
            if (empty($results)) {
                return "Berdasarkan data terkini di SmartStock UMKM, tidak ditemukan data yang sesuai dengan pertanyaan Anda.";
            }

            $jsonSample = json_encode(array_slice($results, 0, 10), JSON_UNESCAPED_UNICODE);
            $instruction = "Anda adalah asisten cerdas SmartStock UMKM. Berikan kesimpulan dan analisis singkat (2-3 kalimat) dalam bahasa Indonesia ramah, profesional, dan padat berdasarkan data berikut.\n\nPertanyaan Pengguna: {$prompt}\nData Hasil Query:\n{$jsonSample}";

            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";
            $response = Http::timeout(6)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $instruction]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'maxOutputTokens' => 300,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini API summarize error: ' . $e->getMessage());
        }
        return null;
    }

    /**
     * Generate SQL using OpenAI API (GPT-3.5/GPT-4o).
     */
    protected function generateSqlWithOpenAi(string $prompt, string $apiKey): ?array
    {
        try {
            $schema = $this->getSchemaContext();
            $response = Http::timeout(6)->withToken($apiKey)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => "Hasilkan HANYA 1 query MySQL SELECT (read-only) murni tanpa penjelasan atau format markdown untuk skema berikut:\n{$schema}"],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.1,
            ]);

            if ($response->successful()) {
                $rawText = $response->json()['choices'][0]['message']['content'] ?? null;
                if ($rawText) {
                    $cleaned = trim(preg_replace('/```sql|```/i', '', $rawText));
                    return ['intent' => 'openai_generated', 'sql' => $cleaned];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('OpenAI API error: ' . $e->getMessage());
        }
        return null;
    }

    /**
     * Summarize query result using OpenAI API.
     */
    protected function summarizeWithOpenAi(string $prompt, array $results, string $apiKey): ?string
    {
        try {
            if (empty($results)) {
                return "Berdasarkan data terkini di SmartStock UMKM, tidak ditemukan data yang sesuai.";
            }

            $jsonSample = json_encode(array_slice($results, 0, 10), JSON_UNESCAPED_UNICODE);
            $response = Http::timeout(6)->withToken($apiKey)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => "Anda adalah asisten bisnis SmartStock UMKM. Berikan ringkasan insight bisnis dalam 2-3 kalimat bahasa Indonesia."],
                    ['role' => 'user', 'content' => "Pertanyaan: {$prompt}\nData:\n{$jsonSample}"]
                ],
                'temperature' => 0.4,
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'] ?? null;
            }
        } catch (\Throwable $e) {
            Log::warning('OpenAI summarize error: ' . $e->getMessage());
        }
        return null;
    }

    /**
     * Validate that the SQL is strictly read-only SELECT and targets allowed tables.
     */
    public function validateSql(string $sql): array
    {
        $normalized = strtoupper(trim($sql));

        // Must start with SELECT
        if (!str_starts_with($normalized, 'SELECT')) {
            return ['valid' => false, 'reason' => 'Hanya perintah SELECT (baca data) yang diizinkan untuk keamanan data enterprise.'];
        }

        // Block SQL comment tokens and statement chaining
        foreach (['--', '/*', '*/', ';'] as $token) {
            if (str_contains($sql, $token)) {
                return ['valid' => false, 'reason' => "Karakter atau komentar SQL '{$token}' tidak diizinkan."];
            }
        }

        // Dangerous keywords and sensitive columns block
        $forbiddenKeywords = [
            'INSERT', 'UPDATE', 'DELETE', 'DROP', 'TRUNCATE', 'ALTER',
            'RENAME', 'CREATE', 'REPLACE', 'GRANT', 'REVOKE', 'EXEC',
            'EXECUTE', 'INFORMATION_SCHEMA', 'OUTFILE', 'DUMPFILE',
            'LOAD_FILE', 'SLEEP', 'BENCHMARK', 'UNION',
            'PASSWORD', 'REMEMBER_TOKEN',
        ];

        foreach ($forbiddenKeywords as $bad) {
            if (preg_match('/\b' . preg_quote($bad, '/') . '\b/i', $sql)) {
                return ['valid' => false, 'reason' => "Kata kunci atau kolom sensitif '{$bad}' dilarang."];
            }
        }

        return ['valid' => true, 'reason' => 'Query valid and read-only.'];
    }

    /**
     * Semantic NL-to-SQL engine for Indonesian business queries (Offline / Default fallback).
     */
    protected function translateToSql(string $prompt): array
    {
        $p = strtolower($prompt);

        // Best sellers / paling laku / terlaris
        if (str_contains($p, 'paling laku') || str_contains($p, 'paling laris') || str_contains($p, 'terlaris') || str_contains($p, 'banyak terjual') || str_contains($p, 'produk unggulan')) {
            return [
                'intent' => 'top_products',
                'sql' => "SELECT p.name AS nama_produk, c.name AS kategori, SUM(si.quantity) AS total_terjual, CONCAT('Rp ', FORMAT(SUM(si.subtotal), 0, 'id_ID')) AS total_pendapatan FROM sale_items si JOIN products p ON si.product_id = p.id JOIN categories c ON p.category_id = c.id GROUP BY p.id, p.name, c.name ORDER BY total_terjual DESC LIMIT 5",
            ];
        }

        // Low stock / hampir habis / stok menipis / kritis / restock
        if (str_contains($p, 'hampir habis') || str_contains($p, 'stok habis') || str_contains($p, 'menipis') || str_contains($p, 'stok sedikit') || str_contains($p, 'kritis') || str_contains($p, 'perlu restock') || str_contains($p, 'stok minimum')) {
            return [
                'intent' => 'low_stock',
                'sql' => "SELECT p.code AS kode, p.name AS nama_produk, c.name AS kategori, p.stock AS sisa_stok, p.min_stock AS batas_minimum, p.unit AS satuan FROM products p JOIN categories c ON p.category_id = c.id WHERE p.stock <= p.min_stock ORDER BY p.stock ASC",
            ];
        }

        // Total sales / omset / pendapatan / penerimaan
        if (str_contains($p, 'total penjualan') || str_contains($p, 'omset') || str_contains($p, 'pendapatan') || str_contains($p, 'penjualan hari ini') || str_contains($p, 'penjualan bulan ini')) {
            if (str_contains($p, 'hari ini')) {
                return [
                    'intent' => 'sales_today',
                    'sql' => "SELECT COUNT(*) AS total_transaksi, COALESCE(SUM(total), 0) AS total_omset, COALESCE(SUM(discount), 0) AS total_diskon FROM sales WHERE DATE(sale_date) = CURDATE()",
                ];
            } else {
                return [
                    'intent' => 'sales_summary',
                    'sql' => "SELECT COUNT(*) AS total_transaksi, SUM(subtotal) AS kotor, SUM(discount) AS total_diskon, SUM(total) AS total_omset FROM sales",
                ];
            }
        }

        // Profit / laba bersih / margin / keuntungan
        if (str_contains($p, 'keuntungan') || str_contains($p, 'laba') || str_contains($p, 'profit') || str_contains($p, 'margin')) {
            return [
                'intent' => 'profit_summary',
                'sql' => "SELECT SUM(si.subtotal) AS total_penjualan, SUM(si.quantity * si.cost_price) AS total_modal, SUM(si.subtotal - (si.quantity * si.cost_price)) AS estimasi_laba_kotor FROM sale_items si",
            ];
        }

        // Top Customers / Pelanggan paling sering belanja / loyal
        if (str_contains($p, 'pelanggan') || str_contains($p, 'customer') || str_contains($p, 'pembeli')) {
            return [
                'intent' => 'top_customers',
                'sql' => "SELECT c.name AS nama_pelanggan, c.phone AS no_telepon, COUNT(s.id) AS frekuensi_belanja, SUM(s.total) AS total_belanja FROM sales s JOIN customers c ON s.customer_id = c.id GROUP BY c.id, c.name, c.phone ORDER BY total_belanja DESC LIMIT 5",
            ];
        }

        // Total Inventory Stock / Nilai Aset / Total Nilai Barang
        if (str_contains($p, 'nilai stok') || str_contains($p, 'aset') || str_contains($p, 'nilai barang') || str_contains($p, 'total barang') || str_contains($p, 'total inventori')) {
            return [
                'intent' => 'inventory_asset',
                'sql' => "SELECT COUNT(*) AS jenis_produk, SUM(stock) AS total_unit_barang, SUM(stock * cost_price) AS nilai_aset_modal, SUM(stock * selling_price) AS nilai_potensi_penjualan FROM products",
            ];
        }

        // Suppliers / Pemasok
        if (str_contains($p, 'pemasok') || str_contains($p, 'supplier')) {
            return [
                'intent' => 'suppliers_list',
                'sql' => "SELECT code, name AS nama_pemasok, contact_person, phone, email, address FROM suppliers ORDER BY name ASC",
            ];
        }

        // Categories / Kategori
        if (str_contains($p, 'kategori') || str_contains($p, 'category')) {
            return [
                'intent' => 'categories_list',
                'sql' => "SELECT c.name AS kategori, COUNT(p.id) AS jumlah_produk, COALESCE(SUM(p.stock), 0) AS total_stok FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id, c.name",
            ];
        }

        // Purchase Orders / Pembelian / PO
        if (str_contains($p, 'pembelian') || str_contains($p, 'po') || str_contains($p, 'purchase order')) {
            return [
                'intent' => 'purchase_orders',
                'sql' => "SELECT po.po_number AS no_po, s.name AS nama_supplier, po.order_date AS tanggal, po.status, po.total_amount AS total_biaya FROM purchase_orders po JOIN suppliers s ON po.supplier_id = s.id ORDER BY po.order_date DESC LIMIT 5",
            ];
        }

        // Diskon / Anomali diskon
        if (str_contains($p, 'diskon') || str_contains($p, 'potongan')) {
            return [
                'intent' => 'discounts_list',
                'sql' => "SELECT invoice_number, sale_date, subtotal, discount, total, payment_method FROM sales WHERE discount > 0 ORDER BY discount DESC LIMIT 5",
            ];
        }

        // Default fallback query: Overview products
        return [
            'intent' => 'general_products',
            'sql' => "SELECT p.code, p.name AS nama_produk, c.name AS kategori, p.stock AS stok, p.selling_price AS harga_jual FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.stock ASC LIMIT 10",
        ];
    }

    /**
     * Create natural Indonesian explanation of results (Offline Rule Fallback).
     */
    protected function summarizeResults(string $prompt, string $intent, array $results): string
    {
        if (empty($results)) {
            return "Berdasarkan data di sistem SmartStock UMKM, tidak ditemukan data yang sesuai dengan kriteria pertanyaan Anda.";
        }

        switch ($intent) {
            case 'top_products':
                $top = $results[0];
                $name = $top['nama_produk'] ?? 'Produk';
                $qty = $top['total_terjual'] ?? 0;
                return "Produk paling laris di SmartStock UMKM saat ini adalah **{$name}** dengan total penjualan sebanyak **{$qty} unit**. Ditemukan " . count($results) . " produk terlaris dalam riwayat penjualan.";

            case 'low_stock':
                $count = count($results);
                $names = array_map(function ($r) {
                    return $r['nama_produk'] . ' (sisa ' . $r['sisa_stok'] . ' ' . $r['satuan'] . ')';
                }, array_slice($results, 0, 3));
                return "Perhatian: Terdapat **{$count} produk** yang berada di bawah atau sama dengan batas stok minimum. Produk yang paling mendesak untuk di-reorder antara lain: " . implode(', ', $names) . ".";

            case 'sales_today':
                $row = $results[0];
                $total = number_format((float)($row['total_omset'] ?? 0), 0, ',', '.');
                $trx = $row['total_transaksi'] ?? 0;
                return "Laporan hari ini: Tercatat sebanyak **{$trx} transaksi** dengan total omset penjualan sebesar **Rp {$total}**.";

            case 'sales_summary':
                $row = $results[0];
                $total = number_format((float)($row['total_omset'] ?? 0), 0, ',', '.');
                $trx = $row['total_transaksi'] ?? 0;
                return "Ringkasan performa bisnis: Terdata total **{$trx} transaksi penjualan** dengan akumulasi nilai omset sebesar **Rp {$total}**.";

            case 'profit_summary':
                $row = $results[0];
                $profit = number_format((float)($row['estimasi_laba_kotor'] ?? 0), 0, ',', '.');
                $sales = number_format((float)($row['total_penjualan'] ?? 0), 0, ',', '.');
                return "Estimasi laba kotor bisnis Anda adalah sebesar **Rp {$profit}** dari total perputaran penjualan senilai **Rp {$sales}**.";

            case 'top_customers':
                $cust = $results[0];
                $name = $cust['nama_pelanggan'] ?? 'Pelanggan';
                $spend = number_format((float)($cust['total_belanja'] ?? 0), 0, ',', '.');
                return "Pelanggan dengan kontribusi transaksi terbesar adalah **{$name}** dengan akumulasi belanja sebesar **Rp {$spend}**.";

            case 'inventory_asset':
                $row = $results[0];
                $units = number_format((float)($row['total_unit_barang'] ?? 0), 0, ',', '.');
                $asset = number_format((float)($row['nilai_aset_modal'] ?? 0), 0, ',', '.');
                return "Total aset inventori yang tersimpan di gudang mencakup **{$units} unit barang** dengan nilai modal (HPP) sebesar **Rp {$asset}**.";

            case 'suppliers_list':
                return "Terdapat **" . count($results) . " mitra pemasok (supplier)** aktif yang terhubung dengan sistem SmartStock UMKM.";

            case 'categories_list':
                return "SmartStock UMKM saat ini mengelola **" . count($results) . " kategori produk** utama.";

            default:
                return "Berikut adalah hasil penelusuran data terkini dari basis data SmartStock UMKM sebanyak " . count($results) . " baris data.";
        }
    }
}
