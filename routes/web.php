<?php

use App\Http\Controllers\AlgorithmController;
use App\Http\Controllers\DataTransformationController;
use App\Http\Controllers\PyramidController;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/transform', [DataTransformationController::class, 'transform']);
Route::get('/transform-1', [DataTransformationController::class, 'transformOne']);

Route::get('/check_parenthesis/{parenthesis?}', [AlgorithmController::class, 'checkParenthesis']);
Route::get('/evalRPN', [AlgorithmController::class, 'evalRPN']);
Route::get('/next_greater_element', [AlgorithmController::class, 'nextGreaterElement']);

Route::get('/triangle_pyramid/{rows}', [PyramidController::class, 'trianglePyramid']);

Route::get('/algorithms', function () {
    return view('algorithms');
});

Route::get('/generate-jwt', function () {
    // Private key provided (formatted to ensure correct PEM structure)
    $privateKey = <<<EOD
-----BEGIN PRIVATE KEY-----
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
ednppPjO6g5SMrcyHIeKnedXTzXj
-----END PRIVATE KEY-----
EOD;

    // Validate the private key
    $keyResource = openssl_pkey_get_private($privateKey);
    if ($keyResource === false) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid private key: ' . openssl_error_string(),
        ], 500);
    }

    // Payload for the JWT
    $payload = [
        'iss' => config('app.name', 'laravel'), // Use app name as issuer
        'sub' => request()->query('userId', 1), // User ID from query param or default to 1
        'iat' => time(), // Issued at
        'exp' => time() + 3600, // Expiration (1 hour from now)
        'scopes' => explode(',', request()->query('scopes', 'read,write')), // Scopes from query param
    ];

    // Generate JWT
    try {
        $jwt = JWT::encode($payload, $privateKey, 'RS256');
        return response()->json([
            'status' => 'success',
            'token' => $jwt,
            'message' => 'JWT token generated successfully. Use this token to test your Passport-protected endpoints.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to generate JWT: ' . $e->getMessage(),
        ], 500);
    }
});
