<script setup lang="ts">
import { Eye, Pencil, Trash2 } from '@lucide/vue';
import { formatDate, formatMoney, getInitials } from '@/lib/formatters';
import type { Empleado } from '@/types/empleados';

defineProps<{
  empleados: Empleado[];
}>();

const emit = defineEmits<{
  edit: [empleado: Empleado];
  delete: [empleado: Empleado];
  previewPhoto: [url: string];
}>();
</script>

<template>
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-border text-left text-sm">
      <thead class="bg-muted/50 text-xs font-semibold uppercase tracking-wider text-muted-foreground">
        <tr>
          <th class="px-4 py-3.5">Nombre Completo</th>
          <th class="px-4 py-3.5">Email</th>
          <th class="px-4 py-3.5">Cargo</th>
          <th class="px-4 py-3.5">Salario</th>
          <th class="px-4 py-3.5">Fecha de Contratación</th>
          <th class="px-4 py-3.5">Foto</th>
          <th class="px-4 py-3.5 text-right">Acciones</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-border text-foreground/90">
        <tr
          v-for="empleado in empleados"
          :key="empleado.idempleado"
          class="transition-colors hover:bg-muted/40"
        >
          <td class="whitespace-nowrap px-4 py-3 font-medium capitalize text-foreground">
            {{ [empleado.nombre, empleado.primer_apellido, empleado.segundo_apellido].filter(Boolean).join(' ') }}
          </td>
          <td class="whitespace-nowrap px-4 py-3 text-muted-foreground">
            {{ empleado.email }}
          </td>
          <td class="whitespace-nowrap px-4 py-3">
            <span
              v-if="empleado.cargo?.nombre_cargo"
              class="inline-flex items-center rounded-md bg-indigo-500/10 px-2.5 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-400/15 dark:text-indigo-300"
            >
              {{ empleado.cargo.nombre_cargo }}
            </span>
            <span v-else class="text-muted-foreground">—</span>
          </td>
          <td class="whitespace-nowrap px-4 py-3 font-medium tabular-nums">
            {{ formatMoney(empleado.nivel?.salario) }}
          </td>
          <td class="whitespace-nowrap px-4 py-3 tabular-nums text-muted-foreground">
            {{ formatDate(empleado.fecha_contraracion) }}
          </td>
          <td class="whitespace-nowrap px-4 py-3">
            <button
              v-if="empleado.foto"
              type="button"
              class="group inline-flex items-center gap-2 text-indigo-600 transition-colors hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300"
              @click="emit('previewPhoto', empleado.foto)"
            >
              <img
                :src="empleado.foto"
                :alt="`Foto de ${empleado.nombre}`"
                class="h-9 w-9 rounded-full border border-border object-cover"
              />
              <span class="inline-flex items-center gap-1 text-xs font-medium underline-offset-2 group-hover:underline">
                <Eye class="h-3.5 w-3.5" />
                Ver
              </span>
            </button>
            <div v-else class="inline-flex items-center gap-2">
              <span
                class="flex h-9 w-9 items-center justify-center rounded-full border border-border bg-muted text-xs font-semibold text-muted-foreground"
              >
                {{ getInitials(empleado.nombre, empleado.primer_apellido) }}
              </span>
              <span class="text-xs text-muted-foreground">Sin foto</span>
            </div>
          </td>
          <td class="whitespace-nowrap px-4 py-3 text-right">
            <div class="inline-flex items-center gap-2">
              <button
                type="button"
                class="inline-flex items-center gap-1.5 rounded-lg border border-input bg-background px-2.5 py-1.5 text-xs font-medium text-foreground transition-colors hover:bg-muted"
                @click="emit('edit', empleado)"
              >
                <Pencil class="h-3.5 w-3.5" />
                <span>Editar</span>
              </button>
              <button
                type="button"
                class="inline-flex items-center gap-1.5 rounded-lg bg-rose-500/10 px-2.5 py-1.5 text-xs font-medium text-rose-700 transition-colors hover:bg-rose-500/20 dark:text-rose-400"
                @click="emit('delete', empleado)"
              >
                <Trash2 class="h-3.5 w-3.5" />
                <span>Eliminar</span>
              </button>
            </div>
          </td>
        </tr>

        <tr v-if="!empleados.length">
          <td colspan="7" class="px-4 py-12 text-center text-sm text-muted-foreground">
            No se encontraron empleados con los criterios actuales.
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
