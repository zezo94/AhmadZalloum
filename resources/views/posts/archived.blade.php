@extends('layouts.app')

@section('title', 'أرشيف البوستات')

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">أرشيف البوستات</h1>

        @if ($posts->count() === 0)
            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                لا توجد عناصر في الأرشيف حاليًا.
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($posts as $post)
                    <div class="bg-white rounded-lg shadow p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-lg">{{ $post->title }}</h3>
                            <span class="text-xs text-gray-500">{{ optional($post->deleted_at)->format('Y-m-d H:i') }}</span>
                        </div>
                        <p class="text-sm text-gray-600 line-clamp-3">{{ Str::limit($post->body, 160) }}</p>
                        <div class="mt-3 text-xs text-gray-500">
                            بواسطة: {{ optional($post->user)->name ?? 'مستخدم محذوف' }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection
