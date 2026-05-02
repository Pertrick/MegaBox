<?php

namespace App\Services\Telecom\Mcd;

use App\Contracts\Telecom\TelecomFulfillmentGateway;
use App\Models\Airtime;
use App\Models\Data;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * MCD reseller pay API: POST JSON per row (service + coded + phone [+ amount for airtime]).
 */
final class McdTelecomGateway implements TelecomFulfillmentGateway
{
    private function httpTimeout(): int
    {
        return max(10, (int) config('bulk.provider_http_timeout', config('bulk.planetf_http_timeout', 25)));
    }

    private function throttleMicroseconds(): int
    {
        return max(0, (int) config('bulk.throttle_ms_between_requests', 0)) * 1000;
    }

    private function payUrl(): string
    {
        return (string) (config('services.mcd.pay_url') ?: '');
    }

    /**
     * Same Authorization header as catalogue when unset (MCD_PAYMENT_KEY / MCD_CATALOG_AUTH).
     */
    private function authorizationHeader(): string
    {
        return trim((string) (config('services.mcd.catalog_authorization') ?? ''));
    }

    public function fulfillAirtimeRows(Collection $rows, string $email, string $pin): array
    {
        unset($email, $pin);

        $url = $this->payUrl();
        $auth = $this->authorizationHeader();
        $timeout = $this->httpTimeout();
        $throttleUs = $this->throttleMicroseconds();

        if ($url === '' || $auth === '') {
            return $this->allRowsFailed($rows, 'MCD pay URL or authorization is not configured.');
        }

        $results = [];
        $first = true;

        /** @var Airtime $row */
        foreach ($rows as $row) {
            if (! $first && $throttleUs > 0) {
                usleep($throttleUs);
            }
            $first = false;

            $coded = $this->airtimeNetworkCoded((string) $row->network);
            $number = (string) $row->phone_number;
            $amount = $row->amount;

            if ($coded === null || $amount === null || $amount === '' || $number === '') {
                $results[$row->id] = [
                    'success' => false,
                    'message' => 'Missing network, amount, or phone number.',
                ];

                continue;
            }

            try {
                $payload = [
                    'service' => 'airtime',
                    'coded' => $coded,
                    'phone' => $number,
                    'amount' => (string) $amount,
                ];

                Log::debug('MCD airtime pay request', [
                    'url' => $url,
                    'airtime_row_id' => $row->id,
                    'payload' => $payload,
                ]);

                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => $auth,
                ])
                    ->timeout($timeout)
                    ->asJson()
                    ->post($url, $payload);

                $body = $response->json() ?? [];
                $success = is_array($body) && (int) ($body['success'] ?? 0) === 1;

                $results[$row->id] = [
                    'success' => $success,
                    'message' => $success
                        ? (string) ($body['message'] ?? 'OK')
                        : (string) ($body['message'] ?? 'Airtime purchase failed for '.$number),
                ];
            } catch (\Throwable $e) {
                Log::error('MCD airtime chunk error: '.$e->getMessage());
                $results[$row->id] = [
                    'success' => false,
                    'message' => 'Unable to complete airtime purchase at the moment.',
                ];
            }
        }

        return $results;
    }

    public function fulfillDataRows(Collection $rows, string $email, string $pin): array
    {
        unset($email, $pin);

        $url = $this->payUrl();
        $auth = $this->authorizationHeader();
        $timeout = $this->httpTimeout();
        $throttleUs = $this->throttleMicroseconds();

        if ($url === '' || $auth === '') {
            return $this->allRowsFailed($rows, 'MCD pay URL or authorization is not configured.');
        }

        $results = [];
        $first = true;

        /** @var Data $row */
        foreach ($rows as $row) {
            if (! $first && $throttleUs > 0) {
                usleep($throttleUs);
            }
            $first = false;

            $planCode = (string) $row->network_code;
            $number = (string) $row->phone_number;

            if ($planCode === '' || $number === '') {
                $results[$row->id] = [
                    'success' => false,
                    'message' => 'Missing plan code or phone number.',
                ];

                continue;
            }

            try {
                $payload = [
                    'service' => 'data',
                    'coded' => $planCode,
                    'phone' => $number,
                ];

                Log::debug('MCD data pay request', [
                    'url' => $url,
                    'data_row_id' => $row->id,
                    'payload' => $payload,
                ]);

                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => $auth,
                ])
                    ->timeout($timeout)
                    ->asJson()
                    ->post($url, $payload);

                $body = $response->json() ?? [];
                $success = is_array($body) && (int) ($body['success'] ?? 0) === 1;

                $results[$row->id] = [
                    'success' => $success,
                    'message' => $success
                        ? (string) ($body['message'] ?? 'OK')
                        : (string) ($body['message'] ?? 'Data purchase failed for '.$number),
                ];
            } catch (\Throwable $e) {
                Log::error('MCD data chunk error: '.$e->getMessage());
                $results[$row->id] = [
                    'success' => false,
                    'message' => 'Unable to complete data purchase at the moment.',
                ];
            }
        }

        return $results;
    }

    /**
     * @return array<int, array{success: bool, message: string}>
     */
    private function allRowsFailed(Collection $rows, string $message): array
    {
        $out = [];
        foreach ($rows as $row) {
            $out[$row->id] = ['success' => false, 'message' => $message];
        }

        return $out;
    }

    private function airtimeNetworkCoded(string $network): ?string
    {
        return match (strtoupper(trim($network))) {
            'MTN' => 'm',
            'AIRTEL' => 'a',
            'GLO' => 'g',
            '9MOBILE', 'ETISALAT' => '9',
            default => null,
        };
    }
}
