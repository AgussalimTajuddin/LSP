<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use GuzzleHttp\Client;
use RuntimeException;

class FirestoreService
{
    private array $config;
    private Client $http;

    public function __construct()
    {
        $credentials = env('FIREBASE_CREDENTIALS');
        $projectId = env('FIREBASE_PROJECT_ID');

        if (!$credentials || !is_file($credentials)) {
            throw new RuntimeException('File kredensial Firebase belum dikonfigurasi dengan benar.');
        }

        $this->config = [
            'project_id' => $projectId,
            'credentials' => $credentials,
        ];
        $this->http = new Client(['timeout' => 20]);
    }

    private function headers(): array
    {
        $credentials = new ServiceAccountCredentials(
            ['https://www.googleapis.com/auth/datastore'],
            $this->config['credentials']
        );
        $token = $credentials->fetchAuthToken();

        if (!isset($token['access_token'])) {
            throw new RuntimeException('Token autentikasi Firebase tidak berhasil dibuat.');
        }

        return [
            'Authorization' => 'Bearer ' . $token['access_token'],
            'Accept' => 'application/json',
        ];
    }

    private function baseUrl(): string
    {
        return 'https://firestore.googleapis.com/v1/projects/' . rawurlencode($this->config['project_id'])
            . '/databases/(default)/documents';
    }

    private function encodeValue(mixed $value): array
    {
        if (is_int($value)) {
            return ['integerValue' => (string) $value];
        }
        if (is_float($value)) {
            return ['doubleValue' => $value];
        }
        if (is_bool($value)) {
            return ['booleanValue' => $value];
        }
        return ['stringValue' => (string) $value];
    }

    private function encodeDocument(array $data): array
    {
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[$key] = $this->encodeValue($value);
        }
        return ['fields' => $fields];
    }

    private function decodeDocument(array $document): array
    {
        $data = [];
        foreach ($document['fields'] ?? [] as $key => $value) {
            if (array_key_exists('stringValue', $value)) {
                $data[$key] = $value['stringValue'];
            } elseif (array_key_exists('integerValue', $value)) {
                $data[$key] = (int) $value['integerValue'];
            } elseif (array_key_exists('doubleValue', $value)) {
                $data[$key] = (float) $value['doubleValue'];
            } elseif (array_key_exists('booleanValue', $value)) {
                $data[$key] = (bool) $value['booleanValue'];
            }
        }
        return $data;
    }

    public function countApplicants(): int
    {
        $response = $this->http->get($this->baseUrl() . '/applicants', [
            'headers' => $this->headers(),
        ]);
        $data = json_decode((string) $response->getBody(), true);
        return count($data['documents'] ?? []);
    }

    public function saveApplicant(array $applicant): void
    {
        $documentId = $applicant['registration_number'];
        $this->http->patch(
            $this->baseUrl() . '/applicants/' . rawurlencode($documentId),
            [
                'headers' => $this->headers() + ['Content-Type' => 'application/json'],
                'json' => $this->encodeDocument($applicant),
            ]
        );
    }

    public function deleteApplicant(string $registrationNumber): void
    {
        $this->http->delete(
            $this->baseUrl() . '/applicants/' . rawurlencode($registrationNumber),
            ['headers' => $this->headers()]
        );
    }

    public function findApplicant(string $query): ?array
    {
        if (str_starts_with($query, 'REG-LSP2K-')) {
            try {
                $response = $this->http->get(
                    $this->baseUrl() . '/applicants/' . rawurlencode($query),
                    ['headers' => $this->headers()]
                );
                return $this->decodeDocument(json_decode((string) $response->getBody(), true));
            } catch (\GuzzleHttp\Exception\ClientException $e) {
                return null;
            }
        }

        $payload = [
            'structuredQuery' => [
                'from' => [['collectionId' => 'applicants']],
                'where' => [
                    'fieldFilter' => [
                        'field' => ['fieldPath' => 'nisn'],
                        'op' => 'EQUAL',
                        'value' => ['stringValue' => $query],
                    ],
                ],
                'limit' => 1,
            ],
        ];

        $url = 'https://firestore.googleapis.com/v1/projects/' . rawurlencode($this->config['project_id'])
            . '/databases/(default)/documents:runQuery';
        $response = $this->http->post($url, [
            'headers' => $this->headers() + ['Content-Type' => 'application/json'],
            'json' => $payload,
        ]);
        $results = json_decode((string) $response->getBody(), true);

        foreach ($results as $result) {
            if (isset($result['document'])) {
                return $this->decodeDocument($result['document']);
            }
        }
        return null;
    }
}
