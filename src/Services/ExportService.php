<?php

namespace Codersandip\AuditPro\Services;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * ExportService
 *
 * Converts ActivityLog collections to downloadable CSV files.
 * Uses a StreamedResponse so large datasets don't exhaust memory.
 */
class ExportService
{
    public function toCsv(Collection $logs): StreamedResponse
    {
        $prefix   = config('audit-pro.export.filename_prefix', 'audit-log');
        $filename = $prefix . '_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $response = new StreamedResponse(function () use ($logs) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID', 'Event', 'Description', 'Model', 'Model ID', 'Model Label',
                'User ID', 'User Name', 'User Email', 'IP Address', 'Device',
                'Browser', 'Platform', 'URL', 'Method', 'Changed Fields',
                'Old Values', 'New Values', 'Batch UUID', 'Date',
            ]);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->event,
                    $log->description,
                    class_basename($log->subject_type),
                    $log->subject_id,
                    $log->subject_label,
                    $log->causer_id,
                    $log->causer_name,
                    $log->causer_email,
                    $log->ip_address,
                    $log->device,
                    $log->browser,
                    $log->platform,
                    $log->url,
                    $log->method,
                    is_array($log->changed_fields) ? implode(', ', $log->changed_fields) : '',
                    $log->old_values ? json_encode($log->old_values) : '',
                    $log->new_values ? json_encode($log->new_values) : '',
                    $log->batch_uuid,
                    $log->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        return $response;
    }
}
