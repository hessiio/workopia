<x-layout>
  <div class="flex flex-col md:flex-row gap-6">
    <div class="bg-white p-8 rounded-lg shadow-md w-full">
      <h3 class="text-3xl text-center font-bold mb-4">Profile Info</h3>

      @if ($user->avatar)
        <div class="mt-2 flex justify-center">
          <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
            class="w-32 h32 rounded-full object-cover">
        </div>
      @endif

      <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <x-inputs.text id="name" name="name" label="Name" :value="$user->name" />
        <x-inputs.text id="email" name="email" label="Email address" :value="$user->email" />
        <x-inputs.file id="avatar" name="avatar" label="Profile avatar" />

        <button type="submit"
          class="text-white bg-green-500 rounded w-full hover:bg-green-600 py-2 my-3 focus:outline-none">Save</button>
      </form>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-md w-full">
      <h3 class="text-3xl text-center font-bold mb-4">My Job Listings</h3>
      @forelse ($jobs as $job)
        <div class="flex justify-between items-center border-b-2 border-gray-200 py-2">
          <div>
            <h3 class="text-xl font-semibold">{{ $job->title }}</h3>
            <p class="text-gray-700">{{ $job->job_type }}</p>
          </div>
          <div class="flex space-x-4">
            <a href="{{ route('jobs.edit', $job->id) }}"
              class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">Edit</a>
            <form method="POST" action="{{ route('jobs.destroy', $job->id) }}?from=dashboard"
              onsubmit="return confirm('Are you sure you want to delete this job?');">
              @csrf @method('DELETE')
              <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                Delete
              </button>
            </form>
          </div>
        </div>
      @empty
        <p class="text-gray-700">You have no job listings.</p>
      @endforelse
    </div>
  </div>
</x-layout>
