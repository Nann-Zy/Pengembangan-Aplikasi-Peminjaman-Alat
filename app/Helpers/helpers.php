<?php

if (!function_exists('activity_log')) {
    /**
     * Catat aktivitas user ke tabel activity_logs
     *
     * @param int    $userId    - ID user yang melakukan aktivitas
     * @param string $aktivitas - Deskripsi aktivitas
     * @param string|null $modelType - Nama model terkait (opsional)
     * @param int|null    $modelId   - ID record terkait (opsional)
     */
    function activity_log(
        int $userId,
        string $aktivitas,
        ?string $modelType = null,
        ?int $modelId = null
    ): void {
        // Pastikan model ActivityLog sudah ada
        // (kita buat di step berikutnya)
        try {
            \App\Models\ActivityLog::create([
                'user_id'    => $userId,
                'aktivitas'  => $aktivitas,
                'model_type' => $modelType,
                'model_id'   => $modelId,
            ]);
        } catch (\Exception $e) {
            // Jangan sampai error log menghentikan aplikasi
        }
    }
}