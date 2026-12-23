<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
	<script>window.STATS_URL = "{{ config('app.stats_url') }}";</script>
	@vite(['resources/js/app.js'])
	@vite('resources/css/app.css')
	@inertiaHead	
</head>
<body>
    @inertia
</body>
</html>
