<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { CalendarDays, Edit, Eye, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { index, create } from '@/routes/jadwal';
import type { Jadwal } from '@/types/models';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Jadwal Ibadah', href: index() },
        ],
    },
});

const props = defineProps<{
    jadwals: Jadwal[];
    canDelete: boolean;
}>();

const showDeleteDialog = ref(false);
const jadwalToDelete = ref<Jadwal | null>(null);
const isDeleting = ref(false);

function confirmDelete(jadwal: Jadwal) {
    jadwalToDelete.value = jadwal;
    showDeleteDialog.value = true;
}

function deleteJadwal() {
    if (!jadwalToDelete.value) return;
    isDeleting.value = true;
    router.delete(`/jadwal/${jadwalToDelete.value.id}`, {
        onFinish: () => {
            isDeleting.value = false;
            showDeleteDialog.value = false;
            jadwalToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Jadwal Ibadah" />

    <div class="flex flex-col gap-6 p-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                    <CalendarDays class="h-5 w-5 text-primary" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Jadwal Ibadah</h1>
                    <p class="text-sm text-muted-foreground">
                        {{ jadwals.length }} jadwal terdaftar
                    </p>
                </div>
            </div>
            <Link :href="create()">
                <Button>
                    <Plus class="mr-2 h-4 w-4" />
                    Tambah Jadwal
                </Button>
            </Link>
        </div>

        <!-- Table -->
        <div class="rounded-xl border bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b bg-muted/40">
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">#</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Nama Ibadah</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Jam</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Gereja</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Pendeta</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Imam</th>
                            <th class="px-4 py-3 text-center font-semibold text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(jadwal, i) in jadwals"
                            :key="jadwal.id"
                            class="border-b transition-colors last:border-0 hover:bg-muted/30"
                        >
                            <td class="px-4 py-3 text-muted-foreground">{{ i + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ jadwal.nama_ibadah }}</td>
                            <td class="px-4 py-3">
                                <Badge variant="outline">{{ jadwal.tanggal_formatted ?? jadwal.tanggal }}</Badge>
                            </td>
                            <td class="px-4 py-3 font-mono">{{ jadwal.jam }}</td>
                            <td class="px-4 py-3">{{ jadwal.gereja?.nama_gereja }}</td>
                            <td class="px-4 py-3">{{ jadwal.pendeta?.nama_pendeta }}</td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ jadwal.nama_imam ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <Link :href="`/jadwal/${jadwal.id}`">
                                        <Button variant="ghost" size="icon" class="h-8 w-8">
                                            <Eye class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                    <Link :href="`/jadwal/${jadwal.id}/edit`">
                                        <Button variant="ghost" size="icon" class="h-8 w-8">
                                            <Edit class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                    <Button
                                        v-if="canDelete"
                                        variant="ghost"
                                        size="icon"
                                        class="h-8 w-8 text-destructive hover:text-destructive"
                                        @click="confirmDelete(jadwal)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="jadwals.length === 0">
                            <td colspan="8" class="px-4 py-12 text-center text-muted-foreground">
                                Belum ada jadwal ibadah. Klik "Tambah Jadwal" untuk mulai.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <Dialog v-model:open="showDeleteDialog">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Hapus Jadwal</DialogTitle>
                <DialogDescription>
                    Apakah Anda yakin ingin menghapus jadwal
                    <strong>{{ jadwalToDelete?.nama_ibadah }}</strong>?
                    Tindakan ini tidak dapat dibatalkan.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <Button variant="outline" @click="showDeleteDialog = false">Batal</Button>
                <Button
                    variant="destructive"
                    :disabled="isDeleting"
                    @click="deleteJadwal"
                >
                    {{ isDeleting ? 'Menghapus...' : 'Hapus' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
