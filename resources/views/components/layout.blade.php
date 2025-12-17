<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <!-- Styles -->
        @vite('resources/css/app.css','resources/js/app.js')
    </head>
    <body class="flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
      @session('message')
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 w-full max-w-3xl" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
      @endsession
      {{ $slot }}
    </body>
</html>
