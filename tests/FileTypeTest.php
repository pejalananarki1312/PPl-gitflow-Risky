<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../index.php';

class FileTypeTest extends TestCase
{
    private array $projectFiles = [
        'index.php',
        'gallery.php'
    ];

    // Test Case 1: File exist
    public function test_files_exist(): void
    {
        foreach ($this->projectFiles as $file) {
            $this->assertFileExists($file, "File $file tidak ditemukan!");
        }
    }

    // Test Case 2: Valid syntax (php -l)
    public function test_php_files_have_valid_syntax(): void
    {
        foreach ($this->projectFiles as $file) {
            exec("php -l " . escapeshellarg($file), $output, $returnCode);
            $this->assertEquals(0, $returnCode, "Syntax error pada file $file!");
        }
    }

    // Test Case 3: Struktur kode PHP & tag HTML valid
    public function test_php_and_html_structure(): void
    {
        foreach ($this->projectFiles as $file) {
            $content = file_get_contents($file);
            $this->assertStringContainsString('<?php', $content, "File $file tidak mengandung kode PHP!");
            $this->assertMatchesRegularExpression('/<html|<head|<body|<div/i', $content, "File $file bukan HTML yang valid!");
        }
    }

    // Test Case 4: API Key tidak boleh kosong
    public function test_api_key_is_not_empty(): void
    {
        $apiKey = getenv('API_KEY');
        $this->assertNotEmpty($apiKey, "API_KEY tidak boleh kosong! Pastikan sudah diatur di GitHub Secrets.");
    }

    // Test Case 5: Valid JSON response & Response Code harus 200
    public function test_api_returns_valid_json_and_status_200(): void
    {
        $apiKey = (string)getenv('API_KEY');
        $response = fetchNewsData($apiKey, 'technology');

        $this->assertEquals(200, $response['code'], "HTTP Response Code harus 200, diterima: " . $response['code']);
        $this->assertJson($response['raw'], "Response dari NewsAPI bukan format JSON yang valid!");
    }
}