<x-app-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight text-center">
            Dashboard 🌸
        </h2>
    </x-slot>

    <style>
        header {
            background-color: #AFEEEE !important;
        }

        /* Latar konten utama */
        .bg-content {
            background-color: #008B8B;
            padding: 80px;
            border-radius: 10px;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 40px;
        }

        /* GRID 2 KOLOM */
        .card-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            justify-items: center;
        }

        .card-bg {
            background-color: #AFEEEE;
            border-radius: 12px;
            border: 1px solid #ccc;
            width: 260px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .card-bg:hover {
            background-color: #4fb029ff;
            transform: translateY(-3px);
        }
    </style>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 bg-content">

            {{-- TEKS SAMBUTAN --}}
            <div class="welcome-text">
                <h3 class="text-xl font-semibold text-white">
                    Welcome, {{ auth()->user()->name }}!
                </h3>
                <p class="text-white">
                    One step closer to mastering your memorization.
                </p>
            </div>

            {{-- MENU DASHBOARD --}}
            <div class="card-container">

                {{-- BARIS 1 KIRI --}}
                <a href="{{ route('schedules.index') }}" class="card-bg">
                    📅 Kelola Jadwal
                </a>

                {{-- BARIS 1 KANAN --}}
                <a href="{{ route('records.index') }}" class="card-bg">
                    📝 Catatan Murajaah
                </a>

                {{-- BARIS 2 KIRI --}}
                <a href="{{ route('progress.index') }}" class="card-bg">
                    📊 Progress Murajaah
                </a>

                {{-- BARIS 2 KANAN --}}
                <a href="{{ route('hafalan.index') }}" class="card-bg">
                    📝 Catatan Hafalan
                </a>

            </div>

        </div>
    </div>

</x-app-layout>
