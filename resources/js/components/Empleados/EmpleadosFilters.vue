<script setup lang="ts">
import { Search } from '@lucide/vue';
import type { Cargo } from '@/types/empleados';

defineProps<{
  cargos: Cargo[];
}>();

const search = defineModel<string>('search', { required: true });
const idcargo = defineModel<number | string>('idcargo', { required: true });
</script>

<template>
  <div
    class="grid grid-cols-1 gap-4 rounded-xl border border-border bg-card p-4 text-card-foreground shadow-xs sm:grid-cols-3"
  >
    <div class="sm:col-span-2">
      <label class="block text-xs font-medium uppercase tracking-wider text-muted-foreground">
        Buscar por nombre o correo
      </label>
      <div class="relative mt-1.5">
        <Search
          class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted-foreground"
        />
        <input
          v-model="search"
          type="text"
          placeholder="Ej. Ana, García, correo@empresa.com..."
          class="h-10 w-full rounded-lg border border-input bg-background py-2 pr-3 pl-9 text-sm text-foreground shadow-xs transition-colors outline-none placeholder:text-muted-foreground focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
        />
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium uppercase tracking-wider text-muted-foreground">
        Filtrar por cargo
      </label>
      <select
        v-model="idcargo"
        class="mt-1.5 h-10 w-full rounded-lg border border-input bg-background px-3 py-2 text-sm text-foreground shadow-xs transition-colors outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:[color-scheme:dark]"
      >
        <option value="" class="bg-popover text-popover-foreground">
          Todos los cargos
        </option>
        <option
          v-for="cargo in cargos"
          :key="cargo.idcargo"
          :value="cargo.idcargo"
          class="bg-popover text-popover-foreground"
        >
          {{ cargo.nombre_cargo }}
        </option>
      </select>
    </div>
  </div>
</template>
