<x-app-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight text-center">
            Dashboard 🌸
        </h2>
    </x-slot>

    <style>
        header {
            background-color: #AFEEEE !important; /* Warna latar belakang header */
        }

        /* Mengatur latar belakang area konten utama */
        .bg-content {
            background-color: #008B8B; /* Ubah latar belakang */
            padding: 100px; /* Tambahkan padding agar konten tidak terlalu dekat dengan tepi */
            border-radius: 5px; /* Tambahkan border-radius jika diinginkan */
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Gaya untuk menu card */
        .card-container {
            display: flex; /* Flexbox untuk pengaturan */
            flex-direction: column; /* Susun dalam kolom */
            align-items: center; /* Pusatkan secara horizontal */
            gap: 20px; /* Jarak antar card */
        }

        .card-bg {
            background-color: #AFEEEE; /* Warna kotak untuk card */
            border-radius: 10px;
            border: 1px solid #ccc; /* Border pada card */
            width: 250px; /* Kecilkan lebar */
            height: 80px; /* Kecilkan tinggi */
            display: flex; /* Pusatkan konten dengan flexbox */
            align-items: center; /* Pusatkan vertikal */
            justify-content: center; /* Pusatkan horizontal */
            text-align: center; /* Pusatkan teks */
            transition: background-color 0.3s ease;
        }

        .card-bg:hover {
            background-color: #4fb029ff; /* Warna saat hover */
        }
    </style>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 bg-content"> {{-- Tambahkan class bg-content di sini --}}
        
            {{-- TEKS SAMBUTAN --}}
            <div class="welcome-text">
                <h3 class="text-lg font-semibold text-primary">
                    welcome, {{ auth()->user()->name }}!
                </h3>
                <p class="text-primary">
                    One step closer to mastering your memorization.
                </p>
            </div>

            {{-- MENU CARD --}}
            <div class="card-container">
                {{-- CARD 1 --}}
                <a href="{{ route('schedules.index') }}"
                   class="p-6 rounded-xl shadow font-medium 
                          card-bg card-hover transition duration-300 text-primary">
                    📅 Kelola Jadwal
                </a>

                {{-- CARD 2 --}}
                <a href="{{ route('records.index') }}"
                   class="p-6 rounded-xl shadow font-medium 
                          card-bg card-hover transition duration-300 text-primary">
                    📝 Catatan Murajaah
                </a>
                {{--CARD 3--}}
                <a href="{{ route('hafalan.index') }}" 
                    class="p-6 rounded-xl shadow font-medium 
                          card-bg card-hover transition duration-300 text-primary">
                    📝Catatan Hafalan
</a>

            </div>

        </div>
    </div>

</x-app-layout>