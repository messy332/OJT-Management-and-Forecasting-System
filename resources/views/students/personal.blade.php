@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Students – Personal Information</h2>
          <div class="space-x-2">
            <a href="{{ route('students.personal.create') }}" class="inline-block px-3 py-2 bg-blue-600 text-white rounded">Add Student</a>
            <button onclick="window.print()" class="inline-block px-3 py-2 bg-gray-600 text-white rounded">Print</button>
          </div>
        </div>

        @if (session('status'))
          <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="border-b">
                <th class="text-left p-2">Student ID</th>
                <th class="text-left p-2">Name</th>
                <th class="text-left p-2">Email</th>
                <th class="text-left p-2">Contact</th>
                <th class="text-left p-2">Address</th>
                <th class="text-left p-2">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($people as $p)
                <tr class="border-b align-top">
                  <td class="p-2">{{ $p->student_id }}</td>
                  <td class="p-2">{{ $p->fname }} {{ $p->lname }}</td>
                  <td class="p-2">{{ $p->email }}</td>
                  <td class="p-2">{{ $p->contact_number }}</td>
                  <td class="p-2">{{ $p->address }}</td>
                  <td class="p-2 space-x-2">
                    <a href="{{ route('students.edit', $p->per_id) }}" class="inline-block px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>
                    <form action="{{ route('students.destroy', $p->per_id) }}" method="POST" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded" onclick="return confirm('Delete this student? This will remove related records due to cascading FKs.')">Delete</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="p-4 text-center text-gray-500">No records found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-4">{{ $people->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection

