@extends('layouts.template')

@section('content')
    <!-- Hero Section -->
    <section class="hero w-full">
        <div class="max-w-[1200px] mx-auto flex items-center gap-20 ">
            <div class="hero-info flex flex-col gap-6">
                <p class="max-w-max bg-green-300 text-green-800 py-2 px-3 font-medium text-xs rounded-3xl">AVAILABLE FOR WORK</p>
                <h1 class="text-9xl font-bold leading-tight">Product Designer</h1>
                <div class="button-group flex items-center gap-4">
                    <a href="{{ route('contact', ['url_name' => $user->url_name]) }}" class="primary-button bg-black text-white py-2 px-3 font-semibold rounded-xl">Hire Me</a>
                    <a href="{{ route('contact', ['url_name' => $user->url_name]) }}" class="secondary-button bg-gray-200 text-gray-700 py-2 px-3 font-semibold rounded-xl border border-gray-300">Copy Email</a>
                </div>
            </div>
            <div class="hero-banner flex flex-col items-end gap-6">
                <img class="rounded-lg" src="{{ asset('storage/images/hero-banner.png') }}" alt="Hero Image" class="w-full h-auto">
                <p class="font-medium text-right">Hi, I'm John Doe, A UI/UX<br>Designer Creating<br>Intuitive Digital<br>Experiences</p>
            </div>

        </div>
    </section>
   

    <!--Services Section-->
    <section class="bg-white dark:bg-gray-900">
      <div
        class="py-8 px-4 mx-auto max-w-[1200px] lg:py-20 grid lg:grid-cols-5 gap-8 lg:gap-12"
      >
        <div class="flex flex-col gap-4 md:gap-8 col-span-2">
          <a
            href="#"
            class="py-3 max-w-max px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
          >
            Services
          </a>
          <h1
            class="text-2xl font-bold tracking-tight leading-none text-gray-900 md:text-3xl lg:text-4xl dark:text-white"
          >
            Services Tailored to Your Growth
          </h1>
          <p
            class="mb-4 text-base font-normal text-gray-500 lg:text-md dark:text-gray-400"
          >
          I create high-impact designs and websites that help your brand stand out. Whether you need a complete website, a landing page that converts, or a clean UI system, I deliver fast, reliable, and detail-driven results.
          </p>
          <div class="flex flex-col space-y-4 sm:flex-row sm:space-y-0">
            <a
              href="#"
              class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-black hover:bg-black-800 focus:ring-4 focus:ring-black-300 dark:focus:ring-black-900"
            >
              Book A Call
              <svg
                class="w-3.5 h-3.5 ms-2 rtl:rotate-180"
                aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 14 10"
              >
                <path
                  stroke="currentColor"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M1 5h12m0 0L9 1m4 4L9 9"
                />
              </svg>
            </a>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 col-span-3">
           @foreach($services as $service)

          
           <div class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
              {{-- optionally show image if exists --}}
              @if(!empty($service->image))
                  <img src="{{asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-7 h-7 object-cover rounded-md mb-4">
              @else
                  <svg class="w-7 h-7 text-gray-500 dark:text-gray-400 mb-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M18 5h-.7c.229-.467.349-.98.351-1.5a3.5 3.5 0 0 0-3.5-3.5c-1.717 0-3.215 1.2-4.331 2.481C8.4.842 6.949 0 5.5 0A3.5 3.5 0 0 0 2 3.5c.003.52.123 1.033.351 1.5H2a2 2 0 0 0-2 2v3a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1V7a2 2 0 0 0-2-2ZM8.058 5H5.5a1.5 1.5 0 0 1 0-3c.9 0 2 .754 3.092 2.122-.219.337-.392.635-.534.878Zm6.1 0h-3.742c.933-1.368 2.371-3 3.739-3a1.5 1.5 0 0 1 0 3h.003ZM11 13H9v7h2v-7Zm-4 0H2v5a2 2 0 0 0 2 2h3v-7Zm6 0v7h3a2 2 0 0 0 2-2v-5h-5Z"/>
                  </svg>
              @endif

              <h5 class="mb-2 text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">
                      {{ $service->title }}
              </h5>
           

              <p class="mb-3 font-normal text-gray-500 dark:text-gray-400">
                  {{-- prefer description, fallback to body; limit length --}}
                  {{$service->body}}
              </p>
          </div>
           @endforeach
          
        </div>
        <div class="mt-8 col-span-5 text-center" >
        <a href="{{ route('services', ['url_name' => $user->url_name]) }}" class="text-blue-600 font-semibold">
            View All Services →
        </a>
    </div>
      </div>
    </section>

  
    <!--Projects Section-->
    <section
      class="bg-white dark:bg-gray-900 lg:py-20 py-8 px-4 mx-auto max-w-[1200px]"
    >
      <div class="grid lg:grid-cols-2 gap-8 lg:gap-16">
        <div class="flex flex-col justify-end gap-4 md:gap-8">
          <a
            href="#"
            class="py-3 max-w-max px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
          >
            Projects
          </a>
          <h1
            class="text-2xl font-bold tracking-tight leading-none text-gray-900 md:text-3xl lg:text-4xl dark:text-white"
          >
            Projects That Showcase My Craft
          </h1>
        </div>
        <div class="flex flex-col justify-end">
          <p
            class="text-base font-normal text-gray-500 lg:text-md dark:text-gray-400"
          >
            From concept to final build, I love turning ideas into functional, beautiful digital products. 
            These projects highlight my creativity, technical precision, and attention to detail.
          </p>
        </div>
      </div>

      <div class="py-8 md:py-16 grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
       @foreach($projects as $project)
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
       @endforeach
      </div>
    </section>

     <!--Experience Section-->
    <section class="bg-white dark:bg-gray-900">
      <div
        class="py-8 px-4 mx-auto max-w-[1200px] lg:py-16 grid lg:grid-cols-2 gap-8 lg:gap-16"
      >
        <div class="flex flex-col justify-end gap-4 md:gap-8">
          <a
            href="#"
            class="py-3 max-w-max px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"
          >
            Experiences
          </a>
          <h1
            class="text-2xl font-bold tracking-tight leading-none text-gray-900 md:text-3xl lg:text-4xl dark:text-white"
          >
            Professional Experience
          </h1>
        </div>
        <div class="flex flex-col justify-end">
          <p
            class="text-base font-normal text-gray-500 lg:text-md dark:text-gray-400"
          >
            Over the years, I’ve contributed to multiple projects across different industries, building scalable web solutions and designing user-centric products. 
            Here’s a snapshot of my professional journey and the impact I’ve made.
          </p>
        </div>
      </div>
      <div
        class="py-8 px-4 flex flex-col gap-4 md:gap-10 mx-auto max-w-[1200px]"
      >
      @foreach($experiences as $experience)
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 dark:text-white">
          <div class="flex flex-col justify-center">
            <h1
              class="mb-4 text-xl font-bold tracking-tight leading-none text-gray-900 md:text-xl lg:text-2xl dark:text-white"
            >
              {{ $experience->title }}
            </h1>

            <h3 class="mb-4 text-lg font-semibold tracking-tight leading-none text-gray-900 md:text-xl lg:text-xl">{{ $experience->company }}</h3>
            <ul class="list-disc list-inside flex flex-col gap-2">
                   @php
                        $objectives = [];

                        if(!empty($experience->objectives)) {
                            // Split comma-separated string into array
                            $objectives = explode(',', $experience->objectives);
                        }
                    @endphp

                    @foreach($objectives as $objective)
                        @if(trim($objective) !== '')
                            <li class=" ">
                                {{ trim($objective) }}
                            </li>
                        @endif
                    @endforeach   
              </ul>
          </div>

          <div class="flex flex-col justify-start items-end">
            <h1
              class="mb-4 text-xl font-bold tracking-tight leading-none text-gray-900 md:text-2xl lg:text-3xl dark:text-white"
            >
              {{ $experience->timeline }}
            </h1>
          </div>
        </div>
      @endforeach
      </div>
    </section>


    <!--Testimonial Section-->
    <section class="py-8 md:py-16 bg-white dark:bg-gray-900">
  <!-- Swiper -->
  <div class="swiper mySwiper max-w-4xl mx-auto">
    <div class="swiper-wrapper">
      @foreach($testimonials as $testimonial)
      <div class="swiper-slide p-10">
        <figure class="text-center">
          <svg
            class="w-10 h-10 mx-auto mb-3 text-gray-400 dark:text-gray-600"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="currentColor"
            viewBox="0 0 18 14"
          >
            <path
              d="M6 0H2a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h4v1a3 3 0 0 1-3 3H2a1 1 0 0 0 0 2h1a5.006 5.006 0 0 0 5-5V2a2 2 0 0 0-2-2Zm10 0h-4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h4v1a3 3 0 0 1-3 3h-1a1 1 0 0 0 0 2h1a5.006 5.006 0 0 0 5-5V2a2 2 0 0 0-2-2Z"
            />
          </svg>
          <blockquote>
            <p class="text-2xl md:text-4xl italic font-medium text-gray-900 dark:text-white">
              {{ $testimonial->quote }}
            </p>
          </blockquote>
          <figcaption class="flex items-center justify-center mt-6 space-x-3 rtl:space-x-reverse">
            <img
              class="w-8 h-8 rounded-full"
              src="{{ asset('storage/' . $testimonial->image) }}"
              alt="{{ $testimonial->author }}"
            />
            <div class="flex items-center divide-x-2 rtl:divide-x-reverse divide-gray-500 dark:divide-gray-700">
              <cite class="pe-3 text-md font-medium text-gray-900 dark:text-white">
                {{ $testimonial->author }}
              </cite>
              <cite class="ps-3 text-base text-gray-500 dark:text-gray-400">
                {{ $testimonial->designation }}
              </cite>
            </div>
          </figcaption>
        </figure>
      </div>
      @endforeach
    </div>

    <!-- Swiper Pagination -->
    <div class="swiper-pagination mt-10"></div>

    <!-- Optional Navigation -->
    <div class="swiper-button-prev text-gray-800 dark:text-white"></div>
    <div class="swiper-button-next text-gray-800 dark:text-white"></div>
  </div>
</section>


    
@endsection
