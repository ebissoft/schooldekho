<div class="max-w-xl mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">
    <h2 class="text-2xl font-bold mb-4">Import Schools Data</h2>

    @if(session()->has('failures'))
        <div class="mt-4 p-4 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800">
            <h3 class="font-bold">Import partially failed:</h3>
            <ul class="list-disc ml-5 mt-2">
                @foreach(session()->get('failures') as $validation)
                    <li>
                        Row {{ $validation->row() }}: 
                        @foreach($validation->errors() as $e)
                            {{ $e }}
                        @endforeach
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">{{ session('error') }}</div>
    @endif

    <form action="{{ route('schools.import.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Choose Excel File</label>
            <input type="file" name="file" class="w-full border p-2 rounded">
            @error('file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Upload & Import
        </button>
    </form>

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Import Schools Data</h2>
        <a href="{{ route('schools.download-template') }}" class="text-blue-500 hover:underline text-sm font-semibold">
            Download XL Template
        </a>
    </div>
</div>
