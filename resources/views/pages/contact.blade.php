@extends('layouts.template')

@section('content')

    <div
    
      class=" items-center justify-center "
    >
      <div class="relative p-4 w-full max-w-2xl h-full mx-auto md:h-auto">
        
        <div
          class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-6"
        >
       
          <div
            class="flex justify-center items-center pb-4 mb-4 border-b border-gray-200 dark:border-gray-700"
          >
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
              Book an Appointment
            </h3>
            
          </div>
          <!-- Show Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif


          <!-- Modal body -->
          <form action="{{ route('contact.store', ['url_name' => $user->url_name]) }}" method="POST" class="space-y-4">
                @csrf
           
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Full Name
                        </label>
                        <input type="text" name="name" id="name" required placeholder="John Doe"
                               value="{{ old('name') }}"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                      focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5
                                      dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                      dark:text-white">
                    </div>

                    <div>
                        <label for="email"
                               class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Email
                        </label>
                        <input type="email" name="email" id="email" required placeholder="john@example.com"
                               value="{{ old('email') }}"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                      focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5
                                      dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                      dark:text-white">
                    </div>
                </div>

                <!-- Date Picker -->
                <div>
                    <label for="appointment_date"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Select Appointment Date
                    </label>
                    <input type="date" name="appointment_date" id="appointment_date" required
                           value="{{ old('appointment_date') }}"
                           class="w-full p-2.5 border border-gray-300 rounded-lg text-gray-900 text-sm
                                  bg-gray-50 focus:ring-blue-600 focus:border-blue-600
                                  dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Time Picker -->
                <div>
                    <label class="text-sm font-medium text-gray-900 dark:text-white mb-2 block">
                        Choose Time
                    </label>

                    <ul id="timetable" class="grid w-full grid-cols-3 gap-2 mb-5 text-sm">

                        @foreach (['10:00 AM', '11:00 AM', '12:00 PM'] as $slot)
                            @php
                                $id = strtolower(str_replace([' ', ':'], '', $slot));
                            @endphp

                            <li>
                                <input type="radio" id="{{ $id }}" name="appointment_time"
                                       value="{{ $slot }}"
                                       class="hidden peer"
                                       @checked(old('appointment_time') == $slot)>

                                <label for="{{ $id }}"
                                       class="inline-flex items-center justify-center w-full px-2 py-1
                                              border rounded-lg cursor-pointer bg-white text-gray-500
                                              border-gray-200 peer-checked:bg-blue-50 peer-checked:text-blue-700
                                              peer-checked:border-blue-700 hover:bg-gray-50
                                              dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600
                                              dark:peer-checked:bg-blue-900 dark:peer-checked:text-blue-400">
                                    {{ $slot }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Message -->
                <div>
                    <label for="message"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Message (optional)
                    </label>
                    <textarea id="message" name="message" rows="4"
                              placeholder="Tell us more about your visit..."
                              class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg
                                     border border-gray-300 focus:ring-blue-600 focus:border-blue-600
                                     dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                     dark:text-white">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                        class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none
                               focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 w-full">
                    Confirm Appointment
                </button>
          </form>
        </div>
      </div>
    </div>
@endsection
