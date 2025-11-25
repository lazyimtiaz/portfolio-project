@extends('layouts.template')

@section('content')
@foreach($abouts as $about)
        <section class="about w-full">
            <div class="max-w-[1200px] mx-auto">
                <p class="rounded-3xl font-medium bg-gray-200 text-gray-600 mb-6 max-w-max py-2 px-4">
                    About Me
                </p>
                <div class="container flex flex-col lg:flex-row items-start gap-20">
                    <div class="about-banner flex flex-col gap-6">
                        <h1 class="text-3xl font-semibold">{{ $about->heading }}</h1>
                        <img class="rounded-lg w-full sm:w-[800px]" 
                            src="{{ asset('storage/' . $about->image) }}" 
                            alt="{{ $about->title }}">
                        
                    </div>

                    <div class="about-body flex-1">
                        <p>{{ $about->body }}</p>
                    </div>
                </div>
                <div class="about-details">
                        {{-- Markdown content with Tailwind Typography --}}
                        <div class="prose prose-lg dark:prose-invert max-w-none">
                            {!! \Illuminate\Support\Str::markdown($about->info ?? '') !!}

                        </div>
                </div>
            </div>
        </section>
@endforeach



    <!--Projects Section-->
<section
      class="bg-white dark:bg-gray-900 lg:py-20 py-8 px-4 mx-auto max-w-[1200px]"
    >
      
        <div class="flex flex-col justify-center gap-4 md:gap-8">
          <h1
            class="text-2xl font-bold tracking-tight leading-none text-gray-900 md:text-3xl lg:text-4xl dark:text-white"
          >
            My Recent Projects
          </h1>
          <p
            class="text-base font-normal text-gray-500 lg:text-md dark:text-gray-400"
          >
            Here are a few projects I've worked on recently. Want to see more?
            <a href="#" class="text-blue-600 hover:underline">Email me.</a>
          </p>
        </div>
        

      <div class="py-8 md:py-16 grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
       @foreach($projects as $project)
        <a href="{{ route('project', [$project->id, $project->slug],['url_name' => $user->url_name]) }}">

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
