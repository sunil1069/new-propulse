@props(['sizeClass' => 'max-w-3xl'])

<div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white rounded-lg p-6 w-full {{ $sizeClass }}">
        {{ $slot }}
    </div>
</div>
