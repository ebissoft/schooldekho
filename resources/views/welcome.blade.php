<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Import</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-500 min-h-screen flex items-center justify-center">

    <div class=" max-w-4xl w-full bg-white shadow-xl rounded-xl py-16 px-32">
        <!-- Logo and Header Section -->
        <div class="flex items-center space-x-6 border-b pb-6 mb-6 justify-between">
            <img src="{{ asset('images/logo.webp') }}" alt="School Dekho Logo" class="h-16">
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">
                Upload School Profiles
            </h1>
        </div>

        <!-- Warning Sub-header -->
        <div class="mb-8">
            <h2 class=" text-xs font-bold text-red-600 uppercase tracking-wide">
                Important: Follow the numbered sequence while uploading
            </h2>
            <p class="text-sm text-gray-500 mt-1 italic">Ensure your Excel columns match the predefined template order.</p>
        </div>

        <!-- Success/Error Alerts -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Validation Failures -->
        @if(session()->has('failures'))
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 text-yellow-800">
                <p class="font-bold">Some rows failed to import:</p>
                <ul class="text-sm list-disc ml-5 mt-2">
                    @foreach(session()->get('failures') as $validation)
                        {{-- Use array syntax here --}}
                        <li>Row {{ $validation['row'] }}: {{ implode(', ', $validation['errors']) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- School Import Form -->
        <form action="{{ route('schools.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="bg-gray-50 p-6 rounded-lg border-2 border-dashed border-gray-300">
                <div class="flex justify-start items-center gap-4 mb-4">
                    <p class="text-base font-bold">1. School Template: </p>
                    <a href="{{ route('schools.download-template') }}" class="text-blue-500 hover:underline text-sm font-semibold">
                        Download XL Template
                    </a>
                </div>

                <label class="block text-sm font-semibold text-gray-700 mt-8 mb-2">Select Excel File (.xlsx, .csv)</label>
                <input type="file" name="file" required
                    accept=".xlsx, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, text/csv"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                >

                @error('file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                <div class="mt-6">
                    <button type="submit" class="w-1/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
                        Start Import Now
                    </button>
                </div>
            </div>
        </form>

        <!-- School Academic Import Form -->
        <form action="{{ route('schools-academic.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="bg-gray-50 p-6 mt-8 rounded-lg border-2 border-dashed border-gray-300">
                <div class="flex justify-start items-center gap-4 mb-4">
                    <p class="text-base font-bold">2. School Academic Template: </p>
                    <a href="{{ route('schools-academic.download-template') }}" class="text-blue-500 hover:underline text-sm font-semibold">
                        Download XL Template
                    </a>
                </div>

                <label class="block text-sm font-semibold text-gray-700 mt-8 mb-2">Select Excel File (.xlsx, .csv)</label>
                <input type="file" name="file" required
                    accept=".xlsx, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, text/csv"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                >

                @error('file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                <div class="mt-6">
                    <button type="submit" class="w-1/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
                        Start Import Now
                    </button>
                </div>
            </div>
        </form>

        <!-- School Contact Import Form -->
        <form action="{{ route('schools-contact.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="bg-gray-50 p-6 mt-8 rounded-lg border-2 border-dashed border-gray-300">
                <div class="flex justify-start items-center gap-4 mb-4">
                    <p class="text-base font-bold">3. School Contact Template: </p>
                    <a href="{{ route('schools-contact.download-template') }}" class="text-blue-500 hover:underline text-sm font-semibold">
                        Download XL Template
                    </a>
                </div>

                <label class="block text-sm font-semibold text-gray-700 mt-8 mb-2">Select Excel File (.xlsx, .csv)</label>
                <input type="file" name="file" required
                    accept=".xlsx, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, text/csv"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                >

                @error('file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                <div class="mt-6">
                    <button type="submit" class="w-1/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
                        Start Import Now
                    </button>
                </div>
            </div>
        </form>

        <!-- School Facility Import Form -->
        <form action="{{ route('schools-facility.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="bg-gray-50 p-6 mt-8 rounded-lg border-2 border-dashed border-gray-300">
                <div class="flex justify-start items-center gap-4 mb-4">
                    <p class="text-base font-bold">4. School Facility Template: </p>
                    <a href="{{ route('schools-facility.download-template') }}" class="text-blue-500 hover:underline text-sm font-semibold">
                        Download XL Template
                    </a>
                </div>

                <label class="block text-sm font-semibold text-gray-700 mt-8 mb-2">Select Excel File (.xlsx, .csv)</label>
                <input type="file" name="file" required
                    accept=".xlsx, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, text/csv"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                >

                @error('file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                <div class="mt-6">
                    <button type="submit" class="w-1/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
                        Start Import Now
                    </button>
                </div>
            </div>
        </form>

        <!-- School Fees Import Form -->
        <form action="{{ route('schools-fees.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="bg-gray-50 p-6 mt-8 rounded-lg border-2 border-dashed border-gray-300">
                <div class="flex justify-start items-center gap-4 mb-4">
                    <p class="text-base font-bold">5. School Fees Template: </p>
                    <a href="{{ route('schools-fees.download-template') }}" class="text-blue-500 hover:underline text-sm font-semibold">
                        Download XL Template
                    </a>
                </div>

                <label class="block text-sm font-semibold text-gray-700 mt-8 mb-2">Select Excel File (.xlsx, .csv)</label>
                <input type="file" name="file" required
                    accept=".xlsx, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, text/csv"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                >

                @error('file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                <div class="mt-6">
                    <button type="submit" class="w-1/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
                        Start Import Now
                    </button>
                </div>
            </div>
        </form>

        <!-- School Hours Import Form -->
        <form action="{{ route('schools-hours.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="bg-gray-50 p-6 mt-8 rounded-lg border-2 border-dashed border-gray-300">
                <div class="flex justify-start items-center gap-4 mb-4">
                    <p class="text-base font-bold">6. School Hours Template: </p>
                    <a href="{{ route('schools-hours.download-template') }}" class="text-blue-500 hover:underline text-sm font-semibold">
                        Download XL Template
                    </a>
                </div>

                <label class="block text-sm font-semibold text-gray-700 mt-8 mb-2">Select Excel File (.xlsx, .csv)</label>
                <input type="file" name="file" required
                    accept=".xlsx, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, text/csv"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                >

                @error('file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                <div class="mt-6">
                    <button type="submit" class="w-1/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 shadow-md">
                        Start Import Now
                    </button>
                </div>
            </div>
        </form>

        
    </div>

</body>
</html>
