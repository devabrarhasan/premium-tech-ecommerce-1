<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\TestProductService;

class TestController extends Controller
{
    private TestProductService $productService;

    public function __construct()
    {
        $this->productService = new TestProductService();
    }

    /**
     * Home view action.
     */
    public function home(Request $request): Response
    {
        return $this->view('customer/home', [
            'pageTitle' => config('app.name', 'TechStore') . ' - High Performance Tech Store',
        ], 'layouts/main');
    }

    /**
     * Flow test demonstrating:
     * Request → Router → Middleware → Controller → Service → Repository → Output
     */
    public function testMvc(Request $request): Response
    {
        $serviceResult = $this->productService->getFeaturedProducts();

        if ($request->isJson() || $request->query('format') === 'json') {
            return $this->json([
                'flow' => 'Request → Router → Middleware → Controller → Service → Repository',
                'middleware_verified' => $request->header('X-MVC-Middleware-Executed') !== null,
                'result' => $serviceResult,
            ]);
        }

        return $this->view('customer/test_mvc', [
            'pageTitle' => 'Core MVC Architecture Verification',
            'flowResult' => $serviceResult,
            'requestMethod' => $request->method(),
            'requestUri' => $request->uri(),
        ], 'layouts/main');
    }

    /**
     * Global Frontend System & Components Showcase (Step 14).
     */
    public function designSystem(Request $request): Response
    {
        return $this->view('customer/design_system', [
            'pageTitle' => 'Global Frontend Design System - ' . config('app.name', 'TechStore'),
        ], 'layouts/main');
    }
}
