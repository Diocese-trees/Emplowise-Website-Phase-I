<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Collector for CSP violation reports. Browsers post here when the policy is
 * in report-only mode (or when an enforced rule is breached), so the rollout
 * can be measured from real traffic instead of guesswork.
 */
final class CspReportController extends Controller
{
    public function __invoke(Request $request): Response
    {
        if (strlen((string) $request->getContent()) > 8192) {
            return response()->noContent();
        }

        $payload = $request->json()->all() ?: $request->all();
        $report = $payload['csp-report'] ?? $payload['body'] ?? $payload;

        if (! is_array($report)) {
            return response()->noContent();
        }

        $clean = static fn (mixed $val): ?string => is_string($val)
            ? mb_substr((string) preg_replace('/[\x00-\x1F\x7F]/u', '', $val), 0, 255)
            : null;

        Log::channel('single')->warning('csp.violation', [
            'document' => $clean($report['document-uri'] ?? null),
            'directive' => $clean($report['effective-directive'] ?? $report['violated-directive'] ?? null),
            'blocked' => $clean($report['blocked-uri'] ?? null),
            'source' => $clean($report['source-file'] ?? null),
            'line' => is_numeric($report['line-number'] ?? null) ? (int) $report['line-number'] : null,
            'ip' => $request->ip(),
        ]);

        return response()->noContent();
    }
}
