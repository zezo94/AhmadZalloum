{{-- resources/views/layouts/partials/flash.blade.php --}}
<div class="max-w-6xl mx-auto p-4">
    @if (session('success'))
        <div class="mb-3 p-3 rounded bg-green-50 border border-green-200 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-3 p-3 rounded bg-red-50 border border-red-200 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-3 p-3 rounded bg-yellow-50 border border-yellow-200 text-yellow-800">
            <div class="font-semibold mb-1">هناك أخطاء في الإدخال:</div>
            <ul class="list-disc mr-5 space-y-1">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
