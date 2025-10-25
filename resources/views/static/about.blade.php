@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <h1 class="text-3xl font-bold mb-4">About / System Info</h1>
  <p class="text-gray-700 mb-6">Farm Track System is an internal tool to manage farmers, crops, and field activities. It provides dashboards, data entry, and reporting to help monitor farm operations.</p>

  <div class="grid gap-6">
    <section class="bg-white shadow rounded p-6">
      <h2 class="text-xl font-semibold mb-2">Purpose</h2>
      <p class="text-gray-700">Streamline data capture and monitoring for crop cycles, yields, and daily field activities.</p>
    </section>

    <section class="bg-white shadow rounded p-6">
      <h2 class="text-xl font-semibold mb-2">Technologies</h2>
      <ul class="list-disc ml-6 text-gray-700">
        <li>Laravel, Blade, TailwindCSS</li>
        <li>Chart.js for dashboards</li>
      </ul>
    </section>

    <section class="bg-white shadow rounded p-6">
      <h2 class="text-xl font-semibold mb-2">Credits</h2>
      <p class="text-gray-700">Developed as part of an internship portfolio. Include your name and contact details here.</p>
    </section>
  </div>
</div>
@endsection
