<button type="button" class="auth-card btn-danger" style="background:var(--terracotta);color:#fff;padding:.85rem 1.7rem;border-radius:44px;border:none;font-family:'Outfit',sans-serif;font-weight:600;cursor:pointer" onclick="document.getElementById('delete-modal').style.display='flex'">
    Supprimer mon compte
</button>

<div id="delete-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;padding:1rem">
    <div style="background:#fff;border-radius:16px;padding:2rem;max-width:500px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,.3)">
        <h3 style="font-family:'Fraunces',serif;color:var(--terracotta);margin-bottom:.8rem">Êtes-vous sûr ?</h3>
        <p style="color:#6b6453;font-size:.95rem;margin-bottom:1.5rem">
            Une fois votre compte supprimé, toutes vos données seront définitivement perdues. Confirmez votre mot de passe pour supprimer définitivement votre compte.
        </p>
        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')
            <div class="field">
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" placeholder="Votre mot de passe">
                @error('password', 'userDeletion') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div style="display:flex;gap:.8rem;justify-content:flex-end;margin-top:1rem">
                <button type="button" class="btn-ghost-auth" onclick="document.getElementById('delete-modal').style.display='none'">Annuler</button>
                <button type="submit" style="background:var(--terracotta);color:#fff;padding:.85rem 1.7rem;border-radius:44px;border:none;font-family:'Outfit',sans-serif;font-weight:600;cursor:pointer">Supprimer définitivement</button>
            </div>
        </form>
    </div>
</div>
