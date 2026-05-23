<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Edit, Plus, Trash2, User } from 'lucide-vue-next';
import { ref } from 'vue';
import { index, create } from '@/routes/pendeta';
import type { Pendeta } from '@/types/models';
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
            { title: 'Data Pendeta', href: index() },
        ],
    },
});

const props = defineProps<{
    pendetas: (Pendeta & { jadwals_count: number })[];
    isAdmin: boolean;
}>();

const showDeleteDialog = ref(false);
const pendetaToDelete = ref<Pendeta | null>(null);
const isDeleting = ref(false);

function confirmDelete(pendeta: Pendeta) {
    pendetaToDelete.value = pendeta;
    showDeleteDialog.value = true;
}

function deletePendeta() {
    if (!pendetaToDelete.value) return;
    isDeleting.value = true;
    router.delete(`/pendeta/${pendetaToDelete.value.id}`, {
        onFinish: () => {
            isDeleting.value = false;
            showDeleteDialog.value = false;
            pendetaToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Data Pendeta" />

    <div class="flex flex-col gap-6 p-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                    <User class="h-5 w-5 text-primary" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Data Pendeta</h1>
                    <p class="text-sm text-muted-foreground">{{ pendetas.length }} pendeta terdaftar</p>
                </div>
            </div>
            <Link v-if="isAdmin" :href="create()">
                <Button>
                    <Plus class="mr-2 h-4 w-4" />
                    Tambah Pendeta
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
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Nama Pendeta</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Telepon</th>
                            <th class="px-4 py-3 text-left font-semibold text-muted-foreground">Alamat</th>
                            <th class="px-4 py-3 text-center font-semibold text-muted-foreground">Jadwal</th>
                            <th v-if="isAdmin" class="px-4 py-3 text-center font-semibold text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(pendeta, i) in pendetas"
                            :key="pendeta.id"
                            class="border-b transition-colors last:border-0 hover:bg-muted/30"
                        >
                            <td class="px-4 py-3 text-muted-foreground">{{ i + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ pendeta.nama_pendeta }}</td>
                            <td class="px-4 py-3">{{ pendeta.telepon ?? '—' }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ pendeta.alamat ?? '—' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-semibold text-primary">
                                    {{ pendeta.jadwals_count }}
                                </span>
                            </td>
                            <td v-if="isAdmin" class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <Link :href="`/pendeta/${pendeta.id}/edit`">
                                        <Button variant="ghost" size="icon" class="h-8 w-8">
                                            <Edit class="h-4 w-4" />
                                        </Button>
                                    </Link>
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        class="h-8 w-8 text-destructive hover:text-destructive"
                                        @click="confirmDelete(pendeta)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="pendetas.length === 0">
                            <td :colspan="isAdmin ? 6 : 5" class="px-4 py-12 text-center text-muted-foreground">
                                Belum ada data pendeta.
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
                <DialogTitle>Hapus Pendeta</DialogTitle>
                <DialogDescription>
                    Apakah Anda yakin ingin menghapus
                    <strong>{{ pendetaToDelete?.nama_pendeta }}</strong>?
                    Semua jadwal yang terkait akan ikut terhapus.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <Button variant="outline" @click="showDeleteDialog = false">Batal</Button>
                <Button variant="destructive" :disabled="isDeleting" @click="deletePendeta">
                    {{ isDeleting ? 'Menghapus...' : 'Hapus' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
