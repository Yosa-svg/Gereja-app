<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Building2, Edit, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { index, create } from '@/routes/gereja';
import type { Gereja } from '@/types/models';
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
            { title: 'Data Gereja', href: index() },
        ],
    },
});

const props = defineProps<{
    gerejas: (Gereja & { jadwals_count: number })[];
    isAdmin: boolean;
}>();

const showDeleteDialog = ref(false);
const gerejaToDelete = ref<Gereja | null>(null);
const isDeleting = ref(false);

function confirmDelete(gereja: Gereja) {
    gerejaToDelete.value = gereja;
    showDeleteDialog.value = true;
}

function deleteGereja() {
    if (!gerejaToDelete.value) return;
    isDeleting.value = true;
    router.delete(`/gereja/${gerejaToDelete.value.id}`, {
        onFinish: () => {
            isDeleting.value = false;
            showDeleteDialog.value = false;
            gerejaToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Data Gereja" />

    <div class="flex flex-col gap-6 p-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                    <Building2 class="h-5 w-5 text-primary" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Data Gereja</h1>
                    <p class="text-sm text-muted-foreground">{{ gerejas.length }} gereja terdaftar</p>
                </div>
            </div>
            <Link v-if="isAdmin" :href="create()">
                <Button>
                    <Plus class="mr-2 h-4 w-4" />
                    Tambah Gereja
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
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Nama Gereja</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Alamat</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Telepon</th>
                            <th class="px-4 py-3 text-center font-semibold text-muted-foreground">Jadwal</th>
                            <th v-if="isAdmin" class="px-4 py-3 text-center font-semibold text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(gereja, i) in gerejas"
                            :key="gereja.id"
                            class="border-b transition-colors last:border-0 hover:bg-muted/30"
                        >
                            <td class="px-4 py-3 text-muted-foreground">{{ i + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ gereja.nama_gereja }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ gereja.alamat }}</td>
                            <td class="px-4 py-3">{{ gereja.telepon ?? '—' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-semibold text-primary">
                                    {{ gereja.jadwals_count }}
                                </span>
                            </td>
                            <td v-if="isAdmin" class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <Link :href="`/gereja/${gereja.id}/edit`">
                                        <Button variant="ghost" size="icon" class="h-8 w-8">
                                            <Edit class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        class="h-8 w-8 text-destructive hover:text-destructive"
                                        @click="confirmDelete(gereja)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="gerejas.length === 0">
                            <td :colspan="isAdmin ? 6 : 5" class="px-4 py-12 text-center text-muted-foreground">
                                Belum ada data gereja.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Dialog -->
    <Dialog v-model:open="showDeleteDialog">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Hapus Gereja</DialogTitle>
                <DialogDescription>
                    Apakah Anda yakin ingin menghapus gereja
                    <strong>{{ gerejaToDelete?.nama_gereja }}</strong>?
                    Semua jadwal yang terkait akan ikut terhapus.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <Button variant="outline" @click="showDeleteDialog = false">Batal</Button>
                <Button variant="destructive" :disabled="isDeleting" @click="deleteGereja">
                    {{ isDeleting ? 'Menghapus...' : 'Hapus' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
