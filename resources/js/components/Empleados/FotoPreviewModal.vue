<script setup lang="ts">
import { onBeforeUnmount, watch } from 'vue';
import { X } from '@lucide/vue';

const props = defineProps<{
  url: string | null;
}>();

const emit = defineEmits<{
  close: [];
}>();

function onKeydown(event: KeyboardEvent) {
  if (event.key === 'Escape' && props.url) {
    emit('close');
  }
}

watch(
  () => props.url,
  (currentUrl) => {
    if (currentUrl) {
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
    v-if="url"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    @click.self="emit('close')"
  >
    <div class="w-full max-w-md rounded-2xl border border-border bg-card p-4 text-card-foreground shadow-2xl">
      <div class="mb-3 flex items-center justify-between border-b border-border pb-2.5">
        <span class="text-sm font-semibold text-foreground">Foto del Empleado</span>
        <button
          type="button"
          class="rounded-lg p-1 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
          aria-label="Cerrar visor"
          @click="emit('close')"
        >
          <X class="h-4 w-4" />
        </button>
      </div>
      <img :src="url" alt="Foto ampliada" class="max-h-96 w-full rounded-xl object-contain" />
    </div>
  </div>
</template>
