@extends('layouts.template')

@section('content')
<!--Projects Section--> 



<section
      class="bg-white dark:bg-gray-900 lg:py-20 py-8 px-4 mx-auto max-w-[1200px]"
    >
      
        <div class="flex flex-col justify-center items-center gap-4 md:gap-8">
          <h1
            class="text-2xl font-bold tracking-tight leading-none text-gray-900 md:text-3xl lg:text-4xl dark:text-white"
          >
            My Recent Projects
          </h1>
          <p
            class="text-base text-center max-w-3xl font-normal text-gray-500 lg:text-md dark:text-gray-400"
          >
            Explore a selection of my projects, showcasing the solutions I’ve built across various industries. Each project reflects my commitment to quality, usability, and innovative design.
          </p>
        </div>
        

      <div class="py-8 md:py-16 grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
       @foreach($projects as $project)
       <a href="{{ route('project', [
    $user->url_name,
    $project->id,
    $project->slug
]) }}">
         <div class="relative group w-full h-64 md:h-96 overflow-hidden rounded-lg">
              <!-- Image -->
              <img 
                  src="{{ asset('storage/' . $project->image) }}"
                  class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                  alt="{{ $project->title }}"
              />

              <!-- Dark Overlay -->
              <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

              <!-- Bottom Content (title + tags) -->
              <div class="absolute bottom-0 left-0 w-full p-4 
                          opacity-0 translate-y-4 
                          group-hover:opacity-100 group-hover:translate-y-0 
                          transition-all duration-500">
                  
                  <h3 class="text-white text-xl font-semibold mb-1">
                      {{ $project->title }}
                  </h3>

                  <div class="flex flex-wrap gap-2">
                   @php
                        $tags = [];

                        if(!empty($project->tags)) {
                            // Split comma-separated string into array
                            $tags = explode(',', $project->tags);
                        }
                    @endphp

                    @foreach($tags as $tag)
                        @if(trim($tag) !== '')
                            <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-sm rounded-full">
                                {{ trim($tag) }}
                            </span>
                        @endif
                    @endforeach

                    
                     
                  </div>
              </div>
         </div>
            </a>
       @endforeach
      </div>
    </section>
@endsection
