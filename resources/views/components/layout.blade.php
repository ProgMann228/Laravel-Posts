
<!DOCTYPE html>
<html class="h-full bg-gray-500">
<Head>
    <script src="https://cdn.tailwindcss.com"></script>
</Head>
<body class="h-full">
<nav>
    <x-navlink href="/">Home</x-navlink>
    <x-navlink href="/about">About</x-navlink>
    <x-navlink href="/contact">Contact</x-navlink>
    <x-slot name="heading">
        {{$heading}}
    </x-slot>
</nav>
{{$slot}}
</body>
</html>

