<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight text-center" 
            style="background-color: #AFEEEE !important; padding: 20px; border-radius: 0 0 20px 20px;">
            Profil 🌸
        </h2>
    </x-slot>

    <div style="background-color: #008B8B !important; min-height: 100vh; padding: 60px 20px !important;">
        <div class="max-w-4xl mx-auto" style="background-color: #008B8B !important; color: white !important; padding: 40px 20px; border-radius: 20px;">
            
            <!-- PROFILE HERO -->
            <div style="text-align: center; margin-bottom: 40px;">
                <div style="width: 140px; height: 140px; border-radius: 50%; border: 6px solid #AFEEEE; margin: 0 auto 25px; background: linear-gradient(45deg, #AFEEEE, white); display: flex; align-items: center; justify-content: center; font-size: 3.5rem; box-shadow: 0 10px 30px rgba(175,238,238,0.5);">
                    👤
                </div>
                <h1 style="font-size: 3rem; font-weight: bold; margin-bottom: 15px; color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">{{ auth()->user()->name }}</h1>
                <p style="font-size: 1.5rem; opacity: 0.95; margin-bottom: 20px; color: #AFEEEE;">Hafizh Al-Quran Journey</p>
                @if(auth()->user()->bio)
                    <p style="font-size: 1.2rem; margin-top: 15px; opacity: 0.9; color: white; font-style: italic;">"{{ auth()->user()->bio }}"</p>
                @endif
            </div>

            <!-- STATS -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 25px; margin: 50px 0;">
                <div style="background: linear-gradient(135deg, #AFEEEE, #B0E0E6); border-radius: 20px; padding: 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,139,139,0.3); transition: all 0.4s ease; cursor: pointer;"
                     onmouseover="this.style.background='linear-gradient(135deg, #4fb029, #45a049)'; this.style.transform='translateY(-10px) scale(1.05)'; this.style.boxShadow='0 20px 40px rgba(79,176,41,0.4)'; this.querySelector('.stat-text').style.color='white';"
                     onmouseout="this.style.background='linear-gradient(135deg, #AFEEEE, #B0E0E6)'; this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 30px rgba(0,139,139,0.3)'; this.querySelector('.stat-text').style.color='#008B8B';">
                    <div class="stat-number" style="font-size: 3rem; font-weight: bold; color: #008B8B; margin-bottom: 10px;">{{ $totalMurajaah ?? 0 }}</div>
                    <div class="stat-text" style="color: #008B8B; font-size: 1.1rem; font-weight: 600;">Total Murajaah</div>
                </div>

                <div style="background: linear-gradient(135deg, #AFEEEE, #B0E0E6); border-radius: 20px; padding: 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,139,139,0.3); transition: all 0.4s ease; cursor: pointer;"
                     onmouseover="this.style.background='linear-gradient(135deg, #4fb029, #45a049)'; this.style.transform='translateY(-10px) scale(1.05)'; this.style.boxShadow='0 20px 40px rgba(79,176,41,0.4)'; this.querySelector('.stat-text').style.color='white';"
                     onmouseout="this.style.background='linear-gradient(135deg, #AFEEEE, #B0E0E6)'; this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 30px rgba(0,139,139,0.3)'; this.querySelector('.stat-text').style.color='#008B8B';">
                    <div class="stat-number" style="font-size: 3rem; font-weight: bold; color: #008B8B; margin-bottom: 10px;">{{ $juzTerhafal ?? 0 }}/30</div>
                    <div class="stat-text" style="color: #008B8B; font-size: 1.1rem; font-weight: 600;">Juz Terhafal</div>
                </div>

                <div style="background: linear-gradient(135deg, #AFEEEE, #B0E0E6); border-radius: 20px; padding: 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,139,139,0.3); transition: all 0.4s ease; cursor: pointer;"
                     onmouseover="this.style.background='linear-gradient(135deg, #4fb029, #45a049)'; this.style.transform='translateY(-10px) scale(1.05)'; this.style.boxShadow='0 20px 40px rgba(79,176,41,0.4)'; this.querySelector('.stat-text').style.color='white';"
                     onmouseout="this.style.background='linear-gradient(135deg, #AFEEEE, #B0E0E6)'; this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 30px rgba(0,139,139,0.3)'; this.querySelector('.stat-text').style.color='#008B8B';">
                    <div class="stat-number" style="font-size: 3rem; font-weight: bold; color: #008B8B; margin-bottom: 10px;">{{ $streak ?? 0 }}🔥</div>
                    <div class="stat-text" style="color: #008B8B; font-size: 1.1rem; font-weight: 600;">Streak Hari</div>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div style="display: flex; flex-direction: column; align-items: center; gap: 30px; margin-top: 50px;">
                <a href="{{ route('schedules.index') }}" style="background: linear-gradient(135deg, #AFEEEE, #B0E0E6); border-radius: 20px; padding: 25px 40px; text-align: center; font-size: 1.3rem; font-weight: 700; text-decoration: none; color: #008B8B; display: block; box-shadow: 0 10px 30px rgba(175,238,238,0.4); transition: all 0.4s ease; min-width: 300px;"
                   onmouseover="this.style.background='linear-gradient(135deg, #4fb029, #45a049)'; this.style.color='white'; this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 20px 40px rgba(79,176,41,0.5)';"
                   onmouseout="this.style.background='linear-gradient(135deg, #AFEEEE, #B0E0E6)'; this.style.color='#008B8B'; this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 30px rgba(175,238,238,0.4)';">
                    📅 Lihat Jadwal Murajaah
                </a>
                <a href="{{ route('records.index') }}" style="background: linear-gradient(135deg, #AFEEEE, #B0E0E6); border-radius: 20px; padding: 25px 40px; text-align: center; font-size: 1.3rem; font-weight: 700; text-decoration: none; color: #008B8B; display: block; box-shadow: 0 10px 30px rgba(175,238,238,0.4); transition: all 0.4s ease; min-width: 300px;"
                   onmouseover="this.style.background='linear-gradient(135deg, #4fb029, #45a049)'; this.style.color='white'; this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 20px 40px rgba(79,176,41,0.5)';"
                   onmouseout="this.style.background='linear-gradient(135deg, #AFEEEE, #B0E0E6)'; this.style.color='#008B8B'; this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 30px rgba(175,238,238,0.4)';">
                    📝 Riwayat Catatan
                </a>
                <a href="{{ route('profile.edit') }}" style="background: linear-gradient(135deg, #AFEEEE, #B0E0E6); border-radius: 20px; padding: 25px 40px; text-align: center; font-size: 1.3rem; font-weight: 700; text-decoration: none; color: #008B8B; display: block; box-shadow: 0 10px 30px rgba(175,238,238,0.4); transition: all 0.4s ease; min-width: 300px;"
                   onmouseover="this.style.background='linear-gradient(135deg, #4fb029, #45a049)'; this.style.color='white'; this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 20px 40px rgba(79,176,41,0.5)';"
                   onmouseout="this.style.background='linear-gradient(135deg, #AFEEEE, #B0E0E6)'; this.style.color='#008B8B'; this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 30px rgba(175,238,238,0.4)';">
                    ✏️ Edit Profil
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
