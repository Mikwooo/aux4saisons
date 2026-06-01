<x-filament-widgets::widget>
    <x-filament::section>
        <div style="display:flex; align-items:center; justify-content:space-between; gap:1.5rem; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:1.2rem;">
                <div style="width:56px; height:56px; border-radius:50%; background:linear-gradient(135deg, #5a6b3b 0%, #3d4a28 100%); display:flex; align-items:center; justify-content:center; font-size:1.7rem;">
                    🍅
                </div>
                <div>
                    <h2 style="margin:0; font-size:1.4rem; font-weight:700; color:rgb(var(--gray-900));">
                        {{ $salutation }}, {{ $user->name }} 👋
                    </h2>
                    <p style="margin:.3rem 0 0; color:rgb(var(--gray-500)); font-size:.92rem;">
                        Nous sommes le {{ $date_du_jour }}.
                    </p>
                </div>
            </div>

            <div style="display:flex; gap:.7rem; flex-wrap:wrap;">
                <a href="{{ url('/') }}" target="_blank"
                   style="display:inline-flex; align-items:center; gap:.4rem; padding:.55rem 1.1rem; background:rgb(var(--primary-600)); color:#fff; border-radius:8px; text-decoration:none; font-weight:500; font-size:.88rem; transition:opacity .15s;"
                   onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                    <span style="font-size:1rem;">🌐</span> Voir le site
                </a>
                <form method="POST" action="{{ filament()->getLogoutUrl() }}" style="margin:0;">
                    @csrf
                    <button type="submit"
                            style="display:inline-flex; align-items:center; gap:.4rem; padding:.55rem 1.1rem; background:transparent; color:rgb(var(--gray-400)); border:1px solid rgb(var(--gray-300)); border-radius:8px; font-weight:500; font-size:.88rem; cursor:pointer; transition:all .15s;"
                            onmouseover="this.style.background='rgb(var(--gray-100))'; this.style.color='rgb(var(--gray-700))';"
                            onmouseout="this.style.background='transparent'; this.style.color='rgb(var(--gray-400))';">
                        <span style="font-size:1rem;">→</span> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
