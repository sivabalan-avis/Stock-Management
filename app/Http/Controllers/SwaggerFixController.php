<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Stock Management API",
 *     version="1.0.0"
 * )
 */

/**
 * @OA\Get(
 *     path="/api/test-annotation",
 *     tags={"Fix"},
 *     summary="Fix Swagger generation",
 *     @OA\Response(response=200, description="OK")
 * )
 */
class SwaggerFixController {}
