<x-layout>
  <x-slot name="title">Create Job</x-slot>
  <h1>Create New Job</h1>
  <form action="/jobs" method="POST">
    @csrf
    <div class="my-5">
      <input type="text" name="title" placeholder="title" class="bg-white" value="{{ old('title') }}">
      @error('title')
        <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
      @enderror
    </div>
    <div class="mb-5">
      <input type="text" name="description" placeholder="description" class="bg-white"
        value="{{ old('description') }}">
      @error('description')
        <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
      @enderror
    </div>
    <button type="submit">Submit</button>
  </form>
</x-layout>
