import { computed, onBeforeUnmount, ref, watch, type Ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import type { Empleado } from '@/types/empleados';

interface UseEmpleadoFormOptions {
  open: Ref<boolean>;
  empleado: Ref<Empleado | null>;
  onSuccess: () => void;
}

type EmpleadoFormData = {
  nombre: string;
  primer_apellido: string;
  segundo_apellido: string;
  email: string;
  idcargo: number | string;
  idnivel: number | string;
  fecha_contraracion: string;
  foto: File | null;
  _method: 'POST' | 'PUT';
};

type EmpleadoFormField = keyof Omit<EmpleadoFormData, '_method'>;

export function useEmpleadoForm(options: UseEmpleadoFormOptions) {
  const clientErrors = ref<Partial<Record<EmpleadoFormField, string>>>({});
  const previewUrl = ref<string | null>(null);
  const fileInputRef = ref<HTMLInputElement | null>(null);

  const isEditing = computed(() => Boolean(options.empleado.value));

  const form = useForm<EmpleadoFormData>({
    nombre: '',
    primer_apellido: '',
    segundo_apellido: '',
    email: '',
    idcargo: '',
    idnivel: '',
    fecha_contraracion: '',
    foto: null,
    _method: 'POST',
  });

  function clearPreview() {
    if (previewUrl.value && previewUrl.value.startsWith('blob:')) {
      URL.revokeObjectURL(previewUrl.value);
    }
    previewUrl.value = null;
  }

  function clearFileSelection() {
    form.foto = null;
    clientErrors.value.foto = undefined;
    form.clearErrors('foto');
    if (fileInputRef.value) {
      fileInputRef.value.value = '';
    }
    clearPreview();
    if (options.empleado.value?.foto) {
      previewUrl.value = options.empleado.value.foto;
    }
  }

  watch(
    () => [options.open.value, options.empleado.value] as const,
    ([isOpen, emp]) => {
      if (!isOpen) return;

      clientErrors.value = {};
      form.clearErrors();
      clearPreview();
      if (fileInputRef.value) {
        fileInputRef.value.value = '';
      }

      if (emp) {
        form.nombre = emp.nombre ?? '';
        form.primer_apellido = emp.primer_apellido ?? '';
        form.segundo_apellido = emp.segundo_apellido ?? '';
        form.email = emp.email ?? '';
        form.idcargo = emp.idcargo ?? '';
        form.idnivel = emp.idnivel ?? '';
        form.fecha_contraracion = emp.fecha_contraracion
          ? String(emp.fecha_contraracion).slice(0, 10)
          : '';
        form.foto = null;
        form._method = 'PUT';
        previewUrl.value = emp.foto ?? null;
      } else {
        form.reset();
        form.foto = null;
        form._method = 'POST';
      }
    },
    { immediate: true }
  );

  function onFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0] ?? null;
    form.foto = file;
    clientErrors.value.foto = undefined;
    form.clearErrors('foto');

    clearPreview();
    if (file) {
      previewUrl.value = URL.createObjectURL(file);
    }
  }

  function validateClient(): boolean {
    const errors: Partial<Record<EmpleadoFormField, string>> = {};

    if (!form.nombre.trim()) {
      errors.nombre = 'El nombre es obligatorio.';
    }
    if (!form.primer_apellido.trim()) {
      errors.primer_apellido = 'El primer apellido es obligatorio.';
    }
    if (!form.segundo_apellido.trim()) {
      errors.segundo_apellido = 'El segundo apellido es obligatorio.';
    }
    if (!form.email.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
      errors.email = 'Ingresa un correo electrónico válido.';
    }
    if (!form.idcargo) {
      errors.idcargo = 'Selecciona un cargo.';
    }
    if (!form.idnivel) {
      errors.idnivel = 'Selecciona un nivel salarial.';
    }
    if (!form.fecha_contraracion) {
      errors.fecha_contraracion = 'La fecha de contratación es obligatoria.';
    }

    if (form.foto) {
      const allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
      const maxSizeBytes = 2 * 1024 * 1024;

      if (!allowedMimeTypes.includes(form.foto.type)) {
        errors.foto = 'La foto debe ser JPG, PNG o WEBP.';
      } else if (form.foto.size > maxSizeBytes) {
        errors.foto = 'La foto no debe superar los 2 MB.';
      }
    }

    clientErrors.value = errors;
    return Object.keys(errors).length === 0;
  }

  function errorFor(field: EmpleadoFormField): string | null {
    return clientErrors.value[field] || form.errors[field] || null;
  }

  function submit() {
    if (!validateClient()) return;

    const url = isEditing.value && options.empleado.value
      ? `/empleados/${options.empleado.value.idempleado}`
      : '/empleados';

    form.post(url, {
      forceFormData: true,
      preserveScroll: true,
      onSuccess: () => {
        clearPreview();
        options.onSuccess();
      },
    });
  }

  onBeforeUnmount(() => {
    clearPreview();
  });

  return {
    form,
    previewUrl,
    fileInputRef,
    isEditing,
    errorFor,
    onFileChange,
    clearFileSelection,
    clearPreview,
    submit,
  };
}
