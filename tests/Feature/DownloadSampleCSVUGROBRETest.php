<?php

namespace Tests\Feature;

use Tests\TestCase;

class DownloadSampleCSVUGROBRETest extends TestCase
{
    /** @test */
    public function it_downloads_sample_csv_with_expected_headers_and_content()
    {
        // If your route is protected/authenticated, add actingAs here
        // $this->actingAs(User::factory()->create());

        $response = $this->get(route('ugro.sample.csv'));

        $response->assertStatus(200);

        $response->assertHeader('Content-Type', 'text/csv');

        $response->assertHeader('Content-Disposition', 'attachment; filename="sample.csv"');

        $content = $response->streamedContent();

        // Assert header names
        $this->assertStringContainsString('Application Assigned Date', $content);
        $this->assertStringContainsString('NBFC application ID', $content);
        $this->assertStringContainsString("Borrower's EMI Amount", $content);
        $this->assertStringContainsString('co-applicant perm pincode', $content);

        // Assert some sample values
        $this->assertStringContainsString('2025-09-15', $content);
        $this->assertStringContainsString('NBFCID542317', $content);
        $this->assertStringContainsString('UGROPROD0991', $content);
        $this->assertStringContainsString('Lonavala', $content);
    }
}
