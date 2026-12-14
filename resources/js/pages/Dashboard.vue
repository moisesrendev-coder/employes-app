<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, UserCheck, Users, UserX } from '@lucide/vue';
import { formatDate, formatMoney, getInitials } from '@/lib/formatters';
import { dashboard } from '@/routes';
import { index as empleadosIndex } from '@/routes/empleados';
import type { Empleado } from '@/types/empleados';

interface DashboardStats {
  activos: number;
  bajas: number;
}

defineOptions({
  layout: {
    breadcrumbs: [
      {
        title: 'Dashboard',
        href: dashboard(),
      },
    ],
  },
});

defineProps<{
  stats: DashboardStats;
  ultimosEmpleados: Empleado[];
}>();
</script>

<template>
  <Head title="Dashboard" />

  <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
      <div
        class="flex items-center justify-between rounded-xl border border-border bg-card p-5 text-card-foreground shadow-xs"
      >
        <div>
          <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">
            Empleados Activos
          </p>
          <p class="mt-2 text-3xl font-bold tabular-nums text-foreground">
            {{ stats.activos }}
          </p>
          <p class="mt-1 text-xs text-muted-foreground">
            Personal vigente en la organización
          </p>
        </div>
        <div
          class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400"
        >
          <UserCheck class="h-6 w-6" />
        </div>
      </div>

      <div
        class="flex items-center justify-between rounded-xl border border-border bg-card p-5 text-card-foreground shadow-xs"
      >
        <div>
          <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">
            Empleados Dados de Baja
          </p>
          <p class="mt-2 text-3xl font-bold tabular-nums text-foreground">
            {{ stats.bajas }}
          </p>
          <p class="mt-1 text-xs text-muted-foreground">
            Registros con borrado lógico
          </p>
        </div>
        <div
          class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose-500/10 text-rose-600 dark:bg-rose-400/15 dark:text-rose-400"
        >
          <UserX class="h-6 w-6" />
        </div>
      </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-border bg-card text-card-foreground shadow-xs">
      <div
        class="flex flex-col gap-3 border-b border-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
      >
        <div class="flex items-center gap-3">
          <div
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-500/10 text-indigo-600 dark:bg-indigo-400/15 dark:text-indigo-400"
          >
            <Users class="h-4 w-4" />
          </div>
          <div>
            <h2 class="text-base font-semibold text-foreground">
              Últimos 5 empleados agregados
            </h2>
            <p class="text-xs text-muted-foreground">
              Registros activos más recientes.
            </p>
          </div>
        </div>

        <Link
          :href="empleadosIndex()"
          class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-medium text-white shadow-xs transition-colors hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600"
        >
          <span>Ir a gestión de empleados</span>
          <ArrowRight class="h-3.5 w-3.5" />
        </Link>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-border text-left text-sm">
          <thead class="bg-muted/50 text-xs font-semibold uppercase tracking-wider text-muted-foreground">
            <tr>
              <th class="px-5 py-3">Empleado</th>
              <th class="px-5 py-3">Email</th>
              <th class="px-5 py-3">Cargo</th>
              <th class="px-5 py-3">Salario</th>
              <th class="px-5 py-3">Fecha de Contratación</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border text-foreground/90">
            <tr
              v-for="empleado in ultimosEmpleados"
              :key="empleado.idempleado"
              class="transition-colors hover:bg-muted/40"
            >
              <td class="whitespace-nowrap px-5 py-3">
                <div class="flex items-center gap-3">
                  <img
                    v-if="empleado.foto"
                    :src="empleado.foto"
                    :alt="`Foto de ${empleado.nombre}`"
                    class="h-8 w-8 rounded-full border border-border object-cover"
                  />
                  <span
                    v-else
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-border bg-muted text-xs font-semibold text-muted-foreground"
                  >
                    {{ getInitials(empleado.nombre, empleado.primer_apellido) }}
                  </span>
                  <span class="font-medium capitalize text-foreground">
                    {{ empleado.nombre }} {{ empleado.primer_apellido }} {{ empleado.segundo_apellido }}
                  </span>
                </div>
              </td>
              <td class="whitespace-nowrap px-5 py-3 text-muted-foreground">
                {{ empleado.email }}
              </td>
              <td class="whitespace-nowrap px-5 py-3">
                <span
                  v-if="empleado.cargo?.nombre_cargo"
                  class="inline-flex items-center rounded-md bg-indigo-500/10 px-2.5 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-400/15 dark:text-indigo-300"
                >
                  {{ empleado.cargo.nombre_cargo }}
                </span>
                <span v-else class="text-muted-foreground">—</span>
              </td>
              <td class="whitespace-nowrap px-5 py-3 font-medium tabular-nums">
                {{ formatMoney(empleado.nivel?.salario) }}
              </td>
              <td class="whitespace-nowrap px-5 py-3 tabular-nums text-muted-foreground">
                {{ formatDate(empleado.fecha_contraracion) }}
              </td>
            </tr>

            <tr v-if="!ultimosEmpleados.length">
              <td colspan="5" class="px-5 py-10 text-center text-sm text-muted-foreground">
                No hay empleados activos registrados todavía.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
