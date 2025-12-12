@auth
    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
        @csrf
    </form>
    <script>
        function triggerLogout() {
            document.getElementById('logout-form')?.submit();
        }
    </script>
@endauth
