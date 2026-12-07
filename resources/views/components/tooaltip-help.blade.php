@props(['phone' => '04241636824'])

<div class="relative inline-block ml-2">
    <span class="inline-flex items-center justify-center w-5 h-5 bg-gray-600 text-white rounded-full text-xs font-bold cursor-help hover:bg-gray-500 transition-colors duration-200">
        ?
    </span>
    
    <!-- Tooltip -->
    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-opacity duration-300 absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 w-64 bg-slate-800 text-white text-center rounded-lg p-3 shadow-xl border border-slate-700 text-sm z-50 pointer-events-none">
        ¿Olvidaste tu contraseña?<br>
        Comunícate al <span class="font-bold text-blue-400 whitespace-nowrap">{{ $phone }}</span><br>
        por llamada o Telegram
        
        <!-- Flecha del tooltip -->
        <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-slate-800"></div>
    </div>
</div>