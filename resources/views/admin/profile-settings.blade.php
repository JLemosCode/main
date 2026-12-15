<x-admin.page title="Perfil exibido no site">
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.profile-settings.update') }}" class="space-y-5 max-w-2xl">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-4">
            <x-admin.field name="handle" label="Usuário (@)" :value="$profile->handle" />
            <x-admin.field name="name" label="Nome" :value="$profile->name" />
        </div>
        <x-admin.field name="category" label="Categoria" :value="$profile->category" />
        <x-admin.field name="bio" label="Bio" type="textarea" rows="5" :value="$profile->bio" help="Uma linha por item, como no perfil." />
        <div class="grid grid-cols-2 gap-4">
            <x-admin.field name="link_label" label="Texto do link" :value="$profile->link_label" />
            <x-admin.field name="link_url" label="URL do link" type="url" :value="$profile->link_url" />
        </div>
        <div class="grid grid-cols-3 gap-4">
            <x-admin.field name="followers" label="Seguidores" type="number" :value="$profile->followers" />
            <x-admin.field name="following" label="Seguindo" type="number" :value="$profile->following" />
            <x-admin.field name="dm_keyword" label="Palavra do DM" :value="$profile->dm_keyword" />
        </div>
        <x-admin.field name="contact_email" label="E-mail que recebe os contatos" type="email" :value="$profile->contact_email" help="Configure o MAIL_* no .env para o envio funcionar." />
        <div class="grid grid-cols-3 gap-4">
            <x-admin.field name="weather_city" label="Cidade do clima da cena" :value="$profile->weather_city" />
            <x-admin.field name="weather_lat" label="Latitude" :value="$profile->weather_lat" />
            <x-admin.field name="weather_lon" label="Longitude" :value="$profile->weather_lon" />
        </div>
        <p class="text-xs text-gray-500 -mt-3">A cena mostra chuva, nuvens ou sol de acordo com o clima atual desta cidade. As coordenadas estão no Google Maps: clique com o botão direito no local.</p>
        <img src="{{ $profile->avatar_url }}" class="w-20 h-20 rounded-full object-cover" alt="">
        <x-admin.field name="avatar" label="Foto do perfil" type="file" />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="verified" value="1" class="rounded" @checked(old('verified', $profile->verified))> Mostrar selo de verificado</label>
        <x-primary-button>Salvar</x-primary-button>
    </form>
</x-admin.page>
