<script setup lang="ts">
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { CheckCircle2, UserPlus, Users } from '@lucide/vue';
import DeleteEmpleadoModal from '@/components/Empleados/DeleteEmpleadoModal.vue';
import EmpleadoFormModal from '@/components/Empleados/EmpleadoFormModal.vue';
import EmpleadosFilters from '@/components/Empleados/EmpleadosFilters.vue';
import EmpleadosPagination from '@/components/Empleados/EmpleadosPagination.vue';
import EmpleadosTable from '@/components/Empleados/EmpleadosTable.vue';
import FotoPreviewModal from '@/components/Empleados/FotoPreviewModal.vue';
import { useEmpleadoFilters } from '@/composables/useEmpleadoFilters';
import type {
  Cargo,
  Empleado,
  EmpleadoFilters,
  Nivel,
  PaginatedResponse,
} from '@/types/empleados';

const props = withDefaults(
  defineProps<{
    empleados: PaginatedResponse<Empleado>;
    cargos: Cargo[];
    niveles: Nivel[];
    filters?: EmpleadoFilters;
  }>(),
  {
    filters: () => ({ search: '', idcargo: null, per_page: 10 }),
  }
);

const page = usePage();
const flashSuccess = computed(
  () => (page.props.flash as { success?: string } | undefined)?.success
);

const { search, idcargo, perPage } = useEmpleadoFilters(props.filters);

const modalOpen = ref(false);
const selectedEmpleado = ref<Empleado | null>(null);
const deleteModalOpen = ref(false);
const empleadoToDelete = ref<Empleado | null>(null);
const isDeleting = ref(false);
const fotoModalUrl = ref<string | null>(null);

function openCreateModal() {
  selectedEmpleado.value = null;
  modalOpen.value = true;
}

function openEditModal(empleado: Empleado) {
  selectedEmpleado.value = empleado;
  modalOpen.value = true;
}

function closeModal() {
  modalOpen.value = false;
  selectedEmpleado.value = null;
}

function openDeleteModal(empleado: Empleado) {
  empleadoToDelete.value = empleado;
  deleteModalOpen.value = true;
}

function closeDeleteModal() {
  if (isDeleting.value) return;
  deleteModalOpen.value = false;
  empleadoToDelete.value = null;
}

function confirmDeleteEmpleado() {
  if (!empleadoToDelete.value) return;

  router.delete(`/empleados/${empleadoToDelete.value.idempleado}`, {
    preserveScroll: true,
    onStart: () => {
      isDeleting.value = true;
    },
    onFinish: () => {
      isDeleting.value = false;
    },
    onSuccess: () => {
      deleteModalOpen.value = false;
      empleadoToDelete.value = null;
    },
  });
}
</script>

<template>
  <div class="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3.5">
          <div
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-600 dark:bg-indigo-400/15 dark:text-indigo-400"
          >
            <Users class="h-5 w-5" />
          </div>
          <div>
            <h1 class="text-2xl font-bold tracking-tight text-foreground">
              Gestión de Empleados
            </h1>
            <p class="text-sm text-muted-foreground">
              Alta, consulta, edición y borrado lógico de empleados.
            </p>
          </div>
        </div>
        <button
          type="button"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-xs transition-colors hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600"
          @click="openCreateModal"
        >
          <UserPlus class="h-4 w-4" />
          <span>Nuevo Empleado</span>
        </button>
      </div>

      <div
        v-if="flashSuccess"
        class="flex items-center gap-2.5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
      >
        <CheckCircle2 class="h-4 w-4 shrink-0" />
        <span>{{ flashSuccess }}</span>
      </div>

      <EmpleadosFilters
        v-model:search="search"
        v-model:idcargo="idcargo"
        :cargos="cargos"
      />

      <div class="overflow-hidden rounded-xl border border-border bg-card text-card-foreground shadow-xs">
        <EmpleadosTable
          :empleados="empleados.data"
          @edit="openEditModal"
          @delete="openDeleteModal"
          @preview-photo="fotoModalUrl = $event"
        />

        <EmpleadosPagination
          v-model:per-page="perPage"
          :from="empleados.from"
          :to="empleados.to"
          :total="empleados.total"
          :links="empleados.links"
        />
      </div>
    </div>

    <EmpleadoFormModal
      :open="modalOpen"
      :empleado="selectedEmpleado"
      :cargos="cargos"
      :niveles="niveles"
      @close="closeModal"
    />

    <DeleteEmpleadoModal
      :open="deleteModalOpen"
      :empleado="empleadoToDelete"
      :processing="isDeleting"
      @close="closeDeleteModal"
      @confirm="confirmDeleteEmpleado"
    />

    <FotoPreviewModal
      :url="fotoModalUrl"
      @close="fotoModalUrl = null"
    />
  </div>
</template>
