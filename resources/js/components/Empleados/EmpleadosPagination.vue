<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginationLink } from '@/types/empleados';

defineProps<{
  from: number | null;
  to: number | null;
  total: number;
  links: PaginationLink[];
}>();

const perPage = defineModel<number>('perPage', { required: true });
</script>

<template>
  <div
    v-if="total > 0"
    class="flex flex-col gap-3 border-t border-border bg-muted/30 px-4 py-3 sm:flex-row sm:items-center sm:justify-between"
  >
    <div class="flex flex-wrap items-center gap-4 text-xs text-muted-foreground">
      <span>
        Mostrando <strong class="text-foreground">{{ from ?? 0 }}</strong> a
        <strong class="text-foreground">{{ to ?? 0 }}</strong> de
        <strong class="text-foreground">{{ total ?? 0 }}</strong> empleados
      </span>

      <label class="inline-flex items-center gap-2">
        <span>Por página:</span>
        <select
          v-model="perPage"
          class="h-8 rounded-md border border-input bg-background py-1 pr-7 pl-2 text-xs text-foreground shadow-xs outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:[color-scheme:dark]"
        >
          <option :value="5" class="bg-popover text-popover-foreground">5</option>
          <option :value="10" class="bg-popover text-popover-foreground">10</option>
          <option :value="25" class="bg-popover text-popover-foreground">25</option>
        </select>
      </label>
    </div>

    <nav v-if="links.length > 3" aria-label="Paginación" class="flex flex-wrap gap-1">
      <template v-for="(link, idx) in links" :key="idx">
        <Link
          v-if="link.url"
          :href="link.url"
          preserve-scroll
          preserve-state
          class="rounded-md px-3 py-1 text-xs font-medium transition-colors"
          :class="
            link.active
              ? 'bg-indigo-600 text-white dark:bg-indigo-500'
              : 'border border-input bg-background text-foreground hover:bg-muted'
          "
          v-html="link.label"
        />
        <span
          v-else
          class="rounded-md px-3 py-1 text-xs text-muted-foreground/60"
          v-html="link.label"
        />
      </template>
    </nav>
  </div>
</template>
