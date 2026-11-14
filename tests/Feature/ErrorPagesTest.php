<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_404_page_renders_with_brand_styling(): void
    {
        $response = $this->get('/non-existent-route-for-testing-404');

        $response->assertStatus(404);
        $response->assertSee('404 Error');
        $response->assertSee('Page Not Found');
        $response->assertSee('Browse Shop Catalog');
    }

    public function test_error_views_exist_and_compile(): void
    {
        $view403 = view('errors.403')->render();
        $this->assertStringContainsString('403 Error', $view403);
        $this->assertStringContainsString('Access Restricted', $view403);

        $view419 = view('errors.419')->render();
        $this->assertStringContainsString('419 Error', $view419);
        $this->assertStringContainsString('Session Expired', $view419);
        $this->assertStringContainsString('Refresh & Try Again', $view419);

        $view500 = view('errors.500')->render();
        $this->assertStringContainsString('500 Error', $view500);
        $this->assertStringContainsString('System Error', $view500);

        $view503 = view('errors.503')->render();
        $this->assertStringContainsString('503 Error', $view503);
        $this->assertStringContainsString('Under Scheduled Maintenance', $view503);
    }

    public function test_500_page_renders_cleanly_when_database_connection_fails(): void
    {
        Route::get('/_test-db-failure', function () {
            throw new \PDOException('SQLSTATE[HY000] [2002] Connection refused');
        });

        $response = $this->withExceptionHandling()->get('/_test-db-failure');

        $response->assertStatus(500);
        $response->assertSee('500 Error');
        $response->assertSee('System Error');
        $response->assertSee('Our system encountered an unexpected issue');
    }

    public function test_500_view_renders_without_database_connection(): void
    {
        DB::disconnect();
        config(['database.default' => 'unreachable_null_driver']);

        $rendered = view('errors.500')->render();

        $this->assertStringContainsString('500 Error', $rendered);
        $this->assertStringContainsString('System Error', $rendered);
    }
}
