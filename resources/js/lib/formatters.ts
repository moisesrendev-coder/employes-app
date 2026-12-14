export function formatMoney(amount: number | string | null | undefined): string {
  if (amount === null || amount === undefined || amount === '') {
    return '—';
  }

  return Number(amount).toLocaleString('es-MX', {
    style: 'currency',
    currency: 'MXN',
  });
}

export function formatDate(dateString: string | null | undefined): string {
  if (!dateString) {
    return '—';
  }

  return String(dateString).slice(0, 10);
}

export function getInitials(nombre?: string | null, primerApellido?: string | null): string {
  const first = nombre?.[0] ?? '';
  const last = primerApellido?.[0] ?? '';
  return `${first}${last}`.toUpperCase() || '?';
}
