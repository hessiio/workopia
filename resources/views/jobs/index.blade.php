<x-layout>
  <div class="flex justify-center items-center bg-blue-900 h-24 w-full mb-4">
    <x-search />
  </div>

  {{-- Back Button --}}
  @if (request()->has('keywords') || request()->has('location'))
    <a href="{{ route('jobs.index') }}"
      class="text-white bg-gray-700 py-2 px-4 rounded hover:bg-gray-600 inline-block mb-4">
      <i class="fa fa-arrow-left mr-1"></i>
      Back</a>
  @endif

  <h2 class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3">
    All Jobs
  </h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    @forelse ($jobs as $job)
      <x-job-card :job="$job" />
    @empty
      <p>No jobs available</p>
    @endforelse
    </ul>
  </div>

  {{ $jobs->links() }}
</x-layout>
