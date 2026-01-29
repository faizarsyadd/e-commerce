<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="output.css">
    <title>Cara belanja</title>
</head>
<body>
    
     <!-- NAVIGATION BAR -->

     <nav class="bg-gradient-to-r from-rose-600 to-rose-500 p-4 shadow-lg">
    <div class="container mx-auto flex justify-between items-center">
        <a href="dashboard.php" class="text-white text-2xl font-bold">JDV.CO</a>
        
        <div class="hidden md:flex space-x-6">
            <a href="dashboard.php" class="text-white hover:text-gray-200 transition">Home</a>
            <a href="#" class="text-white hover:text-gray-200 transition">About</a>
            <a href="beli.php" class="text-white hover:text-gray-200 transition">Beli</a>
            <a href="#" class="text-white hover:text-gray-200 transition">profile</a>
        </div>
        
        <button id="menu-toggle" class="md:hidden text-white">
            <svg id="menu-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
        </button>
    </div>
</nav>

<script>
    document.getElementById('menu-toggle').addEventListener('click', function() {
        var menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
   <!-- NAVIGATION BAR END -->

     <!-- NAVIGATION BAR END -->


        <!-- ANIMATION -->
        <section
        class="relative bg-[url(https://i.pinimg.com/736x/00/25/5b/00255b4a45da1afbe6e69ea2e61e961a.jpg)] bg-cover bg-center bg-no-repeat"
      >
        <div
          class="absolute inset-0 bg-gray-900/75 sm:bg-transparent sm:from-gray-900/95 sm:to-gray-900/25 ltr:sm:bg-gradient-to-r rtl:sm:bg-gradient-to-l"
        ></div>
      
        <div
          class="relative mx-auto max-w-screen-xl px-4 py-32 sm:px-6 lg:flex lg:h-screen lg:items-center lg:px-8"
        >
          <div class="max-w-xl text-center ltr:sm:text-left rtl:sm:text-right">
            <h1 class="text-3xl font-extrabold text-white sm:text-5xl">
             <a href="index.html">joie</a>
      
              <a href="index.html" class="block font-extrabold text-rose-500"> de vivre </a>
            </h1>
    
            
          <!-- KONTEN -->
         <div class="space-y-4 px-4">
            <details
              class="group border-s-4 border-rose-500 bg-gray-50 p-6 [&_summary::-webkit-details-marker]:hidden"
              open
            >
              <summary class="flex cursor-pointer items-center justify-between gap-1.5">
                <h2 class="text-lg font-medium text-rose-500">
                 Cara belanja?
                </h2>
          
                <span class="shrink-0 rounded-full bg-white p-1.5 text-gray-900 sm:p-3">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="size-5 shrink-0 transition duration-300 group-open:-rotate-45"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                      clip-rule="evenodd"
                    />
                  </svg>
                </span>
              </summary>
          
              <p class="mt-4 leading-relaxed text-gray-700">
                (1) Telusuri koleksi produk kami dan pilih item yang Anda inginkan, lalu klik tombol 
                'Tambah ke Keranjang'; (2) Setelah selesai memilih, buka keranjang belanja Anda 
                dan pastikan semua pesanan sudah sesuai; (3) Klik 'Checkout' dan isi informasi pengiriman 
                dengan lengkap dan benar; (4) Pilih metode pembayaran yang tersedia, lalu selesaikan transaksi dengan aman;
                 (5) Setelah pembayaran terkonfirmasi, pesanan Anda akan segera diproses dan dikirim ke alamat tujuan.
              </p>
            </details>
          
            <details
              class="group border-s-4 border-rose-500 bg-gray-50 p-6 [&_summary::-webkit-details-marker]:hidden"
            >
              <summary class="flex cursor-pointer items-center justify-between gap-1.5">
                <h2 class="text-lg font-medium text-red-500">
                 KESALAHAN SAAT TRANSFER
                </h2>
          
                <span class="shrink-0 rounded-full bg-white p-1.5 text-gray-900 sm:p-3">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="size-5 shrink-0 transition duration-300 group-open:-rotate-45"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                      clip-rule="evenodd"
                    />
                  </svg>
                </span>
              </summary>
          
              <p class="mt-4 leading-relaxed text-gray-700">
              Kesalahan Saat Transfer

Jika transfer gagal atau terjadi kesalahan, pastikan Anda telah memasukkan nomor rekening dan jumlah transfer dengan benar.
Jika saldo terpotong namun pesanan belum terkonfirmasi, harap tunggu 1x24 jam atau hubungi layanan pelanggan.
Simpan bukti transfer sebagai referensi jika diperlukan verifikasi.
Jika masih mengalami kendala, silakan hubungi tim dukungan pelanggan dengan menyertakan detail transaksi.
              </p>
            </details>
          </div>
         <!-- END KONTEN -->


          </div>
        </div>
      </section>
         <!-- ANIMATION END -->


         <!-- FOOTER -->

        <?php include "layout/footer.html"?>

  <!-- FOOTER END -->
       
    
</body>
</html>