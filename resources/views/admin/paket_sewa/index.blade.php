<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>

<body class="bg-[#171717] min-h-screen text-gray-100">

</body>
<x-admin.navbar :user="$user"></x-admin.navbar>
<main class="max-w-7xl mx-auto p-6 lg:p-8">
    <x-admin.page-header title="Dashboard Admin" breadcrumb="Admin" :user="$user"></x-admin.page-header>
</main>


</html>
