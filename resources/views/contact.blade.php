<x-layout>
  <x-slot:title>{{ $title }}</x-slot>

  <div class="max-w-md mx-auto py-16 px-4 text-center">
    <!-- Icon/Badge -->
    <div class="text-5xl mb-4">🍪</div>

    <!-- Judul -->
    <h1 class="text-2xl font-bold text-[#5C3D2E] mb-2">Hubungi Kami via WhatsApp</h1>
    <p class="text-sm text-[#8C6D58] mb-8">
      Klik tombol di bawah ini untuk langsung terhubung dengan Admin kami.
    </p>

    <!-- Tombol Kontak WhatsApp Langsung -->
    <a 
      href="https://wa.me/628816120414?text=Halo%20Admin%20Cookies%20Shop,%20saya%20mau%20tanya-tanya%20produk%20cookies" 
      target="_blank"
      class="inline-flex items-center justify-center gap-3 w-full py-4 px-6 rounded-full bg-[#25D366] hover:bg-[#1EBE57] text-white font-bold text-base shadow-lg transition-transform hover:scale-105"
    >
      <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
        <path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984 0 1.763.459 3.483 1.332 5.001L2 22l5.127-1.334c1.464.799 3.117 1.218 4.881 1.218h.004c5.506 0 9.989-4.478 9.99-9.985.001-2.667-1.033-5.176-2.918-7.062C17.199 3.033 14.693 2 12.012 2zm5.836 14.288c-.244.688-1.222 1.258-1.688 1.342-.465.084-1.07.122-3.136-.713-2.645-1.069-4.341-3.765-4.473-3.942-.132-.178-1.072-1.428-1.072-2.721 0-1.293.673-1.929.913-2.188.24-.258.522-.323.697-.323.175 0 .349.002.501.01.162.008.38-.061.594.451.218.523.743 1.812.808 1.944.065.132.109.288.022.464-.087.175-.131.288-.261.442-.131.153-.276.342-.394.46-.131.131-.268.275-.115.538.153.262.68 1.121 1.458 1.814.999.89 1.84 1.166 2.102 1.297.262.131.415.11.568-.066.153-.175.655-.765.83-1.028.175-.262.349-.218.59-.131.24.087 1.528.72 1.79.851.262.131.436.197.502.306.066.109.066.634-.178 1.322z"/>
      </svg>
      Chat WA (+62 881-6120-414)
    </a>
  </div>
</x-layout>