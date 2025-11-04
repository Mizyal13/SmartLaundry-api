protected $routeMiddleware = [
    // ...
    'admin.only' => \App\Http\Middleware\AdminOnly::class, // <-- Keterangan perubahan: register AdminOnly
];