<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Building2 } from 'lucide-vue-next';
import { index } from '@/routes/gereja';
import type { Gereja } from '@/types/models';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Data Gereja', href: index() },
            { title: 'Edit Gereja', href: '#' },
        ],
    },
});

const props = defineProps<{
    gereja: Gereja;
}>();

const form = useForm({
    nama_gereja: props.gereja.nama_gereja,
    alamat: props.gereja.alamat,
    telepon: props.gereja.telepon ?? '',
});

function submit() {
    form.put(`/gereja/${props.gereja.id}`);
}
</script>

<template>
    <Head title="Edit Gereja" />

    <div class="flex flex-col gap-6 p-6">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                <Building2 class="h-5 w-5 text-primary" />
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Edit Gereja</h1>
                <p class="text-sm text-muted-foreground">Perbarui data gereja</p>
            </div>
        </div>

        <div class="max-w-lg rounded-xl border bg-card p-6 shadow-sm">
            <form class="space-y-5" @submit.prevent="submit">
                <div class="grid gap-2">
                    <Label for="nama_gereja">Nama Gereja <span class="text-destructive">*</span></Label>
                    <Input
                        id="nama_gereja"
                        v-model="form.nama_gereja"
                        :class="{ 'border-destructive': form.errors.nama_gereja }"
                    />
                    <InputError :message="form.errors.nama_gereja" />
                </div>

                <div class="grid gap-2">
                    <Label for="alamat">Alamat <span class="text-destructive">*</span></Label>
                    <textarea
                        id="alamat"
                        v-model="form.alamat"
                        rows="3"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                        :class="{ 'border-destructive': form.errors.alamat }"
                    />
                    <InputError :message="form.errors.alamat" />
                </div>

                <div class="grid gap-2">
                    <Label for="telepon">
                        Telepon
                        <span class="ml-1 text-xs text-muted-foreground">(opsional)</span>
                    </Label>
                    <Input id="telepon" v-model="form.telepon" />
                    <InputError :message="form.errors.telepon" />
                </div>

                <div class="flex gap-3 pt-2">
                    <Button type="submit" :disabled="form.processing">
                        {{ form.processing ? 'Menyimpan...' : 'Perbarui' }}
                    </Button>
                    <a :href="index()">
                        <Button type="button" variant="outline">Batal</Button>
                    </a>
                </div>
            </form>
        </div>
    </div>
</template>
