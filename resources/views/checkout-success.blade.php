<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran - Zesty Mayo</title>
    <!-- Script Midtrans (Wajib) -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-2xl shadow-xl text-center max-w-md border-t-4 border-orange-500">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Pesanan Dibuat!</h2>
        <p class="text-gray-600 mb-6">ID Pesanan: #{{ $order->id }} <br> Total: <b>Rp {{ number_format($order->total_price) }}</b></p>
        
        <button id="pay-button" class="bg-orange-500 text-white font-bold py-3 px-8 rounded-full hover:bg-orange-600 transition shadow-lg animate-bounce">
            Bayar Sekarang
        </button>
    </div>

    <script type="text/javascript">
      // Trigger otomatis atau saat tombol diklik
      var payButton = document.getElementById('pay-button');
      
      payButton.addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
          onSuccess: function(result){
            alert("Pembayaran Berhasil!");
            window.location.href = "/"; // Redirect ke home
          },
          onPending: function(result){
            alert("Menunggu Pembayaran!");
          },
          onError: function(result){
            alert("Pembayaran Gagal!");
          },
          onClose: function(){
            alert('Anda menutup popup tanpa menyelesaikan pembayaran');
          }
        });
      });

      // Opsi: Langsung muncul popup saat halaman dimuat
      // window.snap.pay('{{ $snapToken }}'); 
    </script>

</body>
</html>