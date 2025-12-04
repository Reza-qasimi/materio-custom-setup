@if (session('success'))
  <div id="successAlert"
    class="alert alert-success fixed z-50 px-4 py-2 rounded shadow transition-opacity duration-500 text-center"
    style="top: 66px; left: 50%; transform: translateX(-50%); position: fixed; z-index: 9999;">
    {{ session('success') }}
  </div>
@endif

@if (session('error'))
  <div id="errorAlert"
    class="alert alert-danger fixed z-50 px-4 py-2 rounded shadow transition-opacity duration-500 text-center"
    style="top: 66px; left: 50%; transform: translateX(-50%); position: fixed; z-index: 9999;">
    {{ session('error') }}
  </div>
@endif

<script>
  setTimeout(() => {
    const success = document.getElementById('successAlert');
    if (success) {
      success.style.opacity = '0';
      setTimeout(() => success.remove(), 500);
    }

    const error = document.getElementById('errorAlert');
    if (error) {
      error.style.opacity = '0';
      setTimeout(() => error.remove(), 500);
    }
  }, 2000);
</script>
