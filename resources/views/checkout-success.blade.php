<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran - Zesty Mayo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- PERBAIKAN 1: Client Key -->
    <!-- Kita gunakan config() atau hardcode sementara untuk memastikan kunci terbaca -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" 
            data-client-key="SB-Mid-client-9ppJ4KqDRYzv7vbq"></script>
    <!-- ^ Ganti string di atas dengan Client Key dari Screenshot Anda jika berbeda -->

</head>
<body class="bg-orange-50 h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-2xl shadow-xl text-center max-w-md border-t-4 border-orange-500">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Pesanan Dibuat!</h2>
        <p class="text-gray-600 mb-6">
            ID Pesanan: #{{ $order->id }} <br> 
            Total: <b>Rp {{ number_format($order->total_price) }}</b>
        </p>
        
        <button id="pay-button" class="bg-orange-500 text-white font-bold py-3 px-8 rounded-full hover:bg-orange-600 transition shadow-lg animate-bounce">
            Bayar Sekarang
        </button>
    </div>

    <script type="text/javascript">
      var payButton = document.getElementById('pay-button');
      
      payButton.addEventListener('click', function () {
        // Pastikan variable $snapToken ada isinya
        window.snap.pay('{{ $snapToken }}', {
          onSuccess: function(result){
            // PERBAIKAN 2: Redirect ke halaman sukses yang sudah kita buat di Route
            window.location.href = "{{ route('payment.success') }}"; 
          },
          onPending: function(result){
            alert("Menunggu Pembayaran!");
            // Opsional: Redirect juga
            window.location.href = "{{ route('payment.success') }}";
          },
          onError: function(result){
            alert("Pembayaran Gagal!");
            window.location.href = "{{ route('payment.failed') }}";
          },
          onClose: function(){
            alert('Anda menutup popup tanpa menyelesaikan pembayaran');
          }
        });
      });
    </script>

</body>
</html>