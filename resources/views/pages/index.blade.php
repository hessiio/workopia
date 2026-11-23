@props(['jobs'])

<x-layout>
  <main class="container mx-auto p-4 mt-4">
    <h2 class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3">
      Recent Jobs
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      @forelse ($jobs as $job)
        <x-job-card :job="$job" />
      @empty
        <p>No jobs available</p>
      @endforelse
      </ul>
    </div>
  </main>
  <x-bottom-banner />
</x-layout>
