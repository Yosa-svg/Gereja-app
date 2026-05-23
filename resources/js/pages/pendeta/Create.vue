<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { User } from 'lucide-vue-next';
import { index, store } from '@/routes/pendeta';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Data Pendeta', href: index() },
            { title: 'Tambah Pendeta', href: store() },
        ],
    },
});

const form = useForm({
    nama_pendeta: '',
    telepon: '',
    alamat: '',
});

function submit() {
    form.post(store());
}
</script>

<template>
    <Head title="Tambah Pendeta" />

    <div class="flex flex-col gap-6 p-6">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                <User class="h-5 w-5 text-primary" />
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Tambah Pendeta</h1>
                <p class="text-sm text-muted-foreground">Tambahkan data pendeta baru</p>
            </div>
        </div>

        <div class="max-w-lg rounded-xl border bg-card p-6 shadow-sm">
            <form class="space-y-5" @submit.prevent="submit">
                <div class="grid gap-2">
                    <Label for="nama_pendeta">Nama Pendeta <span class="text-destructive">*</span></Label>
                    <Input
                        id="nama_pendeta"
                        v-model="form.nama_pendeta"
                        placeholder="Contoh: Pdt. Budi Santoso"
                        :class="{ 'border-destructive': form.errors.nama_pendeta }"
                    />
                    <InputError :message="form.errors.nama_pendeta" />
                </div>

                <div class="grid gap-2">
                    <Label for="telepon">
                        Telepon
                        <span class="ml-1 text-xs text-muted-foreground">(opsional)</span>
                    </Label>
                    <Input id="telepon" v-model="form.telepon" placeholder="08XX-XXXX-XXXX" />
                    <InputError :message="form.errors.telepon" />
                </div>

                <div class="grid gap-2">
                    <Label for="alamat">
                        Alamat
                        <span class="ml-1 text-xs text-muted-foreground">(opsional)</span>
                    </Label>
                    <textarea
                        id="alamat"
                        v-model="form.alamat"
                        rows="3"
                        placeholder="Alamat tempat tinggal"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                    />
                    <InputError :message="form.errors.alamat" />
                </div>

                <div class="flex gap-3 pt-2">
                    <Button type="submit" :disabled="form.processing">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </Button>
                    <a :href="index()">
                        <Button type="button" variant="outline">Batal</Button>
                    </a>
                </div>
            </form>
        </div>
    </div>
</template>
