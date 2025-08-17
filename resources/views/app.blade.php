<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="favicon.svg">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <title>{{config('app.name')}}</title>
    @vite(['resources/ts/app.ts', 'resources/css/app.css'])
    @inertiaHead
    @routes
</head>
<body>
@inertia
</body>
</html>
