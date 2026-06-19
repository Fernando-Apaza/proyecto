@if (session('success'))
    <div class="flash-message transition-opacity duration-500
                fixed top-24 left-6 z-[9999]
                inline-flex items-center gap-3
                px-5 py-3
                rounded-xl
                bg-green-500
                border border-green-950
                shadow-xl shadow-green-100/40
                text-white
                text-sm font-medium">

        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="flash-message transition-opacity duration-500
                fixed top-24 left-6 z-[9999]
                inline-flex items-center gap-3
                px-5 py-3
                rounded-xl
                bg-red-600
                border border-red-950
                shadow-xl shadow-red-100/40
                text-white
                text-sm font-medium">

        <span>{{ session('error') }}</span>
    </div>
@endif