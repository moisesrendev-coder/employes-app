import { onBeforeUnmount, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import type { EmpleadoFilters } from '@/types/empleados';

export function useEmpleadoFilters(initialFilters: EmpleadoFilters = {}) {
  const search = ref(initialFilters.search ?? '');
  const idcargo = ref<number | string>(initialFilters.idcargo ?? '');
  const perPage = ref<number>(initialFilters.per_page ?? 10);

  let debounceTimer: ReturnType<typeof setTimeout> | null = null;

  function applyFilters(resetPage = true) {
    router.get(
      '/empleados',
      {
        search: search.value.trim() || undefined,
        idcargo: idcargo.value || undefined,
        per_page: perPage.value !== 10 ? perPage.value : undefined,
        page: resetPage ? 1 : undefined,
      },
      {
        preserveState: true,
        preserveScroll: true,
        replace: true,
      }
    );
  }

  watch(search, () => {
    if (debounceTimer) {
      clearTimeout(debounceTimer);
    }
    debounceTimer = setTimeout(() => applyFilters(true), 250);
  });

  watch([idcargo, perPage], () => {
    applyFilters(true);
  });

  onBeforeUnmount(() => {
    if (debounceTimer) {
      clearTimeout(debounceTimer);
    }
  });

  return {
    search,
    idcargo,
    perPage,
    applyFilters,
  };
}
