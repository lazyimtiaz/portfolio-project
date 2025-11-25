@extends('layouts.template')

@section('content')
    <div>                
         <h1 class="text-3xl font-bold mb-4">{{ $project->title }}</h1>
            <p class="text-gray-700 mb-4">{{ $project->body }}</p>
        <img src="{{ asset('storage/' . $project->image) }}" 
                 alt="{{ $project->title }}" 
                 class="w-full h-auto object-cover rounded-lg"/>
        <section>
           {{ $project->description }}
        </section>
    </div>
@endsection
