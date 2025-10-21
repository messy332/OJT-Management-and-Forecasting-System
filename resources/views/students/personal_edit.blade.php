@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold">Edit Student — {{ $personal->fname }} {{ $personal->lname }}</h2>
          <a href="{{ route('students.personal.index') }}" class="px-3 py-2 bg-gray-200 text-gray-800 rounded">Back</a>
        </div>

        @if ($errors->any())
          <div class="mb-4 p-4 bg-red-50 text-red-700 rounded">
            <ul class="list-disc list-inside">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('students.update', $personal->per_id) }}" class="grid grid-cols-2 gap-4">
          @csrf
          @method('PUT')

          <div>
            <label class="block text-sm text-gray-700">First Name</label>
            <input name="fname" value="{{ old('fname', $personal->fname) }}" class="w-full border rounded px-3 py-2" required />
          </div>
          <div>
            <label class="block text-sm text-gray-700">Last Name</label>
            <input name="lname" value="{{ old('lname', $personal->lname) }}" class="w-full border rounded px-3 py-2" required />
          </div>

          <div>
            <label class="block text-sm text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $personal->email) }}" class="w-full border rounded px-3 py-2" />
          </div>
          <div>
            <label class="block text-sm text-gray-700">Contact Number</label>
            <input name="contact_number" value="{{ old('contact_number', $personal->contact_number) }}" class="w-full border rounded px-3 py-2" />
          </div>

          <div class="col-span-2">
            <label class="block text-sm text-gray-700">Address</label>
            <input name="address" value="{{ old('address', $personal->address) }}" class="w-full border rounded px-3 py-2" />
          </div>

          <div class="col-span-2 flex items-center justify-end gap-2 mt-2">
            <a href="{{ route('students.personal.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save Changes</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
