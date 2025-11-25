 
 @extends('layouts.template')

@section('content')
   <section class="bg-white dark:bg-gray-900">
      <div
        class="py-8 px-4 mx-auto max-w-[1200px] lg:py-20 flex flex-col gap-8 lg:gap-12"
      >
        <div class="flex flex-col justify-center items-center gap-4 md:gap-8 ">
          
          <h1
            class="text-2xl font-bold tracking-tight leading-none text-gray-900 md:text-3xl lg:text-4xl dark:text-white"
          >
            Explore My Services
          </h1>
          <p
            class="mb-4 max-w-3xl text-center text-base font-normal text-gray-500 lg:text-md dark:text-gray-400"
          >
             Discover the range of services I offer, designed to help businesses and individuals achieve their digital goals. Each service is crafted with precision, creativity, and a focus on delivering measurable results. 
           </p>
          
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 ">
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
        
      </div>
    </section>
@endsection

 
 