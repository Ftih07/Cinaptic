import { SyntheticEvent } from 'react';

const NO_IMAGE = '/images/no-image.svg';

/** Alamat gambar di disk public, atau gambar pengganti bila belum diunggah. */
export const storageUrl = (path?: string | null) => (path ? `/storage/${path}` : NO_IMAGE);

/** Untuk onError: ganti gambar yang berkasnya hilang. */
export const showNoImage = (event: SyntheticEvent<HTMLImageElement>) => {
    // Lepas dulu, supaya tidak berputar terus bila gambar penggantinya juga gagal dimuat
    event.currentTarget.onerror = null;
    if (!event.currentTarget.src.endsWith(NO_IMAGE)) event.currentTarget.src = NO_IMAGE;
};

/** "2026-12-27" menjadi "Minggu, 27 Desember 2026". Memakai UTC, supaya tanggalnya tidak bergeser di zona waktu lain. */
export const formatDate = (date: string, style: 'long' | 'short' = 'long') =>
    new Date(`${date.substring(0, 10)}T00:00:00Z`).toLocaleDateString('id-ID', {
        weekday: style,
        day: 'numeric',
        month: style,
        year: 'numeric',
        timeZone: 'UTC',
    });
