{{-- Clima e horário da cena: mostra o que está valendo e deixa o visitante testar outros --}}
<div class="amb-ui" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
    <button class="amb-chip" @click="open = !open" :aria-expanded="open" aria-label="Clima e horário da cena">
        <span class="amb-ic" x-html="$store.amb.icon()"></span>
        <b x-show="$store.amb.temp !== null" x-text="Math.round($store.amb.temp) + '°'"></b>
        <span class="amb-txt" x-text="$store.amb.summary()"></span>
        <x-icon name="chevron" />
    </button>

    <div class="amb-pop" x-show="open" x-transition x-cloak>
        <p class="amb-head">
            <b x-text="$store.amb.place()"></b>
            <small x-text="$store.amb.auto ? 'Atualizado automaticamente' : 'Visualização manual'"></small>
        </p>

        <span class="amb-lb">Horário</span>
        <div class="amb-seg">
            <template x-for="t in [['day','Dia'],['afternoon','Tarde'],['night','Noite']]" :key="t[0]">
                <button :class="$store.amb.time === t[0] && 'on'" @click="$store.amb.set({ time: t[0] })" x-text="t[1]"></button>
            </template>
        </div>

        <span class="amb-lb">Clima</span>
        <div class="amb-seg">
            <template x-for="w in [['clear','Sol'],['clouds','Nublado'],['rain','Chuva'],['storm','Tempestade']]" :key="w[0]">
                <button :class="$store.amb.weather === w[0] && 'on'" @click="$store.amb.set({ weather: w[0] })" x-text="w[1]"></button>
            </template>
        </div>

        <div class="amb-actions">
            <button @click="$store.amb.useMyLocation()" :disabled="$store.amb.loading" x-text="$store.amb.source === 'visitor' ? 'Usando sua localização' : 'Usar minha localização'"></button>
            <button @click="$store.amb.reset(); open = false" x-show="!$store.amb.auto">Voltar ao automático</button>
        </div>
        <p class="amb-note" x-show="$store.amb.error" x-text="$store.amb.error"></p>
    </div>
</div>
