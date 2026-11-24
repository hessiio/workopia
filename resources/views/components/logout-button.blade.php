<form action="{{ route('logout') }}" method="POST">
  @csrf
  <button type="submit" class="text-white cursor-pointer">
    <fa class="fa fa-sign-out"></fa>
    Logout
  </button>
</form>
