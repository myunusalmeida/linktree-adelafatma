<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $profile->name }}</title>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    <link rel="stylesheet" href="{{ asset('build/assets/app-Dr56n1Zk.css') }}">
    <script src="{{ asset('build/assets/app-eMHK6VFw.js') }}"></script>
</head>

<body class="bg-gray-100">
    <div class="max-w-3xl mx-auto pb-5">
        <header class="py-12 px-4 bg-[#dcc8c1]">
            @if ($profile->photo)
                <img src="{{ asset('storage/' . $profile->photo) }}" alt=""
                    class="block mx-auto rounded-full size-24">
            @endif
            <h5 class="mt-1 text-center text-lg font-bold text-[#18100D]">{{ $profile->name }}</h5>
            <div class="mt-3 text-sm text-center text-[#18100D]">{!! $profile->description !!}</div>
        </header>

        <section class="px-4 sm:px-6 lg:px-8">
            <livewire:home-component />
        </section>

        <div class="mt-12">
            <p class="text-center text-xs text-gray-500">
                Copyright &copy; {{ date('Y') }} Yunus Almeida
            </p>
        </div>
    </div>
</body>

</html>
