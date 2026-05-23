<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Clock, Edit, MapPin, User } from 'lucide-vue-next';
import { index } from '@/routes/jadwal';
import type { Jadwal } from '@/types/models';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Jadwal Ibadah', href: index() },
            { title: 'Detail', href: '#' },
        ],
    },
});

defineProps<{
    jadwal: Jadwal & {
        tanggal_formatted: string;
        gereja: { id: number; nama_gereja: string; alamat?: string };
        pendeta: { id: number; nama_pendeta: string };
        user: { name: string };
    };
    canDelete: boolean;
}>();
</script>

<template>
    <Head title="Detail Jadwal" />

    <div class="flex flex-col gap-6 p-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                    <CalendarDays class="h-5 w-5 text-primary" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">{{ jadwal.nama_ibadah }}</h1>
                    <p class="text-sm text-muted-foreground">Detail jadwal ibadah</p>
                </div>
            </div>
            <Link :href="`/jadwal/${jadwal.id}/edit`">
                <Button variant="outline">
                    <Edit class="mr-2 h-4 w-4" />
                    Edit
                </Button>
            </Link>
        </div>

        <!-- Detail Card -->
        <div class="max-w-2xl rounded-xl border bg-card p-6 shadow-sm">
            <div class="space-y-4">
                <!-- Tanggal & Jam -->
                <div class="flex items-start gap-4 rounded-lg border bg-muted/30 p-4">
                    <CalendarDays class="mt-0.5 h-5 w-5 shrink-0 text-primary" />
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Tanggal & Waktu</p>
                        <p class="mt-0.5 font-semibold">{{ jadwal.tanggal_formatted }}</p>
                        <div class="mt-1 flex items-center gap-1 text-sm text-muted-foreground">
                            <Clock class="h-3.5 w-3.5" />
                            {{ jadwal.jam }}
                        </div>
                    </div>
                </div>

                <!-- Gereja -->
                <div class="flex items-start gap-4 rounded-lg border p-4">
                    <MapPin class="mt-0.5 h-5 w-5 shrink-0 text-muted-foreground" />
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Gereja</p>
                        <p class="mt-0.5 font-semibold">{{ jadwal.gereja.nama_gereja }}</p>
                    </div>
                </div>

                <!-- Pendeta -->
                <div class="flex items-start gap-4 rounded-lg border p-4">
                    <User class="mt-0.5 h-5 w-5 shrink-0 text-muted-foreground" />
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Pendeta</p>
                        <p class="mt-0.5 font-semibold">{{ jadwal.pendeta.nama_pendeta }}</p>
                    </div>
                </div>

                <!-- Imam -->
                <div v-if="jadwal.nama_imam" class="flex items-start gap-4 rounded-lg border p-4">
                    <User class="mt-0.5 h-5 w-5 shrink-0 text-muted-foreground" />
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Imam</p>
                        <p class="mt-0.5 font-semibold">{{ jadwal.nama_imam }}</p>
                    </div>
                </div>

                <!-- Keterangan -->
                <div v-if="jadwal.keterangan" class="rounded-lg border p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Keterangan</p>
                    <p class="mt-1 text-sm">{{ jadwal.keterangan }}</p>
                </div>

                <!-- Meta -->
                <div class="flex items-center justify-between border-t pt-4 text-xs text-muted-foreground">
                    <span>Dibuat oleh: <strong>{{ jadwal.user.name }}</strong></span>
                    <Badge variant="secondary">{{ jadwal.nama_ibadah }}</Badge>
                </div>
            </div>
        </div>

        <div>
            <Link :href="index()">
                <Button variant="outline">← Kembali ke Daftar</Button>
            </Link>
        </div>
    </div>
</template>
