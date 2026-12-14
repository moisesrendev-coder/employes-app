<script setup lang="ts">
import { onBeforeUnmount, toRef, watch } from 'vue';
import { Upload, User, UserPen, UserPlus, X } from '@lucide/vue';
import { useEmpleadoForm } from '@/composables/useEmpleadoForm';
import type { Cargo, Empleado, Nivel } from '@/types/empleados';

const props = defineProps<{
  open: boolean;
  empleado: Empleado | null;
  cargos: Cargo[];
  niveles: Nivel[];
}>();

const emit = defineEmits<{
  close: [];
}>();

const {
  form,
  previewUrl,
  fileInputRef,
  isEditing,
  errorFor,
  onFileChange,
  clearFileSelection,
  clearPreview,
  submit,
} = useEmpleadoForm({
  open: toRef(props, 'open'),
  empleado: toRef(props, 'empleado'),
  onSuccess: () => emit('close'),
});

const inputBaseClass =
  'mt-1.5 h-10 w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground shadow-xs transition-colors outline-none placeholder:text-muted-foreground focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:[color-scheme:dark]';

function fieldClass(
  field:
    | 'nombre'
    | 'primer_apellido'
    | 'segundo_apellido'
    | 'email'
    | 'idcargo'
    | 'idnivel'
    | 'fecha_contraracion'
) {
  return [
    inputBaseClass,
    errorFor(field)
      ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 dark:border-rose-400'
      : 'border-input',
  ];
}

function handleClose() {
  clearPreview();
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
      class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-border bg-card text-card-foreground shadow-2xl"
    >
      <div class="flex items-start justify-between gap-4 border-b border-border px-6 py-4">
        <div class="flex items-center gap-3">
          <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-600 dark:bg-indigo-400/15 dark:text-indigo-400"
          >
            <UserPen v-if="isEditing" class="h-5 w-5" />
            <UserPlus v-else class="h-5 w-5" />
          </div>
          <div>
            <h2 class="text-lg font-semibold text-foreground">
              {{ isEditing ? 'Editar Empleado' : 'Nuevo Empleado' }}
            </h2>
            <p class="text-xs text-muted-foreground">
              {{
                isEditing
                  ? 'Actualiza los datos personales, puesto y fotografía del empleado.'
                  : 'Completa la información para registrar un nuevo empleado.'
              }}
            </p>
          </div>
        </div>
        <button
          type="button"
          class="rounded-lg p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
          aria-label="Cerrar modal"
          @click="handleClose"
        >
          <X class="h-5 w-5" />
        </button>
      </div>

      <form class="flex flex-1 flex-col overflow-hidden" novalidate @submit.prevent="submit">
        <div class="flex-1 space-y-5 overflow-y-auto px-6 py-5">
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
              <label class="block text-sm font-medium text-foreground">
                Nombre <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="form.nombre"
                type="text"
                placeholder="Ej. Ana"
                :class="fieldClass('nombre')"
              />
              <p v-if="errorFor('nombre')" class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">
                {{ errorFor('nombre') }}
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-foreground">
                Primer Apellido <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="form.primer_apellido"
                type="text"
                placeholder="Ej. García"
                :class="fieldClass('primer_apellido')"
              />
              <p
                v-if="errorFor('primer_apellido')"
                class="mt-1.5 text-xs text-rose-600 dark:text-rose-400"
              >
                {{ errorFor('primer_apellido') }}
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-foreground">
                Segundo Apellido <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="form.segundo_apellido"
                type="text"
                placeholder="Ej. López"
                :class="fieldClass('segundo_apellido')"
              />
              <p
                v-if="errorFor('segundo_apellido')"
                class="mt-1.5 text-xs text-rose-600 dark:text-rose-400"
              >
                {{ errorFor('segundo_apellido') }}
              </p>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-medium text-foreground">
                Correo Electrónico <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="form.email"
                type="email"
                placeholder="correo@empresa.com"
                :class="fieldClass('email')"
              />
              <p v-if="errorFor('email')" class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">
                {{ errorFor('email') }}
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-foreground">
                Fecha de Contratación <span class="text-rose-500">*</span>
              </label>
              <input
                v-model="form.fecha_contraracion"
                type="date"
                :class="fieldClass('fecha_contraracion')"
              />
              <p
                v-if="errorFor('fecha_contraracion')"
                class="mt-1.5 text-xs text-rose-600 dark:text-rose-400"
              >
                {{ errorFor('fecha_contraracion') }}
              </p>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-medium text-foreground">
                Cargo <span class="text-rose-500">*</span>
              </label>
              <select v-model="form.idcargo" :class="fieldClass('idcargo')">
                <option value="" class="bg-popover text-popover-foreground">
                  Selecciona un cargo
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
              <p
                v-if="errorFor('idcargo')"
                class="mt-1.5 text-xs text-rose-600 dark:text-rose-400"
              >
                {{ errorFor('idcargo') }}
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-foreground">
                Nivel / Salario <span class="text-rose-500">*</span>
              </label>
              <select v-model="form.idnivel" :class="fieldClass('idnivel')">
                <option value="" class="bg-popover text-popover-foreground">
                  Selecciona un nivel
                </option>
                <option
                  v-for="nivel in niveles"
                  :key="nivel.idnivel"
                  :value="nivel.idnivel"
                  class="bg-popover text-popover-foreground"
                >
                  Nivel {{ nivel.idnivel }} — ${{
                    Number(nivel.salario).toLocaleString('es-MX', { minimumFractionDigits: 2 })
                  }}
                </option>
              </select>
              <p
                v-if="errorFor('idnivel')"
                class="mt-1.5 text-xs text-rose-600 dark:text-rose-400"
              >
                {{ errorFor('idnivel') }}
              </p>
            </div>
          </div>

          <div class="rounded-xl border border-dashed border-border bg-muted/30 p-4">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
              <div
                class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-full border border-border bg-background"
              >
                <img
                  v-if="previewUrl"
                  :src="previewUrl"
                  alt="Vista previa de foto"
                  class="h-full w-full object-cover"
                />
                <User v-else class="h-7 w-7 text-muted-foreground" />
              </div>

              <div class="min-w-0 flex-1">
                <label class="block text-sm font-medium text-foreground">
                  Foto del Empleado
                </label>
                <p class="mt-0.5 text-xs text-muted-foreground">
                  Formatos permitidos: JPG, PNG o WEBP (máx. 2 MB)
                </p>

                <div class="mt-2.5 flex flex-wrap items-center gap-2">
                  <label
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-input bg-background px-3 py-1.5 text-xs font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                  >
                    <Upload class="h-3.5 w-3.5" />
                    <span>{{ form.foto ? 'Cambiar imagen' : 'Seleccionar imagen' }}</span>
                    <input
                      ref="fileInputRef"
                      type="file"
                      accept="image/jpeg,image/png,image/webp"
                      class="sr-only"
                      @change="onFileChange"
                    />
                  </label>

                  <button
                    v-if="form.foto"
                    type="button"
                    class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-500/10 dark:text-rose-400"
                    @click="clearFileSelection"
                  >
                    Quitar selección
                  </button>

                  <span
                    v-if="form.foto"
                    class="max-w-xs truncate text-xs text-muted-foreground"
                  >
                    {{ form.foto.name }}
                  </span>
                </div>

                <p v-if="errorFor('foto')" class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">
                  {{ errorFor('foto') }}
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-border bg-muted/20 px-6 py-4">
          <button
            type="button"
            class="rounded-lg border border-input bg-background px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-muted"
            @click="handleClose"
          >
            Cancelar
          </button>
          <button
            type="submit"
            :disabled="form.processing"
            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-xs transition-colors hover:bg-indigo-700 disabled:opacity-50 dark:bg-indigo-500 dark:hover:bg-indigo-600"
          >
            {{ form.processing ? 'Guardando...' : isEditing ? 'Guardar Cambios' : 'Registrar' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
