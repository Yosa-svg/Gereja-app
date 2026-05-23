export type Gereja = {
    id: number;
    nama_gereja: string;
    alamat: string;
    telepon: string | null;
    jadwals_count?: number;
    created_at: string;
    updated_at: string;
};

export type Pendeta = {
    id: number;
    nama_pendeta: string;
    telepon: string | null;
    alamat: string | null;
    jadwals_count?: number;
    created_at: string;
    updated_at: string;
};

export type JadwalUser = {
    id: number;
    name: string;
};

export type Jadwal = {
    id: number;
    nama_ibadah: string;
    tanggal: string;
    tanggal_formatted?: string;
    jam: string;
    nama_imam: string | null;
    keterangan: string | null;
    gereja_id: number;
    pendeta_id: number;
    user_id: number;
    gereja?: Pick<Gereja, 'id' | 'nama_gereja'>;
    pendeta?: Pick<Pendeta, 'id' | 'nama_pendeta'>;
    user?: JadwalUser;
    created_at: string;
    updated_at: string;
};

export type JadwalForm = {
    nama_ibadah: string;
    tanggal: string;
    jam: string;
    nama_imam: string;
    keterangan: string;
    gereja_id: number | null;
    pendeta_id: number | null;
};
