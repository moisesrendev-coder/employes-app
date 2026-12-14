export interface Cargo {
  idcargo: number;
  nombre_cargo: string;
}

export interface Nivel {
  idnivel: number;
  salario: number | string;
}

export interface Empleado {
  idempleado: number;
  nombre: string;
  primer_apellido: string;
  segundo_apellido: string;
  email: string;
  idcargo: number;
  idnivel: number;
  fecha_contraracion: string | null;
  foto: string | null;
  cargo?: Cargo | null;
  nivel?: Nivel | null;
}

export interface EmpleadoFilters {
  search?: string | null;
  idcargo?: number | string | null;
  per_page?: number;
}

export interface PaginationLink {
  url: string | null;
  label: string;
  active: boolean;
}

export interface PaginatedResponse<T> {
  data: T[];
  links: PaginationLink[];
  from: number | null;
  to: number | null;
  total: number;
}
