<script setup lang="ts">
import { computed, onBeforeUnmount, watch } from 'vue';
import { AlertTriangle, Trash2, X } from '@lucide/vue';
import type { Empleado } from '@/types/empleados';

const props = withDefaults(
  defineProps<{
    open: boolean;
    empleado: Empleado | null;
    processing?: boolean;
  }>(),
  {
    processing: false,
  }
);

const emit = defineEmits<{
  close: [];
  confirm: [];
}>();

const nombreCompleto = computed(() => {
  if (!props.empleado) return '';
  return [
    props.empleado.nombre,
    props.empleado.primer_apellido,
    props.empleado.segundo_apellido,
  ]
    .filter(Boolean)
    .join(' ');
});

function handleClose() {
  if (props.processing) return;
  emit('close');
}

function onKeydown(event: KeyboardEvent) {
  if (event.key === 'Escape' && props.open) {
    handleClose();
  }
}

watch(
  () => props.open,
  (isOpen) => {
    if (isOpen) {
      window.addEventListener('keydown', onKeydown);
    } else {
      window.removeEventListener('keydown', onKeydown);
    }
  },
  { immediate: true }
);

onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKeydown);
});
</script>

<template>
  <div
    v-if="open"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    @click.self="handleClose"
  >
    <div
      class="w-full max-w-md overflow-hidden rounded-2xl border border-border bg-card text-card-foreground shadow-2xl"
    >
      <div class="flex items-start justify-between gap-4 border-b border-border px-6 py-4">
        <div class="flex items-center gap-3">
          <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/10 text-rose-600 dark:bg-rose-400/15 dark:text-rose-400"
          >
            <AlertTriangle class="h-5 w-5" />
          </div>
          <div>
            <h2 class="text-base font-semibold text-foreground">
              Confirmar eliminación
            </h2>
            <p class="text-xs text-muted-foreground">
              Se aplicará un borrado lógico al registro.
            </p>
          </div>
        </div>

        <button
          type="button"
          :disabled="processing"
          class="rounded-lg p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground disabled:opacity-50"
          aria-label="Cerrar modal"
          @click="handleClose"
        >
          <X class="h-4 w-4" />
        </button>
      </div>

      <div class="px-6 py-5 text-sm text-muted-foreground">
        <p>
          ¿Estás seguro de que deseas eliminar a
          <strong class="font-semibold text-foreground">{{ nombreCompleto }}</strong>?
        </p>
        <p class="mt-2 text-xs">
          El empleado dejará de aparecer en el listado activo.
        </p>
      </div>

      <div class="flex items-center justify-end gap-3 border-t border-border bg-muted/20 px-6 py-4">
        <button
          type="button"
          :disabled="processing"
          class="rounded-lg border border-input bg-background px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-muted disabled:opacity-50"
          @click="handleClose"
        >
          Cancelar
        </button>
        <button
          type="button"
          :disabled="processing"
          class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white shadow-xs transition-colors hover:bg-rose-700 disabled:opacity-50 dark:bg-rose-500 dark:hover:bg-rose-600"
          @click="emit('confirm')"
        >
          <Trash2 class="h-4 w-4" />
          <span>{{ processing ? 'Eliminando...' : 'Eliminar' }}</span>
        </button>
      </div>
    </div>
  </div>
</template>
