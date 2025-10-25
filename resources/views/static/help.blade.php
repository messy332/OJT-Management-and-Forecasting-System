@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <h1 class="text-3xl font-bold mb-4">Help / Quick Guide</h1>
  <p class="text-gray-600 mb-6">This guide helps you perform common tasks in the system.</p>

  <div class="space-y-6">
    <section class="bg-white shadow rounded p-6">
      <h2 class="text-xl font-semibold mb-2">Dashboard</h2>
      <p class="text-gray-700">View statistics, recent activities, crops needing attention, and upcoming harvests.</p>
    </section>

    <section class="bg-white shadow rounded p-6">
      <h2 class="text-xl font-semibold mb-2">Farmers</h2>
      <ul class="list-disc ml-6 text-gray-700">
        <li>Use Add New Farmer to register a farmer.</li>
        <li>View, Edit, or Delete a farmer from the list.</li>
      </ul>
    </section>

    <section class="bg-white shadow rounded p-6">
      <h2 class="text-xl font-semibold mb-2">Crops</h2>
      <ul class="list-disc ml-6 text-gray-700">
        <li>Add crops to a farmer, track planting and expected harvest dates.</li>
        <li>Use the suggestion chip to set a reasonable harvest date.</li>
      </ul>
    </section>

    <section class="bg-white shadow rounded p-6">
      <h2 class="text-xl font-semibold mb-2">Progress Logs</h2>
      <ul class="list-disc ml-6 text-gray-700">
        <li>Record field activities with dates, weather, and growth stage.</li>
        <li>Use Edit to correct entries; Delete removes an entry.</li>
      </ul>
    </section>
  </div>
</div>
@endsection
