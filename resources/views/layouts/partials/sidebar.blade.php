{{-- resources/views/layouts/partials/sidebar.blade.php --}}
<aside class="w-64 bg-gray-900 text-gray-100 h-screen fixed top-0 left-0 hidden md:flex flex-col">
    <div class="px-4 py-4 border-b border-gray-800">
        <div class="text-xl font-bold">Control Panel</div>
        @auth
            <div class="text-xs text-gray-400 mt-1">
                مرحبًا، {{ auth()->user()->name }}
            </div>
        @endauth
    </div>

    <nav class="flex-1 overflow-y-auto px-2 py-3 space-y-1">
        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-800">لوحة التحكم</a>

        <div class="mt-3">
            <div class="text-gray-400 text-xs uppercase px-3 mb-1">المحتوى</div>
            <a href="{{ route('posts.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800">جميع البوستات</a>
            <a href="{{ route('posts.create') }}" class="block px-3 py-2 rounded hover:bg-gray-800">بوست جديد</a>
        </div>

        @can('viewAny', App\Models\DeletionRequest::class)
            <div class="mt-3">
                <div class="text-gray-400 text-xs uppercase px-3 mb-1">الأرشيف</div>

                {{-- مجموعة أرشيف قابلة للفتح/الإغلاق بدون JS (details/summary) --}}
                <details class="px-1" @if(request()->routeIs('posts.archived','users.archive','logs.archived')) open @endif>
                    <summary class="cursor-pointer px-2 py-2 rounded hover:bg-gray-800">عرض الأرشيف</summary>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('posts.archived') }}" class="block px-4 py-2 rounded hover:bg-gray-800">أرشيف البوستات</a>
                        @can('viewAny', App\Models\User::class)
                            <a href="{{ route('users.archive') }}" class="block px-4 py-2 rounded hover:bg-gray-800">أرشيف المستخدمين</a>
                        @endcan
                        @can('viewAny', App\Models\ActivityLog::class)
                            <a href="{{ route('logs.archived') }}" class="block px-4 py-2 rounded hover:bg-gray-800">أرشيف السجلات</a>
                        @endcan
                    </div>
                </details>
            </div>
        @endcan

        @can('viewAny', App\Models\DeletionRequest::class)
            <a href="{{ route('deletions.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 mt-3">
                طلبات الحذف
            </a>
        @endcan

        @can('viewAny', App\Models\User::class)
            <div class="mt-3">
                <div class="text-gray-400 text-xs uppercase px-3 mb-1">المستخدمون</div>
                <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800">قائمة المستخدمين</a>
                <a href="{{ route('users.create') }}" class="block px-3 py-2 rounded hover:bg-gray-800">إضافة مستخدم</a>
            </div>
        @endcan
    </nav>

    @auth
        <form method="POST" action="{{ route('logout') }}" class="p-3 border-t border-gray-800">
            @csrf
            <button class="w-full px-3 py-2 bg-gray-800 rounded hover:bg-gray-700">تسجيل الخروج</button>
        </form>
    @endauth
</aside>
