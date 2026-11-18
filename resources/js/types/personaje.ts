export type Genero = 'Masculino' | 'Femenino' | 'Otro';

export interface Personaje {
    id: number;
    nombre: string;
    altura: number | null;
    masa: number | null;
    color_cabello: string | null;
    color_ojos: string | null;
    genero: Genero;
    planeta_origen: string | null;
    origen_swapi: boolean;
    swapi_id: number | null;
    created_at: string;
    updated_at: string;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface Paginated<T> {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    total: number;
}

export type PersonajeFormData = {
    nombre: string;
    altura: number | null;
    masa: number | null;
    color_cabello: string;
    color_ojos: string;
    genero: Genero | '';
    planeta_origen: string;
};
