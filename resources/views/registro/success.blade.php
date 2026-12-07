@extends('layouts.registro')

@section('content')

<section class="relative w-full min-h-screen px-4 py-12 md:py-20 flex justify-center items-center bg-emerald-50 overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-teal-100/50 blur-3xl"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] rounded-full bg-emerald-200/40 blur-3xl"></div>
    </div>

    <div class="absolute inset-0 z-0 opacity-30 [mask-image:linear-gradient(180deg,white,rgba(255,255,255,0))] bg-[url('https://play.tailwindcss.com/img/grid.svg')]"></div>
    
    <div class="relative z-10 w-full max-w-3xl bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/20 overflow-hidden transform transition-all animate-fade-in-up">
        
        <div class="h-3 bg-gradient-to-r from-emerald-500 to-teal-400 w-full"></div>
        
        <div class="p-8 md:p-12 text-center">
            
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-emerald-50 border-8 border-emerald-100 mb-8 shadow-inner animate-pulse-slow">
                <svg class="h-12 w-12 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                ¡Registro Exitoso!
            </h1>
            
            <p class="text-xl md:text-2xl text-gray-600 font-normal leading-relaxed mb-10 max-w-2xl mx-auto">
                Gracias, <span class="font-bold text-emerald-700 bg-emerald-100/50 px-2 py-0.5 rounded-md">{{ $usuario->nombre }}</span>. Tus datos han sido procesados correctamente y ya formas parte de nuestro sistema.
            </p>
            
            <hr class="border-gray-100 mb-10">
            
            <div class="bg-gray-50/80 rounded-2xl p-6 md:p-8 border border-gray-100 tracking-wide">
                <h3 class="text-sm font-bold text-emerald-800 uppercase tracking-widest mb-4">¿Qué sigue ahora?</h3>
                <p class="text-gray-700 mb-8 text-base leading-relaxed">
                    Te informamos que tu solicitud ha sido recibida con éxito. En el transcurso de la jornada, el equipo del Vértice 2: 'Vamos a Trabajar' iniciará el proceso de validación de su perfil y se pondrá en contacto contigo a través de los canales suministrados para formalizar tu registro y brindarte la orientación necesaria.
                </p> 
                
                <a href="{{ url('informacion') }}" class="inline-flex items-center justify-center px-10 py-4 border border-transparent text-base font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 transform hover:-translate-y-1 transition-all duration-200 shadow-lg shadow-emerald-200 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                    Ir a Inicio
                    <svg class="ml-2.5 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
            
        </div>
    </div>
</section>

<style>
@keyframes fade-in-up {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse-slow {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.95;
        transform: scale(1.05);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.animate-pulse-slow {
    animation: pulse-slow 4s infinite ease-in-out;
}
</style>
@endsection