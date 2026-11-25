@if($errors->any())
    <div
        class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
        <i class="bi bi-exclamation-circle text-lg shrink-0"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

@if(session('error'))
    <div
        class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
        <i class="bi bi-exclamation-circle text-lg shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if(session('status'))
    <div
        class="bg-blue-50 border border-blue-100 text-blue-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
        <i class="bi bi-info-circle text-lg shrink-0"></i>
        <span>{{ session('status') }}</span>
    </div>
@endif

@if(session('success'))
    <div
        class="bg-green-50 border border-green-100 text-green-600 p-4 rounded-2xl text-xs font-bold flex items-center gap-3 shadow-sm">
        <i class="bi bi-check-circle text-lg shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
