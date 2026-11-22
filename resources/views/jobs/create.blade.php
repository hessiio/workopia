<x-layout>
  <x-slot name="title">Create Job</x-slot>
  <h1>Create New Job</h1>
  <form action="/jobs" method="POST">
    @csrf
    <input type="text" name="title" placeholder="title" class="bg-white">
    <input type="text" name="description" placeholder="description" class="bg-white">
    <button type="submit">Submit</button>
  </form>
</x-layout>
